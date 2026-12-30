<?php
// Front controller (router): every request comes here first
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set("Asia/Dhaka");

require 'config/database.php';
require 'models/User.php';
require 'models/Item.php';
require 'models/Order.php';
require 'models/History.php';
require 'controllers/AuthController.php';
require 'controllers/ItemController.php';
require 'controllers/OrderController.php';
require 'controllers/HistoryController.php';
require 'controllers/ApiController.php';

// Print text safely inside HTML
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Read one form field
function input($key) {
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        return $_POST[$key];
    }
    return "";
}

// Go to another page
function redirect($url) {
    header("Location: " . $url);
    exit;
}

autoLogin($conn); // uses the "remember me" cookie

// Which page is asked for? If none, show the menu
if (isset($_GET["action"])) {
    $action = $_GET["action"];
} else {
    $action = "menu";
}

$isPost = $_SERVER["REQUEST_METHOD"] == "POST";

if ($isPost) {
    verify_csrf(); // every form submission must carry a valid token
}

if ($action === "login") {
    if ($isPost) {
        login($conn);
    } else {
        showLogin();
    }
} elseif ($action === "register") {
    if ($isPost) {
        register($conn);
    } else {
        showRegister();
    }
} elseif ($action === "logout") {
    logout($conn);
} else {
    requireLogin(); // everything below needs a logged in user

    if ($action === "order") {
        showOrderForm($conn);
    } elseif ($action === "place_order" && $isPost) {
        placeOrder($conn);
    } elseif ($action === "queue") {
        showQueue($conn);
    } elseif ($action === "serve" && $isPost) {
        serve($conn);
    } elseif ($action === "remove" && $isPost) {
        remove($conn);
    } elseif ($action === "history") {
        showHistory($conn);
    } elseif ($action === "delete_day" && $isPost) {
        deleteDay($conn);
    } elseif ($action === "clear_all" && $isPost) {
        clearAll($conn);
    } elseif ($action === "items") {
        showItems($conn);
    } elseif ($action === "save_item" && $isPost) {
        saveItem($conn);
    } elseif ($action === "api_orders") {
        apiOrders($conn);
    } else {
        showMenu($conn);
    }
}
