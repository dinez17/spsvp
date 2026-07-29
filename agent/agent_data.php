<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();

  switch ($_POST['agentquerytype']) {

  	case 'getagent':

  		$center_id = $_POST['g_c_id'];
	$route_id = $_POST['g_r_id'];

if($route_id>0)
{
$result_agent = "SELECT * FROM agent_details WHERE agent_center_id = $center_id AND agent_route_id = $route_id AND agent_status = 'ACTIVE' AND agent_comp_id = ".$_SESSION["mp_usercomp"]." ORDER BY agent_id ASC";
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);
}
else
{
  $result_agent = "SELECT * FROM agent_details WHERE agent_center_id = $center_id AND agent_status = 'ACTIVE' AND agent_comp_id = ".$_SESSION["mp_usercomp"]." ORDER BY agent_id ASC";
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);
}

if($total_agent_rows>0)
{
	do
	{

		echo "<tr id=".$row_agent['agent_id'].">
		<td>".$row_agent['agent_code']."</td><td data-editable='true'>".$row_agent['agent_name']."</td><td>".$row_agent['agent_bank']."</td><td>".
$row_agent['agent_ifsc_code']."</td><td>".$row_agent['agent_ac_no']."</td><td>".floatval($row_agent['agent_spl_inc'])."</td><td>".floatval($row_agent['agent_spl_inc_bm'])."</td>";


echo "<input class='t_a_id' name='t_a_id[".$row_agent['agent_id']."]' id='t_a_id[".$row_agent['agent_id']."]' value='".$row_agent['agent_id']."' type='hidden'>
<input class='t_a_code' name='t_a_code[".$row_agent['agent_id']."]' id='t_a_code[".$row_agent['agent_id']."]' value='".$row_agent['agent_code']."' type='hidden'>
<input class='t_a_name' name='t_a_name[".$row_agent['agent_id']."]' id='t_a_name[".$row_agent['agent_id']."]' value='".$row_agent['agent_name']."' type='hidden'>
<input class='t_a_address' name='t_a_address[".$row_agent['agent_id']."]' id='t_a_address[".$row_agent['agent_id']."]' value='".$row_agent['agent_address']."' type='hidden'>
<input class='t_a_city' name='t_a_city[".$row_agent['agent_id']."]' id='t_a_city[".$row_agent['agent_id']."]' value='".$row_agent['agent_city']."' type='hidden'>
<input class='t_a_pincode' name='t_a_pincode[".$row_agent['agent_id']."]' id='t_a_pincode[".$row_agent['agent_id']."]' value='".$row_agent['agent_pincode']."' type='hidden'>
<input class='t_a_email' name='t_a_email[".$row_agent['agent_id']."]' id='t_a_email[".$row_agent['agent_id']."]' value='".$row_agent['agent_email']."' type='hidden'>
<input class='t_a_mobile' name='t_a_mobile[".$row_agent['agent_id']."]' id='t_a_mobile[".$row_agent['agent_id']."]' value='".$row_agent['agent_mobile']."' type='hidden'>
<input class='t_a_mop' name='t_a_mop[".$row_agent['agent_id']."]' id='t_a_mop[".$row_agent['agent_id']."]' value='".$row_agent['agent_mop']."' type='hidden'>
<input class='t_a_ac_name' name='t_a_ac_name[".$row_agent['agent_id']."]' id='t_a_ac_name[".$row_agent['agent_id']."]' value='".$row_agent['agent_ac_name']."' type='hidden'>
<input class='t_a_ac_no' name='t_a_ac_no[".$row_agent['agent_id']."]' id='t_a_ac_no[".$row_agent['agent_id']."]' value='".$row_agent['agent_ac_no']."' type='hidden'>
<input class='t_a_bank_name' name='t_a_bank_name[".$row_agent['agent_id']."]' id='t_a_bank_name[".$row_agent['agent_id']."]' value='".$row_agent['agent_bank']."' type='hidden'>
<input class='t_a_branch' name='t_a_branch[".$row_agent['agent_id']."]' id='t_a_branch[".$row_agent['agent_id']."]' value='".$row_agent['agent_branch']."' type='hidden'>
<input class='t_a_ifsc_code' name='t_a_ifsc_code[".$row_agent['agent_id']."]' id='t_a_ifsc_code[".$row_agent['agent_id']."]' value='".$row_agent['agent_ifsc_code']."' type='hidden'>
<input class='t_a_sms_alert' name='t_a_sms_alert[".$row_agent['agent_id']."]' id='t_a_sms_alert[".$row_agent['agent_id']."]' value='".$row_agent['agent_sms_alert']."' type='hidden'>
<input class='t_a_email_alert' name='t_a_email_alert[".$row_agent['agent_id']."]' id='t_a_email_alert[".$row_agent['agent_id']."]' value='".$row_agent['agent_email_alert']."' type='hidden'>
<input class='t_a_spl_inc' name='t_a_spl_inc[".$row_agent['agent_id']."]' id='t_a_spl_inc[".$row_agent['agent_id']."]' value='".floatval($row_agent['agent_spl_inc'])."' type='hidden'>
<input class='t_a_spl_inc_bm' name='t_a_spl_inc_bm[".$row_agent['agent_id']."]' id='t_a_spl_inc_bm[".$row_agent['agent_id']."]' value='".floatval($row_agent['agent_spl_inc_bm'])."' type='hidden'>

<input class='t_a_center_id' name='t_a_center_id[".$row_agent['agent_id']."]' id='t_a_center_id[".$row_agent['agent_id']."]' value='".$row_agent['agent_center_id']."' type='hidden'>";
echo "<td width=125px style='text-align:right;'><input class='t_a_route_id' name='t_a_route_id[".$row_agent['agent_id']."]' id='t_a_route_id[".$row_agent['agent_id']."]' value='".$row_agent['agent_route_id']."' type='hidden'><button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#editagentmodal' onclick='a_edit(".$row_agent['agent_id'].")'>Edit</button>";
if($_SESSION["mp_usergroup"]<>4)
{
		
	 echo "<button type='button' class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#splincmodal'  onclick='a_spl_inc(".$row_agent['agent_id'].")'>Spl Incentive</button>
  
  <button type='button' class='btn btn-danger'  onclick='a_delete(".$row_agent['agent_id'].")'>Delete</button>";
}
echo "</td></tr>";

	}while ($row_agent = mysqli_fetch_assoc($agent_result));
}


  		break;
  		case 'getagentcode':


  		$agent_code = $_POST['agent_code'];
      $center_code = $_POST['c_id'];
	$result_agent = "SELECT agent_id FROM agent_details WHERE agent_code = '$agent_code' AND agent_center_id = $center_code AND agent_status = 'ACTIVE' AND agent_comp_id = ".$_SESSION["mp_usercomp"];
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);
               if($total_agent_rows>0)
               {
               	echo 1;
               }
               else
               {
               	echo 0;
               }

               
  		break;
      case 'getcenter':
      echo "<option id='0' value='P001-PLANT'></option>";
      break;
  	
  	default:
  		// code...
  		break;
  }


?>
