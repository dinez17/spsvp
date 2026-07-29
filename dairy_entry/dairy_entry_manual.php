<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];
$login_id = $_SESSION["mp_userid"];

if($_POST['dequerytype']=='de_insert_manual')
{
$rec_date = date('Y-m-d',strtotime($_POST['rec_date_m']));
$r_sno = 0;
$rec_sess = $_POST['rec_sess_m'];
$rec_acode = $_POST['rec_acode'];
$rec_aname = $_POST['rec_aname'];
$rec_route = $_POST['rec_route'];
$rec_kg = $_POST['rec_kg'];
$rec_ltr = $_POST['rec_ltr'];
$rec_mtype = $_POST['rec_mtype'];
$rec_cans = $_POST['rec_cans'];
$rec_fat = $_POST['rec_fat'];
$rec_wfat = $_POST['rec_fat']*$rec_kg;
$rec_snf = $_POST['rec_snf'];
$rec_wsnf = $_POST['rec_snf']*$rec_kg;
$rec_rid = $_POST['rec_rid'];


// echo $rec_date.'-'.$rec_sess.'-'.$rec_acode.'-'.$rec_aname.'-'.$rec_route.'-'.$rec_kg.'-'.$rec_ltr.'-'.$rec_mtype.'-'.$rec_cans.'-'.$rec_fat.'-'.$rec_snf.'-'.$rec_rid;

$insert_reception = "INSERT INTO center_dairy_reception(
  d_date, d_session, d_sno,
  d_a_code, d_a_name, 
  d_a_route, d_milk_type, 
  d_kgs, d_ltrs, d_cans, d_fat, d_snf, d_wfat, d_wsnf,
  d_center_id, d_a_comp_id, d_created_by) VALUES (
  '$rec_date','$rec_sess', $r_sno,
  $rec_acode, '$rec_aname', 
  $rec_rid, '$rec_mtype', 
  '$rec_kg', '$rec_ltr', $rec_cans, '$rec_fat','$rec_snf','$rec_wfat','$rec_wsnf',
  0, $comp_code, $login_id)";
  $reception_insert_result = $mysqli->query($insert_reception);
 header('Location : ../reception_entry_manual.php?d1='.$rec_date.'&sess='.$rec_sess);
  
}
?>