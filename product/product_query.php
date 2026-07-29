<?php
$page_id = 999;
include("../controller_db/controller_db.php");
include '../check_token.php';

if(isset($_POST['productquerytype']) && $_POST['productquerytype'] == "insert")
{
    $p_code = $_POST['p_code'];
    $p_name = $_POST['p_name'];
    $op_stock = $_POST['op_stock'];
      

$product_insert = "INSERT INTO product_details(product_code, product_name,product_op_stock, product_comp_code) VALUES ('$p_code','$p_name','$op_stock',".$_SESSION["mp_usercomp"].")";
$product_insert_result = $mysqli->query($product_insert);

}

elseif(isset($_POST['productquerytype']) && $_POST['productquerytype'] == "update")
{
    
    $e_p_id = $_POST['e_p_id'];
    $e_p_code = $_POST['e_p_code'];
    $e_p_name = $_POST['e_p_name'];
    $e_op_stock = $_POST['e_op_stock'];
      

$product_update = "UPDATE product_details SET product_code = '$e_p_code', product_name = '$e_p_name', product_op_stock= '$e_op_stock' WHERE product_id = ".$e_p_id;
$product_update_result = $mysqli->query($product_update);

}

elseif(isset($_POST['productquerytype']) && $_POST['productquerytype'] == "delete")
{
    
    $d_p_id = $_POST['d_p_id'];

$product_delete = "DELETE FROM product_details WHERE product_id =".$d_p_id;
$product_delete = $mysqli->query($product_delete);

}

?>