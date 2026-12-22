<?php include "../../Controller/LoginStaff_Controller.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Support Officer Login | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body class="page">
    <div class="pageContainer">
        <header class="topBar">
            <a class="brand" href="../../index.html">
                <img class="brandLogo" src="../icons/pabekothay_icon_only.svg" alt="">
                <p class="brandName">PabeKothay</p>
            </a>
            <p class="portalName">Customer Support Officer Portal</p>
        </header>

        <div class="registerIntro">
            <h1>Customer Support Officer Login</h1>
            <p>Sign in with your username to access your support account.</p>
        </div>

        <div class="registerBox loginBox">
            <h2>Log in to your account</h2>

            <form class="registerForm loginForm" method="post" action="">
                <fieldset class="registerSection">
                    <legend>Account Login</legend>
                <div class="formField">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           value="<?php echo htmlspecialchars($Username); ?>">
                    <p class="fieldError"><?php echo htmlspecialchars($UsernameError); ?></p>
                </div>

                <div class="formField">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <p class="fieldError"><?php echo htmlspecialchars($PasswordError); ?></p>
                </div>
                <div class="formField">
                    <label><input type="checkbox" name="remember" <?php echo $Remember ? "checked" : ""; ?>> Remember Me</label>
                </div>
                </fieldset>

                <div class="formActions">
                    <button class="button filledButton" type="submit">Log in</button>
                    <a class="loginLink" href="Registration_Staff.php">Need an account? Register</a>
                </div>
                <p class="fieldError"><?php echo htmlspecialchars($LoginError); ?></p>
            </form>
        </div>

        <footer class="pageFooter">
            <p>© 2026 PabeKothay. All rights reserved.</p>
            <p>Find what you need, share what you have.</p>
        </footer>
    </div>
</body>
</html>

