<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
        $d_id = $data["d_id"];
        $fat = $data["fat"];
        $snf = $data["snf"];
   
if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{


$fs_update = "UPDATE center_dairy_reception SET d_fat = '$fat', d_snf = '$snf' WHERE d_id = $d_id";
  $fs_update_result = $mysqli->query($fs_update);
$response = array(
            'success' => $fs_update_result
            
        );

}

   
header("Content-Type: application/json");
echo json_encode($response);
exit();

}

?>