<?php
// API: the active order queue as JSON
function apiOrders($conn) {
    header('Content-Type: application/json');
    echo json_encode(getQueue($conn));
}
