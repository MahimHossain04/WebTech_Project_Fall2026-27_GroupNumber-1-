<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>PabeKothay | Choose your account type</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="PabeKothay - Mahim/Design/style.css">
</head>
<body class="page">
    <div class="pageContainer" id="accountPage">
        <header class="topBar" id="topBar">
            <a class="brand" href="index.php">
                <img class="brandLogo" src="PabeKothay - Mahim/icons/pabekothay_icon_only.svg" alt="PabeKothay icon">
                <p class="brandName">PabeKothay</p>
            </a>
        </header>

        <p class="projectDescription">PabeKothay is a student marketplace where students can buy, sell, and exchange useful items within their community.</p>

        <div class="accountChoices" id="accountChoices">
            <h1 id="pageTitle">Choose your account type</h1>
            <p class="pageNote">Register or log in to continue</p>

                <div class="accountBox">
                    <h2>Admin</h2>
                    <p>Manage marketplace operations.</p>
                    <div class="accountButtons">
                        <a class="button filledButton" href="Pabekothay - Fabliha/Page/AdminReg.html">Register</a>
                        <a class="button emptyButton" href="Pabekothay - Fabliha/Page/AdminLogin.html">Login</a>
                    </div>
                </div>

                <div class="accountBox">
                    <h2>Student</h2>
                    <p>Buy and sell using one account.</p>
                    <div class="accountButtons">
                        <a class="button filledButton" href="PabeKothay - [Mahem]/page/StudentRegister.html">Register</a>
                        <a class="button emptyButton" href="PabeKothay - [Mahem]/page/StudentLogin.html">Login</a>
                    </div>
                </div>

                <div class="accountBox">
                    <h2>Delivery Man</h2>
                    <p>Handle assigned deliveries.</p>
                    <div class="accountButtons">
                        <a class="button filledButton" href="PabeKothay- Rikti Ahmed/Page/Registration_Delivery.html">Register</a>
                        <a class="button emptyButton" href="PabeKothay- Rikti Ahmed/Page/Login_Delivery.html">Login</a>
                    </div>
                </div>

                <div class="accountBox">
                    <h2>Customer Support Officer</h2>
                    <p>Resolve complaints and review posts.</p>
                    <div class="accountButtons">
                        <a class="button filledButton" href="./PabeKothay - Mahim/Page/Registration_Staff.php">Register</a>
                        <a class="button emptyButton" href="./PabeKothay - Mahim/Page/Login_Staff.php">Login</a>
                    </div>
                </div>
        </div>

        <footer class="pageFooter">
            <p>&copy; <?php echo date("Y"); ?> PabeKothay. All rights reserved.</p>
            <p>Find what you need, share what you have.</p>
        </footer>
    </div>
</body>
</html>
