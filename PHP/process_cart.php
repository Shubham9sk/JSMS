<?php
session_start();
if (!isset($_SESSION["user_id"])) { die(json_encode(["error"=>"Login required"])); }

$conn = new mysqli("localhost","root","","jewelry_shop");

if ($_GET["action"]=="add") {
    $userId = $_SESSION["user_id"];
    $pid = intval($_GET["product_id"]);
    $conn->query("INSERT INTO cart(user_id,product_id) VALUES($userId,$pid)");
}

$res = $conn->query("SELECT COUNT(*) AS cnt FROM cart WHERE user_id=".$_SESSION["user_id"]);
$row = $res->fetch_assoc();
echo json_encode(["cartCount"=>$row["cnt"]]);
?>
