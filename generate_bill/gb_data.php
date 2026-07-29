<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();

 switch ($_POST['gb_querytype']) {
case 'getcenter':
// $result_center = "SELECT center_code, center_suffix_code, center_name FROM center_details WHERE center_status = 'ACTIVE' AND center_comp_code = ".$_SESSION["mp_usercomp"]."ORDER BY center_code ASC";
//                             $center_result = $mysqli->query($result_center);
//                             $row_center = mysqli_fetch_assoc($center_result);
//                 $total_center_rows = mysqli_num_rows($center_result);
//                 if($_POST['hide_plant']=="")
//                 {
                echo '<option id="0" value="P001-PLANT">';
  //               }
  //               if($total_center_rows>0)
  //               {
  //               	do{
  //               	 echo '<option id="'.$row_center['center_code'].'" value="'.$row_center['center_suffix_code'].'-'.$row_center['center_name'].'">';
  // }while ($row_center = mysqli_fetch_assoc($center_result));
  //               }

break;

case 'getwg':
$result_week = "SELECT week_id, w_menu FROM week_group_details WHERE w_status = 'ACTIVE' AND w_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY week_id DESC LIMIT 15";
                            $week_result = $mysqli->query($result_week);
                            $row_week = mysqli_fetch_assoc($week_result);
                $total_week_rows = mysqli_num_rows($week_result);
if($total_week_rows>0)
{
	do
	{
		echo '<option id="'.$row_week['week_id'].'" value="'.$row_week['w_menu'].'">';		

	}while ($row_week = mysqli_fetch_assoc($week_result));
}

break;

}
 ?>