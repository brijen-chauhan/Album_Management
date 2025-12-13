<?php 

include_once("../INCLUDE/connection.php");
include_once("../INCLUDE/functions_encryp.php");
include_once("json.php");

$arrResult = array();
$arrTemp = array();
$arrData = array();


/* ---------------------------------------------------
   FETCH ALBUMS GROUPED WITH PHOTOS (BY USER)
--------------------------------------------------- */
if(isset($_REQUEST['user_id']) && $_REQUEST['user_id'] != "" ){

    $id = $_REQUEST['user_id'];

    $Qry = "
        SELECT 
            a.album_id,
            a.album_name,
            a.user_id,
            p.photo_id,
            p.photo_path
        FROM albums a
        LEFT JOIN photos p 
            ON a.album_id = p.album_id
        WHERE a.user_id = '$id'
        ORDER BY a.album_id
    ";

    $Res = mysqli_query($con, $Qry);

    if(mysqli_num_rows($Res) > 0){

        $albums = [];

        while($Row = mysqli_fetch_assoc($Res)){

            $albumID = $Row['album_id'];

            // If album not already inserted, create it
            if(!isset($albums[$albumID])){
                $albums[$albumID] = [
                    "album_id"   => $Row['album_id'],
                    "album_name" => $Row['album_name'],
                    "user_id"    => $Row['user_id'],
                    "photos"     => []
                ];
            }

            // If photo exists, push into photos array
            if($Row['photo_id'] != NULL){
                $albums[$albumID]["photos"][] = [
                    "photo_id"   => $Row['photo_id'],
                    "photo_path" => $Row['photo_path']
                ];
            }

        }

        $arrTemp["msg"]  = "Successfully fetched albums with photos.";
        $arrTemp["data"] = array_values($albums); // reset array keys

    } else {
        $arrTemp["msg"]  = "No albums found for this user.";
        $arrTemp["data"] = [];
    }

    $arrResult = $arrTemp;
    $json = new Services_JSON();
    echo $json->encode($arrResult);
    exit();
}



/* ---------------------------------------------------
   FETCH ALL ALBUMS + PHOTOS GROUPED
--------------------------------------------------- */

$Qry = "
    SELECT 
        a.album_id,
        a.album_name,
        a.user_id,
        p.photo_id,
        p.photo_path
    FROM albums a
    LEFT JOIN photos p ON a.album_id = p.album_id
    ORDER BY a.album_id
";

$Res = mysqli_query($con, $Qry);

if(mysqli_num_rows($Res) > 0){

    $albums = [];

    while($Row = mysqli_fetch_assoc($Res)){

        $albumID = $Row['album_id'];

        if(!isset($albums[$albumID])){
            $albums[$albumID] = [
                "album_id"   => $Row['album_id'],
                "album_name" => $Row['album_name'],
                "user_id"    => $Row['user_id'],
                "photos"     => []
            ];
        }

        if($Row['photo_id'] != NULL){
            $albums[$albumID]["photos"][] = [
                "photo_id"   => $Row['photo_id'],
                "photo_path" => $Row['photo_path']
            ];
        }
    }

    $arrTemp["msg"]  = "Album + photo list fetched successfully.";
    $arrTemp["data"] = array_values($albums);
}

$arrResult = $arrTemp;

$json = new Services_JSON();
echo $json->encode($arrResult);

?>
