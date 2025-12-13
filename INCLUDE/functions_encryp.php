<?php
/*AES ENCRYPT DECRYPT FUNCTION FOR API CALL START */
function AES_Encode($plain_text)
{
    global $key;
    return base64_encode(openssl_encrypt($plain_text, "aes-256-cbc", $key, true, str_repeat(chr(0), 16)));
}

function AES_Decode($base64_text)
{
   global $key;
   return openssl_decrypt(base64_decode($base64_text), "aes-256-cbc", $key, true, str_repeat(chr(0), 16));
}
/*AES ENCRYPT DECRYPT FUNCTION FOR API CALL END */



function getCmsPageList()
{
	global $SITE_URL_front,$con;
	
	$arrVideoData = array();
	$arrTempVideo = array();
	
	$qryVideo = "SELECT * FROM content where parentid=0 order by sorder asc"; 
	
    $rsVideo=mysqli_query($con,$qryVideo) or mysqli_error($con);      
    while($rwVideo=mysqli_fetch_assoc($rsVideo))
	{
		$arrTempVideo["id"] = $rwVideo["id"];
		$arrTempVideo["page_title"] = $rwVideo["page_name"];
		$arrTempVideo["page_name"] = $rwVideo["file_name"];	
		$arrTempVideo["page_content"] = $rwVideo["content"];		
		$arrTempVideo["page_link"] = $SITE_URL_front.str_replace(".php",".html",$rwVideo["file_name"]);		
		$arrTempVideo["subpages"] = getsubCmsPageList($rwVideo["id"]);
		$arrVideoData[] = $arrTempVideo;
	}
	
	return $arrVideoData;
}

function getsubCmsPageList($id) {
    global $SITE_URL_front,$con;

    $arrVideoData = array();
    $arrTempVideo = array();

    $qryVideo = "SELECT * FROM content where parentid=".$id." order by sorder asc";

    $rsVideo = mysqli_query($con,$qryVideo) or mysqli_error($con);
    while ($rwVideo = mysqli_fetch_assoc($rsVideo)) {
        $arrTempVideo["id"] = $rwVideo["id"];
        $arrTempVideo["page_title"] = $rwVideo["page_name"];
        $arrTempVideo["page_name"] = $rwVideo["file_name"];
        $arrTempVideo["page_content"] = $rwVideo["content"];
        $arrTempVideo["page_link"] = $SITE_URL_front . str_replace(".php", ".html", $rwVideo["file_name"]);
        $arrVideoData[] = $arrTempVideo;
    }

    return $arrVideoData;
}

function getCMS($pgName)
{
	global $SITE_URL,$con;
    $seleInData = "SELECT * FROM content WHERE LOWER(page_name)='".strtolower($pgName)."'";      
    $rsInData=mysqli_query($con,$seleInData) or mysqli_error($con);      
    $rwData=mysqli_fetch_array($rsInData);
	
	$cms_page_id = $rwData["id"];
	
	$arrImages = array();
	$selImages = "SELECT * FROM content_images WHERE cms_page_id='".$cms_page_id."'";      	
    $rsImages=mysqli_query($con,$selImages) or mysqli_error($con);      
    while($rwImages=mysqli_fetch_array($rsImages))
	{
		if($rwImages["image1"]!="")
			$arrImages[]=$SITE_URL.str_replace("../","",UPLOAD_IMAGE).$rwImages["image1"];
		if($rwImages["image2"]!="")			
			$arrImages[]=$SITE_URL.str_replace("../","",UPLOAD_IMAGE).$rwImages["image2"];
		if($rwImages["image3"]!="")	
			$arrImages[]=$SITE_URL.str_replace("../","",UPLOAD_IMAGE).$rwImages["image3"];
		if($rwImages["image4"]!="")			
			$arrImages[]=$SITE_URL.str_replace("../","",UPLOAD_IMAGE).$rwImages["image4"];
	}	
	
	$rwData["image"] = $arrImages;
	
    return $rwData;
}
function getSingleValue($tbl="",$dispFld="",$where="",$param="false")
{
    global $con;
	$myN = "";

	$qry = "SELECT $dispFld FROM $tbl WHERE $where";
	
	if($param == "true")
	{
		echo $qry;
	}
	$result = mysqli_query($con,$qry) or die(mysqli_error($con));

	if($arow = mysqli_fetch_array($result))
		$myN = $arow[0];

	mysqli_free_result($result);
    return $myN;	
}
function compressImage($source, $destination, $quality) { 
    // Get image info 
    $imgInfo = getimagesize($source); 
    $mime = $imgInfo['mime']; 
     
    // Create a new image from file 
    switch($mime){ 
        case 'image/jpeg': 
            $image = imagecreatefromjpeg($source); 
            break; 
        case 'image/png': 
            $image = imagecreatefrompng($source); 
            break; 
        case 'image/gif': 
            $image = imagecreatefromgif($source); 
            break; 
        default: 
            $image = imagecreatefromjpeg($source); 
    } 
     
    // Save image 
    imagejpeg($image, $destination, $quality); 
     
    // Return compressed image 
    return $destination; 
}

