<?php
require 'views/header.php';

// Collect each date once for the dropdown
$dates = [];
foreach ($history as $order) {
    $day = substr($order['created_at'], 0, 10);
    $dates[$day] = date('n/j/Y', strtotime($day));
}
$isAdmin = $user['role'] === 'Admin';
$isError = str_starts_with($historyMsg, 'Error') || str_starts_with($historyMsg, 'Access');
?>
        <div class="box">
            <h2>Saved Order History (By Date &amp; Time)</h2>
            <form method="POST">
                <?= csrf_field() ?>
                <p>
                    Total Saved Orders: <strong><?= count($history) ?></strong>

                    <?php if ($isAdmin): ?>
                        | Select Date:
                        <select name="date">
                            <option value="">-- Choose Date --</option>
                            <?php foreach ($dates as $value => $label): ?>
                                <option value="<?= e($value) ?>"><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn" formaction="index.php?action=delete_day">Delete Selected Day's Orders</button>
                        <button type="submit" class="btn" formaction="index.php?action=clear_all">Clear All</button>
                    <?php endif; ?>
                </p>
            </form>

            <?php if ($historyMsg): ?>
                <p style="color:<?= $isError ? 'red' : 'green' ?>; font-weight:bold;"><?= e($historyMsg) ?></p>
            <?php elseif (!$isAdmin): ?>
                <p style="color:#555555;">Note: Only Admin can delete order history.</p>
            <?php endif; ?>

            <table border="1" class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date &amp; Time</th>
                        <th>Customer Name</th>
                        <th>Table No</th>
                        <th>Ordered Items &amp; Qty</th>
                        <th>Total (BDT)</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($history as $order): ?>
                    <tr>
                        <td>#<?= e($order['id']) ?></td>
                        <td><?= date('n/j/Y (g:i:s A)', strtotime($order['created_at'])) ?></td>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= e($order['table_no']) ?></td>
                        <td><?= e($order['items']) ?></td>
                        <td><?= e($order['total']) ?> BDT</td>
                        <td><?= e($order['order_type']) ?></td>
                        <td style="color:<?= $order['status'] === 'Served' ? 'green' : 'black' ?>; font-weight:bold;"><?= e($order['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

<?php require 'views/footer.php'; ?>
