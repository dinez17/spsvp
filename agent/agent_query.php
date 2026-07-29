<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();


switch ($_POST['agentquerytype']) {
        case 'insert':

         $a_code = $_POST['a_code'];
    $a_name = $_POST['a_name'];
    $a_address = $_POST['a_address'];
    $a_city = $_POST['a_city'];
    $a_pincode = $_POST['a_pincode'];
    $a_email = $_POST['a_email'];
    $a_mobile = $_POST['a_mobile'];
    $a_sms_alert = $_POST['a_sms_alert'];
    $a_email_alert = $_POST['a_email_alert'];    
    $a_c_id = $_POST['a_c_id'];
    $a_r_id = $_POST['a_r_id'];
    $a_mop = $_POST['a_mop'];
    $a_ac_name = $_POST['a_ac_name'];
    $a_ac_no = $_POST['a_ac_no'];
    $a_bank_name = $_POST['a_bank_name'];
    $a_branch = $_POST['a_branch'];
    $a_ifsc_code = $_POST['a_ifsc_code'];
      $comp_code = $_SESSION['mp_usercomp'];

$agent_insert = "INSERT INTO agent_details(agent_code, agent_name, agent_address, agent_city, agent_pincode, agent_mobile, agent_email, agent_mop, agent_ac_name, agent_bank, agent_ac_no, agent_ifsc_code, agent_branch, agent_sms_alert, agent_email_alert, agent_route_id,agent_center_id, agent_comp_id) VALUES ($a_code,'$a_name','$a_address','$a_city','$a_pincode','$a_mobile','$a_email','$a_mop','$a_ac_name','$a_bank_name','$a_ac_no','$a_ifsc_code','$a_branch', $a_sms_alert, $a_email_alert, $a_r_id, $a_c_id, $comp_code)";
$agent_insert_result = $mysqli->query($agent_insert);
echo $agent_insert_result;
        break;
        
        case 'delete':

         $d_a_id = $_POST['d_a_id'];

        $agent_delete = "DELETE FROM agent_details WHERE agent_id = ".$d_a_id;
        $agent_delete = $mysqli->query($agent_delete);

        break;
        case 'get_route':

        $cid= $_POST['c_id'];
    $result_route1 = "SELECT route_id, route_code, route_name FROM route_details WHERE route_center_id = $cid AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
                            $route1_result = $mysqli->query($result_route1);
                            $row_route1 = mysqli_fetch_assoc($route1_result);
                $total_route1_rows = mysqli_num_rows($route1_result);
 echo '<option id="0" value="ALL">';

                if($total_route1_rows>0)
                {
                do
                {
                    echo '<option id="'.$row_route1['route_id'].'" value="'.$row_route1['route_code'].'-'.$row_route1['route_name'].'">';
                }while($row_route1 = mysqli_fetch_assoc($route1_result));
                }

        break;
        case 'get_route1':

        $cid= $_POST['c_id'];
    $result_route1 = "SELECT route_id, route_code, route_name FROM route_details WHERE route_center_id = $cid AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]."ORDER BY route_id ASC";
                            $route1_result = $mysqli->query($result_route1);
                            $row_route1 = mysqli_fetch_assoc($route1_result);
                $total_route1_rows = mysqli_num_rows($route1_result);
 echo '<option id="0" value="ALL">';
                if($total_route1_rows>0)
                {
                do
                {
                    echo '<option id="'.$row_route1['route_id'].'" value="'.$row_route1['route_code'].'-'.$row_route1['route_name'].'">';
                }while($row_route1 = mysqli_fetch_assoc($route1_result));
                }

        break;
        

        case 'update':

        $e_a_id = $_POST['e_a_id'];
        $e_a_code = $_POST['e_a_code'];
        $e_a_name = $_POST['e_a_name'];
        $e_a_address = $_POST['e_a_address'];
        $e_a_city = $_POST['e_a_city'];
        $e_a_pincode = $_POST['e_a_pincode'];
        $e_a_email = $_POST['e_a_email'];
        $e_a_mobile = $_POST['e_a_mobile'];
        $e_a_sms_alert = $_POST['e_a_sms_alert'];
        $e_a_email_alert = $_POST['e_a_email_alert'];
        $e_a_mop = $_POST['e_a_mop'];
        $e_a_ac_name = $_POST['e_a_ac_name'];
        $e_a_ac_no = $_POST['e_a_ac_no'];
        $e_a_bank_name = $_POST['e_a_bank_name'];
        $e_a_branch = $_POST['e_a_branch'];
        $e_a_ifsc_code = $_POST['e_a_ifsc_code'];
        $e_a_r_id = $_POST['e_a_r_id'];

        $agent_update = "UPDATE agent_details SET agent_name = '$e_a_name', agent_address = '$e_a_address', agent_city = '$e_a_city',    agent_pincode = '$e_a_pincode', agent_mobile = '$e_a_mobile', agent_email = '$e_a_email', agent_mop = '$e_a_mop',agent_ac_name = '$e_a_ac_name', agent_bank = '$e_a_bank_name', agent_ac_no = '$e_a_ac_no', agent_ifsc_code = '$e_a_ifsc_code',
        agent_branch = '$e_a_branch', agent_sms_alert = $e_a_sms_alert, agent_email_alert = $e_a_email_alert, agent_route_id = $e_a_r_id WHERE agent_id = $e_a_id";
        $agent_update = $mysqli->query($agent_update);


        echo $agent_update;
        break;

        case 'splincupdate':
        $splinc_a_id = $_POST['splinc_a_id'];
        $splinc_a_code = $_POST['splinc_a_code'];
        $splinc_value = $_POST['splinc_value'];
        $splinc_value_bm = $_POST['splinc_value_bm'];

        $agent_spl_inc_update = "UPDATE agent_details SET agent_spl_inc = $splinc_value,agent_spl_inc_bm = $splinc_value_bm WHERE agent_id = ".$splinc_a_id;
        $agent_spl_inc_update = $mysqli->query($agent_spl_inc_update);

        break;
        case 'add_bulk_agent':
            # code...
 
    $a_name = 'NEW';
    $center_id = $_POST['b_a_c_id'];
    $route_id = $_POST['b_a_r_id'];
    $count = $_POST['a_count'];

$result_agent = "SELECT TOP 1 agent_id,agent_code FROM agent_details WHERE agent_center_id = $center_id AND agent_route_id = $route_id AND agent_comp_id = ".$_SESSION["mp_usercomp"]." ORDER BY agent_id DESC ";
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);

if($total_agent_rows>0)
{
    
        $starting_code = $row_agent['agent_code']+1;
}
else
{
$starting_code = 1;
}

for($i=1; $i<=$count; $i++)
{

$agent_insert = "INSERT INTO agent_details(agent_code, agent_name, agent_route_id,agent_center_id, agent_comp_id) VALUES ($starting_code,'$a_name', $route_id, $center_id, ".$_SESSION['mp_usercomp'].")";
$agent_insert_result = $mysqli->query($agent_insert);
$starting_code++;
}     


            break;
    
}


?>