function findSingleFld($tblname, $fldname, $colnm, $id) {
    global $con;
    $q = "SELECT $fldname FROM $tblname WHERE $colnm=$id ";
    $r = mysqli_query($con,$q) or die("can not select child");
    while ($a = mysqli_fetch_assoc($r)) {
        echo $a[$fldname];
    }
    mysqli_free_result($r);
}


///// SITE FUNCTIONS ///////////////
function setGPC($val, $act="") {
    // if (!get_magic_quotes_gpc())
        $val = addslashes(trim($val));

    if ($act == "display")
        $val = stripslashes($val);

    return $val;
}

function setDisplay($val)
{
  $val = htmlspecialchars(stripslashes($val),ENT_QUOTES);
  $val = htmlspecialchars_decode($val);
  return $val;
}

function setDB($val, $act) {
    if (!get_magic_quotes_runtime())
        $val = addslashes(trim($val));

    if ($act == "display")
        $val = stripslashes($val);

    return $val;
}

function populateFields($src, $txtFlds, $numFlds, $myRow) {
    $myFlds = Array();

    if ($src == "Initialize") {
        for ($b = 0; $b < count($txtFlds) + count($numFlds); $b++) {
            if ($b < count($txtFlds))
                $myFlds[$txtFlds[$b]] = "";
            else
                $myFlds[$numFlds[$b - count($txtFlds)]] = "";
        }
    }
    elseif ($src == "GPC") {
        for ($b = 0; $b < count($txtFlds) + count($numFlds); $b++) {
            if ($b < count($txtFlds)) {
                $myVal = isset($_POST[$txtFlds[$b]]) ? trim($_POST[$txtFlds[$b]]) : "";
                $myFlds[$txtFlds[$b]] = (strlen($myVal) == 0) ? "" : setGPC($myVal, "display");
            } else {
                $myVal = isset($_POST[$numFlds[$b - count($txtFlds)]]) ? trim($_POST[$numFlds[$b - count($txtFlds)]]) : "";
                $myFlds[$numFlds[$b - count($txtFlds)]] = (intval($myVal) == 0) ? "" : setGPC($myVal, "display");
            }
        }
    } elseif ($src == "DB") {
        for ($b = 0; $b < count($txtFlds) + count($numFlds); $b++) {
            if ($b < count($txtFlds)) {
                $myFlds[$txtFlds[$b]] = ((!isset($myRow[$txtFlds[$b]])) || strlen(trim($myRow[$txtFlds[$b]])) == 0) ? "" : setDB($myRow[$txtFlds[$b]], "display");
            } else
                $myFlds[$numFlds[$b - count($txtFlds)]] = ((!isset($myRow[$numFlds[$b - count($txtFlds)]])) ||
                        intval(trim($myRow[$numFlds[$b - count($txtFlds)]])) == 0) ? "0" :
                        setDB($myRow[$numFlds[$b - count($txtFlds)]], "display");
        }
    }

    return $myFlds;
}

