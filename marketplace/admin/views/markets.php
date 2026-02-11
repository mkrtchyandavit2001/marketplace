<?php
include("../modules/AdminModel.php");
include_once("./navbar.php");

$markets = $adminModel->get_all_markets();
session_start();
$user_id = $_SESSION['user_id'];

if (!$user_id) {
    $_SESSION["error"] = "Խնդրում ենք նախ մուտք գործել համակարգ!";
    header("Location: ../../registration/views/login.php");
    die;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Շուկաներ</title>
    <link rel="stylesheet" href="../../public/Style/admin/markets.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container">
        <?php
        if (count($markets) > 0) {
            foreach ($markets as $market) {
        ?>
                <div class="item" id="<?= $market["id"] ?>">
                    <div class="marketImg">
                        <img src="../../public/Image/Markets/<?= $market["img"] ?>" alt="<?= $market["name"] ?>">
                    </div>
                    <h3 class="name"><?= $market['name'] ?></h3>
                    <span><i class="fa-solid fa-phone" style="color: #f52424;"></i> <?= $market["contact_info"] ?></span>
                    <a class="location" href="<?= $market["location"] ?>"><span>Գտնվելու վայրը</span></a>
                </div>
            <?php
            }
        } else {
            ?>
            <h2>Դեռ ոչ-ոք չի գրանցվել</h2>
        <?php
        }
        ?>
    </div>
</body>
</html>