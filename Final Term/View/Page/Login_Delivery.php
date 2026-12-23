<?php require_once __DIR__ . "/../../Controller/LoginDeliveryController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Man Login | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style_rikti.css">
</head>
<body class="page">
    <div class="container">
        <header class="header">
            <a class="brand" href="Login_Delivery.php">
                <img class="logo" src="../icons/pabekothay_icon_only.svg" alt="">
                <p class="name">PabeKothay</p>
            </a>
            <p class="portal">Delivery Man Portal</p>

        </header>

        <div class="intro">
            <h1>Delivery Man Login</h1>
            <p>Log in to view and manage your delivery assignments.</p>
        </div>

        <div class="form-box">
            <h2>Login to your account</h2>

            <form class="form one-col" action="Login_Delivery.php" method="post">
                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($Email, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>

                <label for="show-password">
                    <input type="checkbox" id="show-password" onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
                    Show password
                </label>

                <label for="remember">
                    <input type="checkbox" id="remember" name="remember" <?= $Remember ? "checked" : "" ?>> Remember Me
                </label>
                <p class="error" id="login-error" role="status" style="<?= $LoginSuccess ? 'color: #08775e;' : '' ?>"><?= htmlspecialchars($LoginMessage, ENT_QUOTES, 'UTF-8') ?></p>

                <div class="actions">
                    <button class="btn green-btn" type="submit">Login</button>
                    <?php if ($LoginSuccess): ?>
                        <a class="link" href="Dashboard_Delivery.php">Continue to Dashboard</a>
                    <?php else: ?>
                        <a class="link" href="Registration_Delivery.php">Don't have an account? Register here</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <footer class="footer">
            <p>&copy; 2026 PabeKothay. All rights reserved.</p>
            <p>Find what you need, share what you have.</p>
        </footer>
    </div>

</body>
</html>
