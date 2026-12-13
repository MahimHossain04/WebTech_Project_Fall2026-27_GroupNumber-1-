<?php 
include "../../Controller/StudentLoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../design/Student.css">
    <title>Student Login - PabeKothay</title>
</head>
<body>
    <header class="header">
        <img src="../image/pabekothay logo 1.jpeg" alt="PabeKothay Logo" id="logo">
        <h1>PabeKothay</h1>
    </header>
    <main class="login-container">
        <div class="page-header">
            <h1>Student Login</h1>
            <p>Sign in to the Student portal to access marketplace and selling tools.</p>
        </div>
    <form method ="post" action=""">
        <table>
            <tr>
                <td><label for="username">Username:</label></td>
                <td><input type="text" id="username" name="username" value="<?php echo $username ?>">
                <p class="error"><?php echo $usernameerror ?></p></td>
            </tr>
            <tr>
                <td><label for="password">Password:</label></td>
                <td><input type="password" id="password" name="password" value="<?php echo $password ?>">
                <p class="error"><?php echo $passworderror ?></p></td>
            </tr>
            <tr>
                <td><input type="checkbox" name ="remember" id="remember" <?php if($Remember) echo "Checked"?>> Remember Me</td>
            </tr>
        </table>
        <p> <?php echo $Message ?> </p>
        <br>
        <div class="form-actions">
                    <button type="submit" class="btn-primary">Log In</button>
                    <span class="action-links">
                        <a href="#">Forgot password?</a> 
                        <a href="../page/StudentRegister.php">Create account</a>
                    </span>
        </div>
    </form>
    </main>
    <footer>
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
    </footer>
    <script src="../js/CheckUser.js"> </script>
</body>
</html>