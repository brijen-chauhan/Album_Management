<?php 

include_once("../INCLUDE/connection.php");
include_once("../INCLUDE/functions_encryp.php");
include_once("json.php");

$arrResult = array();
$arrTemp = array();
$user = array();


/* ---------------------------------------------------
   FETCH SPECIFIC COMPETITION BY ID
--------------------------------------------------- */
if(isset($_REQUEST['competition_id']) && $_REQUEST['competition_id'] != "" ){

    $id = ($_REQUEST['competition_id']);

    $LoginQry = "
        SELECT 
            c.competition_id,
            c.title,
            c.description,
            c.date,
            c.is_published,
            ce.user_id,
            ce.photo_path
        FROM competitions c
        JOIN competition_entries ce 
            ON c.competition_id = ce.competition_id
        WHERE c.competition_id = '$id'
    ";

    $LoginRes = mysqli_query($con, $LoginQry);

    if(mysqli_num_rows($LoginRes) > 0){

        $Row = mysqli_fetch_assoc($LoginRes);     

        $user['competition_id'] = $Row['competition_id'];
        $user['title'] = $Row['title'];
        $user['description'] = $Row['description'];
        $user['date'] = $Row['date'];
        $user['is_published'] = $Row['is_published'];
        $user['user_id'] = $Row['user_id'];
        $user['photo_path'] = $Row['photo_path'];

        $arrTemp["is_published"] = 1;
        $arrTemp["msg"] = "Successfully fetched data.";
        $arrTemp["data"] = $user;

    } else {
        $arrTemp["is_published"] = 0;
        $arrTemp["msg"] = "No competition found with this id.";
        $arrTemp["data"] = [];
    }

    $arrResult = $arrTemp;

    $json = new Services_JSON();
    echo $json->encode($arrResult);
    exit();
}



/* ---------------------------------------------------
   FETCH ALL COMPETITIONS
--------------------------------------------------- */

$Qry = "
    SELECT 
        c.competition_id,
        c.title,
        c.description,
        c.date,
        c.is_published,
        ce.user_id,
        ce.photo_path
    FROM competitions c
    JOIN competition_entries ce 
        ON c.competition_id = ce.competition_id
";

$Res = mysqli_query($con, $Qry);

$allUsers = array();

if(mysqli_num_rows($Res) > 0){

    while($Row = mysqli_fetch_assoc($Res)){

        $user = array();
        $user['competition_id'] = $Row['competition_id'];
        $user['title'] = $Row['title'];
        $user['description'] = $Row['description'];
        $user['date'] = $Row['date'];
        $user['is_published'] = $Row['is_published'];
        $user['user_id'] = $Row['user_id'];
        $user['photo_path'] = $Row['photo_path'];

        $allUsers[] = $user;   // FIXED (you wrote $user[] = $user;)
    }

    $arrTemp["is_published"] = 1;
    $arrTemp["msg"] = "Competition list fetched successfully.";
    $arrTemp["data"] = $allUsers;

} else {
    $arrTemp["is_published"] = 0;
    $arrTemp["msg"] = "No competitions found.";
    $arrTemp["data"] = [];
}

$arrResult = $arrTemp;

$json = new Services_JSON();
echo $json->encode($arrResult);

?>
