$(() => {
  $(".remove_from_cart").on("click", function () {
    let product_id = $(this).closest(".item").data("product-id");

    $.ajax({
      url: "../../customer/controller/remove_from_cart.php",
      type: "POST",
      dataType: "json",
      data: {
        product_id,
        action: "remove_from_cart",
      },
      success(res) {
        if (res.status === "success") {
          $(".notification-container").show();
          $(".notification-text").text(res.message);

          // setTimeout(() => {
            location.reload();
          // }, 700);
        } else {
          $(".error").text(res.message);
          setTimeout(() => $(".error").text(""), 3000);
        }
      },
      error() {
        $(".error").text("Սերվերի սխալ");
        setTimeout(() => $(".error").text(""), 3000);
      },
    });
  });
});
