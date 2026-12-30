<?php require 'views/header.php'; ?>

        <div class="box">
            <h2>Cafe Menu</h2>
            <table border="1" class="data-table">
                <tr>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Price (BDT)</th>
                </tr>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['code']) ?></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= htmlspecialchars($item['price']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

<?php require 'views/footer.php'; ?>
