<?php 

$result_route = "SELECT route_id, route_code, route_name, route_center_id FROM route_details WHERE route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]."ORDER BY route_id ASC";
                            $route_result = $mysqli->query($result_route); 
                            $row_route = mysqli_fetch_assoc($route_result);
                $total_route_rows = mysqli_num_rows($route_result);

?>
