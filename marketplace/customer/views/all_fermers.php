<?php
include("../modules/CustomerModule.php");
include_once("./navbar.php");

$market_id = $_GET['id'] ?? null;

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../registration/views/login.php");
    exit;
}

// $user_id = $_SESSION["user_id"];

$fermers = $model->get_fermers();

// echo "<pre>";
// print_r($fermers);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ֆերմերներ</title>
    <link rel="stylesheet" href="../../public/Style/customer/fermers.css">
</head>

<body>
    <div class="container">
        <?php
        if (count($fermers) > 0) {
            foreach ($fermers as $fermer) {
        ?>
                <div class="item" id="<?= $fermer['id'] ?>">
                    <h3 class="name"><?= $fermer['name'] ?></h3>
                    <span class="email"><?= $fermer['email'] ?></span>
                    <span class="tel_number">+<?= $fermer['tel_number'] ?></span>
                    <span class="market">Շուկա։ <?= $fermer['market_name'] ?></span>
                    <a href="./products.php?id=<?= $fermer['id'] ?>">Տեսնել ապրանքները</a>
                </div>
        <?php
            }
        }else{
            ?>
            <h2 >Այս շուկայում դեռ ֆերմեր չկա գրանցված</h2>
            <?php
        }
        ?>
    </div>
</body>

</html>