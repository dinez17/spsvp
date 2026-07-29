<?php
include("controller_db/controller_db.php");

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false){

$json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);


        $apiToken = $data['apiToken'];
        $username = trim($data["uname"]);
        $password = trim($data["upass"]);
   
if ($apiToken !== $API_KEY) {
        $response = array(
            'success' => false,
            'error' => 'Invalid API token'
        );

           http_response_code(400);

   
header("Content-Type: application/json");
echo json_encode($response);
exit();
    }



    else
{
    $result_company = "SELECT * FROM company_profile";
                            $company_result = $mysqli->query($result_company);
                             
                            $row_company = mysqli_fetch_assoc($company_result);
      $total_company_rows = mysqli_num_rows($company_result);

   $user_verify = "SELECT * FROM company_user_details WHERE user_uname = '$username' AND user_upass = '$password' AND user_status = 'ACTIVE'";
      $user_verify_result = $mysqli->query($user_verify);
 $row_user_verify = mysqli_fetch_assoc($user_verify_result);
 $total_user_verify_rows = mysqli_num_rows($user_verify_result);



if($total_user_verify_rows>0  && in_array($row_user_verify['user_role'], array(1, 4, 5)))
      {

        $token = base64_encode(random_bytes(10));


$response = array(
    'success' => true,
                'user_id' => $row_user_verify['user_id'],
                'user_fname' => $row_user_verify['user_fname'],
                'user_role' => $row_user_verify['user_role'],
                'conv_value' => $row_company['comp_conv_value'],
                'lab_enable' => 1,
                'token' => $token
            );

http_response_code(200);

header("Content-Type: application/json");
echo json_encode($response);
exit();
    }
    else
    {
        $response = array(
            'success' => false,
            'error' => 'Invalid username or password'
        );

        http_response_code(401);

header("Content-Type: application/json");
echo json_encode($response);
exit();
    }

           

}

   

}
else
{
    http_response_code(400);
}

?>