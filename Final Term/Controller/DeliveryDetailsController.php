<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (empty($_SESSION["delivery_man_logged_in"]) || empty($_SESSION["delivery_man_id"])) {
    header("Location: Login_Delivery.php");
    exit();
}

$DeliveryManId = (int) $_SESSION["delivery_man_id"];
$DeliveryId = trim($_GET["id"] ?? "");
$DeliveryMessage = "";
$DeliveryMessageSuccess = false;
$Delivery = false;
$DeliveryHistory = false;
$AllowedStatuses = ["pending_pickup", "in_transit", "delivered"];

$csrfToken = $_SESSION["delivery_status_csrf"] ?? "";
if (!is_string($csrfToken) || $csrfToken == "") {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION["delivery_status_csrf"] = $csrfToken;
}

if ($DeliveryId == "" || !ctype_digit($DeliveryId)) {
    $DeliveryMessage = "Select a valid delivery from your delivery list.";
} else {
    $DeliveryId = (int) $DeliveryId;
    $db = new Database();
    $Delivery = $db->getDeliveryDetails($DeliveryId, $DeliveryManId);

    if (!$Delivery) {
        $DeliveryMessage = "Delivery not found or it is not assigned to your account.";
    } elseif (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
        $PostedToken = $_POST["csrf_token"] ?? "";
        $NewStatus = $_POST["new_status"] ?? "";

        if (!is_string($PostedToken) || !hash_equals($csrfToken, $PostedToken)) {
            $DeliveryMessage = "Your form session expired. Please try again.";
        } elseif (!in_array($NewStatus, $AllowedStatuses, true)) {
            $DeliveryMessage = "Select a valid delivery status.";
        } elseif ($NewStatus == $Delivery["status"]) {
            $DeliveryMessage = "Choose a status different from the current status.";
        } elseif ($db->updateDeliveryStatus($DeliveryId, $DeliveryManId, $NewStatus)) {
            $Delivery = $db->getDeliveryDetails($DeliveryId, $DeliveryManId);
            $DeliveryMessage = "Delivery status updated successfully.";
            $DeliveryMessageSuccess = true;
        } else {
            $DeliveryMessage = "Unable to update the delivery status. Please try again.";
        }
    }

    if ($Delivery) {
        $DeliveryHistory = $db->getDeliveryStatusHistory($DeliveryId, $DeliveryManId);
    }
}
?>