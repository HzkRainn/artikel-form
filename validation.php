<?php
// validation.php
// Helper untuk sanitasi & validasi input sesuai modul

function sanitize_trim(string $value, int $maxLen = 255): string {
    $value = trim($value);
    if ($maxLen > 0) {
        $value = mb_substr($value, 0, $maxLen);
    }
    return $value;
}

function validate_username(string $username, array &$errors): void {
    if ($username === '') {
        $errors[] = "Username wajib diisi.";
        return;
    }
    if (strlen($username) > 32) {
        $errors[] = "Username maksimal 32 karakter.";
    }
    // whitelist: huruf, angka, underscore
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username hanya boleh huruf, angka, dan underscore.";
    }
}

function validate_password(string $password, array &$errors): void {
    if ($password === '') {
        $errors[] = "Password wajib diisi.";
        return;
    }
    if (strlen($password) < 6 || strlen($password) > 72) {
        $errors[] = "Password harus 6–72 karakter.";
    }
}

function validate_email_address(string $email, array &$errors): void {
    if ($email === '') {
        $errors[] = "Email wajib diisi.";
        return;
    }
    // pakai filter_input style: FILTER_VALIDATE_EMAIL
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if (strlen($email) > 100) {
        $errors[] = "Email maksimal 100 karakter.";
    }
}

function validate_phone(string $phone, array &$errors): void {
    if ($phone === '') {
        return; // optional
    }
    // hanya angka, spasi, + dan -
    if (!preg_match('/^[0-9+\-\s]{0,20}$/', $phone)) {
        $errors[] = "Nomor HP hanya boleh angka, spasi, + dan - (maks 20 karakter).";
    }
}

function validate_full_name(string $name, array &$errors): void {
    if ($name === '') {
        $errors[] = "Nama lengkap wajib diisi.";
        return;
    }
    if (strlen($name) > 100) {
        $errors[] = "Nama lengkap maksimal 100 karakter.";
    }
}

function validate_article_title(string $title, array &$errors): void {
    if ($title === '') {
        $errors[] = "Judul artikel wajib diisi.";
        return;
    }
    if (strlen($title) > 150) {
        $errors[] = "Judul maksimal 150 karakter.";
    }
}

function validate_article_content(string $content, array &$errors): void {
    if ($content === '') {
        $errors[] = "Isi artikel wajib diisi.";
        return;
    }
    if (strlen($content) > 5000) {
        $errors[] = "Isi artikel terlalu panjang (maks 5000 karakter).";
    }
}

function strip_control_chars(string $text): string {
    return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $text);
}

