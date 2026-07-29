<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';
$comp_code = $_SESSION["mp_usercomp"];

$rawmilkrate = "SELECT * FROM company_profile WHERE comp_code = $comp_code";
                            $rawmilk_result = $mysqli->query($rawmilkrate);
                            $row_rawmilk = mysqli_fetch_assoc($rawmilk_result);
$total_rawmilk_rows = mysqli_num_rows($rawmilk_result);

$result_product = "SELECT * FROM product_details WHERE product_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY product_code ASC";
                            $product_result = $mysqli->query($result_product);
                            $row_product = mysqli_fetch_assoc($product_result);
$total_product_rows = mysqli_num_rows($product_result);

$result_instock = "SELECT SUM(d_ltrs) AS in_stock FROM center_dairy_reception WHERE d_a_comp_id = $comp_code";
                            $instock_result = $mysqli->query($result_instock);
                            $row_instock = mysqli_fetch_assoc($instock_result);

$result_outstock = "SELECT SUM(order_item_qty) AS out_stock FROM user_invoice_item WHERE comp_code = $comp_code AND item_id = 1";
                            $outstock_result = $mysqli->query($result_outstock);
                            $row_outstock = mysqli_fetch_assoc($outstock_result);                            
echo "<tr><td>R0001</td><td>Raw Chilled Milk</td><td>".($row_instock['in_stock']-$row_outstock['out_stock'])." ltrs</td>
<td>".$row_rawmilk['comp_raw_milk_rate']."</td><td style='text-align:center;'>
		
</td></tr>";
if($total_product_rows>0)
{
	do
	{
		echo "<tr id=".$row_product['product_id']."><td>".$row_product['product_code']."</td><td>".$row_product['product_name']."</td><td>".$row_product['product_op_stock']."</td>
		<td>".$row_product['product_rate']."</td>
		<td style='text-align:center;'>
		<input class='t_p_id' name='t_p_id[".$row_product['product_code']."]' id='t_p_id[".$row_product['product_id']."]' value='".$row_product['product_code']."' type='hidden'>
		<input class='t_p_code' name='t_p_code[".$row_product['product_code']."]' id='t_p_code[".$row_product['product_id']."]' value='".$row_product['product_code']."' type='hidden'>
		<input class='t_p_name' name='t_p_name[".$row_product['product_code']."]' id='t_p_name[".$row_product['product_id']."]' value='".$row_product['product_name']."' type='hidden'>
		<input class='t_op_stock' name='t_op_stock[".$row_product['product_code']."]' id='t_op_stock[".$row_product['product_id']."]' value='".$row_product['product_op_stock']."' type='hidden'>
		
  <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#editproductmodal' onclick='p_edit(".$row_product['product_id'].")'>Edit</button>
  <button type='button' class='btn btn-danger'  onclick='p_delete(".$row_product['product_id'].")'>Delete</button>
</td></tr>";
		

	}while ($row_product = mysqli_fetch_assoc($product_result));
}

?>
