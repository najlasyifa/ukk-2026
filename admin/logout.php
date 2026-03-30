<?php
session_start();

// Hapus semua session variabel
$_SESSION = array();

// Hapus session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Cegah caching
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('Set-Cookie: PHPSESSID=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;');

header("Location: ../login-admin.php");
exit();
?>