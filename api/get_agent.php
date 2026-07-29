<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
  $route_id = $data['route_id'];

   
if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{


if($route_id>0)
{
$result_agent = "SELECT ad.*,rd.route_name FROM agent_details AS ad JOIN route_details AS rd ON ad.agent_route_id = rd.route_id WHERE ad.agent_center_id = 0 AND ad.agent_route_id = $route_id AND ad.agent_status = 'ACTIVE' ORDER BY ad.agent_id ASC";
                          
}
else
{
  $result_agent = "SELECT ad.*,rd.route_name FROM agent_details AS ad JOIN route_details AS rd ON ad.agent_route_id = rd.route_id WHERE ad.agent_center_id = 0 AND ad.agent_status = 'ACTIVE' ORDER BY ad.agent_id ASC";
}
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);

$agent_data  = array();
if($total_agent_rows>0)
{
  do
  {
    $agent_data[] = $row_agent;

  }while ($row_agent = mysqli_fetch_assoc($agent_result));
}


$response = array(
            'success' => true,
            'total_rows' => $total_agent_rows,
    'agent_data' => $agent_data
        );

}

   
header("Content-Type: application/json");
echo json_encode($response);
exit();

}
$mysqli->close();

?>