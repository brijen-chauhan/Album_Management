<?php 

include_once("../INCLUDE/connection.php");
include_once("../INCLUDE/functions_encryp.php");
include_once("json.php");

$arrResult = array();
$arrTemp = array();
$arrData = array();

if(isset($_REQUEST['id']) && $_REQUEST['id'] != "" ){

    $id    = ($_REQUEST['id']);

    $LoginQry = "
      SELECT id, name, email, contact, address, gender, STATUS 
        FROM user_master 
        WHERE id = '$id'
        
    ";

    $LoginRes = mysqli_query($con, $LoginQry);

    if(mysqli_num_rows($LoginRes) > 0){

        $UserData = mysqli_fetch_assoc($LoginRes);     

                  $arrData['id'] = $UserData['id'];
                $arrData['username'] =$UserData['name'];
                $arrData['email'] = $UserData['email'];
                $arrData['address'] = $UserData['address'];
                $arrData['contact'] = $UserData['contact'];
                $arrData['gender'] = $UserData['gender'];

                $arrTemp["status"] = 1;
                $arrTemp["msg"]    = "Successfully fatched user's data.";
                $arrTemp["data"]   = $arrData;

              
    } else {
        $arrTemp["status"] = 0;
        $arrTemp["msg"]    = "No user found with this id.";
        $arrTemp["data"]   = [];
    }
  $arrResult = $arrTemp;

                $json = new Services_JSON();
                echo $json->encode($arrResult);
                exit();
}



$Qry = "SELECT id, name, email, contact, address, gender, STATUS 
        FROM user_master ";

$Res = mysqli_query($con, $Qry);
 if(mysqli_num_rows($Res) > 0){

    while($Row = mysqli_fetch_assoc($Res)){
        $user=array();
            
                $user['id'] = $Row['id'];
                $user['username'] = $Row['name'];
                $user['email'] = $Row['email'];
                $user['address'] = $Row['address'];
                $user['contact'] = $Row['contact'];
                $user['gender'] = $Row['gender'];

        $arrData[]=$user;
    }

    $arrTemp["status"] = 1;
    $arrTemp["msg"]    = "User list fetched successfully.";
    $arrTemp["data"]   = $arrData;

}else{
    $arrTemp["status"] = 0;
    $arrTemp["msg"]    = "No users found.";
    $arrTemp["data"]   = [];
}

$arrResult = $arrTemp;

$json = new Services_JSON();
echo $json->encode($arrResult);

?>