<?php
$today_date = date('Y-m-d');
$tomorrow_date = date('Y-m-d', strtotime($today_date . ' +1 day'));

if (!isset($_SESSION)) {
  session_start();

  if($_SESSION["mp_loggedin"]!=true){
    header("location: index.php");
    exit;
}
}

if (isset($_SESSION['mp_username'])) {
  $token_check = "SELECT token FROM user_token where username='".$_SESSION['mp_username']."'";
  $token_check_result =  $mysqli->query($token_check); 
  $row_token_check = mysqli_fetch_assoc($token_check_result);
  $total_token_check_rows = mysqli_num_rows($token_check_result);
 
  if ($total_token_check_rows > 0) {
  	$token = $row_token_check['token'];

  	if($_SESSION['mp_procurement_token'] != $token){
    session_destroy();
    header('Location: index.php');
   }
   else
   {
    if ($page_id<999) {
    if (!array_search($page_id, $_SESSION["mp_userpage_allow"])) {
    header('Location: norights.php');
   }
}
   }
  }
}

?>