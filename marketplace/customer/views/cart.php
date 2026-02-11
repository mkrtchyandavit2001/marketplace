<?php
include("../modules/CustomerModule.php");
include_once("./navbar.php");

session_start();
$user_id = $_SESSION["user_id"];

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../registration/views/login.php");
    exit;
}


// echo $user_id;

$products = $model->get_carts_product($user_id);
// echo "<pre>";
// print_r($products);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Զամբյուղ</title>
    <link rel="stylesheet" href="../../public/Style/customer/cart.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Armenian:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <?php
        if (count($products) > 0) {

            foreach ($products as $product):
        ?>
                <div class="item" data-product-id="<?= $product['product_id'] ?>">

                    <img src="../../public/Image/Products/<?= $product['image'] ?>" alt="product image">
                    <h3 class="title"><?= $product['title'] ?></h3>
                    <span class="description"><?= $product['description'] ?></span>
                    <span class="price"><?= $product['total_price'] ?> դր</span>
                    <span class="quantity"><?= $product['quantity'] ?></span>
                    <button class="remove_from_cart">-</button>
                    <button class="add_to_cart">+</button>
                </div>

            <?php endforeach;
        } else {
            ?>
            <h2>Զամբյւղը դատարկ է</h2>
        <?php
        }
        ?>
        <span class="total_price"></span>
    </div>
    <script src="../../public/JavaScript/jquery-3.7.1.js"></script>
    <script src="../../public/JavaScript/customer/add_in_cart.js"></script>
    <script src="../../public/JavaScript/customer/remove_from_cart.js"></script>
</body>

</html>