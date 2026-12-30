<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Staff Registration - Campus Cafe</title>
    <link rel="icon" type="image/png" href="assets/coffee.png">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div id="header">
        <img src="assets/coffee.png" alt="Cafe Logo" width="40" height="40">
        <h1 class="inline-title">Campus Cafe - Staff Portal</h1>
        <div class="nav-links">
            <a href="index.php?action=login">Login</a>
            <a href="index.php?action=register">Register</a>
            <a href="index.php">Cafe Dashboard</a>
        </div>
    </div>

    <div class="container">

        <!-- Staff Registration Form -->
        <div class="box">
            <h2>New Staff Registration</h2>
            <form method="POST" action="index.php?action=register">
                <?= csrf_field() ?>
                <table class="form-table">
                    <tr>
                        <td>Full Name:</td>
                        <td><input type="text" id="regName" name="regName" maxlength="100" value="<?= e(input('regName')) ?>" placeholder="Enter full name"></td>
                    </tr>
                    <tr>
                        <td>Staff Username:</td>
                        <td><input type="text" id="regUser" name="regUser" maxlength="50" value="<?= e(input('regUser')) ?>" placeholder="Choose username"></td>
                    </tr>
                    <tr>
                        <td>Password:</td>
                        <td><input type="password" id="regPass" name="regPass" placeholder="Create password"></td>
                    </tr>
                    <tr>
                        <td>Role:</td>
                        <td>
                            <select id="regRole" name="regRole">
                                <option value="">-- Select Role --</option>
                                <option value="Cashier" <?= input('regRole') === 'Cashier' ? 'selected' : '' ?>>Cashier</option>
                                <option value="Barista" <?= input('regRole') === 'Barista' ? 'selected' : '' ?>>Barista</option>
                                <option value="Manager" <?= input('regRole') === 'Manager' ? 'selected' : '' ?>>Manager</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" class="btn" value="Register Staff">
                            <input type="reset" value="Clear">
                        </td>
                    </tr>
                </table>
                <p id="regMsg" style="color:<?= e($regColor) ?>; font-weight:bold;"><?= e($regMsg) ?></p>
            </form>
            <p>Already registered? <a href="index.php?action=login">Login here</a></p>
        </div>

    </div>

    <div id="footer">
        <span>Campus Cafe Project - Web Technologies |</span>
        <a href="index.php">Go to Dashboard</a>
    </div>

    
</body>
</html>