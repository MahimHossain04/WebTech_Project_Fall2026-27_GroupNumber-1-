<?php include "../../Controller/RegistrationStaff_Controller.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Support Officer Registration | PabeKothay</title>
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
            <h1>Customer Support Officer Registration</h1>
            <p>Create your support staff account.</p>
        </div>

        <div class="registerBox">
            <h2>Support Staff Access Request</h2>

            <form class="registerForm" id="staffRegisterForm" method="post" action="">
                <fieldset class="registerSection">
                    <legend>Personal Information</legend>
                <div class="formField">
                    <label for="firstName">First name</label>
                    <input type="text" id="firstName" name="first_name" value="<?php echo htmlspecialchars($FirstName); ?>">
                    <span class="fieldError"><?php echo htmlspecialchars($FirstNameError); ?></span>
                </div>

                <div class="formField">
                    <label for="lastName">Last name</label>
                    <input type="text" id="lastName" name="last_name" value="<?php echo htmlspecialchars($LastName); ?>">
                    <span class="fieldError"><?php echo htmlspecialchars($LastNameError); ?></span>
                </div>

                <div class="formField">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($Username); ?>">
                    <span id="userresponse" class="fieldError" aria-live="polite"><?php echo htmlspecialchars($UsernameError); ?></span>
                </div>

                <div class="formField">
                    <label for="workEmail">Official work email</label>
                    <input type="email" id="workEmail" name="work_email" value="<?php echo htmlspecialchars($WorkEmail); ?>">
                    <span class="fieldError"><?php echo htmlspecialchars($WorkEmailError); ?></span>
                </div>

                <div class="formField">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($Phone); ?>">
                    <span class="fieldError"><?php echo htmlspecialchars($PhoneError); ?></span>
                </div>

                <div class="formField choiceField">
                    <label>Gender</label>
                    <div class="choiceOptions">
                        <label><input type="radio" name="gender" value="female" <?php echo $Gender === "female" ? "checked" : ""; ?>> Female</label>
                        <label><input type="radio" name="gender" value="male" <?php echo $Gender === "male" ? "checked" : ""; ?>> Male</label>
                        <label><input type="radio" name="gender" value="other" <?php echo $Gender === "other" ? "checked" : ""; ?>> Other</label>
                        <label><input type="radio" name="gender" value="prefer-not-to-say" <?php echo $Gender === "prefer-not-to-say" ? "checked" : ""; ?>> Prefer not to say</label>
                    </div>
                    <span class="fieldError"><?php echo htmlspecialchars($GenderError); ?></span>
                </div>
                </fieldset>

                <fieldset class="registerSection">
                    <legend>Support Preferences</legend>
                <div class="formField choiceField">
                    <label>Preferred support area</label>
                    <div class="choiceOptions">
                        <label><input type="checkbox" name="support_areas[]" value="customer-complaints" <?php echo in_array("customer-complaints", $SupportAreas, true) ? "checked" : ""; ?>> Customer complaints</label>
                        <label><input type="checkbox" name="support_areas[]" value="listing-review" <?php echo in_array("listing-review", $SupportAreas, true) ? "checked" : ""; ?>> Marketplace listing review</label>
                        <label><input type="checkbox" name="support_areas[]" value="delivery-support" <?php echo in_array("delivery-support", $SupportAreas, true) ? "checked" : ""; ?>> Delivery support</label>
                        <label><input type="checkbox" name="support_areas[]" value="general-support" <?php echo in_array("general-support", $SupportAreas, true) ? "checked" : ""; ?>> General support</label>
                    </div>
                    <span class="fieldError"><?php echo htmlspecialchars($SupportAreasError); ?></span>
                </div>
                </fieldset>

                <fieldset class="registerSection">
                    <legend>Account Security</legend>

                <div class="formField">
                    <label for="password">Create password</label>
                    <input type="password" id="password" name="password">
                    <span class="fieldError"><?php echo htmlspecialchars($PasswordError); ?></span>
                </div>

                <div class="formField">
                    <label for="confirmPassword">Confirm password</label>
                    <input type="password" id="confirmPassword" name="confirm_password">
                    <span class="fieldError"><?php echo htmlspecialchars($ConfirmPasswordError); ?></span>
                </div>

                </fieldset>

                <div class="formActions">
                    <button class="button filledButton" type="submit">
                        Create Account
                    </button>
                    <a class="loginLink" href="Login_Staff.php">Already have an account? Log in</a>
                </div>
                <span class="fieldError"><?php echo htmlspecialchars($RegistrationError); ?></span>
            </form>
        </div>

        <footer class="pageFooter">
            <p>© 2026 PabeKothay. All rights reserved.</p>
            <p>Find what you need, share what you have.</p>
        </footer>
    </div>
    <script src="../JS/CheckUser.js"></script>
</body>
</html>

