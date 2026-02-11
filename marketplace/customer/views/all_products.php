<?php
include("../modules/CustomerModule.php");
include_once("./navbar.php");

$user_id = $_GET['id'] ?? null;

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../registration/views/login.php");
    exit;
}


$products = $model->get_all_products();
// echo ("<pre>");
// print_r($products);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Շուկա</title>
    <link rel="stylesheet" href="../../public/Style/customer/all_products.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Armenian:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
                    <span class="fermers_name">Ֆերմեր <?php echo $product["name"]; ?></span>
                    <button class="add_to_cart"><i class="fa-solid fa-cart-plus"></i></button>
                </div>

            <?php endforeach;
        } else {
            ?>
            <h2>Գյուղմթերք չկա</h2>
        <?php
        }
        ?>
    </div>
    <script src="../../public/JavaScript/jquery-3.7.1.js"></script>
    <script src="../../public/JavaScript/customer/add_to_cart.js"></script>
</body>


</html>