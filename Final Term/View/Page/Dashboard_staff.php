<?php
require_once __DIR__ . "/../../Model/db.php";
session_start();

if (empty($_SESSION["staff_logged_in"]) || !isset($_SESSION["staff_username"]) || !is_string($_SESSION["staff_username"])) {
    header("Location: Login_Staff.php");
    exit();
}

$StaffUsername = $_SESSION["staff_username"];
$db = new Database();
$DashboardSummary = $db->getDashboardSummary();
$RecentRequests = $db->getRecentSupportRequests();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Dashboard | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style_rikti.css">
</head>
<body class="dashboardPage">
    <header class="topBar">
        <a class="brand" href="Landing.php">
            <img class="brandLogo" src="../icons/pabekothay_icon_only.svg" alt="">
            <p class="brandName">PabeKothay</p>
        </a>
        <p class="portalName">Customer Support Officer Portal</p>
    </header>

    <nav>
        <a class="selected" href="../Page/Dashboard_staff.php">Dashboard</a>
        <a href="../Page/Marketplace_Management_staff.php">Marketplace Management</a>
        <a href="../Page/Complaints_Issues_staff.php">Complaints &amp; Issues</a>
        <a href="../Page/Access_Requests_staff.php">Access Requests</a>
        <a class="logoutButton" href="../../Controller/MarketplaceManagementStaff_Controller.php?logout=1">Log out</a>
    </nav>

    <div>
        <header class="dashboardWelcome">
            <p class="dashboardWelcomeLabel">Welcome</p>
            <h1>Customer Support Officer: <?php echo htmlspecialchars($StaffUsername); ?></h1>
            <p>Here is an overview of student support requests and reported listings.</p>
        </header>
        <div class="summaryCards">
            <div>
                <p>Open Complaints</p>
                <p><?php echo (int)$DashboardSummary["open_complaints"]; ?></p>
                <p>Need attention</p>
            </div>
            <div>
                <p>In Progress</p>
                <p><?php echo (int)$DashboardSummary["in_progress"]; ?></p>
                <p>Being handled</p>
            </div>
            <div>
                <p>Resolved</p>
                <p><?php echo (int)$DashboardSummary["resolved"]; ?></p>
                <p>Closed cases</p>
            </div>
        </div>

        <div id="activity" class="activityTable">
            <h2>Recent Activity</h2>
            <table>
                <tr>
                    <th>Activity</th>
                    <th>Details</th>
                    <th>Status</th>
                </tr>
                    <?php if (empty($RecentRequests)) { ?>
                        <tr>
                            <td colspan="3">No recent support requests.</td>
                        </tr>
                    <?php } else { ?>
                        <?php for ($index = 0; $index < count($RecentRequests); $index++) {
                            $request = $RecentRequests[$index];
                            $ActivityLabels = [
                                "complaint" => "New complaint",
                                "listing_report" => "Post report",
                                "delivery_issue" => "Delivery issue",
                            ];
                            $StatusLabels = [
                                "open" => "Open",
                                "in_progress" => "In Progress",
                                "resolved" => "Resolved",
                            ];
                            $Activity = $ActivityLabels[$request["request_type"]] ?? "Support request";
                            $Status = $StatusLabels[$request["status"]] ?? "Unknown";
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($Activity); ?></td>
                                <td><?php echo htmlspecialchars($request["title"]); ?></td>
                                <td><?php echo htmlspecialchars($Status); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } ?>
            </table>
        </div>
    </div>

    <footer class="pageFooter">
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
        <p>Find what you need, share what you have.</p>
    </footer>
</body>
</html>
