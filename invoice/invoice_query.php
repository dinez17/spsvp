<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code =$_SESSION['mp_usercomp'];
switch ($_POST['invoicequerytype']) {
  case 'billlist':

$fdate = $_POST['fdate'];
$tdate = $_POST['tdate'];

$select_invoice = "SELECT * FROM user_invoices INNER JOIN vendor_details ON vendor_id = order_receiver_id WHERE order_date BETWEEN '$fdate' AND '$tdate' AND order_comp_id = $comp_code AND order_status = 'ACTIVE' ORDER BY order_id DESC";
 $invoice_result = $mysqli->query($select_invoice);
 $row_invoice = mysqli_fetch_assoc($invoice_result);
 $total_invoice_rows = mysqli_num_rows($invoice_result);
  $result ="";

if($total_invoice_rows>0)
do
{
  $result .= "<tr id=".$row_invoice['order_id'].">
  <td><input type='checkbox' ></td>
  <td>".$row_invoice['order_inv_no']."</td>
  <td>".date('d-m-Y',strtotime($row_invoice['order_date']))."</td>
  <td>".$row_invoice['vendor_name']."</td>
  <td class='inv_amt'>".$row_invoice['order_grand_total']."</td>
  <td>
  <button class='btn btn-secondary btn-sm'
          type='button' id='print_a4' onclick='print_a4(".$row_invoice['order_id'].")'>
    <i class='fa fa-print'></i>
  </button>
  <button class='btn btn-primary btn-sm'
          type='button' id='view' onclick='view(".$row_invoice['order_id'].")'>
    <i class='fa fa-eye'></i>
  </button>
  <button class='btn btn-danger btn-sm'
          type='button' id='cancel' onclick='cancel(".$row_invoice['order_id'].")'>
    <i class='fa fa-trash'></i>
  </button>
  </td>
  </tr>";
}while($row_invoice = mysqli_fetch_assoc($invoice_result));

echo $result;
        break;


        case 'receiptlist':

$fdate = $_POST['fdate'];
$tdate = $_POST['tdate'];

$select_recpt = "SELECT * FROM user_receipt_details INNER JOIN vendor_details ON vendor_id = user_recpt_dlrid WHERE user_recpt_date BETWEEN '$fdate' AND '$tdate' AND user_recpt_compid = $comp_code ORDER BY user_recpt_id DESC";
 $receipt_result = $mysqli->query($select_recpt);
 $row_receipt = mysqli_fetch_assoc($receipt_result);
 $total_receipt_rows = mysqli_num_rows($receipt_result);
  $result ="";

if($total_receipt_rows>0)
do
{
  $result .= "<tr id=".$row_receipt['user_recpt_id'].">
  <td><input type='checkbox' ></td>
  <td>".$row_receipt['user_recpt_no']."</td>
  <td>".date('d-m-Y',strtotime($row_receipt['user_recpt_date']))."</td>
  <td>".$row_receipt['vendor_name']."</td>
  <td class='recptamt'>".$row_receipt['user_recpt_amount']."</td>
  <td>
 ".$row_receipt['user_recpt_note']."
  </td>
  </tr>";
}while($row_receipt = mysqli_fetch_assoc($receipt_result));

echo $result;
        break;
    
}


?>