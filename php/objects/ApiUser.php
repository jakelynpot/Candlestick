<?php
class ApiUser {
    private $conn;
 
    public $ID;
    public $FirstName;
    public $LastName;
    public $Username;
    public $Password;
    public $Active;

    private function upsertData($query) {
        $stmt = $this->conn->prepare($query);

        $this->FirstName=htmlspecialchars(strip_tags($this->FirstName));
        $this->LastName=htmlspecialchars(strip_tags($this->LastName));
        $this->Username=htmlspecialchars(strip_tags($this->Username));
        $this->Password=htmlspecialchars(strip_tags($this->Password));
        $this->Active=htmlspecialchars(strip_tags($this->Active));

        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);

        $stmt->bindParam(":FirstName", $this->FirstName);
        $stmt->bindParam(":LastName", $this->LastName);
        $stmt->bindParam(":Username", $this->Username);
        $stmt->bindParam(":Password", $password_hash);
        $stmt->bindParam(":Active", $this->Active);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readOne() {
        $query =
        "
            SELECT *
            FROM `ApiUser`
            WHERE `Username` = :Username
            LIMIT 0, 1
        ";
    
        $stmt = $this->conn->prepare($query);
        $this->Username=htmlspecialchars(strip_tags($this->Username));
        $stmt->bindParam(":Username", $this->Username);

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
        $this->ID = $row["ID"];
        $this->FirstName = $row["FirstName"];
        $this->LastName = $row["LastName"];
        $this->Password = $row["Password"];
        $this->Active = $row["Active"];
    }

    public function create(){
        $query =
        "
            INSERT INTO `ApiUser`
            SET `FirstName` = :FirstName,
                `LastName` = :LastName,
                `Username` = :Username,
                `Password` = :Password,
                `Active` = :Active
        ";

        return upsertData(query);
    }

    public function update() {
        $query =
        "
            UPDATE `ApiUser`
            SET `FirstName` = :FirstName,
                `LastName` = :LastName,
                `Password` = :Password,
                `Active` = :Active
            WHERE `Username` = :Username
        ";

        return upsertData($query);
    }

    public function delete() {
        $query =
        "
            DELETE FROM `ApiUser`
            WHERE `Username` = :Username
        ";

        $stmt = $this->conn->prepare($query);
        $this->Username=htmlspecialchars(strip_tags($this->Username));
        $stmt->bindParam(":Username", $this->Username);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>