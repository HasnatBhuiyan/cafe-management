<?php
function findUser($conn, $username) {
    return runQuery($conn, 'SELECT * FROM users WHERE username = ?', [$username])
        ->get_result()->fetch_assoc();
}

function findUserByToken($conn, $token) {
    return runQuery($conn, 'SELECT * FROM users WHERE remember_token = ?', [hash('sha256', $token)])
        ->get_result()->fetch_assoc();
}

function createUser($conn, $fullName, $username, $password, $role) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    runQuery($conn, 'INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)',
        [$fullName, $username, $hash, $role]);
}

// Only the hash of the token is saved. NULL removes it.
function saveToken($conn, $userId, $token) {
    $hash = $token === null ? null : hash('sha256', $token);
    runQuery($conn, 'UPDATE users SET remember_token = ? WHERE id = ?', [$hash, $userId]);
}
