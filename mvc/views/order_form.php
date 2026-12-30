<?php
require 'views/header.php';

// Pre-select the order type from the form or from a cookie
$orderType = input('orderType') ?: ($_COOKIE['last_order_type'] ?? 'Dine-In');
if ($orderType !== 'Takeaway') $orderType = 'Dine-In';
?>

        <div class="box">
            <h2>Customer Order Form (Select Multiple Items)</h2>
            <form method="POST" action="index.php?action=place_order">
                <?= csrf_field() ?>
                <table class="form-table">
                    <tr>
                        <td>Customer Name:</td>
                        <td><input type="text" name="custName" maxlength="100" value="<?= e(input('custName')) ?>" placeholder="Enter name"></td>
                    </tr>
                    <tr>
                        <td>Table Number:</td>
                        <td><input type="number" name="tableNo" value="<?= e(input('tableNo')) ?>" placeholder="1 to 10"></td>
                    </tr>
                    <tr>
                        <td>Select Items &amp; Qty:</td>
                        <td>
                            <table border="1" class="data-table">
                                <tr>
                                    <th>Item Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                </tr>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= e($item['name']) ?></td>
                                    <td><?= e($item['price']) ?> BDT</td>
                                    <td><input type="number" name="qty[<?= e($item['id']) ?>]" value="<?= (int) ($_POST['qty'][$item['id']] ?? 0) ?>" min="0" max="20"></td>
                                </tr>
                                <?php endforeach; ?>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>Order Type:</td>
                        <td>
                            <input type="radio" name="orderType" value="Dine-In" <?= $orderType === 'Dine-In' ? 'checked' : '' ?>> Dine-In
                            <input type="radio" name="orderType" value="Takeaway" <?= $orderType === 'Takeaway' ? 'checked' : '' ?>> Takeaway
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" class="btn" value="Place Order">
                            <input type="reset" value="Clear">
                        </td>
                    </tr>
                </table>
                <p style="color:red; font-weight:bold;"><?= e($errorMsg) ?></p>
            </form>
        </div>

<?php require 'views/footer.php'; ?>
