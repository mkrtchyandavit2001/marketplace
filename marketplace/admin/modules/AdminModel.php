<?php
class AdminModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = mysqli_connect("localhost", "root", "", "marketplace");
        if (!$this->conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }

    public function __destruct()
    {
        mysqli_close($this->conn);
    }

    public function add_market($name, $location, $contact_info, $img)
    {
        $query = $this->conn->prepare("INSERT INTO markets(name, location, contact_info, img) VALUES(?, ?, ?, ?)");
        $query->bind_param("ssss", $name, $location, $contact_info, $img);
        return $query->execute();
    }

    public function get_members()
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE role='customer' OR role='farmer'");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_market($market_id)
    {
        $stmt = $this->conn->prepare("SELECT name FROM markets WHERE id=?");
        $stmt->bind_param("i", $market_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function get_products($user_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_all_markets(){
        $stmt = $this->conn->prepare("SELECT * FROM markets");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

$adminModel = new AdminModel();
