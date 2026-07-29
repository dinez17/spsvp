<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
        $r_code = $data["rcode"];
        $r_name = $data["rname"];
    $r_c_id = 0;
   
if ($apiToken !== $API_KEY) {
        $responseData = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{

$result_route = "SELECT * FROM route_details WHERE route_code = '$r_code'";
                            $route_result = $mysqli->query($result_route);
                            $row_route = mysqli_fetch_assoc($route_result);
                $total_route_rows = mysqli_num_rows($route_result);
      if($total_route_rows>0)
      {
$responseData = array(
            'success' => false,
            'error' => 'Route Code Aldready Exist!'
        );
      }
      else
      {

$route_insert = "INSERT INTO route_details(route_code, route_name, route_center_id, route_comp_code) VALUES ('$r_code','$r_name', $r_c_id, $comp_code)";
$route_insert_result = $mysqli->query($route_insert);

$responseData = array(
    'success' => $route_insert_result
);

      }

}

   
header("Content-Type: application/json");
echo json_encode($responseData);
exit();

}

?>