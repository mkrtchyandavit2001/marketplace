<?php
include_once("./navbar.php");

// $user_id = $_SESSION['user_id'];

// if (!$user_id) {
//   $_SESSION["error"] = "Խնդրում ենք նախ մուտք գործել համակարգ!";
//   header("Location: ../../registration/views/login.php");
//   die;
// }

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
  <title>Ավելացնել ապրանք</title>
  <link rel="stylesheet" href="../../public/Style/farmer/add_product.css">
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
    <h1>Ավելացնել ապրանք</h1>
    <form action="../controller/add_product.php" method="post" enctype="multipart/form-data">
      <input type="text" name="title" placeholder="Ապրանքի անունը" required>
      <input type="text" name="description" placeholder="Նկարագրություն" required>
      <input type="number" name="price" placeholder="Գինը" required>
      <input type="number" name="quantity" placeholder="Քանակը" required>
      <input type="file" name="img" accept="image/*" capture="environment" required>
      <button name="btn_add" value="btn">Ավելացնել</button>
    </form>
  </div>

</body>

</html>