<?php

class User {
    private $conn;
    private $table_name = "users";


    public $username;
    public $password;
    public $email;
    public $role;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    username = :username,
                    password = :password,
                    email = :email,
                    role = :role";

        $stmt = $this->conn->getConnection()->prepare($query);

        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));

        $stmt->bindParam(':username', $this->username);
        $password_hash = password_hash($this->password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':role', $this->role);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT
                    username, email, role, created_at
                  FROM
                    " . $this->table_name . ";";
        $stmt = $this->conn->getConnection()->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function readOne() {
        $query = "SELECT
                    username, password, email, role, created_at
                  FROM
                    " . $this->table_name . "
                                      WHERE
                                      username = ?
                                    LIMIT
                                      0,1";
                  
                          $stmt = $this->conn->getConnection()->prepare($query);
                          $stmt->bindParam(1, $this->username);        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->username = $row['username'];
            $this->password = $row['password'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE
                    " . $this->table_name . "
                  SET
                    email = :email,
                    role = :role";

        if (!empty($this->password)) {
            $query .= ", password = :password";
        }

        $query .= " WHERE username = :username";

        $stmt = $this->conn->getConnection()->prepare($query);

        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));

        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':role', $this->role);

        if (!empty($this->password)) {
            $password_hash = password_hash($this->password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $password_hash);
        }
        $stmt->bindParam(':username', $this->username);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE username = ?";
        $stmt = $this->conn->getConnection()->prepare($query);

        $this->username = htmlspecialchars(strip_tags($this->username));
        $stmt->bindParam(1, $this->username);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function findByUsername($username) {
        $query = "SELECT
                    id, username, password, role
                  FROM
                    " . $this->table_name . "
                  WHERE
                    username = ?
                  LIMIT
                    0,1";

        $result = $this->conn->query($query, [$username]);
        return $result ? $result[0] : null;
    }

    public function findById($id) {
        $query = "SELECT
                    id, username, password, role
                  FROM
                    " . $this->table_name . "
                  WHERE
                    id = ?
                  LIMIT
                    0,1";

        $result = $this->conn->query($query, [$id]);
        return $result ? $result[0] : null;
    }
}
?>