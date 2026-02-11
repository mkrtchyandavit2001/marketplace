$(() => {
  $(".add_to_cart").on("click", function () {
    let product = $(this).closest(".item");

    // let product_id = product.attr("id");
    let product_id = $(this).closest('.item').data('product-id');
    let price = parseFloat(product.find(".price").text().trim().replace(/\D/g, ""));
    let quantity = parseFloat(product.find(".quantity").text().trim());
    

    $.ajax({
      url: "../../customer/controller/add_in_cart.php",
      method: "POST",
      dataType: "json",
      data: {
        product_id,
        price,
        quantity,
        action: "add_in_cart",
      },
      success: function (res) {
        if (res.status === "success") {
          location.reload();
          $(".notification-container").show();

          $(".notification-text").text(res.message);
          setTimeout(() => {
            $(".notification-text").text("");
          }, 3000);
        } else {
          $(".error").text(res.message);
          setTimeout(() => {
            $(".error").text("");
          }, 3000);
        }
      },
      error: function (error) {
        $(".error").text(error.message);
        setTimeout(() => {
          $(".error").text("");
        }, 3000);
      },
    });
  });
});
