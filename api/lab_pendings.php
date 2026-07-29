<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
$rec_date = date('Y-m-d',strtotime($data['date']));
$sess = $data['sess'];

   
if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{
 $string ='';
$string .= "SELECT d_id,d_sno FROM center_dairy_reception WHERE d_date = '$rec_date'";

if($sess=="both")
{
 
}
else
{
   $string .= " AND d_session = '".$sess."'";
}
$string .= " AND d_fat = 0 AND d_snf = 0 AND d_center_id = 0 AND d_a_comp_id = $comp_code ORDER BY d_sno ASC";

$dairy_rec_result =  $string;

$dairy_result = $mysqli->query($dairy_rec_result); 
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);


$dairy_data = array();

    // Loop through the result set and fetch each row
    do {
        // Add the current row to the $dairy_data array
        $dairy_data[] = $row_dairy;
    }while ($row_dairy = mysqli_fetch_assoc($dairy_result));

$responseData = array(
    'success' => true,
    'total_rows' => $total_dairy_rows,
    'dairy_data' => $dairy_data
);

}

   
header("Content-Type: application/json");
echo json_encode($responseData);
exit();

}

?>