<?php 

ini_set('display_errors', 1);
error_reporting(E_ALL);

include ("../INCLUDE/connection.php");
include ("../INCLUDE/functions_encryp.php");
include ("json.php");

$arrResult = [];
$arrData   = [];

if(!empty($_REQUEST['email']) && !empty($_REQUEST['password'])){
    
    $email = $con->real_escape_string($_REQUEST['email']);
    $pass  = $con->real_escape_string($_REQUEST['password']);

    $stmt = $con->prepare("SELECT * FROM user_master WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $UserData = $res->fetch_assoc();

        $arrData = [
            "user_id"  => $UserData['id'],
            "name"     => setDisplay($UserData['name']),
            "email"    => $UserData['email'],
            "contact"  => $UserData['contact'] ?? "",
            "gender"   => $UserData['gender'],
            "address"  => $UserData['address'],
            "password" => $UserData['password'],
        ];

        $arrResult = [
            "status" => 1,
            "msg" => "Login successful.",
            "data" => $arrData
        ];

    } else {
        $arrResult = [
            "status" => 0,
            "msg" => "Invalid username or password.",
            "data" => []
        ];
    }

} else {
    $arrResult = [
        "status" => 0,
        "msg" => "Email and password required.",
        "data" => []
    ];
}

$json = new Services_JSON();
$output = $json->encode($arrResult);
echo $output;

?>
