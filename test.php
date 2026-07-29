<?php
$page_id = 999;
include("controller_db/controller_db.php");
include 'check_token.php';




// $select_last_update_time = "SELECT `d_created_on` FROM `nano_dairy_reception` ORDER BY `d_created_on` DESC
// ";
//                             $select_last_update_time_result = $mysqli->query($select_last_update_time);
//                             $row_select_last_update_time = mysqli_fetch_assoc($select_last_update_time_result);
// $total_select_last_update_time_rows = mysqli_num_rows($select_last_update_time_result);

// echo $total_select_last_update_time_rows;

// if($total_select_last_update_time_rows>0)
// {
// $last_update = $row_select_last_update_time['last_update_time'];
// }
// else
// {
// $last_update = date('2000-01-01 00:00:00');
// }

// echo $last_update;


$url = 'https://saas.nanodairy.com/api/centers';
$params = array(
    
);

$options = array(
    'http' => array(
        'header' => 'Authorization: Basic QzExNDg6dWpnY2RpaDZ5cGF6eHZ0cQ=='
    )
);

$url = $url . '?' . http_build_query($params);
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

$data = json_decode($response);
// print_r($data);
// access the decoded data
if ($data->success) {
// print_r($data->center_purchases);

    foreach($data->centers as $centers) {
  
   echo $centers->client_cc_id.'-';
   echo $centers->client_cc_name.'-';
   
   echo '<br>';
   // and so on...
}

    // access other properties as needed
} else {
    echo "Error: " . $data->message;
}

?>