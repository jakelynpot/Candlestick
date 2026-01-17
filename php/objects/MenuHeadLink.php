<?php
class MenuHeadLink{
    private $conn;
 
    public $menuHeadLink_ID;
    public $menuHeadLink_AbsolutePath;
    public $menuHeadLink_HRef;
    public $menuHeadLink_DisplayText;
    public $menuHeadLink_NewWindow;
    public $menuHeadLink_SortOrder;
    public $menuHeadLink_Active;
    public $menuHeadLink_Mobile;
    public $menuHeadLink_Desktop;

    public function __construct($db){
        $this->conn = $db;
    }

    public function read($desktop = null, $mobile = null, $active = 1){
        $query =
        "
            SELECT *
            FROM `MenuHeadLink`
            WHERE `Active` = $active
                {0}
                {1}
            ORDER BY `SortOrder`
        ";
    
        if ($desktop != null) {
            $query = str_replace("{0}", "AND `Desktop` = $desktop", $query);
        } else {
            $query = str_replace("{0}", "", $query);
        }
        if ($mobile != null) {
            $query = str_replace("{1}", "AND `Mobile` = $mobile", $query);
        } else {
            $query = str_replace("{1}", "", $query);
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
     
        return $stmt;
    }
}
?>