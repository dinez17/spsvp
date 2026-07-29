<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
  $agent_code = $data['agent_code'];

   
if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{


  $result_agent = "SELECT ad.agent_name,ad.agent_status,rd.route_id, rd.route_name FROM agent_details AS ad JOIN route_details AS rd ON ad.agent_route_id = rd.route_id WHERE ad.agent_code = $agent_code AND  ad.agent_center_id = 0 AND ad.agent_status = 'ACTIVE' ORDER BY ad.agent_id ASC";

                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);

if($total_agent_rows>0)
{
 $response = array(
            "success" => true,
    "agent_name"=> $row_agent['agent_name'],
    "agent_status"=> $row_agent['agent_status'],
    "route_id"=> $row_agent['route_id'],
    "route_name"=> $row_agent['route_name']
        );
}





}

   
header("Content-Type: application/json");
echo json_encode($response);
exit();

}
$mysqli->close();

?>