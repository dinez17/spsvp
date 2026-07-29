<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';


$result_week = "SELECT * FROM week_group_details WHERE w_status = 'ACTIVE' AND w_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY week_id DESC";
                            $week_result = $mysqli->query($result_week);
                            $row_week = mysqli_fetch_assoc($week_result);
                $total_week_rows = mysqli_num_rows($week_result);
if($total_week_rows>0)
{
	do
	{

		echo "<tr id=".$row_week['week_id']."><td>".$row_week['w_menu']."</td><td style='text-align:center;'>
  <button type='button' class='btn btn-danger'  onclick='wg_delete(".$row_week['week_id'].")'>Delete</button>
</td></tr>";
		

	}while ($row_week = mysqli_fetch_assoc($week_result));
}

?>
