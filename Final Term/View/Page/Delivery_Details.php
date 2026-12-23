<?php require_once __DIR__ . "/../../Controller/DeliveryDetailsController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Details | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style.css">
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
        <a href="My_Deliveries.php">Delivery</a>
        <a class="active" href="Delivery_Details.php">Delivery Details</a>
        <a class="logout" href="../../Controller/LogoutDeliveryController.php">Log out</a>
    </nav>

    <div>
        <div class="intro">
            <h1>Delivery Details</h1>
            <p>View the details and update the status of this delivery.</p>
        </div>

        <?php if ($DeliveryMessage != ""): ?>
            <p class="error" role="status" style="<?= $DeliveryMessageSuccess ? 'color: #08775e;' : '' ?>"><?= htmlspecialchars($DeliveryMessage, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <?php if ($Delivery !== false): ?>
            <div class="info">
                <h2>Delivery Information</h2>

                <div class="details">
                    <div class="detail">
                        <p>Delivery ID</p>
                        <h3><?= (int) $Delivery["id"] ?></h3>
                    </div>
                    <div class="detail">
                        <p>Product Name</p>
                        <h3><?= htmlspecialchars($Delivery["product_name"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                    <div class="detail">
                        <p>Customer Name</p>
                        <h3><?= htmlspecialchars($Delivery["customer_name"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                    <div class="detail">
                        <p>Contact Number</p>
                        <h3><?= htmlspecialchars($Delivery["customer_phone"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                    <div class="detail">
                        <p>Pickup Location</p>
                        <h3><?= htmlspecialchars($Delivery["pickup_location"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                    <div class="detail">
                        <p>Delivery Location</p>
                        <h3><?= htmlspecialchars($Delivery["delivery_location"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                    <div class="detail">
                        <p>Assigned Date</p>
                        <h3><?= htmlspecialchars($Delivery["assigned_date"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                </div>
            </div>

            <div class="state">
                <h2>Update Delivery Status</h2>

                <div class="current">
                    <p>Current Status</p>
                    <h3 id="current-status"><?= htmlspecialchars(ucwords(str_replace("_", " ", $Delivery["status"])), ENT_QUOTES, "UTF-8") ?></h3>
                </div>

                <form action="Delivery_Details.php?id=<?= (int) $Delivery["id"] ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                    <div class="choice">
                        <label for="new-status">Choose New Status</label>
                        <select id="new-status" name="new_status">
                            <option value="">Select delivery status</option>
                            <option value="pending_pickup" <?= $Delivery["status"] == "pending_pickup" ? "selected" : "" ?>>Pending Pickup</option>
                            <option value="in_transit" <?= $Delivery["status"] == "in_transit" ? "selected" : "" ?>>In Transit</option>
                            <option value="delivered" <?= $Delivery["status"] == "delivered" ? "selected" : "" ?>>Delivered</option>
                        </select>
                    </div>
                    <button class="update" type="submit">Update Status</button>
                </form>
                <a class="back" href="My_Deliveries.php">Back to My Deliveries</a>
            </div>

            
            <div class="info">
                <h2>Delivery Status History</h2>
                <?php if ($DeliveryHistory === false): ?>
                    <p class="error">Unable to load delivery status history.</p>
                <?php elseif (count($DeliveryHistory) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Previous Status</th>
                                <th>New Status</th>
                                <th>Updated At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($DeliveryHistory as $History): ?>
                                <tr>
                                    <td><?= htmlspecialchars(ucwords(str_replace("_", " ", $History["previous_status"] ?? "Assigned")), ENT_QUOTES, "UTF-8") ?></td>
                                    <td><?= htmlspecialchars(ucwords(str_replace("_", " ", $History["new_status"])), ENT_QUOTES, "UTF-8") ?></td>
                                    <td><?= htmlspecialchars($History["updated_at"], ENT_QUOTES, "UTF-8") ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No status updates have been recorded yet.</p>
                <?php endif; ?>
            </div>
            <div class="info">
                <h2>Payment Information</h2>
                <div class="details">
                    <div class="detail">
                        <p>Payment Method</p>
                        <h3><?= htmlspecialchars($Delivery["payment_method"], ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                    <div class="detail">
                        <p>Delivery Fee</p>
                        <h3>&#2547;<?= htmlspecialchars(number_format((float) $Delivery["delivery_fee"], 2), ENT_QUOTES, "UTF-8") ?></h3>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
        <p>Find what you need, share what you have.</p>
    </footer>

</body>
</html>
