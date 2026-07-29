<?php
$page_id = 2;
include("controller_db/controller_db.php");
include 'check_token.php';
if (isset($_POST['comp_detail_update']) && $_POST['comp_detail_update'] == "update") {
	

$update_comp_details = "update company_profile set comp_address1='".$_POST['address1']."', comp_address2='".$_POST['address2']."', comp_city='".$_POST['city']."', comp_pincode='".$_POST['pincode']."', comp_mobile='".$_POST['mobile']."', comp_email='".$_POST['email']."', comp_gst='".$_POST['gst']."', comp_fssai='".$_POST['fssai']."' where comp_code='".$_SESSION["mp_usercomp"]."'";
                  $update_comp_details_result = $mysqli->query($update_comp_details);
                  $_SESSION['update'] = true;
                  header("location: profile.php");
}
?>