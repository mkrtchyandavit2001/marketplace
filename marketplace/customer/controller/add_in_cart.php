<?php
session_start();

include("../modules/CustomerModule.php");

if (isset($_POST["action"]) && $_POST["action"] == "add_in_cart") {

    if (!isset($_SESSION["user_id"])) {
        echo json_encode([
            "status" => "error",
            "message" => "Խնդրում ենք նախ մուտք գործել համակարգ։"
        ]);
        exit;
    }

    $user_id = $_SESSION["user_id"];
    $product_id = $_POST["product_id"] ?? null;

    if (!$product_id) {
        echo json_encode([
            "status" => "error",
            "message" => "Ապրանքի ID չի փոխանցվել։"
        ]);
        exit;
    }

    $res = $model->add_in_cart($user_id, $product_id);
    echo json_encode($res);
}
