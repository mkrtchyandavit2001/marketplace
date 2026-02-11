<?php

class RegistrationModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "marketplace");

        if ($this->conn->connect_error) {
            die("DB ERROR: " . $this->conn->connect_error);
        }
    }

    public function add_user($name, $email, $tel_number, $password, $role, $market_id)
    {
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        $query = $this->conn->prepare(
            "INSERT INTO users (name, email, tel_number, password, role, market_id)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $query->bind_param(
            "ssissi",
            $name,
            $email,
            $tel_number,
            $hashed_pass,
            $role,
            $market_id
        );

        return $query->execute();
    }

    public function check_email($email)
    {
        $query = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();
        $query->store_result();
        return $query->num_rows;
    }

    public function check_password($password)
    {
        $query = $this->conn->prepare("SELECT * FROM users");
        $query->execute();
        $result = $query->get_result();
        $user = $result->fetch_assoc();
        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }
        return null;
    }

    public function check_user($email, $password)
    {
        $query = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();

        $result = $query->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }

        return null;
    }

    public function get_markets()
    {
        $query = $this->conn->prepare("SELECT * FROM markets");
        $query->execute();
        return $query->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

$reg_model = new RegistrationModel();