Function UpdateFlds($myTxtFlds, $myNumFlds) {

    if (!isset($myTxtFlds) || !is_array($myTxtFlds))
        $myTxtFlds = Array();

    if (!isset($myNumFlds) || !is_array($myNumFlds))
        $myNumFlds = Array();

    $qryUpdate = Array();

    for ($b = 0; $b < count($myTxtFlds) + count($myNumFlds); $b++) {
        if ($b < count($myTxtFlds)) {
            $myVal = isset($_POST[$myTxtFlds[$b]]) ? trim($_POST[$myTxtFlds[$b]]) : "";
            $qryUpdate[$b] = $myTxtFlds[$b] . "=";
            $qryUpdate[$b] .= (strlen($myVal) == 0) ? "''" : ("'" . setGPC($myVal, "") . "'");
        } else {
            $myVal = isset($_POST[$myNumFlds[$b - count($myTxtFlds)]]) ? $_POST[$myNumFlds[$b - count($myTxtFlds)]] : 0;
            $qryUpdate[$b] = $myNumFlds[($b - count($myTxtFlds))] . " = ";
            $qryUpdate[$b] .= (intval($myVal) == 0) ? "0" : setGPC($myVal, "");
        }
    }

    $qryUpdate = implode(",", $qryUpdate);

    return $qryUpdate;
}

function myForm($action, $err, $errfld) {
    global $_REQUEST;

    echo "<form name='myfrm' method='post' action='$action'>\n";
    echo "<input type='hidden' name='err' value='$err'>\n";
    echo "<input type='hidden' name='errfld' value='$errfld'>\n";

    foreach ($_REQUEST as $key => $value) {
        if (is_array($value))
            $myValue = implode(",", $value);
        else
            $myValue = $value;
        print "<input type='hidden' name='$key' value='$myValue'>\n";
    }
    echo ".</form>
		<script language='Javascript'>
			document.myfrm.submit();
		</script>";
    exit;
}

Function checkCompulsory($CompulsoryTxtFlds, $CompulsoryNumFlds, $FriendlyNames, $redirection) {
    if (!isset($CompulsoryTxtFlds) || !is_array($CompulsoryTxtFlds))
        $CompulsoryTxtFlds = Array();

    if (!isset($CompulsoryNumFlds) || !is_array($CompulsoryNumFlds))
        $CompulsoryNumFlds = Array();

    for ($c = 0; $c < count($CompulsoryTxtFlds) + count($CompulsoryNumFlds); $c++) {
        if ($c < count($CompulsoryTxtFlds)) {
            if (!isset($_POST[$CompulsoryTxtFlds[$c]]) || strlen(trim($_POST[$CompulsoryTxtFlds[$c]])) == 0) {
                if (isset($FriendlyNames[$c]))
                    $errfld = $FriendlyNames[$c];
                else
                    $errfld = $CompulsoryTxtFlds[$c];

                myForm($redirection, "compulsory", $errfld);
                exit;
            }
        }
        else {
            if (!isset($_POST[$CompulsoryNumFlds[$c - count($CompulsoryTxtFlds)]]) || intval($_POST[$CompulsoryNumFlds[$c - count($CompulsoryTxtFlds)]]) == 0) {
                if (isset($FriendlyNames[$c]))
                    $errfld = $FriendlyNames[$c];
                else
                    $errfld = $CompulsoryTxtFlds[$c - count($CompulsoryTxtFlds)];

                myForm($redirection, "compulsory", $errfld);
                exit;
            }
        }
    }
}

function validateEmail($val) {
    $my = $val;
    $attherate = strpos($my, "@");
    $lastattherate = strrpos($my, "@");
    $dotpos = strrpos($my, ".");
    $posspace = strpos($my, " ");
    $totallen = strlen($my);

    if ($attherate <= 0 || $dotpos <= 0 || $attherate > $dotpos || ($dotpos - $attherate) <= 1 || ($dotpos == $totallen - 1) || $posspace > -1 || $attherate != $lastattherate) {
        return false;
    } else
        return true;
}


function getName($tbl, $dispFld, $IdFld, $val) {
    if ($val == 0)
        $myN = "Site Admin";
    else {
        $myN = "Unknown";

        $qry = "SELECT $dispFld FROM $tbl WHERE $IdFld=$val";
        $result = mysql_query($qry);

        if ($arow = mysql_fetch_array($result))
            $myN = $arow[0];

        mysql_free_result($result);
    }

    return $myN;
}

