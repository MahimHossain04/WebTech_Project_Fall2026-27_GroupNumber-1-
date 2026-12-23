<?php require_once __DIR__ . "/../../Controller/RegistrationDeliveryController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Man Registration | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style.css">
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
            <h1>Delivery Man Registration</h1>
            <p>Create your delivery account. Admin approval is required before you can sign in.</p>
        </div>

        <div class="form-box">
            <h2>Delivery Staff Access Request</h2>

            <?php if ($RegistrationMessage != ""): ?>
                <p class="error" role="status" style="flex: 1 1 100%; color: <?= $RegistrationSuccess ? '#08775e' : '#b42318' ?>;">
                    <?= htmlspecialchars($RegistrationMessage, ENT_QUOTES, "UTF-8") ?>
                </p>
            <?php endif; ?>
            <form class="form" id="delivery-register-form" action="Registration_Delivery.php" method="post">
                <div class="field">
                    <label for="full-name">Full name</label>
                    <input type="text" id="full-name" name="full_name" value="<?= htmlspecialchars($FormData['full_name'], ENT_QUOTES, 'UTF-8') ?>">
                    <p class="error" id="full-name-error"><?= htmlspecialchars($Errors['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="date-of-birth">Date of birth</label>
                    <input type="date" id="date-of-birth" name="date_of_birth" value="<?= htmlspecialchars($FormData['date_of_birth'], ENT_QUOTES, 'UTF-8') ?>">
                    <p class="error" id="date-of-birth-error"><?= htmlspecialchars($Errors['date_of_birth'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="" selected disabled>Select gender</option>
                        <option value="female" <?= $FormData['gender'] == 'female' ? 'selected' : '' ?>>Female</option>
                        <option value="male" <?= $FormData['gender'] == 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="other" <?= $FormData['gender'] == 'other' ? 'selected' : '' ?>>Other</option>
                        <option value="prefer-not-to-say" <?= $FormData['gender'] == 'prefer-not-to-say' ? 'selected' : '' ?>>Prefer not to say</option>
                    </select>
                    <p class="error" id="gender-error"><?= htmlspecialchars($Errors['gender'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" maxlength="100" oninput="CheckDeliveryEmail()" value="<?= htmlspecialchars($FormData['email'], ENT_QUOTES, 'UTF-8') ?>">
                    <p class="error" id="email-error"><?= htmlspecialchars($Errors['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($FormData['phone'], ENT_QUOTES, 'UTF-8') ?>">
                    <p class="error" id="phone-error"><?= htmlspecialchars($Errors['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="address">Present address</label>
                    <input type="text" id="address" name="address" value="<?= htmlspecialchars($FormData['address'], ENT_QUOTES, 'UTF-8') ?>">
                    <p class="error" id="address-error"><?= htmlspecialchars($Errors['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <fieldset class="field">
                    <legend>Preferred delivery area</legend>
                    <select id="delivery-area" name="delivery_area">
                        <option value="" selected disabled>Select delivery area</option>
                        <option value="dhaka-south" <?= $FormData['delivery_area'] == 'dhaka-south' ? 'selected' : '' ?>>Dhaka South</option>
                        <option value="dhaka-north" <?= $FormData['delivery_area'] == 'dhaka-north' ? 'selected' : '' ?>>Dhaka North</option>
                    </select>
                    <p class="error" id="delivery-area-error"><?= htmlspecialchars($Errors['delivery_area'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </fieldset>

                <div class="field">
                    <label for="vehicle-type">Vehicle type</label>
                    <select id="vehicle-type" name="vehicle_type">
                        <option value="" selected disabled>Select vehicle type</option>
                        <option value="bicycle" <?= $FormData['vehicle_type'] == 'bicycle' ? 'selected' : '' ?>>Bicycle</option>
                        <option value="motorcycle" <?= $FormData['vehicle_type'] == 'motorcycle' ? 'selected' : '' ?>>Motorcycle</option>
                        <option value="other" <?= $FormData['vehicle_type'] == 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                    <p class="error" id="vehicle-type-error"><?= htmlspecialchars($Errors['vehicle_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="identity-number">National ID / Student ID number</label>
                    <input type="text" id="identity-number" name="identity_number" value="<?= htmlspecialchars($FormData['identity_number'], ENT_QUOTES, 'UTF-8') ?>">
                    <p class="error" id="identity-number-error"><?= htmlspecialchars($Errors['identity_number'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="password">Create password</label>
                    <input type="password" id="password" name="password">
                    <p class="error" id="password-error"><?= htmlspecialchars($Errors['password'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="field">
                    <label for="confirm-password">Confirm password</label>
                    <input type="password" id="confirm-password" name="confirm_password">
                    <p class="error" id="confirm-password-error"><?= htmlspecialchars($Errors['confirm_password'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="actions">
                    <button class="btn green-btn" type="submit">
                        Create Account
                    </button>
                    <a class="link" href="../Page/Login_Delivery.php">Already have an account? Log in</a>
                </div>
            </form>
        </div>

        <footer class="footer">
            <p>&copy; 2026 PabeKothay. All rights reserved.</p>
            <p>Find what you need, share what you have.</p>
        </footer>
    </div>
    <script src="../JS/CheckDeliveryEmail.js"></script>
</body>
</html>
