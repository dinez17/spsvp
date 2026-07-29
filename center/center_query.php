<?php
$page_id = 999;
include("../controller_db/controller_db.php");
include '../check_token.php';

if(isset($_POST['centerquerytype']) && $_POST['centerquerytype'] == "insert")
{
    $c_code = $_POST['c_code'];
    $c_name = $_POST['c_name'];
    $c_conv_value = $_POST['c_conv_value'];
      

$center_insert = "INSERT INTO center_details(center_suffix_code, center_name,center_milk_conversion_value, center_comp_code) VALUES ('$c_code','$c_name','$c_conv_value',".$_SESSION["mp_usercomp"].")";
$center_insert_result = $mysqli->query($center_insert);

}

elseif(isset($_POST['centerquerytype']) && $_POST['centerquerytype'] == "update")
{
    
    $e_c_id = $_POST['e_c_id'];
    $e_c_code = $_POST['e_c_code'];
    $e_c_name = $_POST['e_c_name'];
    $e_c_conv_value = $_POST['e_c_conv_value'];
      

$center_update = "update center_details SET center_suffix_code = '$e_c_code', center_name = '$e_c_name', center_milk_conversion_value= '$e_c_conv_value' WHERE center_code = ".$e_c_id;
$center_update_result = $mysqli->query($center_update);

}

elseif(isset($_POST['centerquerytype']) && $_POST['centerquerytype'] == "delete")
{
    
    $d_c_id = $_POST['d_c_id'];

$center_delete = "update center_details SET center_status = 'INACTIVE' WHERE center_code = ".$d_c_id;
$center_delete = $mysqli->query($center_delete);

}

?>