Function DisplayDMY($myDate) {

    $myD = explode(" ", $myDate);
    $myTime = "";

    if (isset($myDate)) {
        if (count($myD) > 1) {
            $myTime = $myD[1];
            $myDate = $myD[0];
        }

        $myD = explode("-", $myDate);

        $myDay = $myD[2];
        $myMonth = $myD[1];
        $myYear = $myD[0];

        if ($myDay > 0 && $myMonth > 0 && $myYear > 0)
            $displayDate = $myDay . "/" . $myMonth . "/" . $myYear;
        else
            $displayDate = "";
    } else
        $displayDate = "";

    if ($myTime != "00:00:00")
        $dispTime = $myTime;
    else
        $dispTime = "";

    return $displayDate . " " . $dispTime;
}

function escape_string($estr) {
    global $con;
    if (version_compare(phpversion(), '4.3.0') == '-1')
        return(mysqli_escape_string($con, trim($estr)));
    else
        return(mysqli_real_escape_string($con,trim($estr)));
}


function get_file_extenstion($str) {
    $i = strrpos($str, ".");
    if (!$i) {
        return "";
    }
    $l = strlen($str) - $i;
    $ext = substr($str, $i + 1, $l);
    return $ext;
}

function formatAllSpecialCharWithJson($val, $act) {
    if ($act == "input")
        $val = htmlentities($val);
    else
        $val = json_encode(utf8_encode(html_entity_decode($val)));

    return $val;
}

function Mydate($format = "Y-m-d") {
    global $var_hr, $var_minit;
    $ext_min = ($var_minit + ($var_hr * 60));
    return gmdate($format, time() + ($ext_min * 60));
}

function Mytime() {
    /* global $var_hr,$var_minit;
      $ext_min=($var_minit+($var_hr*60));
      return time()+($ext_min*60); */
    return mktime(Mydate("H"), Mydate("i"), Mydate("s"), Mydate("n"), Mydate("j"), Mydate("Y"));
}

function randomcode($len = 8) {
    $code = NULL;
    for ($i = 0; $i < $len; $i++) {
        $char = chr(rand(48, 122));
        while (!@ereg("[a-zA-Z0-9]", $char)) {
            //while( !preg_replace("/[a-zA-Z0-9]/", $char) )
            if ($char == $lchar)
                continue;
            $char = chr(rand(48, 90));
        }
        $pass .= $char;
        $lchar = $char;
    }
    return $pass;
}

function converttohhmm($valdata) {
    $convertval = 0;
    $remval = ($valdata - floor($valdata / 60) * 60);
    if (strlen($remval) == 1)
        $remval = "0" . $remval;
    $convertval = floor($valdata / 60) . ":" . $remval;
    return $convertval;
}

function DisplayDMY_Date($myDate) {

    $myD = explode(" ", $myDate);
    $myTime = "";

    if (isset($myDate)) {
        if (count($myD) > 1) {
            $myTime = $myD[1];
            $myDate = $myD[0];
        }

        $myD = explode("-", $myDate);

        $myDay = $myD[2];
        $myMonth = $myD[1];
        $myYear = $myD[0];

        if ($myDay > 0 && $myMonth > 0 && $myYear > 0)
            $displayDate = $myMonth . "-" . $myDay . "-" . $myYear;
        else
            $displayDate = "";
    } else
        $displayDate = "";

    if ($myTime != "00:00:00")
        $dispTime = $myTime;
    else
        $dispTime = "";

    return $displayDate . " " . $dispTime;
}
function CheckOverlapTime($meetingId, $userid, $date, $fromtime, $totime) {
    global $con;

    // Convert new meeting start & end into DateTime
    $newStart = new DateTime($date . ' ' . $fromtime);
    $newEnd = new DateTime($date . ' ' . $totime);

    // Fetch all meetings of user for that date except the current one
    $Qry = "SELECT from_time, to_time, ended_at FROM meeting_master 
            WHERE user_id = '$userid' 
              AND meeting_date = '$date' 
              AND status = 1";

    if ($meetingId > 0) {
        $Qry .= " AND id != '$meetingId'";
    }

    $result = mysqli_query($con, $Qry) or die(mysqli_error($con));

    while ($row = mysqli_fetch_assoc($result)) {
        $existStart = new DateTime($date . ' ' . $row['from_time']);
        
        // If ended_at exists, use it as end time else to_time
        $endTime = (!empty($row['ended_at'])) ? $row['ended_at'] : $row['to_time'];
        $existEnd = new DateTime($date . ' ' . $endTime);

        // Check overlap: start1 < end2 AND start2 < end1
        if ($newStart < $existEnd && $newEnd > $existStart) {
            mysqli_free_result($result);
            return true; // Overlap found
        }
    }

    mysqli_free_result($result);
    return false; // No overlap
}


