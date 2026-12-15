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

if (empty($_SESSION['username']) && empty($_SESSION['guest'])) {
    respond(['ok' => false, 'message' => 'Sesi login tidak ditemukan. Silakan login terlebih dahulu.'], 401);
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

// Nama (ambil dari sesi login jika tersedia; default 'Sailor')
$name = trim((string)($_POST['name'] ?? ($_SESSION['username'] ?? ($_SESSION['guest'] ?? ''))));
if ($name === '') {
    $name = 'Sailor';
} elseif (mb_strlen($name) > 80) {
    $name = mb_substr($name, 0, 80);
}

function readShortAnswer(string $field, string $label): string
{
    $raw = $_POST[$field] ?? '';
    if (!is_string($raw)) {
        $raw = '';
    }
    $raw = trim($raw);
    $len = mb_strlen($raw);
    if ($len < 1 || $len > 300) {
        respond([
            'ok' => false,
            'field' => $field,
            'message' => "$label: wajib diisi (maksimal 300 karakter).",
        ], 422);
    }
    return $raw;
}

// Validasi semua soal (wajib diisi)
$rows = [];
foreach ($questions as $q) {
    $ans = readShortAnswer($q['field'], 'Soal ' . $q['no_label']);
    $rows[] = [
        'no'      => $q['db_no'],
        'key'     => $q['db_key'],
        'text'    => $ans,
        'correct' => null,
    ];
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

respond(['ok' => true, 'redirect' => 'result.php']);
