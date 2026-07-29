<?php 

$result_center = "SELECT * FROM center_details WHERE center_status = 'ACTIVE' AND center_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY center_code ASC";
                            $center_result = $mysqli->query( $result_center); 
                            $row_center = mysqli_fetch_assoc($center_result);
                $total_center_rows = mysqli_num_rows($center_result);

?>