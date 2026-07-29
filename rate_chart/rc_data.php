<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';

switch ($_POST['rcquerytype']) {
	case 'getcenterrc':
		$center_id = $_POST['g_c_id'];

$result_rc = "SELECT rc_id,rc_date,rc_type,rc_code,cm_inc,bm_inc,rc_default,rc_center_code FROM center_ratechart_details WHERE rc_center_code = $center_id AND rc_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY rc_default DESC, rc_id DESC";
                            $rc_result = $mysqli->query($result_rc);
                            $row_rc = mysqli_fetch_assoc($rc_result);
                $total_rc_rows = mysqli_num_rows($rc_result);


if($total_rc_rows>0)
{
	
	do
	{
		if ($row_rc['rc_type']==1) {
			$rc_type = '(FAT+SNF) X RATE';
		}
		else
		{
			$rc_type = 'TS VALUE X RATE';
		}
		
		echo "<tr id=".$row_rc['rc_id']."><td>".date('d-m-Y',strtotime($row_rc['rc_date']))."</td><td>".$row_rc['rc_code']."</td><td>".$rc_type."</td><td>".floatval($row_rc['cm_inc'])."</td><td>".floatval($row_rc['bm_inc'])."</td>";

		
  if($row_rc['rc_default']==1)
		{
			echo "<td style='text-align:right;'>		
  <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#editroutemodal'>DEFAULT</button>";
		}
		else
		{
			echo "<td style='text-align:right;'>		
  <button type='button' class='btn btn-outline-success' data-bs-toggle='modal' data-bs-target='#editroutemodal' onclick='rc_set_default(".$row_rc['rc_id'].",".$row_rc['rc_center_code'].")'>UNUSED</button>";
		}
		echo "<button type='button' class='btn btn-info'  onclick='rc_open(".$row_rc['rc_id'].",".$row_rc['rc_center_code'].")'>VIEW</button>

</td></tr>";


	}while ($row_rc = mysqli_fetch_assoc($rc_result));
}
		break;



		case 'getcenterrclist':
		$center_id = $_POST['g_c_id'];

$result_rc = "SELECT rc_id,rc_date,rc_type,rc_code,cm_inc,bm_inc,rc_default,rc_center_code FROM center_ratechart_details WHERE rc_center_code = $center_id AND rc_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY rc_default DESC, rc_id DESC";
                            $rc_result = $mysqli->query($result_rc);
                            $row_rc = mysqli_fetch_assoc($rc_result);
                $total_rc_rows = mysqli_num_rows($rc_result);


if($total_rc_rows>0)
{
	
	do
	{
		
		 echo '<option id="'.$row_rc['rc_id'].'" value="'.$row_rc['rc_code'].'">';

	}while ($row_rc = mysqli_fetch_assoc($rc_result));
}
		break;
	
}

	


?>