// function CheckOverlapTime($meetingId, $userid, $date, $fromtime, $totime) {
//     global $con;

//     if ($meetingId > 0) {
//         $Qry = "SELECT * FROM meeting_master 
//                 WHERE id != '".$meetingId."' 
//                   AND user_id = '".$userid."' 
//                   AND meeting_date = '".$date."' 
//                   AND status = 1 AND (
//                     (STR_TO_DATE('".$fromtime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') 
//                         AND STR_TO_DATE(COALESCE(ended_at, to_time), '%h:%i %p')) OR
//                     (STR_TO_DATE('".$totime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') 
//                         AND STR_TO_DATE(COALESCE(ended_at, to_time), '%h:%i %p')) OR
//                     (STR_TO_DATE(from_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') 
//                         AND STR_TO_DATE('".$totime."', '%h:%i %p')) OR
//                     (STR_TO_DATE(COALESCE(ended_at, to_time), '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') 
//                         AND STR_TO_DATE('".$totime."', '%h:%i %p'))
//                 )";
//     } else {
//         $Qry = "SELECT * FROM meeting_master 
//                 WHERE user_id = '".$userid."' 
//                   AND meeting_date = '".$date."' 
//                   AND status = 1 AND (
//                     (STR_TO_DATE('".$fromtime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') 
//                         AND STR_TO_DATE(COALESCE(ended_at, to_time), '%h:%i %p')) OR
//                     (STR_TO_DATE('".$totime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') 
//                         AND STR_TO_DATE(COALESCE(ended_at, to_time), '%h:%i %p')) OR
//                     (STR_TO_DATE(from_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') 
//                         AND STR_TO_DATE('".$totime."', '%h:%i %p')) OR
//                     (STR_TO_DATE(COALESCE(ended_at, to_time), '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') 
//                         AND STR_TO_DATE('".$totime."', '%h:%i %p'))
//                 )";
//     }

//     $result = mysqli_query($con, $Qry) or die(mysqli_error($con));
//     $isOverlap = mysqli_num_rows($result) > 0;
//     mysqli_free_result($result);
//     return $isOverlap;
// }

// function CheckOverlapTime($meetingId,$userid,$date,$fromtime,$totime) {
//     global $con;
//     if($meetingId > 0){
//         $Qry = "SELECT * FROM meeting_master WHERE id != '".$meetingId."' AND user_id = '".$userid."' AND meeting_date = '".$date."' AND status = 1 AND (
//             (STR_TO_DATE('".$fromtime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//             (STR_TO_DATE('".$totime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//             (STR_TO_DATE(from_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p')) OR
//             (STR_TO_DATE(to_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p'))
//         )";
//     }else{
//         $Qry = "SELECT * FROM meeting_master WHERE user_id = '".$userid."' AND meeting_date = '".$date."' AND status = 1 AND (
//             (STR_TO_DATE('".$fromtime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//             (STR_TO_DATE('".$totime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//             (STR_TO_DATE(from_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p')) OR
//             (STR_TO_DATE(to_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p'))
//         )";
//     }
//     $result = mysqli_query($con, $Qry) or die(mysqli_error($con));
//     if (mysqli_num_rows($result) > 0) {
//         mysqli_free_result($result);
//         return true; // Overlap exists
//     } else {
//         mysqli_free_result($result);
//         return false; // No overlap
//     }
// }
// function CheckOverlapTime($meetingId,$userid,$date,$fromtime,$totime, $offsetHours = 0, $offsetMinutes = 0) {
//     global $con;

//     $sign = ($offsetHours < 0 || $offsetMinutes < 0) ? '-' : '+';
//     $absHours = str_pad(abs($offsetHours), 2, '0', STR_PAD_LEFT);
//     $absMinutes = str_pad(abs($offsetMinutes), 2, '0', STR_PAD_LEFT);

//     $offset = "{$sign}{$absHours}:{$absMinutes}";

//     $newFromUTC = TimeZoneConvert("$date $fromtime", $offset); 
//     $newToUTC   = TimeZoneConvert("$date $totime", $offset);

//     $query = "SELECT id, meeting_date, from_time, to_time, ended_at, timezone_offset_hours, timezone_offset_minutes 
//             FROM meeting_master 
//             WHERE user_id = $userid AND status = 1";

