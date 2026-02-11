<?php
    include("../modules/RegistrationModel.php");
    $markets = $reg_model->get_markets();
?>


<!DOCTYPE html>
<html lang="hy">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Գրանցում</title>
  <link rel="stylesheet" href="../../public/Style/registration.css">
</head>

<body>
  <div class="message">
    <?php


    session_start();
    if (isset($_SESSION["error"])) {
      echo '<span class="error">' . $_SESSION["error"] . '</span>';
      unset($_SESSION["error"]);
    } elseif (isset($_SESSION["success"])) {
      echo '<span class="success">' . $_SESSION["success"] . '</span>';
      unset($_SESSION["success"]);
    }
    ?>
  </div>

  <?php
  $role = isset($_POST['role']) ? $_POST['role'] : 'null';
  ?>

  <form action="../controller/registration.php" method="post">
    <h2>Գրանցվել</h2>

    <input type="text" name="name" placeholder="Անուն Ազգանուն" />

    <input type="number" name="tel_number" placeholder="Հեռախոսահամար" />

    <div class="select-wrapper">
      <select name="role" id="roleSelect" onchange="toggleMarketSelect()">
        <option hidden value="null">
          Ընտրեք ձեր կարգավիճակը
        </option>
        <option value="farmer">Ֆերմեր</option>
        <option value="customer">Հաճախորդ</option>
        <option value="admin">Ադմինիստրատոր</option>
      </select>
    </div>

    <div id="marketBox" style="display:none;" class="selectmarket">
      <select name="market_id">
        <option hidden value="null">Ընտրեք շուկան</option>
        <?php foreach ($markets as $market): ?>
          <option value="<?= $market['id'] ?>"><?= $market['name'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>


    <input type="text" name="email" placeholder="Էլ-փոստ" />
    <input type="password" name="password" placeholder="Գաղտնաբառ" />
    <input type="password" name="conf_password" placeholder="Կրկնել գաղտնաբառը" />

    <button type="submit" name="btn_reg" value="btn">Գրանցվել</button>
    <a href="./login.php">Մուտք գործել</a>
  </form>

  <script>
    function toggleMarketSelect() {
      const role = document.getElementById("roleSelect").value;
      const marketBox = document.getElementById("marketBox");
      marketBox.style.display = (role === "farmer") ? "block" : "none";
    }
  </script>
</body>

</html>