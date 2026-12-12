<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

function respond(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok' => false, 'message' => 'Metode tidak diizinkan.'], 405);
}

// CSRF
$token = $_POST['csrf'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    respond(['ok' => false, 'message' => 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'], 403);
}

// Honeypot: bot biasanya mengisi kolom ini. Pura-pura sukses.
if (!empty($_POST['website'])) {
    respond(['ok' => true]);
}

$questions = require __DIR__ . '/questions.php';

// Nama
$name = trim((string)($_POST['name'] ?? ''));
$len = mb_strlen($name);
if ($len < 1 || $len > 80) {
    respond(['ok' => false, 'field' => 'name', 'message' => 'Isi nama pelaut (maksimal 80 karakter).'], 422);
}

// Jawaban
$rows = [];
foreach ($questions as $no => $q) {
    $raw = $_POST['q' . $no] ?? '';
    if (!is_string($raw)) {
        $raw = '';
    }
    $raw = trim($raw);

    if ($q['type'] === 'mc') {
        if (!isset($q['options'][$raw])) {
            respond(['ok' => false, 'field' => "q$no", 'message' => "Soal $no belum dijawab."], 422);
        }
        $rows[] = [
            'no'      => $no,
            'key'     => $raw,
            'text'    => $q['options'][$raw],
            'correct' => isset($q['correct']) ? (int)($q['correct'] === $raw) : null,
        ];
    } else {
        $l = mb_strlen($raw);
        if ($l < 1 || $l > 300) {
            respond(['ok' => false, 'field' => "q$no", 'message' => "Soal $no: isi jawaban (maksimal 300 karakter)."], 422);
        }
        $rows[] = ['no' => $no, 'key' => null, 'text' => $raw, 'correct' => null];
    }
}

try {
    require __DIR__ . '/db.php';
    $pdo = db();
    $pdo->beginTransaction();

    $pdo->prepare('INSERT INTO submissions (name) VALUES (?)')->execute([$name]);
    $sid = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare(
        'INSERT INTO answers (submission_id, question_no, answer_key, answer_text, is_correct)
         VALUES (?, ?, ?, ?, ?)'
    );
    foreach ($rows as $r) {
        $ins->execute([$sid, $r['no'], $r['key'], $r['text'], $r['correct']]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[true-east] ' . $e->getMessage());
    respond(['ok' => false, 'message' => 'Server sedang bermasalah. Coba lagi sebentar lagi.'], 500);
}

respond(['ok' => true]);
