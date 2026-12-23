<?php
include "../../Controller/StudentChangePasswordController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../design/Student.css">
    <title>Change Password - PabeKothay</title>
</head>
<body>
    <header class="header">
        <div class="header-left">
            <img src="../image/pabekothay logo 1.jpeg" alt="PabeKothay Logo" id="logo">
            <h1>PabeKothay</h1>
        </div>
    </header>

    <main class="register-container">
        <div class="page-header">
            <h1>Change Password</h1>
            <p>Enter your current password, then choose a new one.</p>
        </div>

        <div class="form-card">
            <h2>Change Password</h2>

            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <td>
                            <label for="old_password">Current Password</label>
                            <input type="password" id="old_password" name="old_password" value="">
                            <span class="error"><?php echo $oldPasswordError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" value="">
                            <span class="error"><?php echo $newPasswordError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" value="">
                            <span class="error"><?php echo $confirmError; ?></span>
                        </td>
                    </tr>
                </table>

                <p><?php echo $Message; ?></p>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Password</button>
                    <span class="action-links">
                        <a href="StudentDetails.php">Back to My Profile</a>
                    </span>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
    </footer>
</body>
</html>