<?php
include("../modules/AdminModel.php");
include_once("./navbar.php");

$members = $adminModel->get_members();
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
    <title>Անդամներ</title>
    <link rel="stylesheet" href="../../public/Style/admin/members.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div class="container">
        <?php
        if (count($members) > 0) {
            foreach ($members as $member) {
        ?>
                <div class="item" id="<?= $member["id"] ?>">
                    <h3 class="name"><?= $member['name'] ?></h3>
                    <span class="email"><i class="fa-regular fa-envelope" style="color: #ff0000;"></i> <?= $member['email'] ?></span>
                    <span class="tel_number"><i class="fa-solid fa-phone" style="color: #74C0FC;"></i> +<?= $member['tel_number'] ?></span>
                    <span class="market">Կարգավիճակ․ <?= $member['role'] == "customer" ? "Հաճախորդ" : "Ֆերմեր" ?></span>

                    <?php if ($member["role"] == "farmer"): ?>

                        <?php
                        $market = $adminModel->get_market($member['market_id']);
                        ?>
                        <span class="market">
                            Շուկա․ <?= $market['name'] ?>
                        </span>
                        <a class="productsLink" href="./products.php?id=<?= $member['id'] ?>">Տեսնել ապրանքները</a>
                    <?php endif; ?>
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