<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';
$comp_code = $_SESSION["mp_usercomp"];

$result_vendor = "SELECT * FROM vendor_details WHERE vendor_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY vendor_status,vendor_code ASC";
                            $vendor_result = $mysqli->query($result_vendor);
                            $row_vendor = mysqli_fetch_assoc($vendor_result);
$total_vendor_rows = mysqli_num_rows($vendor_result);


if($total_vendor_rows>0)
{
	do
	{
		$dlr_id = $row_vendor['vendor_id'];
		
$dealer_bal_check ="SELECT COALESCE(SUM(order_grand_total),0) AS total_sales FROM user_invoices WHERE order_receiver_id = $dlr_id AND order_comp_id = $comp_code";
         $dealer_bal_check_result = $mysqli->query($dealer_bal_check);
                            $row_dealer_bal_check = mysqli_fetch_assoc($dealer_bal_check_result);


              $dealer_bal_check1 ="SELECT COALESCE(SUM(user_recpt_amount),0) AS total_receipt FROM user_receipt_details WHERE user_recpt_dlrid = $dlr_id AND user_recpt_compid = $comp_code";
         $dealer_bal_check1_result = $mysqli->query($dealer_bal_check1);
                            $row_dealer_bal_check1 = mysqli_fetch_assoc($dealer_bal_check1_result);
               
        



		if($row_vendor['vendor_status']=='ACTIVE')
		{
		echo "<tr id=".$row_vendor['vendor_id']."><td>".$row_vendor['vendor_code']."</td><td>".$row_vendor['vendor_name']."</td><td>".number_format((($row_vendor['vendor_op_bal']+$row_dealer_bal_check['total_sales']) - $row_dealer_bal_check1['total_receipt']),2)."</td><td style='text-align:center;'>
		<input class='t_v_id' name='t_v_id[".$row_vendor['vendor_id']."]' id='t_v_id[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_id']."' type='hidden'>
		<input class='t_v_code' name='t_v_code[".$row_vendor['vendor_code']."]' id='t_v_code[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_code']."' type='hidden'>
		<input class='t_v_name' name='t_v_name[".$row_vendor['vendor_id']."]' id='t_v_name[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_name']."' type='hidden'>
		<input class='t_op_bal' name='t_op_bal[".$row_vendor['vendor_id']."]' id='t_op_bal[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_op_bal']."' type='hidden'>
		<input class='t_add1' name='t_add1[".$row_vendor['vendor_id']."]' id='t_add1[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_address1']."' type='hidden'>
		<input class='t_add2' name='t_add2[".$row_vendor['vendor_id']."]' id='t_add2[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_address2']."' type='hidden'>
			<input class='t_city' name='t_city[".$row_vendor['vendor_id']."]' id='t_city[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_city']."' type='hidden'>
			<input class='t_state' name='t_state[".$row_vendor['vendor_id']."]' id='t_state[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_state']."' type='hidden'>
				<input class='t_pincode' name='t_pincode[".$row_vendor['vendor_id']."]' id='t_pincode[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_pincode']."' type='hidden'>
					<input class='t_mobile' name='t_mobile[".$row_vendor['vendor_id']."]' id='t_mobile[".$row_vendor['vendor_id']."]' value=".$row_vendor['vendor_mobile']." type='hidden'>
					<input class='t_email' name='t_email[".$row_vendor['vendor_id']."]' id='t_email[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_email']."' type='hidden'>
					<input class='t_gst' name='t_gst[".$row_vendor['vendor_id']."]' id='t_gst[".$row_vendor['vendor_id']."]' value='".$row_vendor['vendor_gst']."' type='hidden'>

		
  <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#editvendormodal' onclick='v_edit(".$row_vendor['vendor_id'].")' title='Edit Vendor'><i class='fa fa-edit'></i></button>
  <button type='button' class='btn btn-danger'  onclick='v_delete(".$row_vendor['vendor_id'].")' title='De-Activate Vendor'><i class='fa fa-user-slash'></i></button>
</td></tr>";
}
else
{
	echo "<tr class='fw-bold' style='background: rgba(255,255,0, .4);' id=".$row_vendor['vendor_id']."><td>".$row_vendor['vendor_code']."</td><td>".$row_vendor['vendor_name']."</td><td>".$row_vendor['vendor_op_bal']."</td><td style='text-align:center;'>
		

		
  <button type='button' class='btn btn-success' onclick='v_activate(".$row_vendor['vendor_id'].")' title='Activate Vendor'><i class='fa fa-check'></i></button>
  <button type='button' class='btn btn-danger'  onclick='v_p_delete(".$row_vendor['vendor_id'].")' title='Delete Vendor'><i class='fa fa-trash'></i></button>

</td></tr>";
}
		

	}while ($row_vendor = mysqli_fetch_assoc($vendor_result));

}

?>
