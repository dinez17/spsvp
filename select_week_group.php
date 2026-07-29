<?php 

$result_week_group = "SELECT week_id,w_sdate,w_edate,w_menu FROM week_group_details WHERE w_status = 'ACTIVE' AND w_comp_code = ".$_SESSION["mp_usercomp"]."ORDER BY week_group_code DESC";
                            $week_group_result = $mysqli->query($result_week_group); 
                            $row_week_group = mysqli_fetch_assoc($week_group_result);
                $total_week_group_rows = mysqli_num_rows($week_group_result);

?>