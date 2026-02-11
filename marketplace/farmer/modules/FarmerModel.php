<?php

class FarmerModel
{
    public $conn;
    public function __construct()
    {
        $this->conn = mysqli_connect("localhost", "root", "", "marketplace");
        if ($this->conn->error) {
            echo $this->conn->error;
            die;
        }
    }
    public function __destruct()
    {
        mysqli_close($this->conn);
    }
    public function add_product($user_id, $title, $description, $price, $quantity, $image)
    {
        $query = $this->conn->prepare("INSERT INTO products (user_id, title, description, price, quantity, image) VALUES(?, ?, ?, ?, ?, ?)");
        $query->bind_param("issiis", $user_id, $title, $description, $price, $quantity, $image);
        return $query->execute();
    }

    public function get_productes($user_id) {
    $query = $this->conn->prepare("SELECT * FROM products WHERE user_id = ?");
    $query->bind_param("i", $user_id);
    $query->execute();
    $res = $query->get_result();
    return $res->fetch_all(MYSQLI_ASSOC);
}

}

$farmer_model = new FarmerModel();
