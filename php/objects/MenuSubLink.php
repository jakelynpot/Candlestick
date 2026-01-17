<?php
class MenuSubLink{
    private $conn;
 
    public $menuSubLink_ID;
    public $menuSubLink_AbsolutePath;
    public $menuSubLink_HRef;
    public $menuSubLink_DisplayText;
    public $menuSubLink_NewWindow;
    public $menuSubLink_SortOrder;
    public $menuSubLink_Active;
    public $menuSubLink_Mobile;
    public $menuSubLink_Desktop;
    public $menuSubLink_MenuHeadLinkID;

    public function __construct($db){
        $this->conn = $db;
    }

    public function read($menuHeadLink_ID = null, $desktop = null, $mobile = null, $active = 1){
        $query =
        "
            SELECT *
            FROM `MenuSubLink`
            WHERE `Active` = $active
                {0}
                {1}
                {2}
            ORDER BY `SortOrder`
        ";

        if ($menuHeadLink_ID != null) {
            $query = str_replace("{0}", "AND `MenuHeadLinkID` = $menuHeadLink_ID", $query);
        } else {
            $query = str_replace("{0}", "", $query);
        }
        if ($desktop != null) {
            $query = str_replace("{1}", "AND `Desktop` = $desktop", $query);
        } else {
            $query = str_replace("{1}", "", $query);
        }
        if ($mobile != null) {
            $query = str_replace("{2}", "AND `Mobile` = $mobile", $query);
        } else {
            $query = str_replace("{2}", "", $query);
        }
     
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
     
        return $stmt;
    }
}
?>