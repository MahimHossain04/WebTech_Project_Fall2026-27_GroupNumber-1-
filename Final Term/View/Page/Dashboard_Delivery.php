<?php require_once __DIR__ . "/../../Controller/DashboardDeliveryController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Man Dashboard | PabeKothay</title>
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
        <a class="active" href="#overview">Dashboard</a>
        <a href="My_Deliveries.php">Delivery</a>
        <a href="Delivery_Details.php">Delivery Details</a>
        <a class="logout" href="../../Controller/LogoutDeliveryController.php">Log out</a>
    </nav>
    
    <div>
        <h1 id="overview">Delivery Dashboard</h1>
        <p>View your delivery assignments and their current status.</p>

        <div class="cards">
            <div>
                <h2>Total Assigned Deliveries</h2>
                <p id="assigned-count"><?= $DashboardStats !== false ? (int) $DashboardStats["total_assigned"] : "-" ?></p>
            </div>
            <div>
                <h2>Pending Pickups</h2>
                <p id="pending-count"><?= $DashboardStats !== false ? (int) $DashboardStats["pending_pickups"] : "-" ?></p>
            </div>
            <div>
                <h2>Completed Deliveries</h2>
                <p id="completed-count"><?= $DashboardStats !== false ? (int) $DashboardStats["completed_deliveries"] : "-" ?></p>
            </div>
            <div>
                <h2>Total Earnings</h2>
                <p id="earnings-count">&#2547;<?= $DashboardStats !== false ? htmlspecialchars(number_format((float) $DashboardStats["total_earnings"], 2), ENT_QUOTES, "UTF-8") : "-" ?></p>
            </div>
        </div>

        <div class="panel" id="deliveries">
            <h2>My Deliveries</h2>
            <?php if ($DashboardError != ""): ?>
                <p class="error"><?= htmlspecialchars($DashboardError, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <table id="delivery-table">
                <thead>
                    <tr>
                        <th>Delivery ID</th>
                        <th>Pickup Location</th>
                        <th>Delivery Location</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($AssignedDeliveries !== false && count($AssignedDeliveries) > 0): ?>
                        <?php foreach ($AssignedDeliveries as $Delivery): ?>
                            <tr>
                                <td class="id"><?= (int) $Delivery["id"] ?></td>
                                <td><?= htmlspecialchars($Delivery["pickup_location"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($Delivery["delivery_location"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($Delivery["assigned_date"], ENT_QUOTES, "UTF-8") ?></td>
                                <td class="status-text"><?= htmlspecialchars(ucwords(str_replace("_", " ", $Delivery["status"])), ENT_QUOTES, "UTF-8") ?></td>
                                <td><a class="btn green-btn" href="Delivery_Details.php?id=<?= (int) $Delivery["id"] ?>">Delivery Details</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php elseif ($DashboardError == ""): ?>
                        <tr>
                            <td colspan="6">No deliveries have been assigned yet.</td>
                        </tr>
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
