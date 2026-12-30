<?php
// MODEL: all database work for the items table

// Get all items
function getItems($conn) {
    $result = $conn->query("SELECT * FROM items ORDER BY id");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get one item by its id
function findItem($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get one item by its code (like C-101)
function findItemByCode($conn, $code) {
    $stmt = $conn->prepare("SELECT * FROM items WHERE code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Insert a new item
function addItem($conn, $code, $name, $category, $price) {
    $stmt = $conn->prepare("INSERT INTO items (code, name, category, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $code, $name, $category, $price);
    $stmt->execute();
}

// Update an old item
function updateItem($conn, $id, $code, $name, $category, $price) {
    $stmt = $conn->prepare("UPDATE items SET code = ?, name = ?, category = ?, price = ? WHERE id = ?");
    $stmt->bind_param("sssii", $code, $name, $category, $price, $id);
    $stmt->execute();
}
