<?php
session_start();
include("../modules/FarmerModel.php");

$action = isset($_POST['btn_add']) ? $_POST['btn_add'] : "";
$user_id = $_SESSION['user_id'] ?? null;

if ($action === "btn") {

    if ($user_id === null) {
        $_SESSION["error"] = "Օգտատերը ճանաչված չէ։ Խնդրում ենք մուտք գործել։";
        header("location: ../views/add_product.php");
        exit;
    }

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);
    $quantity = trim($_POST["quantity"]);
    $img_name = $_FILES['img']['name'] ?? null;
    $img_tmp_name = $_FILES['img']['tmp_name'] ?? null;

    // ✔️ Ստուգում — դատարկ դաշտեր
    if (empty($title) || empty($description) || empty($price) || empty($quantity) || empty($img_name)) {
        $_SESSION["error"] = "Խնդրում ենք մուտքագրել բոլոր դաշտերը!";
        header("location: ../views/add_product.php");
        exit;
    }

    $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

    $allowed_ext = ["jpg", "jpeg", "png", "webp"];
    if (!in_array($ext, $allowed_ext)) {
        $_SESSION["error"] = "Նկարի ձևաչափը սխալ է։ Թույլատրվում է JPG, JPEG, PNG, WEBP!";
        header("location: ../views/add_product.php");
        exit;
    }

    $new_img_name = uniqid("img_", true) . "." . $ext;

    $target_dir = "../../public/Image/Products/";
    $target_file = $target_dir . $new_img_name;

    if (!move_uploaded_file($img_tmp_name, $target_file)) {
        $_SESSION["error"] = "Նկարը չի կարող տեղափոխվել. Խնդրում ենք նորից փորձել։";
        header("location: ../views/add_product.php");
        exit;
    }

    $farmer_model = new FarmerModel();
    $add_product = $farmer_model->add_product($user_id, $title, $description, $price, $quantity, $new_img_name);

    if ($add_product) {
        $_SESSION['success'] = "Ապրանքը հաջողությամբ ավելացվել է!";
    } else {
        $_SESSION['error'] = "Տվյալները բազայում չեն պահպանվել։";
    }

    header("Location: ../views/add_product.php");
    exit;
}
