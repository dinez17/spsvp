<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';

if(isset($_POST['routequerytype']) && $_POST['routequerytype'] == "getcenter")
{
	if(isset($_POST['g_c_id']))
	{
	$center_id = $_POST['g_c_id'];

	}
	else
	{
	$center_id = 0;

	}

$result_route = "SELECT * FROM route_details WHERE route_center_id = $center_id AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
                            $route_result = $mysqli->query($result_route);
                            $row_route = mysqli_fetch_assoc($route_result);
                $total_route_rows = mysqli_num_rows($route_result);


if($total_route_rows>0)
{
	
	do
	{
		if($row_route['route_center_id']==0)
		{
			$row_center['center_name'] = 'PLANT';
		}
		else
		{
			$result_center = "SELECT * FROM center_details WHERE center_code = ".$row_route['route_center_id'];
                            $center_result = $mysqli->query($result_center);
                            $row_center = mysqli_fetch_assoc($center_result);
                $total_center_rows = mysqli_num_rows($center_result);
		}
	

		echo "<tr id=".$row_route['route_id']."><td>".$row_route['route_code']."</td><td>".$row_route['route_name']."</td><td>".$row_center['center_name']."</td>";

		echo "<td style='text-align:right;'>
		<input class='t_r_id' name='t_r_id[".$row_route['route_id']."]' id='t_r_id[".$row_route['route_id']."]' value='".$row_route['route_id']."' type='hidden'>
		<input class='t_r_code' name='t_r_code[".$row_route['route_id']."]' id='t_r_code[".$row_route['route_id']."]' value='".$row_route['route_code']."' type='hidden'>
		<input class='t_r_name' name='t_r_name[".$row_route['route_id']."]' id='t_r_name[".$row_route['route_id']."]' value='".$row_route['route_name']."' type='hidden'>
		<input class='t_r_c_id' name='t_r_c_id[".$row_route['route_id']."]' id='t_r_c_id[".$row_route['route_id']."]' value='".$row_route['route_center_id']."' type='hidden'>
		
  <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#editroutemodal' onclick='r_edit(".$row_route['route_id'].")'>Edit</button>
  <button type='button' class='btn btn-danger'  onclick='r_delete(".$row_route['route_id'].",".$row_route['route_center_id'].")'>Delete</button>
</td></tr>";

	}while ($row_route = mysqli_fetch_assoc($route_result));
}
}

?>
