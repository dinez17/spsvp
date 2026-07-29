<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();

  switch ($_POST['centerquerytype']) {

  	case 'getcenter':
  	$select_center = "SELECT * FROM center_details WHERE center_status = 'ACTIVE' ORDER BY center_code ASC";
$select_center_result = $mysqli->query($select_center);
$row_select_center = mysqli_fetch_assoc($select_center_result);
$total_select_center_rows = mysqli_num_rows($select_center_result);

if($total_select_center_rows>0)
{
	$sno = 0;
	do
	{
		echo '<tr>
		<td>'.++$sno.'</td>
		<td>'.$row_select_center['center_code'].'</td>
		<td>'.$row_select_center['center_name'].'</td>
		<td><input type=number class="form-control form-control-sm" name=ts_'.$row_select_center['center_code'].' id=ts_'.$row_select_center['center_code'].' value='.$row_select_center['center_ts'].' onchange=update_ts(this.value,this.id)></td>
		<td>'.$row_select_center['center_status'].'</td>
		</tr>';

	}while ($row_select_center = mysqli_fetch_assoc($select_center_result));
}


  	break;


  	case 'getagent':
  	$select_agent = "SELECT * FROM nano_agent_details WHERE agent_status = 'ACTIVE' ORDER BY agent_center_id, agent_code ASC";
$select_agent_result = $mysqli->query($select_agent);
$row_select_agent = mysqli_fetch_assoc($select_agent_result);
$total_select_agent_rows = mysqli_num_rows($select_agent_result);

// echo $total_select_agent_rows;
if($total_select_agent_rows>0)
{
	$sno = 0;
	do
	{

		echo '<tr>
		<td>'.$row_select_agent['agent_code'].'</td>
		<td style="width:75px;">'.$row_select_agent['agent_name'].'</td>
		<td>'.$row_select_agent['agent_center_id'].'</td>
		<td>'.$row_select_agent['agent_center_name'].'</td>
		<td style="width:50px;">'.$row_select_agent['agent_bank'].'</td>
		<td>'.$row_select_agent['agent_ac_no'].'</td>
		<td>'.$row_select_agent['agent_ifsc_code'].'</td>
		<td style="width:50px;">'.$row_select_agent['agent_branch'].'</td>';
		// echo '<td>'.$row_select_agent['agent_spl_inc'].'</td>
		// <td>'.$row_select_agent['agent_spl_inc_bm'].'</td>
		// ';
// 		if($_SESSION["mp_usergroup"]<>4)
// {
		
// 	 echo "<td><button style='width:100px;' type='button' class='btn btn-primary btn-sm' data-bs-toggle='modal' data-bs-target='#splincmodal'  onclick='a_spl_inc(".$row_agent['agent_id'].")'>Spl. Inc</button></td>";
  
// }
		echo '</tr>';

	}while ($row_select_agent = mysqli_fetch_assoc($select_agent_result));
}


  	break;

  	case 'center_ts_update':

  	$ts = $_POST['ts'];
$center_code = $_POST['center_code'];

$center_update = "UPDATE `center_details` SET `center_ts`='$ts' WHERE `center_code`=$center_code";
$center_update_result = $mysqli->query($center_update);

  		break;
  }
