<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){
$responseData = array(
            
        );

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
   
if ($apiToken !== $API_KEY) {
        $responseData = array(
            'success' => false,
            'error' => 'Invalid API token'
        );


           http_response_code(400);

   
header("Content-Type: application/json");
echo json_encode($responseData);
exit();
    }



    else
{

$result_route = "SELECT * FROM route_details WHERE route_center_id = 0 AND route_status = 'ACTIVE' ORDER BY route_id ASC";
                            $route_result = $mysqli->query($result_route);
                            $row_route = mysqli_fetch_assoc($route_result);
                $total_route_rows = mysqli_num_rows($route_result);

$route_data = array();

    // Loop through the result set and fetch each row
    do {
        // Add the current row to the $dairy_data array
        $route_data[] = $row_route;
    }while ($row_route = mysqli_fetch_assoc($route_result));

$responseData = array(
    'success' => true,
    'total_rows' => $total_route_rows,
    'dairy_data' => $route_data
);

   http_response_code(200);

   
header("Content-Type: application/json");
echo json_encode($responseData);
exit();

}


}
else
{
   http_response_code(400);

}

?>