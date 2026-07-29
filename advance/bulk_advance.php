<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];
$c_date = date('Y-m-d');
switch ($_POST['loanquerytype']) {
  case 'deposit':

$l_acode = $_POST['l_acode'];
$l_c_id = $_POST['l_c_id'];
$new_loan = $_POST['new_loan'];
$loan_date = $_POST['loan_date'];

    $loan_insert = "INSERT INTO bulk_adv
           (adate,
            acode
           ,particulars
           ,deposit
           ,withdrawal
           ,center_id
           ,comp_code)
     VALUES
           ('$loan_date'
            ,$l_acode
           ,'NEW'
           ,'$new_loan'
           ,'0'
           ,$l_c_id
           ,$comp_code)";
$loan_insert_result = $mysqli->query($loan_insert);
    break;
  
  case 'emi_update':
  $l_acode = $_POST['l_acode'];
  $emi_amt = $_POST['emi_amt'];

   $agent_emi_update = "UPDATE agent_details SET agent_loan_emi = '$emi_amt' WHERE agent_code = $l_acode";
        $agent_emi_update = $mysqli->query($agent_emi_update);
   
    break;

    case 'loan_adjust':
 
$l_acode = $_POST['l_acode'];
$l_c_id = $_POST['l_c_id'];
$adj_loan = $_POST['adj_loan'];

    $loan_reverse = "INSERT INTO bulk_adv
           (adate,
            acode
           ,particulars
           ,deposit
           ,withdrawal
           ,center_id
           ,comp_code)
     VALUES
           ('$c_date'
            ,$l_acode
           ,'Reverse'
           ,'0'
           ,'$adj_loan'
           ,$l_c_id
           ,$comp_code)";
$loan_reverse_result = $mysqli->query($loan_reverse);
   
    break;
}

?>