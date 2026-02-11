<?php
session_start();
include("../modules/RegistrationModel.php");

if ($_POST["btn_reg"] ?? "" === "submit") {

    $name = trim($_POST["name"]);
    $tel_number = trim($_POST["tel_number"]);
    $role = trim($_POST["role"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $conf_password = $_POST["conf_password"];
    $market_id = $_POST["market_id"];

   
    if ($role !== "farmer") {
        $market_id = null;
    }

    if ($market_id === "" || $market_id === "null") {
        $market_id = null;
    }

    if (
        empty($name) || empty($tel_number) || empty($email) ||
        empty($password) || empty($conf_password) || empty($role)
    ) {
        $_SESSION["error"] = "Խնդրում ենք լրացնել բոլոր դաշտերը!";
        header("location: ../views/registration.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["error"] = "Խնդրում ենք մուտքագրել ճիշտ էլ-փոստ։";
        header("location: ../views/registration.php");
        exit;
    }

    if ($password !== $conf_password) {
        $_SESSION["error"] = "Գաղտնաբառերը չեն համընկնում։";
        header("location: ../views/registration.php");
        exit;
    }

    if ($reg_model->check_email($email) > 0) {
        $_SESSION["error"] = "Էլ-փոստը արդեն գրանցված է։";
        header("location: ../views/registration.php");
        exit;
    }


    if ($reg_model->add_user($name, $email, $tel_number, $password, $role, $market_id)) {
        // $_SESSION["success"] = "Դուք հաջողությամբ գրանցվեցիք։";
        header("location: ../views/login.php");
        exit;
    }

    $_SESSION["error"] = "Գրանցման սխալ։";
    header("location: ../views/registration.php");
}
