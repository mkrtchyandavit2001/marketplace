<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Մուտք</title>
  <link rel="stylesheet" href="../../public/Style/login.css">
</head>

<body>
  <div class="message">
    <?php
    session_start();
    if (isset($_SESSION["error"])) {
    ?>
      <span class="error">
        <?php
        echo $_SESSION["error"];
        ?>
      </span>
    <?php
      unset($_SESSION["error"]);
    } else if (isset($_SESSION["success"])) {
    ?>
      <span class="success">
        <?php
        echo $_SESSION["success"];
        ?>
      </span>
    <?php
      unset($_SESSION["success"]);
    }
    ?>
  </div>
  <form action="../controller/login.php" method="post">
    <h2>Մուտք</h2>
    <input type="email" name="email" placeholder="Էլ-փոստ">
    <input type="password" name="password" placeholder="Գաղտնաբառ">
    <button name="btn_login" value="btn">Մուտք</button>

    <span>
      <a href="./registration.php">Գրանցվել</a>
      <?php
      ?>
    </span>
  </form>
</body>

</html>