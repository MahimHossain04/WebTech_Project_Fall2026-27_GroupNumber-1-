<?php
include "../../Controller/MarketplaceManagementStaff_Controller.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace Management | PabeKothay</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body class="dashboardPage marketplacePage">
    <header class="topBar">
        <a class="brand" href="../../index.html">
            <img class="brandLogo" src="../icons/pabekothay_icon_only.svg" alt="">
            <p class="brandName">PabeKothay</p>
        </a>
        <p class="portalName">Customer Support Officer Portal</p>
    </header>

    <nav>
        <a href="../Page/Dashboard_staff.php">Dashboard</a>
        <a class="selected" href="../Page/Marketplace_Management_staff.php">Marketplace Management</a>
        <a href="../Page/Complaints_Issues_staff.php">Complaints &amp; Issues</a>
        <a href="../Page/Access_Requests_staff.php">Access Requests</a>
        <a class="logoutButton" href="../../Controller/MarketplaceManagementStaff_Controller.php?logout=1">Log out</a>
    </nav>

    <div>
        <h1>Marketplace Management</h1>
        <p>Review reported posts and manage student buy and exchange requests.</p>
        <?php if ($MarketplaceMessage != "") { ?>
            <p class="<?php echo $MarketplaceMessageClass; ?>"><?php echo htmlspecialchars($MarketplaceMessage); ?></p>
        <?php } ?>

        <section id="activity" class="activityTable">
            <header class="sectionHeading">
                <h2>Reported Posts</h2>
                <p class="totalBadge">Total: <?php echo count($ReportedPosts); ?> Posts</p>
            </header>

            <?php for ($index = 0; $index < count($ReportedPosts); $index++) {
                $post = $ReportedPosts[$index];
                $cardNumber = (int)$post["id"];
                $Selection = $MarketplaceSelections["reported_post"][$cardNumber] ?? [
                    "status" => $post["status"],
                    "action" => $post["action"],
                ];
                $Errors = $MarketplaceFormErrors["reported_post"][$cardNumber] ?? ["status" => "", "action" => ""];
                ?>
                <section class="marketCard">
                    <?php if ($cardNumber === 4) { ?>
                        <img class="itemImage" src="../images/biology-book.jpg" alt="Used Biology Book">
                    <?php } elseif ($cardNumber === 5) { ?>
                        <img class="itemImage" src="../images/calculator.jpg" alt="Scientific Calculator">
                    <?php } elseif ($cardNumber === 6) { ?>
                        <img class="itemImage" src="../images/study-desk.jpg" alt="Study Desk">
                    <?php } ?>
                    <div class="itemInfo">
                        <h3><?php echo htmlspecialchars($post["title"]); ?></h3>
                        <p class="categoryBadge"><?php echo htmlspecialchars($post["category"]); ?></p>
                        <p>Reported by: <?php echo htmlspecialchars($post["reportedBy"]); ?></p>
                        <p>Reason: <?php echo htmlspecialchars($post["reason"]); ?></p>
                    </div>

                    <form class="cardControls" method="post" action="">
                        <input type="hidden" name="record_type" value="reported_post">
                        <input type="hidden" name="record_id" value="<?php echo $cardNumber; ?>">
                        <label>Status
                            <select id="reportStatus<?php echo $cardNumber; ?>" name="status">
                                <option value="">Select status</option>
                                <?php for ($statusIndex = 0; $statusIndex < count($ReportedPostStatuses); $statusIndex++) {
                                    $status = $ReportedPostStatuses[$statusIndex];
                                    ?>
                                    <option value="<?php echo htmlspecialchars($status); ?>" <?php echo $Selection["status"] === $status ? "selected" : ""; ?>><?php echo htmlspecialchars($status); ?></option>
                                <?php } ?>
                            </select>
                            <p class="fieldError" id="reportStatusError<?php echo $cardNumber; ?>"><?php echo htmlspecialchars($Errors["status"]); ?></p>
                        </label>
                        <label>Action
                            <select id="reportAction<?php echo $cardNumber; ?>" name="action">
                                <option value="">Select action</option>
                                <?php for ($actionIndex = 0; $actionIndex < count($ReportedPostActions); $actionIndex++) {
                                    $action = $ReportedPostActions[$actionIndex];
                                    ?>
                                    <option value="<?php echo htmlspecialchars($action); ?>" <?php echo $Selection["action"] === $action ? "selected" : ""; ?>><?php echo htmlspecialchars($action); ?></option>
                                <?php } ?>
                            </select>
                            <p class="fieldError" id="reportActionError<?php echo $cardNumber; ?>"><?php echo htmlspecialchars($Errors["action"]); ?></p>
                        </label>
                        <div>
                            <button type="submit" name="command" value="save">Save</button>
                            <button type="submit" class="resetButton" name="command" value="reset">Reset</button>
                        </div>
                    </form>
                </section>
            <?php } ?>
        </section>

        <section id="exchangeRequests" class="activityTable">
            <header class="sectionHeading">
                <h2>Exchange and Buy Requests</h2>
                <p class="totalBadge">Total: <?php echo count($ExchangeRequests); ?> Requests</p>
            </header>

            <?php for ($index = 0; $index < count($ExchangeRequests); $index++) {
                $request = $ExchangeRequests[$index];
                $cardNumber = (int)$request["id"];
                $Selection = $MarketplaceSelections["exchange_request"][$cardNumber] ?? [
                    "status" => $request["status"],
                    "action" => $request["action"],
                ];
                $Errors = $MarketplaceFormErrors["exchange_request"][$cardNumber] ?? ["status" => "", "action" => ""];
                ?>
                <section class="requestCard">
                    <?php if ($cardNumber === 1) { ?>
                        <img src="../images/physics-notes.jpg" alt="Physics Notes">
                    <?php } elseif ($cardNumber === 2) { ?>
                        <img src="../images/WirelessEarbuds.jpg" alt="Wireless Earbuds">
                    <?php } elseif ($cardNumber === 3) { ?>
                        <img src="../images/Cycle Helmet.jpg" alt="Cycle Helmet">
                    <?php } ?>
                    <div>
                        <h3><?php echo htmlspecialchars($request["title"]); ?></h3>
                        <p>Request type: <?php echo htmlspecialchars($request["type"]); ?></p>
                        <p>Requested by: <?php echo htmlspecialchars($request["requestedBy"]); ?></p>
                        <p>Offer: <?php echo htmlspecialchars($request["offer"]); ?></p>
                        <p>Request date: <?php echo htmlspecialchars($request["date"]); ?></p>
                    </div>

                    <form class="requestControls" method="post" action="">
                        <input type="hidden" name="record_type" value="exchange_request">
                        <input type="hidden" name="record_id" value="<?php echo $cardNumber; ?>">
                        <label>Status
                            <select id="exchangeStatus<?php echo $cardNumber; ?>" name="status">
                                <option value="">Select status</option>
                                <?php for ($statusIndex = 0; $statusIndex < count($ExchangeRequestStatuses); $statusIndex++) {
                                    $status = $ExchangeRequestStatuses[$statusIndex];
                                    ?>
                                    <option value="<?php echo htmlspecialchars($status); ?>" <?php echo $Selection["status"] === $status ? "selected" : ""; ?>><?php echo htmlspecialchars($status); ?></option>
                                <?php } ?>
                            </select>
                            <p class="fieldError" id="exchangeStatusError<?php echo $cardNumber; ?>"><?php echo htmlspecialchars($Errors["status"]); ?></p>
                        </label>
                        <label>Action
                            <select id="exchangeAction<?php echo $cardNumber; ?>" name="action">
                                <option value="">Select action</option>
                                <?php for ($actionIndex = 0; $actionIndex < count($ExchangeRequestActions); $actionIndex++) {
                                    $action = $ExchangeRequestActions[$actionIndex];
                                    ?>
                                    <option value="<?php echo htmlspecialchars($action); ?>" <?php echo $Selection["action"] === $action ? "selected" : ""; ?>><?php echo htmlspecialchars($action); ?></option>
                                <?php } ?>
                            </select>
                            <p class="fieldError" id="exchangeActionError<?php echo $cardNumber; ?>"><?php echo htmlspecialchars($Errors["action"]); ?></p>
                        </label>
                        <div>
                            <button type="submit" name="command" value="save">Save</button>
                            <button type="submit" class="resetButton" name="command" value="reset">Reset</button>
                        </div>
                    </form>
                </section>
            <?php } ?>
        </section>
    </div>

    <footer class="pageFooter">
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
        <p>Find what you need, share what you have.</p>
    </footer>
</body>
</html>
