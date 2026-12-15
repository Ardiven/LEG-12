<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "connect.php";

$dosen = [
    "samuel.suryonugroho@petra.ac.id",
    "juraida.saragih@petra.ac.id",
    "pratiwia@petra.ac.id",
    "felixtanzil@petra.ac.id",
    "cyntia.pitaloka@petra.ac.id",
    "calica.aghata@petra.ac.id",
    "david.christianto@petra.ac.id",
    "joshua.suyanto93@petra.ac.id",
    "250bradleycbb@gmail.com",
    "mulianyimelda@gmail.com",
    "felixcalvin1684@gmail.com",
    "bryanandelo06@gmail.com",
    "yogehar88@gmail.com",
    "luissus@petra.ac.id",
];

/**
 * Autentikasi NRP via POP3 socket server kampus
 */
function authentication_nrp($username, $password)
{
    $timeout = 15;
    $fp = @fsockopen('john.petra.ac.id', 110, $errno, $errstr, $timeout);

    if (!$fp) {
        return 0;
    }

    $response = fgets($fp);
    if (strpos($response, '+') === 0) {
        fputs($fp, "USER " . $username . "\r\n");
        $response = fgets($fp);

        if (strpos($response, '+') === 0) {
            fputs($fp, "PASS " . $password . "\r\n");
            $response = fgets($fp);

            fputs($fp, "QUIT\r\n");
            fclose($fp);

            if (strpos($response, '+') === 0) {
                return 1;
            }
        }
    }

    if (is_resource($fp)) {
        fclose($fp);
    }

    return 0;
}

/**
 * Verifikasi hak akses astor di database
 */
function authentication_database($con, $username)
{
    $guestList = ['26412098'];
    if (in_array((string) $username, $guestList, true)) {
        $_SESSION['guest'] = $username;
        return true;
    }

    $stmt = mysqli_prepare($con, "SELECT COUNT(*) AS total FROM astor WHERE nrp = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return ($row && $row['total'] >= 1);
}

// Proses form login (selalu sebagai astor)
if (isset($_POST['submit'])) {
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (authentication_database($con, $username)) {
        if (authentication_nrp($username, $password) === 1 || (in_array($username, $dosen, true) && $password === 'godblessyou')) {
            $_SESSION['username'] = $username;
            $_SESSION['jenis']    = 'astor';

            $stmt = mysqli_prepare($con, "UPDATE astor SET last_acc = CURRENT_TIMESTAMP WHERE nrp = ?");
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit;
        }

        header("Location: login.php?wrong=1&username=" . urlencode($username));
        exit;
    }

    header("Location: login.php?wrong=2&username=" . urlencode($username));
    exit;
}

// Redirect jika file diakses langsung tanpa submit
header("Location: login.php");
exit;
