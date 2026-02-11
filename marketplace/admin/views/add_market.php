<?php
include_once("./navbar.php");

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
  <title>Ավելացնել Շուկա</title>
  <link rel="stylesheet" href="../../public/Style/admin/add_market.css">
</head>

<body>
  <div class="container">
    <div class="message">
      <?php
      if (isset($_SESSION["error"])) {
      ?>
        <span class="error">
          <?php echo $_SESSION["error"]; ?>
        </span>
      <?php
        unset($_SESSION["error"]);
      } else if (isset($_SESSION["success"])) {
      ?>
        <span class="success">
          <?php echo $_SESSION["success"]; ?>
        </span>
      <?php
        unset($_SESSION["success"]);
      }
      ?>
    </div>
    <form action="../controller/add_market.php" method="post" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Մուտքագրել շուկաի անունը">
      <input type="text" name="location" placeholder="Մուտքագրել շուկաի գտնվելու վայրը (հղումը)">
      <input type="text" name="tel_number" placeholder="Մուտքագրել հեռախոսահամար">
      <input type="file" name="img">
      <button name="btn_add" value="btn">Ավելացնել</button>
     
    </form>
  </div>
</body>

</html>