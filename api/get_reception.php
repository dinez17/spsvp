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
$string .= "SELECT cdr.*, rd.route_name FROM center_dairy_reception AS cdr JOIN route_details AS rd ON cdr.d_a_route = rd.route_id
 WHERE d_date = '$rec_date'";

if($sess==="BOTH")
{
 
}
else
{
   $string .= " AND d_session = '".$sess."'";
}
$string .= " AND d_center_id = 0 AND d_a_comp_id = $comp_code ORDER BY d_id DESC";

$dairy_rec_result =  $string;

$dairy_result = $mysqli->query($dairy_rec_result); 
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);

if($total_dairy_rows>0)
{
$dairy_data = array();
$t_cans =0;
$t_kgs =0;
$t_ltrs =0;
$t_wfat =0;
$t_wsnf =0;
$t_amt =0;
    // Loop through the result set and fetch each row
    do {
        // Add the current row to the $dairy_data array
        $dairy_data[] = $row_dairy;
        $t_cans += $row_dairy['d_cans'];
$t_kgs += $row_dairy['d_kgs'];
$t_ltrs += $row_dairy['d_ltrs'];
$t_wfat += $row_dairy['d_wfat'];
$t_wsnf += $row_dairy['d_wsnf'];
$t_amt += $row_dairy['d_amount'];
    }while ($row_dairy = mysqli_fetch_assoc($dairy_result));
$dairy_total = array('total_cans' => $t_cans,
'total_kgs' => number_format($t_kgs,2),
'total_ltrs' => number_format($t_ltrs,2),
'total_fat' => number_format(($t_wfat/$t_kgs),2),
'total_snf' => number_format(($t_wsnf/$t_kgs),2),
'total_amt' => number_format($t_amt,2));


$responseData = array(
    'success' => true,
    'total_rows' => $total_dairy_rows,
    'dairy_data' => $dairy_data,
    'dairy_total' => $dairy_total
);
}
else
{
    $responseData = array(
    'success' => true,
    'total_rows' => $total_dairy_rows);
    
}
}

   
header("Content-Type: application/json");
echo json_encode($responseData);
exit();

}

?>