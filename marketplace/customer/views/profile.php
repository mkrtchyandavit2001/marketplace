<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../registration/views/login.php");
    exit;
}

include_once("./navbar.php");
include("../modules/CustomerModule.php");

$user_id = $_SESSION["user_id"];
$user = $model->get_user($user_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Իմ Էջը | Շուկա</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Armenian:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../public/Style/customer/profile.css">

</head>

<body>

    <div class="container">
        <?php
        foreach ($user as $item):
            $initial = mb_substr($item['name'], 0, 1, "UTF-8");
        ?>

            <div class="profile-card">
                <div class="avatar-placeholder">
                    <?= $initial ?>
                </div>

                <h1 class="user-name"><?= $item["name"] ?></h1>
                <div class="info-list">
                    <div class="info-item">
                        <div class="icon">📧</div>
                        <div>
                            <span class="label">Էլ․ հասցե</span>
                            <span class="value"><?= $item["email"] ?></span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon">📱</div>
                        <div>
                            <span class="label">Հեռախոսահամար</span>
                            <span class="value">+<?= $item["tel_number"] ?></span>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="../controller/logout.php" class="btn btn-logout">Դուրս գալ</a>
                    <a href="#" class="btn btn-edit">Խմբագրել</a>
                </div>
            </div>

        <?php endforeach; ?>
    </div>

</body>

</html>