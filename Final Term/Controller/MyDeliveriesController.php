<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (empty($_SESSION["delivery_man_logged_in"]) || empty($_SESSION["delivery_man_id"])) {
    header("Location: Login_Delivery.php");
    exit();
}

$DeliveryManId = (int) $_SESSION["delivery_man_id"];
$SearchId = trim($_GET["delivery_search"] ?? "");
$DeliveryMessage = "";
$MyDeliveries = false;

$db = new Database();

if ($SearchId != "" && !ctype_digit($SearchId)) {
    $DeliveryMessage = "Enter a numeric Delivery ID.";
    $MyDeliveries = [];
} elseif ($SearchId == "") {
    $MyDeliveries = $db->getDeliveryManDeliveries($DeliveryManId);
} else {
    $MyDeliveries = $db->getDeliveryManDeliveries($DeliveryManId, (int) $SearchId);
}

if ($MyDeliveries === false) {
    $DeliveryMessage = "Unable to load deliveries. Please try again.";
} elseif ($DeliveryMessage == "" && count($MyDeliveries) == 0) {
    if ($SearchId != "") {
        $DeliveryMessage = "No delivery was found with that Delivery ID.";
    } else {
        $DeliveryMessage = "No deliveries have been assigned yet.";
    }
}
?>
