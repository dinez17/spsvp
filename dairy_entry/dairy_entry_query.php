<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];
$login_id = $_SESSION["mp_userid"];

switch ($_POST['dequerytype']) {
    
        case 'fs_update':
          $l_date = date('Y-m-d',strtotime($_POST['l_date']));
$l_sess = $_POST['l_sess'];
$l_sno = $_POST['l_sno'];
$l_fat = $_POST['l_fat'];
$l_snf = $_POST['l_snf'];

$fs_update = "UPDATE center_dairy_reception SET d_fat = '$l_fat', d_snf = '$l_snf'
WHERE d_date = '$l_date' AND d_session = '$l_sess' AND d_sno = $l_sno AND d_center_id = 0 AND d_a_comp_id = $comp_code";
  $fs_update_result = $mysqli->query($fs_update);
          break;

      }
?>