//     if ($meetingId > 0) {
//         $query .= " AND id != $meetingId";
//     }
//     $result = mysqli_query($con, $query);

//     while ($row = mysqli_fetch_assoc($result)) {

//         $sign = ($row['timezone_offset_hours'] < 0 || $row['timezone_offset_minutes'] < 0) ? '-' : '+';
//         $absHours = str_pad(abs($row['timezone_offset_hours']), 2, '0', STR_PAD_LEFT);
//         $absMinutes = str_pad(abs($row['timezone_offset_minutes']), 2, '0', STR_PAD_LEFT);
        
//         $offset = "{$sign}{$absHours}:{$absMinutes}";
        
//         $dbFromUTC = TimeZoneConvert("{$row['meeting_date']} {$row['from_time']}", $offset);
//         if($row['ended_at'] != ""){
//             $dbToUTC   = TimeZoneConvert("{$row['meeting_date']} {$row['ended_at']}", $offset);
//         }else{
//             $dbToUTC   = TimeZoneConvert("{$row['meeting_date']} {$row['to_time']}", $offset);
//         }

//         // Step 4: Overlap logic
//         if (
//             ($newFromUTC >= $dbFromUTC && $newFromUTC < $dbToUTC) ||  // starts inside
//             ($newToUTC > $dbFromUTC && $newToUTC <= $dbToUTC) ||      // ends inside
//             ($newFromUTC <= $dbFromUTC && $newToUTC >= $dbToUTC)      // full overlap
//         ) {
//             return true; // Overlap exists
//         }
//     }
//     return false;

//     // if($meetingId > 0){
//     //     $Qry = "SELECT * FROM meeting_master WHERE id != '".$meetingId."' AND user_id = '".$userid."' AND meeting_date = '".$date."' AND status = 1 AND (
//     //         (STR_TO_DATE('".$fromtime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//     //         (STR_TO_DATE('".$totime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//     //         (STR_TO_DATE(from_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p')) OR
//     //         (STR_TO_DATE(to_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p'))
//     //     )";
//     // }else{
//     //     $Qry = "SELECT * FROM meeting_master WHERE user_id = '".$userid."' AND meeting_date = '".$date."' AND status = 1 AND (
//     //         (STR_TO_DATE('".$fromtime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//     //         (STR_TO_DATE('".$totime."', '%h:%i %p') BETWEEN STR_TO_DATE(from_time, '%h:%i %p') AND STR_TO_DATE(to_time, '%h:%i %p')) OR
//     //         (STR_TO_DATE(from_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p')) OR
//     //         (STR_TO_DATE(to_time, '%h:%i %p') BETWEEN STR_TO_DATE('".$fromtime."', '%h:%i %p') AND STR_TO_DATE('".$totime."', '%h:%i %p'))
//     //     )";
//     // }
// }

function scheduleReminderWithOffset($meetingTimeStr, $ReminderBefore, $offset) {
    $offsetTimezone = new DateTimeZone($offset);
    $meeting = new DateTime($meetingTimeStr, $offsetTimezone);
    $reminder = clone $meeting;
    $reminder->modify('-'.$ReminderBefore.' minutes');
    $reminderUTC = clone $reminder;
    $reminderUTC->setTimezone(new DateTimeZone('UTC'));

    // echo "Meeting Time (local):   " . $meeting->format('Y-m-d h:i A T') . "<br>";
    // echo "Reminder Time (local):  " . $reminder->format('Y-m-d h:i A T') . "<br>";
    // echo "Reminder Time (UTC):    " . $reminderUTC->format('Y-m-d h:i A T') . "<br>";
    return $reminderUTC->format('Y-m-d h:i A');
}
function TimeZoneConvert($meetingTimeStr, $offset) {
    $offsetTimezone = new DateTimeZone($offset);
    $meeting = new DateTime($meetingTimeStr, $offsetTimezone);
    $reminderUTC = clone $meeting;
    $reminderUTC->setTimezone(new DateTimeZone('UTC'));

    // echo "Meeting Time (local):   " . $meeting->format('Y-m-d h:i A T') . "<br>";
    // echo "Reminder Time (local):  " . $reminder->format('Y-m-d h:i A T') . "<br>";
    // echo "Reminder Time (UTC):    " . $reminderUTC->format('Y-m-d h:i A T') . "<br>";
    return $reminderUTC->format('Y-m-d h:i A');
}

