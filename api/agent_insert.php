<?php
include("controller_db/controller_db.php");
       

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data["apiToken"];
        
    $a_code = $data['a_code'];
    $a_name = !empty($data['a_name']) ? $data['a_name'] : '-';
    $a_address = !empty($data['a_address']) ? $data['a_address'] : '-';
    $a_city = !empty($data['a_city']) ? $data['a_city'] : '-';
    $a_pincode = !empty($data['a_pincode']) ? $data['a_pincode'] : '-';
    $a_email = !empty($data['a_email']) ? $data['a_email'] : '-';
    $a_mobile = !empty($data['a_mobile']) ? $data['a_mobile'] : '-';
    $a_sms_alert = $data['a_sms_alert'];
    $a_email_alert = $data['a_email_alert'];
    $a_c_id = 0;
    $a_r_id = $data['a_r_id'];
    $a_mop = !empty($data['a_mop']) ? $data['a_mop'] : '-';
    $a_ac_name = !empty($data['a_ac_name']) ? $data['a_ac_name'] : '-';
    $a_ac_no = !empty($data['a_ac_no']) ? $data['a_ac_no'] : '-';
    $a_bank_name = !empty($data['a_bank_name']) ? $data['a_bank_name'] : '-';
    $a_branch = !empty($data['a_branch']) ? $data['a_branch'] : '-';
    $a_ifsc_code = !empty($data['a_ifsc_code']) ? $data['a_ifsc_code'] : '-';






   
if ($apiToken !== $API_KEY) {
        $responseData = array(
            'success' => false,
            'error' => 'Invalid API token'
        );
    }



    else
{



$result_agent = "SELECT agent_id FROM agent_details WHERE agent_code = $a_code AND agent_center_id = $a_c_id AND agent_status = 'ACTIVE'";
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);
               if($total_agent_rows>0)
               {
                $responseData = array(
            'success' => false,
            'Message' => 'Agent Code Already Exist!'
        );
               }
               else
               {
                
$agent_insert = "INSERT INTO agent_details(agent_code, agent_name, agent_address, agent_city, agent_pincode, agent_mobile, agent_email, agent_mop, agent_ac_name, agent_bank, agent_ac_no, agent_ifsc_code, agent_branch, agent_sms_alert, agent_email_alert, agent_route_id,agent_center_id, agent_comp_id) VALUES ($a_code,'$a_name','$a_address','$a_city','$a_pincode','$a_mobile','$a_email','$a_mop','$a_ac_name','$a_bank_name','$a_ac_no','$a_ifsc_code','$a_branch', $a_sms_alert, $a_email_alert, $a_r_id, $a_c_id, $comp_code)";
$agent_insert_result = $mysqli->query($agent_insert);      

$responseData = array(
    'success' => $agent_insert_result,
    'Message' => 'Agent Insert Successfully!'

);

               }




}

   
header("Content-Type: application/json");
echo json_encode($responseData);
exit();

}

?>