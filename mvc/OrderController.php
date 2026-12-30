<?php
function showOrderForm($conn, $errorMsg = '') {
    $items = getItems($conn);
    require 'views/order_form.php';
}

function placeOrder($conn) {
    $name  = input('custName');
    $table = input('tableNo');
    $type  = input('orderType') === 'Takeaway' ? 'Takeaway' : 'Dine-In';

    if ($name === '' || $table === '') {
        showOrderForm($conn, 'Error: Please enter Customer Name and Table Number!');
        return;
    }
    if (mb_strlen($name) > 100) {
        showOrderForm($conn, 'Error: Customer Name is too long.');
        return;
    }
    if (!ctype_digit($table) || $table < 1 || $table > 10) {
        showOrderForm($conn, 'Error: Table number must be between 1 and 10.');
        return;
    }

    $lines = [];
    $total = 0;
    // Prices come from the database, never from the form
    foreach (getItems($conn) as $item) {
        $qty = (int) ($_POST['qty'][$item['id']] ?? 0);
        if ($qty > 20) {
            showOrderForm($conn, 'Error: Maximum quantity is 20 for each item.');
            return;
        }
        if ($qty > 0) {
            $lines[] = $item['name'] . ' x' . $qty;
            $total += $qty * $item['price'];
        }
    }

    if (!$lines) {
        showOrderForm($conn, 'Error: Please select a quantity of at least 1 for any item!');
        return;
    }

    addOrder($conn, $name, (int) $table, implode(', ', $lines), $total, $type);
    makeCookie('last_order_type', $type); // cookie: remember the order type
    redirect('index.php?action=queue');
}
