<?php 
$page_id = 999;

include("controller_db/controller_db.php");
include 'check_token.php';
$comp_code = $_SESSION["mp_usercomp"];
$date = date('Y-m-d');
$area_chart_date = array();

switch ($_POST['dashboard_query']) {
	case "p_collection":
$dairy_rec_result =  "SELECT SUM(d_kgs) as kgs, SUM(d_wfat) as wfat, SUM(d_wsnf) as wsnf FROM center_dairy_reception WHERE d_date = '$date' AND d_center_id = 0 AND d_a_comp_id = $comp_code";

$dairy_result = $mysqli->query($dairy_rec_result); 
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);
                echo number_format($row_dairy['kgs'],2);

	break;
	case "c_collection":
$dairy_rec_result =  "SELECT SUM(d_kgs) as kgs, SUM(d_wfat) as wfat, SUM(d_wsnf) as wsnf FROM center_dairy_reception WHERE d_date = '$date' AND d_center_id > 0 AND d_a_comp_id = $comp_code";

$dairy_result = $mysqli->query($dairy_rec_result); 
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);
                echo number_format($row_dairy['kgs'],2);
	break;
    case "milk_stock":
$result_instock = "SELECT IFNULL(SUM(d_ltrs),0) AS in_stock FROM center_dairy_reception WHERE d_a_comp_id = $comp_code";

    $instock_result = $mysqli->query($result_instock);
                            $row_instock = mysqli_fetch_assoc($instock_result);
$result_outstock = "SELECT IFNULL(SUM(order_item_qty),0) AS out_stock FROM user_invoice_item WHERE comp_code = $comp_code AND item_id = 1";
                            $outstock_result = $mysqli->query($result_outstock); 
                            $row_outstock = mysqli_fetch_assoc($outstock_result);                                      
                echo number_format(($row_instock['in_stock']-$row_outstock['out_stock']),2);
    break;
}

?>