<?php
session_start();
include("../modules/CustomerModule.php");

if (isset($_POST["action"]) && $_POST["action"] == "add_to_cart") {
    $user_id = $_SESSION["user_id"];
    $product_id = $_POST["product_id"];
    // $product_id  = $_POST["product_id"];
    // $title       = $_POST["title"];
    // $description = $_POST["description"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    // $image       = $_POST["image"];


    $res = $model->add_to_cart($user_id, $product_id);
     echo json_encode($res);
}
