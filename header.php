<?php $user = $_SESSION['user']; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cafe Management</title>
    <link rel="icon" type="image/png" href="assets/coffee.png">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div id="header">
        <img src="assets/coffee.png" alt="Cafe Logo" width="40" height="40">
        <h1 class="inline-title">Cafe Management</h1>
        <div class="nav-links">
            <a href="index.php?action=menu">Menu</a>
            <a href="index.php?action=order">Take Order</a>
            <a href="index.php?action=queue">Order Queue</a>
            <?php if ($user['role'] === 'Admin'): ?>
                <a href="index.php?action=items">Add / Edit Items</a>
            <?php endif; ?>
            <a href="index.php?action=history">History</a>
            <a href="index.php?action=logout">Logout</a>
        </div>

        <span class="staff-badge">Staff: <?= htmlspecialchars($user['name']) ?></span>
    </div>

    <div class="container">
