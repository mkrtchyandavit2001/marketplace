<?php
include_once("./navbar.php");
include("../modules/FarmerModel.php");


// session_start();

// $user_id = $_SESSION['user_id'];

// if (!$user_id) {
//     $_SESSION["error"] = "Խնդրում ենք նախ մուտք գործել համակարգ!";
//     header("Location: ../../registration/views/login.php");
//     die;
// }


session_start();
$user_id = $_SESSION['user_id'];

if (!$user_id) {
    $_SESSION["error"] = "Խնդրում ենք նախ մուտք գործել համակարգ!";
    header("Location: ../../registration/views/login.php");
    die;
}

$products = $farmer_model->get_productes($user_id);

// print_r($products);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Իմ ապրանքները</title>
    <link rel="stylesheet" href="../../public/Style/farmer/product_list.css">

</head>

<body>
    <h1>Իմ ապրանքները</h1>
    <div class="container">
        <?php
        foreach ($products as $product) {
        ?>
            <div class="item">
                <img src="../../public/Image/Products/<?= $product['image'] ?>" alt="">
                <h3 class="name"><?= $product['title'] ?></h3>
                <span class="description"><?= $product['description'] ?></span>
                <span class="price"><?= $product['price'] ?> դր/կգ</span>
                <span class="quantity"><?= $product['quantity'] ?> կգ</span>
                <div class="btns">
                    <button class="edit_btn">Խմբագրել</button>
                    <button class="delete_btn">Ջնջել</button>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <script src="../../public/JavaScript/jquery-3.7.1.js"></script>
    <script src="../../public/JavaScript/farmer/delete.js"></script>
</body>

</html>