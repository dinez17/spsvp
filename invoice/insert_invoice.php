<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code =$_SESSION['mp_usercomp'];
$user_id = $_SESSION["mp_userid"];
//Product Invoice create
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "billcreate")) {

   $inv_date = date('Y-m-d', strtotime($_POST['inv_date']));
   $inv_dlrid = $_POST['inv_dlrid'];
   $totalitem = $_POST['totalitem'];
   $totalqty = $_POST['totalqty'];
   $billsubamt = $_POST['billsubamt'];
   $billtaxamt = $_POST['billtaxamt'];
   $billdisc = $_POST['billdisc'];
   $billtotamt = $_POST['billtotamt'];
   $opbal = $_POST['inv_dlr_opbal'];


//    echo $inv_date;
// echo '<br>'.$inv_dlrid;
// echo '<br>'.$totalitem;
// echo '<br>'.$totalqty;
// echo '<br>'.$billsubamt;
// echo '<br>'.$billtaxamt;
// echo '<br>'.$billdisc;
// echo '<br>'.$billtotamt;
// echo '<br>'.$opbal;

$billtotamttemp = round($billtotamt);

if($billtotamttemp>$billtotamt)
{
  $roundoff = $billtotamttemp - $billtotamt;
}
else
{
 $roundoff = $billtotamt - $billtotamttemp; 
}

$billtotamt = $billtotamttemp;

// echo $inv_date.'<br>'.$inv_dlrid.'<br>'.$totalitem.'<br>'.$totalqty.'<br>'.$billsubamt.'<br>'.$billtaxamt.'<br>'.$billdisc.'<br>'.$billtotamt.'<br>'.$roundoff.'<br>'.$user_id.'<br>'.$comp_code;
/****** Script for SelectTopNRows command from SSMS  ******/
$last_invno = "SELECT * FROM user_invoices WHERE order_comp_id = $comp_code";
$last_invno_result = $mysqli->query($last_invno);
$row_invno = mysqli_fetch_assoc($last_invno_result);
 $total_invno_rows = mysqli_num_rows($last_invno_result);

$total_invno_rows +=1;
  $insertinv = "INSERT INTO user_invoices (order_inv_no,order_date,order_receiver_id,order_items,order_qty,order_amount,order_total_tax,order_total_tdisc,order_grand_total,order_roundoff, order_user_id, order_comp_id) VALUES ($total_invno_rows,'$inv_date', $inv_dlrid, $totalitem, $totalqty, '$billsubamt', '$billtaxamt','$billdisc', '$billtotamt', '$roundoff', $user_id, $comp_code)";
  $inv_insert_result = $mysqli->query($insertinv);
  
$last_insertinv = "SELECT order_id FROM user_invoices WHERE order_comp_id = $comp_code ORDER BY order_id DESC LIMIT 1";
$last_insertinv_result = $mysqli->query($last_insertinv);
$row_insertinv = mysqli_fetch_assoc($last_insertinv_result);


$lastbillid = $row_insertinv['order_id'];


$productidi=0;
$fati=0;
$snfi=0;
$tsi=0;
$tsratei=0;
$qtyi=0;
$ratei=0;
$cgstpi=0;
$cgstai=0;
$sgstpi=0;
$sgstai=0;
$igstpi=0;
$igstai=0;
$tdiscpi=0;
$tdiscai=0;
$totali=0;

foreach($_POST['pid'] as $productid) {
    if($productid>0)
    {
    $productid1[$productidi]=$productid;
    $productidi++;
    }
}


foreach($_POST['fat'] as $fat) {
    $fat1[$fati]=$fat;
    $fati++;
}
foreach($_POST['snf'] as $snf) {
    $snf1[$snfi]=$snf;
    $snfi++;
}
foreach($_POST['ts'] as $ts) {
    $ts1[$tsi]=$ts;
    $tsi++;
}
foreach($_POST['tsrate'] as $tsrate) {
    $tsrate1[$tsratei]=$tsrate;
    $tsratei++;
}


foreach($_POST['quantity'] as $qty) {
    $qty1[$qtyi]=$qty;
    $qtyi++;
}

foreach($_POST['price'] as $rate) {
    $rate1[$ratei]=$rate;
    $ratei++;
}

foreach($_POST['cgstp'] as $cgstp) {
    $cgstp1[$cgstpi]=$cgstp;
    $cgstpi++;
}

foreach($_POST['cgstp'] as $cgstp) {
    $cgstp1[$cgstpi]=$cgstp;
    $cgstpi++;
}

foreach($_POST['cgsta'] as $cgsta) {
    $cgsta1[$cgstai]=$cgsta;
    $cgstai++;
}

foreach($_POST['sgstp'] as $sgstp) {
    $sgstp1[$sgstpi]=$sgstp;
    $sgstpi++;
}

foreach($_POST['sgsta'] as $sgsta) {
    $sgsta1[$sgstai]=$sgsta;
    $sgstai++;
}

foreach($_POST['igstp'] as $igstp) {
    $igstp1[$igstpi]=$igstp;
    $igstpi++;
}

foreach($_POST['igsta'] as $igsta) {
    $igsta1[$igstai]=$igsta;
    $igstai++;
}
foreach($_POST['tdiscp'] as $tdiscp) {
    $tdiscp1[$tdiscpi]=$tdiscp;
    $tdiscpi++;
}

foreach($_POST['tdisca'] as $tdisca) {
    $tdisca1[$tdiscai]=$tdisca;
    $tdiscai++;
}

foreach($_POST['total'] as $total) {
    $total1[$totali]=$total;
    $totali++;
}

for($j=0;$j<$productidi;$j++)
{
    if($productid1[$j]!="")
    {
    
    $fpid = $productid1[$j];

    $fat = $fat1[$j];
    $snf = $snf1[$j];
    $ts = $ts1[$j];
    $tsrate = $tsrate1[$j];

    $fqty = $qty1[$j];
    $frate = $rate1[$j];
    $famt = $qty1[$j]*$rate1[$j];
    $fcgstp = $cgstp1[$j];
    $fcgsta = $cgsta1[$j];
    $fsgstp = $sgstp1[$j];
    $fsgsta = $sgsta1[$j];
    $figstp = $igstp1[$j];
    $figsta = $igsta1[$j];
    $ftdiscp = $tdiscp1[$j];
    $ftdisca = $tdisca1[$j];
    $ftotal = $total1[$j];

 echo $lastbillid.'-'.$fpid.'-'.$fat.'-'.$snf.'-'.$ts.'-'.$tsrate.'-'.$fqty.'-'.$frate.'-'.$famt.'-'.$fcgstp.'-'.$fcgsta.'-'.$fsgstp.'-'.$fsgsta.'-'.$figstp.'-'.$figsta.'-'.$ftdiscp.'-'.$ftdisca.'-'.$ftotal;

    $insertbilldetails ="INSERT INTO user_invoice_item (order_id, item_id, order_item_fat, order_item_snf, order_item_ts, order_item_tsrate, order_item_qty, order_item_rate, order_item_amt, order_item_cgstp, order_item_cgst_amount, order_item_sgstp, order_item_sgst_amount, order_item_igstp, order_item_igst_amount, order_item_tdiscp, order_item_tdisc_amount, order_item_total_amount, comp_code) VALUES ($lastbillid,$fpid,'$fat','$snf','$ts','$tsrate','$fqty','$frate','$famt','$fcgstp','$fcgsta','$fsgstp','$fsgsta','$figstp','$figsta','$ftdiscp','$ftdisca','$ftotal',$comp_code)";

    
    $insertbilldetails_result = $mysqli->query($insertbilldetails);
if($fpid>1)
{
    $product_stockupdate = "update user_product_list SET user_pstock = user_pstock - $fqty WHERE user_pid = $fpid";
$product_stockupdate_result = $mysqli->query($product_stockupdate);
}
}

}

echo '<script>
sessionStorage.setItem("reloading", "add");
  window.location.href="../invoice.php";
  </script>';

}

?>