function convertUTCtoLocal($utc_date, $utc_time, $offset_hours, $offset_minutes,$Type) {
    $datetime = new DateTime("$utc_date $utc_time", new DateTimeZone('UTC'));

    $offset_hours = ($offset_hours!="")?$offset_hours:0;
    $offset_minutes = ($offset_minutes!="")?$offset_minutes:0;
    // Calculate total offset in minutes
    $total_offset_minutes = ($offset_hours * 60) + $offset_minutes;

    // Apply offset
    $interval_spec = ($total_offset_minutes >= 0 ? '+' : '-') . abs($total_offset_minutes) . ' minutes';
    $datetime->modify($interval_spec);
    if($Type == "StartTime"){
        return $datetime->format('h:i A'); 
    }else if($Type == "EndTime"){
        return $datetime->format('h:i A'); 
    }else{
        return $datetime->format('Y-m-d'); 
    }
}


function load_ckeditor_filemanagerpage($obj, $toolbar, $Height,$Width=600) {
    global $CSSArrayString;
    global $SITE_URL;
    ?>
    <script type="text/javascript">

        CKEDITOR.replace('<?php echo $obj; ?>', {
            toolbar: '<?php echo $toolbar; ?>',
            height: <?php echo $Height; ?>,
             font_names: 'sans-serif;' +
		'Comic Sans MS/Comic Sans MS, cursive;' +
		'Courier New/Courier New, Courier, monospace;' +
		'Georgia/Georgia, serif;' +
		'Times New Roman/Times New Roman, Times, serif;' +
		'Calibri/Calibri, sans-serif',
			width: <?php echo $Width; ?>,
			width: <?php echo $Width; ?>,
            // fileupload plugin from ckfinder
            filebrowserBrowseUrl: '../ckeditor/filemanager/browser/default/browser.html?Connector=<?php print $SITE_URL; ?>ckeditor/filemanager/connectors/php/connector.php',
            filebrowserImageBrowseUrl: '../ckeditor/filemanager/browser/default/browser.html?Type=Image&Connector=<?php print $SITE_URL; ?>ckeditor/filemanager/connectors/php/connector.php',
            filebrowserFlashBrowseUrl: '../ckfinder/ckfinder.html?Type=Flash',
            //  filebrowserUploadUrl: '../ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
            filebrowserUploadUrl:'../ckeditor/filemanager/browser/default/browser.html?Type=Files&Connector=<?php print $SITE_URL; ?>ckeditor/filemanager/connectors/php/connector.php',
            filebrowserImageUploadUrl: '../ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
            filebrowserFlashUploadUrl: '../ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
                    // fileupload plugin from ckfinder

        });

    </script>
    <?php
}

function sendPushNotification($deviceToken, $title, $body, $data = [],$callFrom="")
{
    // Path to your Firebase service account JSON file
    if($callFrom == "Cron"){
        $serviceAccountPath = '../API/PushNotification/taskloop-5d8ff-firebase-adminsdk-fbsvc-bea8cde9f1.json';
    }else{
        $serviceAccountPath = 'PushNotification/taskloop-5d8ff-firebase-adminsdk-fbsvc-bea8cde9f1.json';
    }
    $projectId = 'taskloop-5d8ff'; // Replace with your Firebase project ID

    // Get access token using the service account
    $accessToken = getAccessToken($serviceAccountPath);

    // FCM API URL for HTTP v1
    $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";

    // Payload structure
    if($title == "" && $body == ""){
        $payload = [
            'message' => [
                'token' => $deviceToken,
                'apns' => [
                    'headers' => [
                        'apns-priority' => '10'
                    ],
                    'payload' => [
                        'aps' => [
                            'content-available' => 1
                        ]
                    ]
                ],
                'data' => $data, // Custom data (key-value pairs)
                'android' => [ // Ensure high priority on Android
                    'priority' => 'high'
                ]
            ],
        ];
    }else{
        $payload = [
            'message' => [
                'token' => $deviceToken,
                'apns' => [
                    'headers' => [
                        'apns-priority' => '10'
                    ],
                    'payload' => [
                        'aps' => [
                            'content-available' => 1
                        ]
                    ]
                ],
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => $data, // Custom data (key-value pairs)
                'android' => [ // Ensure high priority on Android
                    'priority' => 'high'
                ]
            ],
        ];
    }
    // echo json_encode($payload);
    // Set HTTP headers
    $headers = [
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json',
    ];

    // cURL request to Firebase API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);

    // if ($response === false) {
    //     die('FCM Send Error: ' . curl_error($ch));
    // }

    curl_close($ch);

    return $response;
}


