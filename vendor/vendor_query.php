<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code =$_SESSION['mp_usercomp'];
switch ($_POST['vendorquerytype']) {
  case 'check_code':

              $a_v_code=$_POST['a_v_code'];
               
        $vendor_code_check="SELECT * FROM vendor_details WHERE vendor_code = '$a_v_code' AND vendor_comp_code = $comp_code";
         $vendor_code_result = $mysqli->query($vendor_code_check);
                            $row_vendor_check = mysqli_fetch_assoc($vendor_code_result);
$total_vendor_check_rows = mysqli_num_rows($vendor_code_result);
echo $total_vendor_check_rows;

        break;
        case 'getop_bal':

              $dlr_id=$_POST['dlr_id'];
              $dealer_bal_check ="SELECT COALESCE(SUM(order_grand_total),0) AS total_sales FROM user_invoices WHERE order_receiver_id = $dlr_id AND order_comp_id = $comp_code";
         $dealer_bal_check_result = $mysqli->query($dealer_bal_check);
                            $row_dealer_bal_check = mysqli_fetch_assoc($dealer_bal_check_result);


              $dealer_bal_check1 ="SELECT COALESCE(SUM(user_recpt_amount),0) AS total_receipt FROM user_receipt_details WHERE user_recpt_dlrid = $dlr_id AND user_recpt_compid = $comp_code";
         $dealer_bal_check1_result = $mysqli->query($dealer_bal_check1);
                            $row_dealer_bal_check1 = mysqli_fetch_assoc($dealer_bal_check1_result);
               
        
echo $row_dealer_bal_check['total_sales'] - $row_dealer_bal_check1['total_receipt'];

        break;
        case 'insert':

              $a_v_code=$_POST['a_v_code'];
               $a_v_name=$_POST['a_v_name'];
               $a_add1=$_POST['a_add1'];
               $a_add2=$_POST['a_add2'];
               $a_city=$_POST['a_city'];
               $a_state=$_POST['a_state'];
               $a_pincode=$_POST['a_pincode'];
               $a_mobile=$_POST['a_mobile'];
               $a_email=$_POST['a_email'];
               $a_gst=$_POST['a_gst'];
               $a_op_bal=$_POST['a_op_bal'];
        $vendor_insert="INSERT INTO vendor_details ( vendor_code,vendor_name,vendor_address1,vendor_address2,vendor_city,vendor_state,vendor_pincode,vendor_mobile,vendor_email,vendor_gst,vendor_op_bal,vendor_comp_code) VALUES ('$a_v_code','$a_v_name','$a_add1','$a_add2','$a_city',$a_state,'$a_pincode',' $a_mobile','$a_email','$a_gst',$a_op_bal,".$_SESSION['mp_usercomp'].")";
          $vendor_insert_result = $mysqli->query($vendor_insert);


        break;


         case 'update':

               $e_v_id=$_POST['e_v_id'];
               $e_v_name=$_POST['e_v_name'];
               $e_add1=$_POST['e_add1'];
               $e_add2=$_POST['e_add2'];
               $e_city=$_POST['e_city'];
               $e_state=$_POST['e_state'];
               $e_pincode=$_POST['e_pincode'];
               $e_mobile=$_POST['e_mobile'];
               $e_email=$_POST['e_email'];
               $e_gst=$_POST['e_gst'];
               $e_op_bal=$_POST['e_op_bal'];

               $vendor_update="UPDATE vendor_details SET vendor_name='$e_v_name',vendor_address1='$e_add1',vendor_address2='$e_add2',vendor_city='$e_city',vendor_state='$e_state',vendor_pincode='$e_pincode',vendor_mobile=' $e_mobile',vendor_email='$e_email',vendor_gst='$e_gst',vendor_op_bal=$e_op_bal WHERE vendor_id=". $e_v_id;
                $vendor_update_result = $mysqli->query($vendor_update);

        break;
         case 'delete':

         $d_v_id = $_POST['d_v_id'];

        $vendor_delete = "UPDATE vendor_details SET vendor_status = 'INACTIVE' WHERE vendor_id = ".$d_v_id;
        $vendor_delete_result = $mysqli->query($vendor_delete);

        break;
        case 'activate':

         $d_v_id = $_POST['d_v_id'];

        $vendor_activate = "UPDATE vendor_details SET vendor_status = 'ACTIVE' WHERE vendor_id = ".$d_v_id;
        $vendor_activate_result = $mysqli->query($vendor_activate);

        break;
        case 'pdelete':

         $d_v_id = $_POST['d_v_id'];

        $vendor_pdelete = "DELETE FROM vendor_details WHERE vendor_id = ".$d_v_id;
        $vendor_pdelete_result = $mysqli->query($vendor_pdelete);

        break;

}


?>