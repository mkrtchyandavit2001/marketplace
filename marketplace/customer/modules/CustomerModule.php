<?php

class Model
{

    public $connect;
    public function __construct()
    {
        $this->connect = new mysqli("localhost", "root", "", "marketplace");
        if ($this->connect->connect_error) {
            die("Connection failed: " . $this->connect->connect_error);
        }
    }

    public function __destruct()
    {
        $this->connect->close();
    }

    public function get_markets()
    {
        $query = "SELECT * FROM markets";
        $res = mysqli_query($this->connect, $query);
        return mysqli_fetch_all($res, MYSQLI_ASSOC);
    }

    public function get_fermers_by_market($market_id)
    {
        $stmt = $this->connect->prepare("SELECT users.* FROM users INNER JOIN markets ON users.market_id = markets.id WHERE users.market_id = ?");
        $stmt->bind_param("i", $market_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_fermers()
    {
        $stmt = $this->connect->prepare("
        SELECT users.*, markets.name AS market_name
        FROM users 
        INNER JOIN markets ON users.market_id = markets.id
        WHERE users.role = 'farmer'
    ");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }


    public function get_products($user_id)
    {
        $stmt = $this->connect->prepare("SELECT * FROM products WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_all_products()
    {
        $stmt = $this->connect->prepare("SELECT products.*, users.name FROM products INNER JOIN users ON products.user_id = users.id");
        // $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function add_to_cart($customer_id, $product_id)
    {
        $check = $this->connect->prepare("SELECT quantity FROM cart WHERE customer_id=? AND product_id=?");
        $check->bind_param("ii", $customer_id, $product_id);
        $check->execute();
        $cartResult = $check->get_result()->fetch_assoc();

        $getProduct = $this->connect->prepare("SELECT quantity, price FROM products WHERE id=?");
        $getProduct->bind_param("i", $product_id);
        $getProduct->execute();
        $product = $getProduct->get_result()->fetch_assoc();

        $stock_qty = (int)$product["quantity"];
        $price     = (int)$product["price"];

        if ($cartResult) {
            $cart_qty = (int)$cartResult["quantity"];

            if ($cart_qty >= $stock_qty) {
                return [
                    "status" => "error",
                    "message" => "Պաշարը սպառված է, այլևս չի կարող ավելացվել:"
                ];
            }

            $new_qty = $cart_qty + 1;
            $total_price = $new_qty * $price;

            $update = $this->connect->prepare("
            UPDATE cart SET quantity=?, total_price=? 
            WHERE customer_id=? AND product_id=?
        ");
            $update->bind_param("iiii", $new_qty, $total_price, $customer_id, $product_id);
            $update->execute();

            return [
                "status" => "success",
                "message" => "Քանակը ավելացվեց:"
            ];
        }

        $quantity = 1;
        $total_price = $price * $quantity;

        $insert = $this->connect->prepare("
        INSERT INTO cart (customer_id, product_id, quantity, total_price) 
        VALUES(?, ?, ?, ?)
    ");
        $insert->bind_param("iiii", $customer_id, $product_id, $quantity, $total_price);
        $insert->execute();

        return [
            "status" => "success",
            "message" => "Ապրանքը ավելացվեց զամբյուղ:"
        ];
    }

    public function add_in_cart($customer_id, $product_id)
    {
        if (!$customer_id || !$product_id) {
            return [
                "status" => "error",
                "message" => "Անվավեր տվյալներ։"
            ];
        }

        $check = $this->connect->prepare("
        SELECT quantity 
        FROM cart 
        WHERE customer_id=? AND product_id=?
    ");
        $check->bind_param("ii", $customer_id, $product_id);
        $check->execute();
        $cartResult = $check->get_result()->fetch_assoc();

        $getProduct = $this->connect->prepare("
        SELECT quantity, price 
        FROM products 
        WHERE id=?
    ");
        $getProduct->bind_param("i", $product_id);
        $getProduct->execute();
        $product = $getProduct->get_result()->fetch_assoc();

        if (!$product) {
            return [
                "status" => "error",
                "message" => "Ապրանքը չի գտնվել։"
            ];
        }

        $stock_qty = (int)$product["quantity"];
        $price     = (int)$product["price"];

        if ($cartResult) {
            $cart_qty = (int)$cartResult["quantity"];

            if ($cart_qty >= $stock_qty) {
                return [
                    "status" => "error",
                    "message" => "Պաշարը սպառված է, այլևս չի կարող ավելացվել:"
                ];
            }

            $new_qty = $cart_qty + 1;
            $total_price = $new_qty * $price;

            $update = $this->connect->prepare("
            UPDATE cart SET quantity=?, total_price=? 
            WHERE customer_id=? AND product_id=?
        ");
            $update->bind_param("iiii", $new_qty, $total_price, $customer_id, $product_id);
            $update->execute();

            return [
                "status" => "success",
                "message" => "Քանակը ավելացվեց:"
            ];
        }

        $quantity = 1;
        $total_price = $price * $quantity;

        $insert = $this->connect->prepare("
        INSERT INTO cart (customer_id, product_id, quantity, total_price) 
        VALUES(?, ?, ?, ?)
    ");
        $insert->bind_param("iiii", $customer_id, $product_id, $quantity, $total_price);
        $insert->execute();

        return [
            "status" => "success",
            "message" => "Ապրանքը ավելացվեց զամբյուղ:"
        ];
    }


    public function remove_from_cart($customer_id, $product_id)
    {
        $check = $this->connect->prepare("
        SELECT quantity 
        FROM cart 
        WHERE customer_id=? AND product_id=?
    ");
        $check->bind_param("ii", $customer_id, $product_id);
        $check->execute();
        $cartResult = $check->get_result()->fetch_assoc();

        if (!$cartResult) {
            return [
                "status" => "error",
                "message" => "Ապրանքը զամբյուղում չկա:"
            ];
        }

        $cart_qty = (int)$cartResult["quantity"];

        if ($cart_qty <= 1) {
            $delete = $this->connect->prepare("
            DELETE FROM cart 
            WHERE customer_id=? AND product_id=?
        ");
            $delete->bind_param("ii", $customer_id, $product_id);
            $delete->execute();

            return [
                "status" => "success",
                "message" => "Ապրանքը հեռացվեց զամբյուղից:"
            ];
        }

        $getProduct = $this->connect->prepare("
        SELECT price 
        FROM products 
        WHERE id=?
    ");
        $getProduct->bind_param("i", $product_id);
        $getProduct->execute();
        $product = $getProduct->get_result()->fetch_assoc();

        $price = (int)$product["price"];
        $new_qty = $cart_qty - 1;
        $total_price = $new_qty * $price;

        $update = $this->connect->prepare("
        UPDATE cart 
        SET quantity=?, total_price=? 
        WHERE customer_id=? AND product_id=?
    ");
        $update->bind_param("iiii", $new_qty, $total_price, $customer_id, $product_id);
        $update->execute();

        return [
            "status" => "success",
            "message" => "Քանակը նվազեցվեց:"
        ];
    }


    public function get_carts_product($user_id)
    {
        $stmt = $this->connect->prepare("SELECT * FROM products JOIN cart ON products.id = cart.product_id AND customer_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_user($user_id)
    {
        $stmt = $this->connect->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_orders($user_id)
    {
        $stmt = $this->connect->prepare("SELECT * FROM orders WHERE $user_id = customer_id");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}


$model = new Model();
