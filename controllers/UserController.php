<?php
require './vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
include_once "./models/User.php";
include_once "./config/constants.php";


class UserController {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function register($data){

        if(!isset($data->name) || !isset($data->email) || !isset($data->password)){
            http_response_code(400);
            return ["message" => "All fields are required"];
        }

        $user = new User($this->db);

        $user->name = $data->name;
        $user->email = $data->email;
        $user->password = password_hash($data->password, PASSWORD_BCRYPT);

        if($user->register()){
            http_response_code(201);
            return ["message" => "User Registered Successfully"];
        }else{
            http_response_code(500);
            return ["message" => "Failed to register user"];
        }
    }

    public function login($data){

    if(!isset($data->email) || !isset($data->password)){
        http_response_code(400);
        return ["message" => "Email and Password required"];
    }

    $user = new User($this->db);
    $user->email = $data->email;

    $stmt = $user->login();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$result){
        http_response_code(404);
        return ["message" => "User not found"];
    }

    if(!password_verify($data->password, $result['password'])){
        http_response_code(401);
        return ["message" => "Invalid password"];
    }

    // Create JWT Token
$payload = [
    "id" => $result['id'],
    "email" => $result['email'],
    "role" => $result['role'],
    "time" => time()
];

$jwt = JWT::encode($payload, JWT_SECRET, 'HS256');

return [
    "message" => "Login Successful",
    "token" => $jwt
];

    }

}
?>
