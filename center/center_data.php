<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';
include '../select_center.php';

if($total_center_rows>0)
{
	do
	{
		echo "<tr id=".$row_center['center_code']."><td>".$row_center['center_suffix_code']."</td><td>".$row_center['center_name']."</td><td>".$row_center['center_milk_conversion_value']."</td><td style='text-align:right;'>
		<input class='t_c_id' name='t_c_id[".$row_center['center_code']."]' id='t_c_id[".$row_center['center_code']."]' value='".$row_center['center_code']."' type='hidden'>
		<input class='t_c_code' name='t_c_code[".$row_center['center_code']."]' id='t_c_code[".$row_center['center_code']."]' value='".$row_center['center_suffix_code']."' type='hidden'>
		<input class='t_c_name' name='t_c_name[".$row_center['center_code']."]' id='t_c_name[".$row_center['center_code']."]' value='".$row_center['center_name']."' type='hidden'>
		<input class='t_c_conv_value' name='t_c_conv_value[".$row_center['center_code']."]' id='t_c_conv_value[".$row_center['center_code']."]' value='".$row_center['center_milk_conversion_value']."' type='hidden'>
		
  <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#editcentermodal' onclick='c_edit(".$row_center['center_code'].")'>Edit</button>
  <button type='button' class='btn btn-danger'  onclick='c_delete(".$row_center['center_code'].")'>Delete</button>
</td></tr>";
		

	}while ($row_center = mysqli_fetch_assoc($center_result));
}

?>
