<?php
session_start();
include_once("../modules/AdminModel.php");


$name = trim($_POST["name"] ?? "");
$location = trim($_POST["location"] ?? "");
$contact_info = trim($_POST["tel_number"] ?? "");

$img_name = $_FILES['img']['name'] ?? null;
$img_tmp = $_FILES['img']['tmp_name'] ?? null;

if (empty($name) || empty($location) || empty($contact_info) || empty($img_name)) {
    $_SESSION["error"] = "Խնդրում ենք մուտքագրել բոլոր դաշտերը և ընտրել նկար!";
    header("location: ../views/add_market.php");
    exit;
}

$ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

$allowed_ext = ["jpg", "jpeg", "png", "webp"];

if (!in_array($ext, $allowed_ext)) {
    $_SESSION["error"] = "Թույլատրվում են միայն JPG, JPEG, PNG և WEBP նկարները!";
    header("location: ../views/add_market.php");
    exit;
}

$new_img_name = uniqid("market_", true) . "." . $ext;

$uploadDir = "../../public/Image/Markets/";
$targetFile = $uploadDir . $new_img_name;

if (!move_uploaded_file($img_tmp, $targetFile)) {
    $_SESSION["error"] = "Նկարն անհնար է վերբեռնել։";
    header("location: ../views/add_market.php");
    exit;
}


$market = $adminModel->get_market($user_id);

$add_market = $adminModel->add_market($name, $location, $contact_info, $new_img_name);

if ($add_market) {
    $_SESSION["success"] = "Շուկան հաջողությամբ ավելացվեց!";
} else {
    $_SESSION["error"] = "Սխալ՝ շուկան չի ավելացվել!";
}

header("location: ../views/add_market.php");
exit;

