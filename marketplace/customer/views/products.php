<?php
include("../modules/CustomerModule.php");
include_once("./navbar.php");

$user_id = $_GET['id'] ?? null;

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../registration/views/login.php");
    exit;
}

// $user_id = $_SESSION["user_id"];

$products = $model->get_products($user_id);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Շուկա</title>
    <link rel="stylesheet" href="../../public/Style/customer/products.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Armenian:wght@400;600;700&display=swap" rel="stylesheet">

</head>

<body>
    <div class="container">
        <?php
        if (count($products) > 0) {
            foreach ($products as $product):
        ?>
                <div class="item" id="<?= $product['id'] ?>">
                    <img src="../../public/Image/Products/<?= $product['image'] ?>" alt="product image">
                    <h3 class="title"><?= $product['title'] ?></h3>
                    <span class="description"><?= $product['description'] ?></span>
                    <span class="price"><?= $product['price'] ?> դր/կգ</span>
                    <span class="quantity">Քանակը <?= $product['quantity'] ?> կգ</span>
                    <button class="add_to_cart">+</button>
                </div>

            <?php endforeach;
        } else {
            ?>
            <h2>Այս ֆերմերը դեռ ապրանք չունի ավելացրած</h2>
        <?php
        }
        ?>
    </div>
    <script src="../../public/JavaScript/jquery-3.7.1.js"></script>
    <script src="../../public/JavaScript/customer/add_to_cart.js"></script>
</body>


</html>