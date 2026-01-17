<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../database.php";
include_once "../objects/ApiUser.php";

$db = new Database();
$db->exec("set names utf8");
$apiUser = new ApiUser($db);

$request_method = $_SERVER["REQUEST_METHOD"];

if ($request_method == "GET") {
    if (isset($_GET["Username"])) {
        $apiUser->Username = $_GET["Username"];
        $apiUser->readOne();

        if ($apiUser->ID != null) {
            http_response_code(200);
            echo json_encode((array) $apiUser);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "API user not found."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Username is required."));
    }
} elseif ($request_method == "POST") {
    $data = json_decode(file_get_contents("php://input"));
    if (
        !empty($data->FirstName) &&
        !empty($data->LastName) &&
        !empty($data->Username) &&
        !empty($data->Password) &&
        !empty($data->Active)
    ) {
        $apiUser->FirstName = $data->FirstName;
        $apiUser->LastName = $data->LastName;
        $apiUser->Username = $data->Username;
        $apiUser->Password = $data->Password;
        $apiUser->Active = $data->Active;
     
        if ($apiUser->create()) {
            http_response_code(201);
            echo json_encode(array("message" => "API user was created."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to create API user."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Unable to create API user. Data is incomplete."));
    }
} elseif ($request_method == "PUT") {
    $data = json_decode(file_get_contents("php://input"));
    if (!empty($data->Username)) {
        $apiUser->Username = $data->Username;
        $apiUser->readOne();

        if (!empty($data->FirstName)) {
            $apiUser->FirstName = $data->FirstName;
        }
        if (!empty($data->LastName)) {
            $apiUser->LastName = $data->LastName;
        }
        if (!empty($data->Password)) {
            $apiUser->Password = $data->Password;
        }
        if (!empty($data->Active)) {
            $apiUser->Active = $data->Active;
        }

        if ($apiUser->update()) {
            http_response_code(200);
            echo json_encode(array("message" => "API user was updated."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to update API user."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Username is required."));
    }
} elseif ($request_method == "DELETE") {
    $data = json_decode(file_get_contents("php://input"));
    if (!empty($data->Username)) {
        $apiUser->Username = $data->Username;

        if ($apiUser->delete()) {
            http_response_code(200);
            echo json_encode(array("message" => "API user was deleted."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to delete API user."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Username is required."));
    }
}
?>