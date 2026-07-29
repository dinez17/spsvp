<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];
$login_id = $_SESSION["mp_userid"];

if($_POST['dequerytype']=='plant_entry')
{
$rec_date = date('Y-m-d',strtotime($_POST['rdate']));
$r_sno = $_POST['rsno'];

$rec_sess = $_POST['rsess'];
$rec_acode = $_POST['racode'];
$rec_aname = $_POST['raname'];
$rec_route = $_POST['rrcode'];
$rec_kg = $_POST['rkg'];
$rec_ltr = $_POST['rltrs'];
$rec_mtype = $_POST['rmtype'];
$rec_cans = $_POST['rcans'];
$rec_rid = $_POST['rrid'];

$insert_reception = "INSERT INTO center_dairy_reception(
  d_date, d_session, d_sno,
  d_a_code, d_a_name, 
  d_a_route, d_milk_type, 
  d_kgs, d_ltrs, d_cans, 
  d_center_id, d_a_comp_id, d_created_by) VALUES (
  '$rec_date','$rec_sess', $r_sno,
  $rec_acode, '$rec_aname', 
  $rec_rid, '$rec_mtype', 
  '$rec_kg', '$rec_ltr', $rec_cans, 
  0, $comp_code, $login_id)";
  $reception_insert_result = $mysqli->query($insert_reception);
  header('Location : ../reception_entry.php');
}
?>