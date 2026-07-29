<?php
include("controller_db/controller_db.php");

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] === "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    
        $apiToken = $data['apiToken'];
    
$d1 = date('Y-m-d',strtotime($data['date']));
$sess = $data['sess'];

   
if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{




                $result_de_count1 = "SELECT COALESCE(COUNT(d_id), 0) AS sno,
       COALESCE(SUM(d_kgs), 0) AS kgs,
       COALESCE(SUM(d_ltrs), 0) AS ltrs
FROM center_dairy_reception
WHERE d_date = '$d1' AND d_center_id = 0 AND d_session = '$sess'";
                            $de_count_result1 = $mysqli->query($result_de_count1); 
                            $row_de_count_result1 = mysqli_fetch_assoc($de_count_result1);
                $total_de_count1 = mysqli_num_rows($de_count_result1);
 $sno = isset($row_de_count_result1['sno']) ? $row_de_count_result1['sno'] : 0;
 $kgs = isset($row_de_count_result1['kgs']) ? $row_de_count_result1['kgs'] : 0;
        $ltrs = isset($row_de_count_result1['ltrs']) ? $row_de_count_result1['ltrs'] : 0;

	$response = array(
            'success' => true,
            'date' => $d1,
            'sno' => ++$sno,
            'total_kgs' => $kgs,
            'total_ltrs' => $ltrs
        );

}

}
header("Content-Type: application/json");
echo json_encode($response);
exit();

?>