<?php
session_start();
include("../modules/CustomerModule.php");

if (isset($_POST["action"]) && $_POST["action"] == "remove_from_cart") {
    // $user_id = $_SESSION["user_id"];
    // $product_id = $_POST["product_id"];
    // $price = $_POST["price"];
    // $quantity = $_POST["quantity"];

    // $res = $model->remove_from_cart($user_id, $product_id);
    //  echo json_encode($res);

    //  if (!isset($_SESSION["user_id"])) {
    //     echo json_encode([
    //         "status" => "error",
    //         "message" => "Խնդրում ենք նախ մուտք գործել համակարգ։"
    //     ]);
    //     exit;
    // }

    $user_id = $_SESSION["user_id"];
    $product_id = $_POST["product_id"] ?? null;

    if (!$product_id) {
        echo json_encode([
            "status" => "error",
            "message" => "Ապրանքի ID չի փոխանցվել։"
        ]);
        exit;
    }

    $res = $model->remove_from_cart($user_id, $product_id);
    echo json_encode($res);
}
