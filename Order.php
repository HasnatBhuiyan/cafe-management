<?php
function addOrder($conn, $name, $table, $items, $total, $type) {
    runQuery($conn,
        'INSERT INTO orders (customer_name, table_no, items, total, order_type, created_at) VALUES (?, ?, ?, ?, ?, ?)',
        [$name, $table, $items, $total, $type, date('Y-m-d H:i:s')]);
}
