<?php
include("controller_db/controller_db.php");

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] === "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    
        $apiToken = $data['apiToken'];
    


if ($apiToken !== $API_KEY) {
        $response = 'Failed' ;
    }
    else
    {
    	$response = 'success' ;
    }

    

// Encode the response as JSON and echo it
echo $response;

}

?>