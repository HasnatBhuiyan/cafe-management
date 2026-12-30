<?php
const THIRTY_DAYS = 60 * 60 * 24 * 30;

// Create a cookie. A negative time deletes it.
function makeCookie($name, $value, $seconds = THIRTY_DAYS) {
    setcookie($name, $value, [
        'expires'  => time() + $seconds,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Save the logged in user in the session
function startLogin($user) {
    session_regenerate_id(true);
    $name = $user['full_name'];
    if ($user['role'] !== 'Admin') {
        $name .= ' (' . $user['role'] . ')';
    }
    $_SESSION['user'] = ['id' => $user['id'], 'name' => $name, 'role' => $user['role']];
}

// Log in again using the "remember me" cookie
function autoLogin($conn) {
    $token = $_COOKIE['remember_token'] ?? '';
    if (!isset($_SESSION['user']) && is_string($token) && $token !== '') {
        $user = findUserByToken($conn, $token);
        if ($user) {
            startLogin($user);
        }
    }
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        redirect('index.php?action=login');
    }
}

// Only Admin may open the item pages
function requireAdmin() {
    if ($_SESSION['user']['role'] !== 'Admin') {
        redirect('index.php');
    }
}

function showLogin($loginMsg = '', $loginColor = 'red') {
    require 'views/login.php';
}

function showRegister($regMsg = '', $regColor = 'red') {
    require 'views/register.php';
}

function register($conn) {
    $fullName = input('regName');
    $username = input('regUser');
    $password = input('regPass');
    $role     = input('regRole');

    if ($fullName === '' || $username === '' || $password === '' || !in_array($role, ['Cashier', 'Barista', 'Manager'])) {
        showRegister('Error: Please fill in all registration fields!');
    } elseif (mb_strlen($fullName) > 100 || mb_strlen($username) > 50) {
        showRegister('Error: Name or username is too long.');
    } elseif (findUser($conn, $username)) {
        showRegister('Error: This username is already taken.');
    } else {
        createUser($conn, $fullName, $username, $password, $role);
        $_POST = []; // clear the form
        showLogin("Registration Successful for $fullName ($role)! You can now log in.", 'green');
    }
}

function login($conn) {
    $username = input('loginUser');
    $password = input('loginPass');

    if ($username === '' || $password === '') {
        showLogin('Error: Enter both username and password!');
        return;
    }

    $user = findUser($conn, $username);
    if (!$user || !password_verify($password, $user['password'])) {
        showLogin('Invalid username or password!');
        return;
    }

    startLogin($user);

    if (isset($_POST['remember'])) {
        $token = bin2hex(random_bytes(32));
        saveToken($conn, $user['id'], $token);
        makeCookie('remember_token', $token);
        makeCookie('remembered_user', $user['username']);
    } else {
        saveToken($conn, $user['id'], null);
        makeCookie('remember_token', '', -3600);
        makeCookie('remembered_user', '', -3600);
    }
    redirect('index.php');
}

function logout($conn) {
    if (isset($_SESSION['user'])) {
        saveToken($conn, $_SESSION['user']['id'], null);
    }
    makeCookie('remember_token', '', -3600);
    $_SESSION = [];
    session_destroy();
    redirect('index.php?action=login');
}
