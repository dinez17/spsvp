<?php
$page_id = 999;
include("../controller_db/controller_db.php");
include '../check_token.php';

switch ($_POST['wgquerytype']) {
    case 'insert':
         $w_s_date = $_POST['w_s_date'];
    $w_e_date = $_POST['w_e_date'];
    $w_menuid = date("d-m-Y", strtotime($_POST['w_s_date'])).' To '.date("d-m-Y", strtotime($_POST['w_e_date']));
   
   $select_week = "SELECT * FROM week_group_details WHERE w_sdate = '$w_s_date' AND w_edate = '$w_e_date' AND w_status = 'ACTIVE' AND w_comp_code = ".$_SESSION["mp_usercomp"];
    $week_result = $mysqli->query($select_week);
                $total_week_rows = mysqli_fetch_assoc($week_result);

if($total_week_rows==0)
{
$week_insert = "INSERT INTO week_group_details(w_sdate, w_edate, w_menu, w_comp_code) VALUES ('$w_s_date', '$w_e_date', '$w_menuid', ".$_SESSION["mp_usercomp"].")";
$week_insert_result = $mysqli->query($week_insert);
}
else
{
    echo "Week Group Already Exist!";
}
        break;
        case 'delete':
        $w_id = $_POST['d_wg_id'];

        $center_delete = "update week_group_details SET w_status = 'INACTIVE' WHERE week_id = ".$w_id;
        $center_delete = $mysqli->query($center_delete);
        break;
    
}


?>