<?php require_once __DIR__ . "/../../Controller/MyDeliveriesController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Deliveries | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style_rikti.css">
</head>
<body class="dashboard">
    <header class="header">
        <a class="brand" href="Dashboard_Delivery.php">
            <img class="logo" src="../icons/pabekothay_icon_only.svg" alt="">
            <p class="name">PabeKothay</p>
        </a>
        <p class="portal">Delivery Man Portal</p>
    </header>

    <nav>
        <a href="Dashboard_Delivery.php">Dashboard</a>
        <a class="active" href="My_Deliveries.php">Delivery</a>
        <a href="Delivery_Details.php">Delivery Details</a>
        <a class="logout" href="../../Controller/LogoutDeliveryController.php">Log out</a>
    </nav>

    <div>
        <h1>My Deliveries</h1>
        <p>Search your assigned deliveries by Delivery ID.</p>

        <div class="panel" id="deliveries">
            <h2>Delivery List</h2>

            <form class="search-row" action="My_Deliveries.php" method="get">
                <div class="field">
                    <label for="delivery-search">Search by Delivery ID</label>
                    <input type="text" id="delivery-search" name="delivery_search" value="<?= htmlspecialchars($SearchId, ENT_QUOTES, "UTF-8") ?>">
                </div>
                <button class="btn green-btn" type="submit">Search</button>
            </form>
            <?php if ($DeliveryMessage != ""): ?>
                <p class="error search-error" role="status"><?= htmlspecialchars($DeliveryMessage, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>

            <table id="delivery-table">
                <thead>
                    <tr>
                        <th>Delivery ID</th>
                        <th>Product Name</th>
                        <th>Pickup Location</th>
                        <th>Delivery Location</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($MyDeliveries !== false && count($MyDeliveries) > 0): ?>
                        <?php foreach ($MyDeliveries as $Delivery): ?>
                            <tr class="row">
                                <td class="id"><?= (int) $Delivery["id"] ?></td>
                                <td><?= htmlspecialchars($Delivery["product_name"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($Delivery["pickup_location"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($Delivery["delivery_location"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($Delivery["assigned_date"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars(ucwords(str_replace("_", " ", $Delivery["status"])), ENT_QUOTES, "UTF-8") ?></td>
                                <td><a class="btn green-btn" href="Delivery_Details.php?id=<?= (int) $Delivery["id"] ?>">Delivery Details</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
        <p>Find what you need, share what you have.</p>
    </footer>

</body>
</html>
