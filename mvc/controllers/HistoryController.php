<?php
function showQueue($conn) {
    $queue = getQueue($conn);
    require 'views/order_queue.php';
}

function showHistory($conn) {
    $user = $_SESSION['user'];
    $history = getHistory($conn);

    // Message from the delete buttons (shown only once)
    $historyMsg = $_SESSION['historyMsg'] ?? '';
    unset($_SESSION['historyMsg']);

    require 'views/order_history.php';
}

function serve($conn) {
    markServed($conn, (int) input('id'));
    redirect('index.php?action=queue');
}

function remove($conn) {
    removeFromQueue($conn, (int) input('id'));
    redirect('index.php?action=queue');
}

// Stop anyone who is not Admin
function adminOnly() {
    if ($_SESSION['user']['role'] !== 'Admin') {
        $_SESSION['historyMsg'] = 'Access Denied: Only Admin can delete order history!';
        redirect('index.php?action=history');
    }
}

function deleteDay($conn) {
    adminOnly();
    $date = input('date');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $_SESSION['historyMsg'] = 'Error: Please choose a date first to delete!';
    } else {
        deleteOrdersByDate($conn, $date);
        $_SESSION['historyMsg'] = 'Deleted all orders from ' . date('n/j/Y', strtotime($date)) . '.';
    }
    redirect('index.php?action=history');
}

function clearAll($conn) {
    adminOnly();
    deleteAllOrders($conn);
    $_SESSION['historyMsg'] = 'All order history cleared by Admin.';
    redirect('index.php?action=history');
}
