<?php
// Which username should be shown in the box?
$username = "";
if (isset($_COOKIE["remembered_user"])) {
    $username = $_COOKIE["remembered_user"]; // saved by "Remember me"
}
if (input("loginUser") != "") {
    $username = input("loginUser"); // sticky form: keep what was typed
}

// Tick the checkbox if the username was remembered
$checked = "";
if (isset($_COOKIE["remembered_user"])) {
    $checked = "checked";
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Staff Login - Campus Cafe</title>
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

        <!-- Staff Login Form -->
        <div class="box">
            <h2>Staff Login</h2>
            <form method="POST" action="index.php?action=login">
                <?= csrf_field() ?>
                <table class="form-table">
                    <tr>
                        <td>Username:</td>
                        <td><input type="text" id="loginUser" name="loginUser" value="<?= htmlspecialchars($username) ?>" placeholder="Enter username"></td>
                    </tr>
                    <tr>
                        <td>Password:</td>
                        <td><input type="password" id="loginPass" name="loginPass" placeholder="Enter password"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <label>
                                <input type="checkbox" name="remember" <?= $checked ?>>
                                Remember me for 30 days
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" class="btn" value="Login to Cafe">
                        </td>
                    </tr>
                </table>
                <p id="loginMsg" style="color:<?= htmlspecialchars($loginColor) ?>;"><?= htmlspecialchars($loginMsg) ?></p>
            </form>
            <p>New staff? <a href="index.php?action=register">Register here</a></p>
        </div>

    </div>

    <div id="footer">
        <span>Campus Cafe Project - Web Technologies |</span>
        <a href="index.php">Go to Dashboard</a>
    </div>

    
</body>
</html>