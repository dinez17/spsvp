<?php
include("controller_db/controller_db.php");

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data['apiToken'];
      
$rec_date = date('Y-m-d',strtotime($data['reception']['date']));
$r_sno = $data['reception']['sno'];
$rec_sess = $data['reception']['sess'];
$rec_acode = $data['reception']['agent_code'];
$rec_aname = $data['reception']['agent_name'];
$rec_route = $data['reception']['route_id'];
$rec_kg = $data['reception']['kg'];
$rec_ltr = $data['reception']['ltrs'];
$rec_mtype = $data['reception']['milk_type'];
$rec_cans =$data['reception']['cans'];
$rec_rid = $data['reception']['route_id'];

if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }
    else
{


$insert_reception = "INSERT INTO center_dairy_reception(
  d_date, d_session, d_sno,
  d_a_code, d_a_name, 
  d_a_route, d_milk_type, 
  d_kgs, d_ltrs, d_cans, 
  d_center_id, d_a_comp_id, d_created_by) VALUES (
  '$rec_date','$rec_sess', $r_sno,
  $rec_acode, '$rec_aname', 
  $rec_rid, '$rec_mtype', 
  '$rec_kg', '$rec_ltr', $rec_cans, 
  0, $comp_code, 99)";
  $reception_insert_result = $mysqli->query($insert_reception);
  if($reception_insert_result)
  {
    $response = array(
            'success' => $reception_insert_result
        );
  }


}


 
header("Content-Type: application/json");
echo json_encode($response);
exit();

}

?>