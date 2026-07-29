<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
      $comp_code = $_SESSION['mp_usercomp'];


$options = array(
    'http' => array(
        'header' => 'Authorization: Basic QzExNDg6dWpnY2RpaDZ5cGF6eHZ0cQ=='
    )
);



switch ($_POST['centerquerytype']) {
        case 'get_nano_center':

$select_last_update_time = "SELECT last_update_time FROM center_details ORDER BY last_update_time DESC
";
                            $select_last_update_time_result = $mysqli->query($select_last_update_time);
                            $row_select_last_update_time = mysqli_fetch_assoc($select_last_update_time_result);
$total_select_last_update_time_rows = mysqli_num_rows($select_last_update_time_result);

// echo $total_select_last_update_time_rows;

if($total_select_last_update_time_rows>0)
{
$last_update = $row_select_last_update_time['last_update_time'];
}
else
{
$last_update = date('2000-01-01 00:00:00');
}

// echo $last_update;


$url = 'https://saas.nanodairy.com/api/centers';
$params = array(
    'client_center_type' => 1,
    'client_cc_id' => $_SESSION["mp_nano_id"] == 0 ? 1 : $_SESSION["mp_nano_id"],
    "client_center_last_updatetime"=> $last_update,
);


$url = $url . '?' . http_build_query($params);
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

$data = json_decode($response);

// access the decoded data
if ($data->success) {
    foreach($data->centers as $center) {
   $center_code = $center->client_center_number;
   $center_name = $center->client_center_name;
   $center_status = $center->client_center_status;



$check_center = "SELECT * FROM center_details WHERE center_code = $center_code";
$check_center_result = $mysqli->query($check_center);
$row_check_center = mysqli_fetch_assoc($check_center_result);
$total_check_center_rows = mysqli_num_rows($check_center_result);


if($total_check_center_rows>0)
{
$center_query = "
UPDATE center_details SET center_name='$center_name', center_status='$center_status' WHERE center_code = $center_code";
}
else
{
    $center_query = "

INSERT INTO center_details (center_code, center_suffix_code, center_name, center_milk_conversion_value, center_comp_code, center_status) VALUES (
$center_code,
' ',
'$center_name',
'1.03',
$comp_code,
'$center_status')";
}

$center_insert_result = $mysqli->query($center_query);

echo $center_code.'-'.
$center_name.'-'.
$comp_code.'-'.
$center_status.'<br>';
   // and so on...
}

    // access other properties as needed
} else {
    echo "Error: " . $data->message;
}


        break;



        case 'get_nano_agents':

$select_last_update_time = "SELECT last_update_time FROM agent_details ORDER BY last_update_time DESC
";
                            $select_last_update_time_result = $mysqli->query($select_last_update_time);
                            $row_select_last_update_time = mysqli_fetch_assoc($select_last_update_time_result);
$total_select_last_update_time_rows = mysqli_num_rows($select_last_update_time_result);

// echo $total_select_last_update_time_rows;

if($total_select_last_update_time_rows>0)
{
$last_update = $row_select_last_update_time['last_update_time'];
}
else
{
$last_update = date('2000-01-01 00:00:00');
}

// echo $last_update;


$url = 'https://saas.nanodairy.com/api/center_producers';
$params = array(
    'client_cc_id' => $_SESSION["mp_nano_id"] == 0 ? 1 : $_SESSION["mp_nano_id"],
    "producer_last_update_datetime "=> $last_update,
);

$url = $url . '?' . http_build_query($params);
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

$data = json_decode($response);

// access the decoded data
if ($data->success) {
    foreach($data->routes as $agent) {
   $a_id = $agent->producer_id;
   $a_code = $agent->producer_number;
   $a_name = $agent->producer_name;
   $a_address = $agent->producer_address_village_name;
   $a_city = $agent->producer_address_district_name;
   $a_pincode = $agent->producer_address_pincode;
   $a_mobile = $agent->producer_mobile;
   $a_email = $agent->producer_email;
   $a_mop= $agent->producer_pay_mode;
   $a_ac_name= $agent->producer_bank_account_name;
   $a_ac_no= $agent->producer_bank_account_number;
   $a_bank_name= $agent->producer_bank_name;
   $a_ifsc_code= $agent->producer_bank_ifsc;
   $a_branch= $agent->producer_bank_branch;
   $a_r_id = $agent->client_route_number;
   $a_r_name = $agent->client_route_name;
   $a_c_id = $agent->client_center_number;
   $a_c_name = $agent->client_center_name;
   $a_status = 'INACTIVE';
   if ($agent->producer_status==1) {
   $a_status = 'ACTIVE';
       # code...
   }
   

$check_agent = "SELECT * FROM nano_agent_details WHERE agent_id = $a_id";
$check_agent_result = $mysqli->query($check_agent);
$row_agentcenter = mysqli_fetch_assoc($check_agent_result);
$total_check_agent_rows = mysqli_num_rows($check_agent_result);

// echo $total_check_agent_rows;
if($total_check_agent_rows>0)
{
$processing_query = "
UPDATE `nano_agent_details` SET 
`agent_code`=$a_code
,`agent_name`='$a_name'
,`agent_address`='$a_address'
,`agent_city`='$a_city'
,`agent_pincode`='$a_pincode'
,`agent_mobile`='$a_mobile'
,`agent_email`='$a_email'
,`agent_mop`='$a_mop'
,`agent_ac_name`='$a_ac_name'
,`agent_bank`='$a_bank_name'
,`agent_ac_no`='$a_ac_no'
,`agent_ifsc_code`='$a_ifsc_code'
,`agent_branch`='$a_branch'
,`agent_route_id`=$a_r_id
,`agent_route_name`='$a_r_name'
,`agent_center_id`=$a_c_id
,`agent_center_name`='$a_c_name'
,`agent_comp_id`=$comp_code
,`agent_status`='$a_status'
 WHERE agent_id = $a_id
";
}
else
{
    $processing_query = "
INSERT INTO `nano_agent_details`(`agent_id`, `agent_code`, `agent_name`, `agent_address`, `agent_city`, `agent_pincode`, `agent_mobile`, `agent_email`, `agent_mop`, `agent_ac_name`, `agent_bank`, `agent_ac_no`, `agent_ifsc_code`, `agent_branch`, `agent_sms_alert`, `agent_email_alert`, `agent_spl_inc`, `agent_spl_inc_bm`, `agent_loan_emi`, `agent_route_id`, `agent_route_name`, `agent_center_id`, `agent_center_name`, `agent_comp_id`, `agent_status`) VALUES (
$a_id,
$a_code,
'$a_name',
'$a_address',
'$a_city',
'$a_pincode',
'$a_mobile',
'$a_email',
'$a_mop',
'$a_ac_name',
'$a_ac_no',
'$a_bank_name',
'$a_ifsc_code',
'$a_branch',
0,
0,
0,
0,
0,
$a_r_id,
'$a_r_name',
$a_c_id,
'$a_c_name',
$comp_code,
'$a_status')
";
}

$query_result = $mysqli->query($processing_query);

//    echo $a_id.'-'.
// $a_code.'-'.
// $a_name.'-'.
// $a_address.'-'.
// $a_city.'-'.
// $a_pincode.'-'.
// $a_mobile.'-'.
// $a_email.'-'.
// $a_mop.'-'.
// $a_ac_name.'-'.
// $a_ac_no.'-'.
// $a_bank_name.'-'.
// $a_ifsc_code.'-'.
// $a_branch.'-'.
// $a_r_id.'-'.
// $a_r_name.'-'.
// $a_c_id.'-'.
// $a_c_name.'-'.
// $a_status.'<br>';

}

    // access other properties as needed
} else {
    echo "Error: " . $data->message;
}


        break;



          case 'get_nano_center_purchase':

$rec_s_date = $_POST['rec_s_date'];
$sess = $_POST['sess'];

$url = 'https://saas.nanodairy.com/api/center_purchases';
$params = array(
    'client_cc_id' => $_SESSION["mp_nano_id"] == 0 ? 1 : $_SESSION["mp_nano_id"],
    'purchase_date'=> $rec_s_date,
    'purchase_shift' => $sess
);

$url = $url . '?' . http_build_query($params);
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

$data = json_decode($response);
$sno = 0;
// print_r($data);
// access the decoded data
if ($data->success) {
    foreach($data->center_purchases as $center_purchases) {
   $d_id = $center_purchases->purchase_id;
   $d_date = $center_purchases->purchase_date;
   $d_sess = $center_purchases->purchase_shift;
   $d_sno = $center_purchases->purchase_serial;
   $d_acode = $center_purchases->producer_number;
   $d_aname = $center_purchases->producer_name;
   $d_aroutecode = $center_purchases->client_route_number;
   $d_aroutename = $center_purchases->client_route_name;
   $d_type = $center_purchases->purchase_milk_type;
   $d_cans = $center_purchases->purchase_cans;
   $d_kg = (floor(($center_purchases->purchase_quantity*$_SESSION['mp_comp_conv_value'])*100)/100);
   $d_ltrs = $center_purchases->purchase_quantity;
   $d_fat = $center_purchases->purchase_fat;
   $d_snf = $center_purchases->purchase_snf;
   $d_wfat = $center_purchases->purchase_fat * $d_kg;
   $d_wsnf = $center_purchases->purchase_snf * $d_kg;
   $d_rpl = $center_purchases->purchase_rate;
   $d_amt = (floor(($center_purchases->purchase_rate*$center_purchases->purchase_quantity)*100)/100);
   $d_inc = $center_purchases->purchase_incentive;
   $d_center_code = $center_purchases->client_center_number;
   $d_center_name = $center_purchases->client_center_name;
   $d_user_id = $_SESSION["mp_userid"];
  
   
echo "<tr>
<td>".++$sno."</td>
<td>".$d_id."</td>
<td style='white-space:nowrap;'>".date('d-m-Y',strtotime($d_date))."</td>
<td>".$d_sess."</td>
<td>".$d_sno."</td>
<td>".$d_acode."</td>
<td>".$d_aname."</td>
<td>".$d_type."</td>
<td>".$d_kg."</td>
<td>".$d_ltrs."</td>
<td>".$d_fat."</td>
<td>".$d_snf."</td>
<td>".$d_rpl."</td>
<td>".$d_amt."</td>
<td>".$d_inc."</td>
<td>".$d_center_code."</td>
<td>".$d_center_name."</td>
</tr>";

$check_purchase = "SELECT * FROM nano_dairy_reception WHERE d_id = $d_id";
$check_purchase_result = $mysqli->query($check_purchase);
$row_purchase_center = mysqli_fetch_assoc($check_purchase_result);
$total_check_purchase_rows = mysqli_num_rows($check_purchase_result);

echo $total_check_purchase_rows;
if($total_check_purchase_rows>0)
{
// $processing_query = "
// UPDATE `nano_agent_details` SET 
// `agent_center_name`='$a_c_name'
// ,`agent_comp_id`=$comp_code
// ,`agent_status`='$a_status'
//  WHERE agent_id = $a_id
// ";
}
else
{

    $processing_query = "
INSERT INTO `nano_dairy_reception`(`d_id`, `d_date`, `d_session`, `d_sno`, `d_a_code`, `d_a_name`, `d_a_route`, `d_a_route_name`, `d_milk_type`, `d_cans`, `d_kgs`, `d_ltrs`, `d_fat`, `d_snf`, `d_wfat`, `d_wsnf`, `d_rpl`, `d_amount`, `d_inc`, `d_spl_inc`, `d_center_id`, `d_center_name`, `d_a_comp_id`, `d_created_by`) VALUES (
$d_id
,'$d_date'
,'$d_sess'
,$d_sno
,$d_acode
,'$d_aname'
,$d_aroutecode
,'$d_aroutename'
,'$d_type'
,$d_cans
,'$d_kg'
,'$d_ltrs'
,'$d_fat'
,'$d_snf'
,'$d_wfat'
,'$d_wsnf'
,'$d_rpl'
,'$d_amt'
,'$d_inc'
,'0.00'
,$d_center_code
,'$d_center_name'
,$comp_code
,$d_user_id)
";
}

$query_result = $mysqli->query($processing_query);


}

    // access other properties as needed
} else {
    echo "Error: " . $data->message;
}


        break;
    }

?>