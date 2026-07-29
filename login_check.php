<?php
include("controller_db/controller_db.php");

$username = $password = "";
$username_err = $password_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
  if(empty(trim($_POST["uname"]))){
        $username_err = "Please enter username.";
    } else{
        $username = trim($_POST["uname"]);
    }
    if(empty(trim($_POST["upass"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["upass"]);
    }
    if(empty($username_err) && empty($password_err)){

      $user_verify = "SELECT * FROM company_user_details WHERE user_uname = '$username' AND user_upass = '$password' AND user_status = 'ACTIVE'";
      $user_verify_result = $mysqli->query($user_verify);
 $row_user_verify = mysqli_fetch_assoc($user_verify_result);
 $total_user_verify_rows = mysqli_num_rows($user_verify_result);


      if($total_user_verify_rows>0)
      {

        $token = getToken(10);
         session_start();
                                
                            // Store data in session variables
                           $_SESSION["mp_loggedin"] = true;
$_SESSION["mp_session"] = date('A');
$_SESSION["mp_username"] = $username;
$_SESSION["mp_password"] = $password;
$_SESSION["mp_userid"] = $row_user_verify['user_id'];
$_SESSION["mp_usergroup"] = $row_user_verify['user_role'];
$_SESSION["mp_usercomp"] = $row_user_verify['user_comp_code'];
$_SESSION["mp_procurement_token"] = $token;





                            if($_SESSION["mp_usergroup"]==1)//admin role
                            {
                                $_SESSION["mp_userrole"] = "ADMIN";
                                $allow_pages = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31);
                            }
                            else if($_SESSION["mp_usergroup"]==2)//Manager role
                            {
                                $_SESSION["mp_userrole"] = "Manager";

                                $allow_pages = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,25,26,27,28,29,30,31);
                            }
                            else if($_SESSION["mp_usergroup"]==3)//Supervisor role
                            {
                                $_SESSION["mp_userrole"] = "Supervisor";

                                $allow_pages = array(1,3,4,5,10,17,19);
                            }
                            else if($_SESSION["mp_usergroup"]==4)//Reception role
                            {
                                $_SESSION["mp_userrole"] = "Receptionist";

                                $allow_pages = array(1,4,5,17,23);
                            }
                            else if($_SESSION["mp_usergroup"]==5)//Lab role
                            {
                                $_SESSION["mp_userrole"] = "Lab Analyst";

                                $allow_pages = array(1,24,25);
                            }

                                $_SESSION["mp_userpage_allow"] = $allow_pages;

                            $compcode = $row_user_verify['user_comp_code'];
                            $result_company = "SELECT * FROM company_profile WHERE comp_code = $compcode";
                            $company_result = $mysqli->query($result_company);
                             
                            $row_company = mysqli_fetch_assoc($company_result);
      $total_company_rows = mysqli_num_rows($company_result);


$_SESSION["mp_comp_name"] = $row_company['comp_name'];
$_SESSION["mp_comp_sname"] = $row_company['comp_sname'];
$_SESSION["mp_comp_state"] = $row_company['comp_state'];
$_SESSION["mp_comp_conv_value"] = $row_company['comp_conv_value'];
$_SESSION["mp_nano_id"] = $row_company['nano_id'];

                $result_token = "SELECT token from user_token WHERE username = '$username'";
                            $token_result = $mysqli->query($result_token);
                            $row_token = mysqli_fetch_assoc($token_result);
                $total_token_rows = mysqli_num_rows($token_result);

                if($total_token_rows > 0){
                  $update_token = "update user_token set token='".$token."' where username='".$username."'";
                  $update_token_result = $mysqli->query($update_token);
              }else{
                $insert_token = "insert into user_token(username,token) values('".$username."','".$token."')";
                $insert_token_result = $mysqli->query($insert_token);
                }
                if($row_user_verify['user_role']==4)
                {
                        // Redirect user to welcome page
                             header("location: reception_entry.php");
                }
                else if($row_user_verify['user_role']==5)
                {
                    // Redirect user to welcome page
                             header("location: lab_entry.php");
                }
                else
                {
                    // Redirect user to welcome page
                             header("location: dashboard.php");

                }
                            
                            
        } else{
                            // Display an error message if password is not valid
                            header("Location: index.php?id=1");
        }

    }
 }
function getToken($length){
 $token = "";
 $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
 $codeAlphabet.= "abcdefghijklmnopqrstuvwxyz";
 $codeAlphabet.= "0123456789";
 $max = strlen($codeAlphabet); // edited

 for ($i=0; $i < $length; $i++) {
  $token .= $codeAlphabet[rand(0, $max-1)];
 }

 return $token;
}


?>