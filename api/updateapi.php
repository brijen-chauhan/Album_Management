	<?php 

	include_once("../INCLUDE/connection.php");
	include_once("../INCLUDE/functions_encryp.php");
	include_once("json.php");
		
	$arrResult = array();
	$arrTemp = array();
	$arrData = array();

	if(isset($_REQUEST['name']) && $_REQUEST['name'] != ''  && 
    isset($_REQUEST['password']) && $_REQUEST['password'] != ""  && 
    isset($_REQUEST['gender']) && $_REQUEST['gender'] != "" && 
    isset($_REQUEST['email']) && $_REQUEST['email'] != "" && 
    isset($_REQUEST['contact']) && $_REQUEST['contact'] != "" &&
     isset($_REQUEST['address']) && $_REQUEST['address'] != ""){

			$name=escape_string(@$_REQUEST['name']);
			$email=escape_string(@$_REQUEST['email']);
			$pass=escape_string(@$_REQUEST['password']);
            $gender=escape_string(@$_REQUEST['gender']);
			$contact=escape_string(@$_REQUEST['contact']);
			$address=escape_string(@$_REQUEST['address']);
			
			$CheckDupEmailQry = "SELECT * FROM user_master WHERE email='".$email."' AND status=1";
			$CheckDupEmailRes = mysqli_query($con,$CheckDupEmailQry);
			if(mysqli_num_rows($CheckDupEmailRes) > 0){
				$arrTemp["status"] = 0;
				$arrTemp["msg"] = "Email already exists.";
				$arrTemp["data"] = $arrData;
			}else{
				$CheckDupUsernamelQry = "SELECT * FROM user_master WHERE name='".$name."' AND status=1";
				$CheckDupUsernameRes = mysqli_query($con,$CheckDupUsernamelQry);
				if(mysqli_num_rows($CheckDupUsernameRes) > 0){
					$arrTemp["status"] = 0;
					$arrTemp["msg"] = "Username already exists.";
					$arrTemp["data"] = $arrData;
				}else{

					$insFields = "";

					$DateTime = date("Y-m-d H:i:s");
    $InsQry = "UPDATE    from user_master SET   (name,contact,gender,email,address,password)values('$name','$contact','$gender','$email','$address','$pass')";
					$InsRes = mysqli_query($con,$InsQry);
					$user_id = mysqli_insert_id($con);

					
					$arrData["id"] =  (int) $user_id;
					$arrData['username'] = $name;
					$arrData['email'] = $email;
                    $arrData['gender'] = $gender;
                    $arrData['address'] = $address;
                    $arrData['contact'] = $contact;
                    $arrData['pasword'] = $pass;
					$arrTemp["status"] = 1;
					$arrTemp["msg"] = "User registered successfully.";
					$arrTemp["data"] = $arrData;
				}
			}
		
	}else{
		$arrTemp["status"] = 0;
		$arrTemp["msg"] = "Please fill in the required fields.";
		$arrTemp["data"] = $arrData;
	}


	global $json;
	$json = new Services_JSON();
	$output = $json->encode($arrTemp);
	print_r($output);	
	?>
