$(() => {
    $(".delete_btn").on("click", function() {
    let product = $(this).closest(".item");
    let product_id = product.attr("id");

    $.ajax({
        url: "../../farmer/controller/delete.php",
        method: "DELETE", 
        dataType: "json",
        data: {
            product_id,
            action: "delete"
        },
        success: function (res){
            if(res.status === "success"){
                location.reload();
                $()
            }
        }
    })
    })
})