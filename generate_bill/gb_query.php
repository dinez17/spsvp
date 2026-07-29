<?php
$page_id = 999;
include("../controller_db/controller_db.php");
include '../check_token.php';

if(isset($_POST['routequerytype']) && $_POST['routequerytype'] == "insert")
{
    $r_code = $_POST['r_code'];
    $r_name = $_POST['r_name'];
    $r_c_id = $_POST['r_c_id'];
      

$route_insert = "INSERT INTO route_details(route_code, route_name, route_center_id, route_comp_code) VALUES ('$r_code','$r_name', $r_c_id,".$_SESSION['mp_usercomp'].")";
$route_insert_result = $mysqli->query($route_insert);
echo $_POST['r_c_value'];

}

elseif(isset($_POST['routequerytype']) && $_POST['routequerytype'] == "update")
{
    
    $e_r_id = $_POST['e_r_id'];
    $e_r_code = $_POST['e_r_code'];
    $e_r_name = $_POST['e_r_name'];
    $e_r_c_id = $_POST['e_r_c_id'];
      

$route_update = "UPDATE route_details SET route_code = '$e_r_code', route_name = '$e_r_name', route_center_id= $e_r_c_id WHERE route_id = ".$e_r_id;
$route_update_result = $mysqli->query($route_update);
echo $_POST['g_c_value'];
}

elseif(isset($_POST['routequerytype']) && $_POST['routequerytype'] == "delete")
{
    
    $d_r_id = $_POST['d_r_id'];

$route_delete = "UPDATE route_details SET route_status = 'INACTIVE' WHERE route_id = ".$d_r_id;
$route_delete = $mysqli->query($route_delete);
echo $_POST['g_c_value'];
}

?>