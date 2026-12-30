<?php
require 'views/header.php';

// Start with an empty form
$id = 0;
$code = "";
$name = "";
$category = "";
$price = "";

// Editing: fill the form with the old values
if ($edit) {
    $id = $edit["id"];
    $code = $edit["code"];
    $name = $edit["name"];
    $category = $edit["category"];
    $price = $edit["price"];
}

// Sticky form: after an error, keep what was typed
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = input("code");
    $name = input("name");
    $category = input("category");
    $price = input("price");
}
?>

        <div class="box">
            <h2><?= $edit ? 'Edit Item' : 'Add New Item' ?></h2>
            <form method="POST" action="index.php?action=save_item">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <table class="form-table">
                    <tr>
                        <td>Item ID:</td>
                        <td><input type="text" name="code" maxlength="20" placeholder="F-203" value="<?= htmlspecialchars($code) ?>"></td>
                    </tr>
                    <tr>
                        <td>Item Name:</td>
                        <td><input type="text" name="name" maxlength="100" value="<?= htmlspecialchars($name) ?>"></td>
                    </tr>
                    <tr>
                        <td>Category:</td>
                        <td><input type="text" name="category" maxlength="50" placeholder="Snacks" value="<?= htmlspecialchars($category) ?>"></td>
                    </tr>
                    <tr>
                        <td>Price (BDT):</td>
                        <td><input type="number" name="price" min="1" max="100000" value="<?= htmlspecialchars($price) ?>"></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" class="btn" value="<?= $edit ? 'Update Item' : 'Add Item' ?>">
                            <a href="index.php?action=items">Cancel</a>
                        </td>
                    </tr>
                </table>
                <?php if ($error != ""): ?>
                    <p style="color:red; font-weight:bold;"><?= htmlspecialchars($error) ?></p>
                <?php elseif ($message != ""): ?>
                    <p style="color:green; font-weight:bold;"><?= htmlspecialchars($message) ?></p>
                <?php endif; ?>
            </form>
        </div>

        <div class="box">
            <h2>All Items</h2>
            <table border="1" class="data-table">
                <tr>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Price (BDT)</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['code']) ?></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= htmlspecialchars($item['price']) ?></td>
                    <td><a href="index.php?action=items&edit=<?= htmlspecialchars($item['id']) ?>">Edit</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

<?php require 'views/footer.php'; ?>
