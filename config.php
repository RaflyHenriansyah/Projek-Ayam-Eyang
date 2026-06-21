<?php
// ============================================
// KONFIGURASI FIREBASE — SUDAH DIISI
// ============================================

// Dari firebaseConfig -> apiKey
define('FIREBASE_API_KEY', 'AIzaSyAhYEcapR4ksFXbYGRzXRKlhJiim0PkI_Y');

// Dari firebaseConfig -> databaseURL
define('FIREBASE_DATABASE_URL', 'https://ayam-eyang-default-rtdb.asia-southeast1.firebasedatabase.app');

// Endpoint Auth (FIXED, jangan diubah)
define('FIREBASE_AUTH_URL', 'https://identitytoolkit.googleapis.com/v1/accounts');

// ============================================
// FUNGSI HELPER FIREBASE
// ============================================

function firebaseRequest($url, $method = 'GET', $data = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    } elseif ($method === 'PUT') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    } elseif ($method === 'PATCH') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
        if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['error' => true, 'message' => 'Koneksi gagal: ' . $error];
    }

    $decoded = json_decode($response, true);
    if ($httpCode >= 400) {
        $msg = isset($decoded['error']['message']) ? $decoded['error']['message'] : 'Terjadi kesalahan';
        return ['error' => true, 'message' => firebaseErrorTranslate($msg), 'code' => $httpCode];
    }

    return ['error' => false, 'data' => $decoded, 'code' => $httpCode];
}

function firebaseErrorTranslate($msg) {
    $map = [
        'EMAIL_EXISTS' => 'Email sudah terdaftar. Silakan login.',
        'INVALID_EMAIL' => 'Format email tidak valid.',
        'WEAK_PASSWORD' => 'Password terlalu lemah. Minimal 6 karakter.',
        'EMAIL_NOT_FOUND' => 'Email tidak ditemukan. Silakan daftar terlebih dahulu.',
        'INVALID_PASSWORD' => 'Password salah. Coba lagi.',
        'TOO_MANY_ATTEMPTS_TRY_LATER' => 'Terlalu banyak percobaan. Coba lagi nanti.',
        'USER_DISABLED' => 'Akun dinonaktifkan. Hubungi admin.',
        'INVALID_CREDENTIAL' => 'Email atau password salah.',
        'MISSING_PASSWORD' => 'Password wajib diisi.',
        'MISSING_EMAIL' => 'Email wajib diisi.',
    ];
    foreach ($map as $key => $val) {
        if (stripos($msg, $key) !== false) return $val;
    }
    return $msg;
}

function registerUser($email, $password, $nama) {
    // 1. Buat akun auth
    $result = firebaseRequest(
        FIREBASE_AUTH_URL . ':signUp?key=' . FIREBASE_API_KEY,
        'POST',
        ['email' => $email, 'password' => $password, 'returnSecureToken' => true]
    );
    if ($result['error']) return $result;

    $uid = $result['data']['localId'];
    $idToken = $result['data']['idToken'];

    // 2. Simpan data user ke Realtime Database
    $userData = [
        'nama' => $nama,
        'email' => $email,
        'role' => 'customer',
        'createdAt' => date('Y-m-d H:i:s'),
        'avatar' => ''
    ];

    $dbResult = firebaseRequest(
        FIREBASE_DATABASE_URL . '/users/' . $uid . '.json?auth=' . $idToken,
        'PUT',
        $userData
    );
    if ($dbResult['error']) return $dbResult;

    return [
        'error' => false,
        'data' => [
            'uid' => $uid,
            'email' => $email,
            'nama' => $nama,
            'idToken' => $idToken,
            'refreshToken' => $result['data']['refreshToken'],
            'expiresIn' => $result['data']['expiresIn']
        ]
    ];
}

function loginUser($email, $password) {
    $result = firebaseRequest(
        FIREBASE_AUTH_URL . ':signInWithPassword?key=' . FIREBASE_API_KEY,
        'POST',
        ['email' => $email, 'password' => $password, 'returnSecureToken' => true]
    );
    if ($result['error']) return $result;

    $uid = $result['data']['localId'];
    $idToken = $result['data']['idToken'];

    // Ambil data user dari DB
    $dbResult = firebaseRequest(
        FIREBASE_DATABASE_URL . '/users/' . $uid . '.json?auth=' . $idToken,
        'GET'
    );

    $nama = $email;
    if (!$dbResult['error'] && isset($dbResult['data']['nama'])) {
        $nama = $dbResult['data']['nama'];
    }

    return [
        'error' => false,
        'data' => [
            'uid' => $uid,
            'email' => $email,
            'nama' => $nama,
            'idToken' => $idToken,
            'refreshToken' => $result['data']['refreshToken'],
            'expiresIn' => $result['data']['expiresIn']
        ]
    ];
}

function isLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['user']) && !empty($_SESSION['user']['idToken']);
}

function getUser() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function setUserSession($userData) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['user'] = $userData;
}

function clearUserSession() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    session_unset();
    session_destroy();
}

function requireLogin() {
    if (!isLoggedIn()) { header('Location: login.php'); exit; }
}

function requireGuest() {
    if (isLoggedIn()) { header('Location: dashboard.php'); exit; }
}