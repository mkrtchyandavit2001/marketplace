<?php
session_start();
include("../modules/RegistrationModel.php");

$action = $_POST['btn_login'] ?? "";

if ($action === "btn") {

    $email = trim($_POST['email'] ?? "");
    $password = trim($_POST['password'] ?? "");

    if ($email === "" || $password === "") {
        $_SESSION["error"] = "Խնդրում ենք մուտքագրել բոլոր դաշտերը։";
        header("Location: ../views/login.php");
        exit;
    }

    $check_user = $reg_model->check_user($email, $password);

    if (!$check_user) {
        $_SESSION["error"] = "Էլ-փոստը կամ գաղտնաբառը սխալ է։";
        header("Location: ../views/login.php");
        exit;
    }

    $_SESSION['user_id'] = $check_user['id'];
    $_SESSION['user_email'] = $check_user['email'];
    $_SESSION['user_name'] = $check_user['name'];
    $_SESSION['user_role'] = $check_user['role'];

    switch ($check_user["role"]) {
        case "admin":
            header("Location: ../../admin/views/add_market.php");
            break;

        case "customer":
            header("Location: ../../public/index.php");
            break;

        case "farmer":
            header("Location: ../../farmer/views/product_list.php");
            break;

        default:
            $_SESSION["error"] = "Ծանուցում․ դերը չի ճանաչվում։";
            header("Location: ../views/login.php");
            break;
    }

    exit;
}
