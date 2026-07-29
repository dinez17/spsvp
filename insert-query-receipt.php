<?php
$page_id = 999;
include("controller_db/controller_db.php");
  session_start();
$comp_code =$_SESSION['mp_usercomp'];
$user_id = $_SESSION["mp_userid"];

//INSERT Receipt Milk
if(isset($_POST['rcptquerytype']) && $_POST['rcptquerytype'] == "insert")
{
    $rcptdlrid = $_POST['hdid'];
    $rcptdate = date('Y-m-d');
    $rcptpaytype = $_POST['rpaytype'];
    $rcptamount = $_POST['ramount'];
    $rcptnote = $_POST['rnote'];

    if($rcptnote=="")
    {
        $rcptnote = "-";
    }
    

    $get_recept_no = "SELECT * FROM user_receipt_details WHERE user_recpt_compid = $comp_code";
$get_recept_no_result = $mysqli->query($get_recept_no); 
$row_get_recept_no = mysqli_fetch_assoc($get_recept_no_result);
$total_get_recept_no_rows = mysqli_num_rows($get_recept_no_result);
$rcptno = $total_get_recept_no_rows+1;


    // echo $rcptdlrid.'-'.$rcptno.'-'.$rcptdate.'-'.$rcptpaytype.'-'.$rcptamount.'-'.$rcptnote.'-'.$comp_code.'-'.$user_id;
$rcpt_insert = "INSERT INTO user_receipt_details (user_recpt_dlrid, user_recpt_no, user_recpt_date, user_recpt_payment_type, user_recpt_amount, user_recpt_note, user_recpt_userid, user_recpt_compid) VALUES ($rcptdlrid, $rcptno, '$rcptdate', '$rcptpaytype', '$rcptamount', '$rcptnote', $user_id, $comp_code)";

$rcpt_insert_result = $mysqli->query($rcpt_insert);


echo '<script>
sessionStorage.setItem("reloading", "add");
  window.location.href="receipt.php";
  </script>';
}
else
{
    echo '<script>
  window.location.href="norights.php";
  </script>';
}


?>