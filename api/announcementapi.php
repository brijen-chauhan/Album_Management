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
      SELECT id, content, created_at
        FROM announcements
        WHERE id = '$id'
        
    ";

    $LoginRes = mysqli_query($con, $LoginQry);

    if(mysqli_num_rows($LoginRes) > 0){

        $UserData = mysqli_fetch_assoc($LoginRes);     

                  $arrData['id'] = $UserData['id'];
                $arrData['content'] =$UserData['content'];
                $arrData['created_at'] = $UserData['created_at'];
               

               
                $arrTemp["msg"]    = "Successfully fatched user's data.";
                $arrTemp["data"]   = $arrData;

              
    } 
  $arrResult = $arrTemp;

                $json = new Services_JSON();
                echo $json->encode($arrResult);
                exit();
}



$Qry = "SELECT id, content, created_at
        FROM announcements ";

$Res = mysqli_query($con, $Qry);
 if(mysqli_num_rows($Res) > 0){

    while($Row = mysqli_fetch_assoc($Res)){
        $user=array();
            
                $user['id'] = $Row['id'];
                $user['content'] = $Row['content'];
                $user['created_at'] = $Row['created_at'];
               
       
    }

  
    $arrTemp["msg"]    = "User list fetched successfully.";
    $arrTemp["data"]   = $arrData;

}

$arrResult = $arrTemp;

$json = new Services_JSON();
echo $json->encode($arrResult);

?>