<?php
include("../customer/modules/CustomerModule.php");
include_once("../customer/views/navbar.php");

$markets = $model->get_markets();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Համանքային շուկա</title>
    <link rel="stylesheet" href="./Style/style.css">
</head>

<body>
    <!-- <h1>Վայոց ձորի օնլայն շուկաներ</h1> -->

    <div class="container">
        <?php foreach ($markets as $market) { ?>
            <div id="<?= $market['id'] ?>">
                <img src="./Image/MArkets/<?= $market['img'] ?>" alt="">
                <h2><?= $market['name'] ?></h2>
                <span><strong>Հեռ․ համար</strong> <?= $market['contact_info'] ?></span>
                <span><a href="<?= $market['location'] ?>" target="_blank" rel="noopener noreferrer">Գտնվելու վայրը</a></span>
                <div class="button-container">
                    <a class="retro-button" href="../customer/views/fermers.php?id=<?= $market['id'] ?>">Մտնել շուկա</a>
                </div>

            </div>

        <?php
        }
        ?>
    </div>
</body>

</html>