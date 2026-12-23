<?php
include "../../Controller/StudentDetailsController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../design/Student.css">
    <title>My Profile - PabeKothay</title>
    <style>
        .form-actions1 {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
            width: 100%;
        }

        .btn-primary1, 
        .btn-chng1, 
        .btn-out1 {
            width: 250px;
            padding: 12px 30px;
            font-size: 16px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            display: inline-block;
            text-decoration: none;
        }

        .btn-primary1 {
            background-color: #157a5c;
            color: white;
            border: none;
        }
        .btn-primary1:hover {
            background-color: #116348;
        }

        .btn-chng1, 
        .btn-out1 {
            background-color: red;
            color: black;
            border: 1px solid red;
        }
        .btn-chng1:hover, 
        .btn-out1:hover {
            background-color: #cc0000;
            color: white;
        }
    </style>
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
            <h1>My Profile</h1>
        </div>

        <div class="form-card">
            <h2>Student Details</h2>
            <table class="form-table">
                <tr>
                    <td><label for="fullname">Name</label></td>
                    <td><?php echo $fullname; ?></td>
                </tr>
                <tr>
                    <td><label for="email">University Email</label></td>
                    <td><?php echo $email; ?></td>
                </tr>
                <tr>
                    <td><label for="studentid">Student ID</label></td>
                    <td><?php echo $studentid; ?></td>
                </tr>
                <tr>
                    <td><label for="department">Department</label></td>
                    <td><?php echo $department; ?></td>
                </tr>
                <tr>
                    <td><label for="phone">Phone Number</label></td>
                    <td><?php echo $phone; ?></td>
                </tr>
                <tr>
                    <td><label for="location">Location</label></td>
                    <td><?php echo $location; ?></td>
                </tr>
                <tr>
                    <td><label for="username">Username</label></td>
                    <td><?php echo $username; ?></td>
                </tr>
                <tr>
                    <td><label for="gender">Gender</label></td>
                    <td><?php echo $Gender; ?></td>
                </tr>
            </table>

            <div class="form-actions1">
                <a href="StudentChangePassword.php" class="btn-chng1">Change Password</a>

            <form method="post" action="StudentDetails.php" style="margin:0;">
                <button type="submit" name="logout" class="btn-out1">Log out</button>
            </form>
        </div>

    </main>

    <footer>
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
    </footer>
</body>
</html>