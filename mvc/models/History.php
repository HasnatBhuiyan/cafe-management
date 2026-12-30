<?php
function getQueue($conn) {
    return runQuery($conn, 'SELECT * FROM orders WHERE in_queue = 1 ORDER BY id')
        ->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getHistory($conn) {
    return runQuery($conn, 'SELECT * FROM orders ORDER BY id')
        ->get_result()->fetch_all(MYSQLI_ASSOC);
}

function markServed($conn, $id) {
    runQuery($conn, "UPDATE orders SET status = 'Served' WHERE id = ?", [$id]);
}

// Hide from the queue, but keep it in history
function removeFromQueue($conn, $id) {
    runQuery($conn, 'UPDATE orders SET in_queue = 0 WHERE id = ?', [$id]);
}

function deleteOrdersByDate($conn, $date) {
    runQuery($conn, 'DELETE FROM orders WHERE DATE(created_at) = ?', [$date]);
}

function deleteAllOrders($conn) {
    runQuery($conn, 'DELETE FROM orders');
}
