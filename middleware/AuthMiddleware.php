<?php

require './vendor/autoload.php';
include_once "./config/constants.php";


use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware {

    public static function verifyToken() {

        $headers = apache_request_headers();

        if(!isset($headers['Authorization'])){
            http_response_code(401);
            echo json_encode(["message" => "No Token Provided"]);
            exit;
        }

        $token = str_replace("Bearer ", "", $headers['Authorization']);

        try{
            $decoded = JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
            return $decoded;
        } catch(Exception $e){
            http_response_code(401);
            echo json_encode(["message" => "Invalid or Expired Token"]);
            exit;
        }
    }

}
?>
