<?php
// CONTROLLER: checks input, calls the model, shows the view

function showMenu($conn) {
    $items = getItems($conn);
    require 'views/menu.php';
}

// Admin only: add / edit page
function showItems($conn, $error = "") {
    requireAdmin();
    $items = getItems($conn);

    // Find which item is being edited (0 means none)
    $editId = 0;
    if (isset($_POST["id"])) {
        $editId = (int) $_POST["id"];
    } elseif (isset($_GET["edit"])) {
        $editId = (int) $_GET["edit"];
    }

    $edit = null;
    if ($editId > 0) {
        $edit = findItem($conn, $editId);
    }

    // Success message: show it one time, then remove it
    $message = "";
    if (isset($_SESSION["itemMsg"])) {
        $message = $_SESSION["itemMsg"];
        unset($_SESSION["itemMsg"]);
    }

    require 'views/items.php';
}

function saveItem($conn) {
    requireAdmin();

    $id       = (int) input("id"); // 0 means a new item
    $code     = trim(input("code"));
    $name     = trim(input("name"));
    $category = trim(input("category"));
    $price    = input("price");

    // Validation
    $error = "";
    if ($code === "" || $name === "" || $category === "" || $price === "") {
        $error = "Error: Please fill in all fields!";
    } elseif (strlen($code) > 20 || strlen($name) > 100 || strlen($category) > 50) {
        $error = "Error: Some text is too long.";
    } elseif (!preg_match("/^[0-9]+$/", $price) || $price < 1 || $price > 100000) {
        $error = "Error: Price must be a whole number from 1 to 100000.";
    } else {
        // The same code cannot belong to two items
        $same = findItemByCode($conn, $code);
        if ($same && $same["id"] != $id) {
            $error = "Error: This Item ID is already used.";
        }
    }

    if ($error != "") {
        showItems($conn, $error);
        return;
    }

    if ($id > 0) {
        updateItem($conn, $id, $code, $name, $category, (int) $price);
        $_SESSION["itemMsg"] = "Item updated.";
    } else {
        addItem($conn, $code, $name, $category, (int) $price);
        $_SESSION["itemMsg"] = "New item added.";
    }
    redirect("index.php?action=items");
}
