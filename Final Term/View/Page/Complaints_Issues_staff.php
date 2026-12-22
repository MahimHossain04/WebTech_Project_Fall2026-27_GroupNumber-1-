<?php require_once __DIR__ . "/../../Controller/ComplaintsIssuesStaff_Controller.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints &amp; Issues | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body class="dashboardPage">
    <header class="topBar">
        <a class="brand" href="../../index.html">
            <img class="brandLogo" src="../icons/pabekothay_icon_only.svg" alt="">
            <p class="brandName">PabeKothay</p>
        </a>
        <p class="portalName">Customer Support Officer Portal</p>
    </header>

    <nav>
        <a href="../Page/Dashboard_staff.php">Dashboard</a>
        <a href="../Page/Marketplace_Management_staff.php">Marketplace Management</a>
        <a class="selected" href="../Page/Complaints_Issues_staff.php">Complaints &amp; Issues</a>
        <a href="../Page/Access_Requests_staff.php">Access Requests</a>
        <a class="logoutButton" href="../../Controller/ComplaintsIssuesStaff_Controller.php?logout=1">Log out</a>
    </nav>

    <div>
        <h1>Complaints &amp; Issues</h1>
        <p>Review and manage support complaints from students.</p>
        <?php if ($ComplaintMessage != "") { ?>
            <p class="<?php echo $ComplaintMessageClass; ?>"><?php echo htmlspecialchars($ComplaintMessage); ?></p>
        <?php } ?>

        <div id="activity" class="activityTable">
            <table>
                <thead>
                    <tr>
                        <th>Complaint</th>
                        <th>Student</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($Complaints) == 0) { ?>
                        <tr>
                            <td colspan="6">No complaints found.</td>
                        </tr>
                    <?php } ?>
                    <?php for ($index = 0; $index < count($Complaints); $index++) {
                        $Complaint = $Complaints[$index];
                        $ComplaintNumber = (int)$Complaint["id"];
                        $Selection = $ComplaintSelections[$ComplaintNumber] ?? [
                            "status" => $Complaint["status"],
                            "action" => "",
                        ];
                        $Errors = $ComplaintErrors[$ComplaintNumber] ?? ["status" => "", "action" => ""];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($Complaint["title"]); ?></td>
                            <td><?php echo htmlspecialchars($Complaint["student_name"] ?? ""); ?></td>
                            <td><?php echo htmlspecialchars($Complaint["details"] ?? ""); ?></td>
                            <td>
                                <select id="complaintStatus<?php echo $ComplaintNumber; ?>" name="status" form="complaintForm<?php echo $ComplaintNumber; ?>">
                                    <option value="">Select status</option>
                                    <?php $StatusKeys = array_keys($ComplaintStatuses); ?>
                                    <?php for ($optionIndex = 0; $optionIndex < count($StatusKeys); $optionIndex++) {
                                        $StatusOption = $StatusKeys[$optionIndex];
                                        ?>
                                        <option value="<?php echo htmlspecialchars($StatusOption); ?>" <?php echo $Selection["status"] === $StatusOption ? "selected" : ""; ?>><?php echo htmlspecialchars($ComplaintStatuses[$StatusOption]); ?></option>
                                    <?php } ?>
                                </select>
                                <p class="fieldError"><?php echo htmlspecialchars($Errors["status"]); ?></p>
                            </td>
                            <td>
                                <select id="complaintAction<?php echo $ComplaintNumber; ?>" name="action" form="complaintForm<?php echo $ComplaintNumber; ?>">
                                    <option value="">Select action</option>
                                    <?php for ($optionIndex = 0; $optionIndex < count($ComplaintActions); $optionIndex++) {
                                        $ActionOption = $ComplaintActions[$optionIndex];
                                        ?>
                                        <option value="<?php echo htmlspecialchars($ActionOption); ?>" <?php echo $Selection["action"] === $ActionOption ? "selected" : ""; ?>><?php echo htmlspecialchars($ActionOption); ?></option>
                                    <?php } ?>
                                </select>
                                <p class="fieldError"><?php echo htmlspecialchars($Errors["action"]); ?></p>
                            </td>
                            <td>
                                <form id="complaintForm<?php echo $ComplaintNumber; ?>" method="post" action="">
                                    <input type="hidden" name="complaint_id" value="<?php echo $ComplaintNumber; ?>">
                                    <button type="submit" name="command" value="save">Save</button>
                                    <button type="submit" class="resetButton" name="command" value="reset">Reset</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="pageFooter">
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
        <p>Find what you need, share what you have.</p>
    </footer>
</body>
</html>
