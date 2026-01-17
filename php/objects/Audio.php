<?php
class Audio {
    private $conn;
 
    public $ID;
    public $AudioGuid;
    public $AudioType;
    public $PreachedOn;
    public $ServiceID;
    public $SortOrder;
    public $Preacher;
    public $Title;
    public $FilePath;
    public $Active;
    public $BookOfHebrews;
    public $BookOfJohn;

    private function upsertData($query) {
        $stmt = $this->conn->prepare($query);

        $this->AudioGuid=htmlspecialchars(strip_tags($this->AudioGuid));
        $this->AudioType=htmlspecialchars(strip_tags($this->AudioType));
        $this->PreachedOn=htmlspecialchars(strip_tags($this->PreachedOn));
        $this->ServiceID=htmlspecialchars(strip_tags($this->ServiceID));
        $this->SortOrder=htmlspecialchars(strip_tags($this->SortOrder));
        $this->Preacher=htmlspecialchars(strip_tags($this->Preacher));
        $this->Title=htmlspecialchars(strip_tags($this->Title));
        $this->FilePath=htmlspecialchars(strip_tags($this->FilePath));
        $this->Active=htmlspecialchars(strip_tags($this->Active));
        $this->BookOfHebrews=htmlspecialchars(strip_tags($this->BookOfHebrews));
        $this->BookOfJohn=htmlspecialchars(strip_tags($this->BookOfJohn));

        $stmt->bindParam(":AudioGuid", $this->AudioGuid);
        $stmt->bindParam(":AudioType", $this->AudioType);
        $stmt->bindParam(":PreachedOn", $this->PreachedOn);
        $stmt->bindParam(":ServiceID", $this->ServiceID);
        $stmt->bindParam(":SortOrder", $this->SortOrder);
        $stmt->bindParam(":Preacher", $this->Preacher);
        $stmt->bindParam(":Title", $this->Title);
        $stmt->bindParam(":FilePath", $this->FilePath);
        $stmt->bindParam(":Active", $this->Active);
        $stmt->bindParam(":BookOfHebrews", $this->BookOfHebrews);
        $stmt->bindParam(":BookOfJohn", $this->BookOfJohn);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function __construct($db) {
        $this->conn = $db;
    }

    public function validGuid($guid) {
        return !empty($guid) && preg_match("/^\{?[A-Z0-9]{8}-(?:[A-Z0-9]{4}-){3}[A-Z0-9]{12}\}?$/", $guid);
    }

    public function readOne() {
        $query =
        "
            SELECT *
            FROM `Audio`
            WHERE `AudioGuid` = :AudioGuid
            LIMIT 0, 1
        ";
    
        $stmt = $this->conn->prepare($query);
        $this->AudioGuid=htmlspecialchars(strip_tags($this->AudioGuid));
        $stmt->bindParam(":AudioGuid", $this->AudioGuid);

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
        $this->ID = $row["ID"];
        $this->AudioType = $row["AudioType"];
        $this->PreachedOn = $row["PreachedOn"];
        $this->ServiceID = $row["ServiceID"];
        $this->SortOrder = $row["SortOrder"];
        $this->Preacher = $row["Preacher"];
        $this->Title = $row["Title"];
        $this->FilePath = $row["FilePath"];
        $this->Active = $row["Active"];
        $this->BookOfHebrews = $row["BookOfHebrews"];
        $this->BookOfJohn = $row["BookOfJohn"];
    }

    public function create() {
        $query =
        "
            INSERT INTO `Audio`
            SET `AudioGuid` = :AudioGuid,
                `AudioType` = :AudioType,
                `PreachedOn` = :PreachedOn,
                `ServiceID` = :ServiceID,
                `SortOrder` = :SortOrder,
                `Preacher` = :Preacher,
                `Title` = :Title,
                `FilePath` = :FilePath,
                `Active` = :Active,
                `BookOfHebrews` = :BookOfHebrews,
                `BookOfJohn` = :BookOfJohn
        ";

        return upsertData($query);
    }

    public function update() {
        $query =
        "
            UPDATE `Audio`
            SET `AudioType` = :AudioType,
                `PreachedOn` = :PreachedOn,
                `ServiceID` = :ServiceID,
                `SortOrder` = :SortOrder,
                `Preacher` = :Preacher,
                `Title` = :Title,
                `FilePath` = :FilePath,
                `Active` = :Active,
                `BookOfHebrews` = :BookOfHebrews,
                `BookOfJohn` = :BookOfJohn
            WHERE `AudioGuid` = :AudioGuid
        ";

        return upsertData($query);
    }

    public function delete() {
        $query =
        "
            DELETE FROM `Audio`
            WHERE `AudioGuid` = :AudioGuid
        ";

        $stmt = $this->conn->prepare($query);
        $this->AudioGuid=htmlspecialchars(strip_tags($this->AudioGuid));
        $stmt->bindParam(":AudioGuid", $this->AudioGuid);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>