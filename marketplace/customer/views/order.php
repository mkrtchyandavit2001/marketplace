<?php
include("../modules/CustomerModule.php");
include_once("./navbar.php");

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../registration/views/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// echo $user_id;

$orders = $model->get_orders($user_id);
// echo "<pre>";
// print_r($orders);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- <div class="container">
        <?php
        if (count($orders) > 0) {
            foreach ($orders as $order) {
        ?>
                <div class="item" id="<?= $order["id"] ?>">

                </div>

        <?php
            }
        }
        ?>
    </div> -->
</body>

</html>