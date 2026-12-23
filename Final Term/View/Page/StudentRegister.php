<?php
include "../../Controller/StudentRegisterController.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../design/Student.css">
    <title>Student Registration - PabeKothay</title>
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
            <h1>Student Registration</h1>
            <p>Register once with university details. The same account is used for both buying and selling.</p>
        </div>

        <div class="form-card">
            <h2>Student Registration</h2>
            <form method ="post" action="">
                <table class="form-table">
                    <tr>
                        <td>
                            <label for="fullname">Name</label>
                            <input type="text" id="fullname" name="fullname" value="<?php echo $fullname ?>">
                            <span class="error"> <?php echo $fullnameerror ?> </span>
                        </td>
                        <td>
                            <label for="email">University Email</label>
                            <input type="email" id="email" name="email" value="<?php echo $email ?>">
                            <span class="error"> <?php echo $emailerror ?> </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="studentid">Student ID</label>
                            <input type="text" id="studentid" name="studentid" value="<?php echo $studentid ?>">
                            <span class="error"> <?php echo $studentiderror ?> </span>
                        </td>
                        <td>
                            <label for="department">Department</label>
                            <input type="text" id="department" name="department" value="<?php echo $department ?>">
                            <span class="error"> <?php echo $departmenterror ?> </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo $phone ?>">
                            <span class="error"> <?php echo $phoneerror ?> </span>
                        </td>
                        <td>
                            <label for="location">Location</label>
                            <input type="text" id="location" name="location" value="<?php echo $location ?>">
                            <span class="error"> <?php echo $locationerror ?> </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" value="<?php echo $username ?>" oninput="CheckUser()">
                            <span id="userresponse" class="error"> <?php echo $usernameerror ?> </span>
                        </td>
                        <td>
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" value="<?php echo $password ?>">
                            <span class="error"> <?php echo $passworderror ?> </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" value="<?php echo $confirm_password ?>">
                            <span class="error"> <?php echo $confirm_passworderror ?> </span>
                        </td>
                        <td>
                            <label for="Gender">Gender</label>
                        <input type="radio" id="genderFemale" name="Gender" value="Female" <?php echo $GenderFemaleChecked; ?>> Female
                        <input type="radio" id="genderMale" name="Gender" value="Male"<?php echo $GenderMaleChecked; ?>> Male
                        <input type="radio" id="genderOther" name="Gender" value="Other"<?php echo $GenderOtherChecked; ?>> Other
                        <span class="error"><?php echo $GenderError; ?></span>
                        </td>
                    </tr>
                </table>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Create Account</button>
                    <span class="action-links">
                        <a href="StudentLogin.php">Already registered? Log in</a> 
                    </span>
                </div>
            </form>
            <script src="../js/CheckUser.js"> </script>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
    </footer>
</body>
</html>