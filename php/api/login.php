<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../database.php";
include_once "../objects/ApiUser.php";
include_once "../config.php";
include_once "../libs/php-jwt-master/src/BeforeValidException.php";
include_once "../libs/php-jwt-master/src/ExpiredException.php";
include_once "../libs/php-jwt-master/src/SignatureInvalidException.php";
include_once "../libs/php-jwt-master/src/JWT.php";
use \Firebase\JWT\JWT;

$db = new Database();
$db->exec("set names utf8");
$apiUser = new ApiUser($db);

$data = json_decode(file_get_contents("php://input"));

$apiUser->Username = $data->Username;
$apiUser->readOne();

if ($apiUser->ID != null && $apiUser->Active == 1 && password_verify($data->Password, $apiUser->Password)) {
    $token = array(
       "iss" => $iss,
       "iat" => $iat,
       "data" => array(
           "ID" => $apiUser->ID,
           "FirstName" => $apiUser->FirstName,
           "LastName" => $apiUser->LastName,
           "Username" => $apiUser->Username
       )
    );

    http_response_code(200);
    $jwt = JWT::encode($token, $key, "HS256");
    echo json_encode(array("message" => "Successful login.", "jwt" => $jwt));
} else {
    http_response_code(401);
    echo json_encode(array("message" => "Login failed."));
}
?>