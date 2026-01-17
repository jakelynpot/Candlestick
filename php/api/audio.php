<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once "../database.php";
include_once "../objects/Audio.php";

$db = new Database();
$db->exec("set names utf8");
$audio = new Audio($db);

$request_method = $_SERVER["REQUEST_METHOD"];

if ($request_method == "GET") {
    if (isset($_GET["AudioGuid"]) && $audio.validGuid($_GET["AudioGuid"])) {
        $audio->AudioGuid = $_GET["AudioGuid"];
        $audio->readOne();

        if ($audio->ID != null) {
            http_response_code(200);
            echo json_encode((array) $audio);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Audio record not found."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Valid AudioGuid is required."));
    }
} elseif ($request_method == "POST") {
    $data = json_decode(file_get_contents("php://input"));
    if (
        $audio.validGuid($data->AudioGuid) &&
        !empty($data->AudioType) &&
        !empty($data->PreachedOn) &&
        !empty($data->ServiceID) &&
        !empty($data->SortOrder) &&
        !empty($data->Preacher) &&
        !empty($data->Title) &&
        !empty($data->FilePath) &&
        !empty($data->Active) &&
        !empty($data->BookOfHebrews) &&
        !empty($data->BookOfJohn)
    ) {
        $audio->AudioGuid = $data->AudioGuid;
        $audio->AudioType = $data->AudioType;
        $audio->PreachedOn = $data->PreachedOn;
        $audio->ServiceID = $data->ServiceID;
        $audio->SortOrder = $data->SortOrder;
        $audio->Preacher = $data->Preacher;
        $audio->Title = $data->Title;
        $audio->FilePath = $data->FilePath;
        $audio->Active = $data->Active;
        $audio->BookOfHebrews = $data->BookOfHebrews;
        $audio->BookOfJohn = $data->BookOfJohn;
     
        if ($audio->create()) {
            http_response_code(201);
            echo json_encode(array("message" => "Audio record was created."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to create audio record."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Unable to create audio record. Data is incomplete."));
    }
} elseif ($request_method == "PUT") {
    $data = json_decode(file_get_contents("php://input"));
    if ($audio.validGuid($data->AudioGuid)) {
        $audio->AudioGuid = $data->AudioGuid;
        $audio->readOne();

        if (!empty($data->AudioType)) {
            $audio->AudioType = $data->AudioType;
        }
        if (!empty($data->PreachedOn)) {
            $audio->PreachedOn = $data->PreachedOn;
        }
        if (!empty($data->ServiceID)) {
            $audio->ServiceID = $data->ServiceID;
        }
        if (!empty($data->SortOrder)) {
            $audio->SortOrder = $data->SortOrder;
        }
        if (!empty($data->Preacher)) {
            $audio->Preacher = $data->Preacher;
        }
        if (!empty($data->Title)) {
            $audio->Title = $data->Title;
        }
        if (!empty($data->FilePath)) {
            $audio->FilePath = $data->FilePath;
        }
        if (!empty($data->Active)) {
            $audio->Active = $data->Active;
        }
        if (!empty($data->BookOfHebrews)) {
            $audio->BookOfHebrews = $data->BookOfHebrews;
        }
        if (!empty($data->BookOfJohn)) {
            $audio->BookOfJohn = $data->BookOfJohn;
        }

        if ($audio->update()) {
            http_response_code(200);
            echo json_encode(array("message" => "Audio record was updated."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to update audio record."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Valid AudioGuid is required."));
    }
} elseif ($request_method == "DELETE") {
    $data = json_decode(file_get_contents("php://input"));
    if ($audio.validGuid($data->AudioGuid)) {
        $audio->AudioGuid = $data->AudioGuid;

        if ($audio->delete()) {
            http_response_code(200);
            echo json_encode(array("message" => "Audio record was deleted."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to delete audio record."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Valid AudioGuid is required."));
    }
}
?>