function getAccessToken($serviceAccountPath)
{
    $keyFile = json_decode(file_get_contents($serviceAccountPath), true);

    $header = base64_encode(json_encode([
        'alg' => 'RS256',
        'typ' => 'JWT',
    ]));

    $now = time();
    $claims = base64_encode(json_encode([
        'iss' => $keyFile['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => $keyFile['token_uri'],
        'exp' => $now + 3600, // Token expires in 1 hour
        'iat' => $now,
    ]));

    $signature = '';
    openssl_sign("$header.$claims", $signature, $keyFile['private_key'], 'SHA256');

    $jwt = "$header.$claims." . base64_encode($signature);

    // Request access token
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $keyFile['token_uri']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt,
    ]));

    $response = curl_exec($ch);

    if ($response === false) {
        die('Error obtaining access token: ' . curl_error($ch));
    }

    $responseData = json_decode($response, true);
    curl_close($ch);

    return $responseData['access_token'];
}

// function sendpushnotification($title,$body,$message,$message_type,$notification_title,$to_notif_user_id,$notification_type,$firebase,$push,$won_fuel_point,$won_career_flag,$won_notes,$display_msg){
//     global $con;
//     global $firebase,$push;
//     //SEND PUSH NOTIFICTION ON MOBILE APP START
    
//     $data = array();
//     $data['title'] = $title;
//     $data['body'] = $body;
//     $data['message'] = $message;
//     $data['message_type'] = $message_type;
//     $data['won_fuel_point'] = $won_fuel_point;
//     $data['won_career_flag'] = $won_career_flag;
//     $data['won_notes'] = $won_notes;
//     $data['display_msg'] = $display_msg;
//     $data['notification_type'] = $notification_type;
//     $data['events_user_id'] = $events_user_id;
//     $data['events_id'] = $events_id;
//     $data['events_name'] = $events_name;
//     $data['event_type'] = $event_type;
//     $data['events_status'] = $events_status;
//     $data['is_admin'] = $is_admin;

//     $push->setData($data);
//     $push->setNotification($data);

//     $jsonData = '';
//     $response = '';
//     $jsonData = $push->getPush();

//     $regIdOfAndroid = array();
//     $regIdOfiOS = array();
//     $NotificQry = "SELECT * FROM drag_ns_pushnotification WHERE user_id = '".$to_notif_user_id."'";
//     $Notific_res = mysqli_query($con,$NotificQry);

//     while($arr=mysqli_fetch_array($Notific_res)){
//         $Token_ID = $arr['ns_pushnotification_token'];
//         $ns_pushnotification_device_type = $arr['ns_pushnotification_device_type'];
//         if($Token_ID!=""){
//             if($ns_pushnotification_device_type == 'android'){
//                 array_push($regIdOfAndroid,$Token_ID);
//             }else{
//                 array_push($regIdOfiOS,$Token_ID);
//             }
//         }
//     }

//     $notification_sql = "SELECT is_notification,status FROM drag_user WHERE user_id = '".$to_notif_user_id."'";
//     $notification_res = mysqli_query($con,$notification_sql);
//     $arr_notification = mysqli_fetch_array($notification_res);
//     $status = $arr_notification["status"];
//     $is_notification = $arr_notification["is_notification"];
//     if($is_notification=="") $is_notification = "0";
//     //1= On / 2=Off

//     if(count($regIdOfAndroid)>0 && $status=="1"){
//         $responseData = $firebase->sendMultiple($is_notification, $regIdOfAndroid, $jsonData,"Android");
//     }

//     if(count($regIdOfiOS)>0 && $status=="1"){
//         $responseData = $firebase->sendMultiple($is_notification, $regIdOfiOS, $jsonData,"iOS");
//     }
//     //print_r($responseData);
//     //SEND PUSH NOTIFICTION ON MOBILE APP END
// }


?>


