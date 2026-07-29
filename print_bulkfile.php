<?php 
$page_id = 999;

include("controller_db/controller_db.php");
  session_start();

echo "<head> <style>

@media all {
  .page-break { display: none; }
}

@media print {
  .page-break { display: block; page-break-before: always; }
}

</style>   <link rel='shortcut icon' href='images/logo.ico' />
  </head>
   
  ";
 include 'header.php';
 echo "<script src='js/tableToExcel.js'></script>";

$week_group = $_POST['wg_id'];
$center_id = $_POST['center_id'];
$week_id = $_POST['week_id'];
$comp_code = $_SESSION['mp_usercomp'];
$bill_dates = explode(" To ",$week_group);
$s_date = date("Y-m-d", strtotime($bill_dates[0]));
$e_date = date("Y-m-d", strtotime($bill_dates[1]));

$result_company = "SELECT * FROM company_profile WHERE comp_code = ".$_SESSION["mp_usercomp"];
$company_result = $mysqli->query($result_company);
$row_company = mysqli_fetch_assoc($company_result);
$total_company_rows = mysqli_num_rows($company_result);
$n_sno=0;
$i_sno=0;
$c_sno=0;
$total_cash=0;
$total_neft=0;
$total_internal=0;

$get_billed_agent_id = "SELECT acode FROM abstract_details WHERE week_id = $week_id AND center_id = $center_id AND comp_code = $comp_code";
$agent_id_result = $mysqli->query($get_billed_agent_id);
$row_agent_id = mysqli_fetch_assoc($agent_id_result);
$total_agent_id_rows = mysqli_num_rows($agent_id_result);
if($total_agent_id_rows>0)
{
    ?>
<div align=center> 
<input type=button onclick="tableToExcel('datatable2', 'BULK FILE')" value='Export to Excel' class=button></div>
  <?php

  $neft_string = "";
$internal_string = "";
$cash_string = "";

do {
echo '<div class="page-break"></div>';

$a_code = $row_agent_id['acode'];

$result_agent = "SELECT * FROM agent_details WHERE agent_code = $a_code AND agent_center_id = $center_id AND agent_status='ACTIVE'";
                            $agent_result = $mysqli->query($result_agent); 
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);

                $result_abstract = "SELECT net_rounded AS billamt FROM abstract_details WHERE acode = $a_code AND week_id = $week_id AND center_id = $center_id";
                            $abstract_result = $mysqli->query($result_abstract); 
                            $row_abstract = mysqli_fetch_assoc($abstract_result);
                $total_abstract_rows = mysqli_num_rows($abstract_result);

switch ($row_agent['agent_mop']) {
  case 1:
    // NEFT TRANSFER
  $neft_string .='<tr><td style="border: 1px solid;">'.++$n_sno.'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_code'].'</td>     
      <td style="border: 1px solid;">'.$row_agent['agent_name'].'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_branch'].'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_ifsc_code'].'</td>
      <td style="border: 1px solid; mso-number-format:\@" align=left>'.strval($row_agent['agent_ac_no']).'</td>
      <td style="border: 1px solid;" style="mso-number-format:0\.00">'.$row_abstract['billamt'].'</td></tr>';
      $total_neft += $row_abstract['billamt'];
    break;
    case 2:
    // INTERNAL TRANSFER
    $internal_string .='<tr><td style="border: 1px solid;">'.++$i_sno.'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_code'].'</td>     
      <td style="border: 1px solid;">'.$row_agent['agent_name'].'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_branch'].'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_ifsc_code'].'</td>
      <td style="border: 1px solid;mso-number-format:\@"> '.strval($row_agent['agent_ac_no']).' </td>
      <td style="border: 1px solid;" style="mso-number-format:0\.00">'.$row_abstract['billamt'].'</td></tr>';
      $total_internal += $row_abstract['billamt'];
    break;
    case 3:
    // CASH PAYMENT
    $cash_string .='<tr><td style="border: 1px solid;">'.++$c_sno.'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_code'].'</td>     
      <td style="border: 1px solid;">'.$row_agent['agent_name'].'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_branch'].'</td>
      <td style="border: 1px solid;">'.$row_agent['agent_ifsc_code'].'</td>
      <td style="border: 1px solid; mso-number-format:\@"> '.$row_agent['agent_ac_no'].' </td>
      <td style="border: 1px solid;" style="mso-number-format:0\.00">'.$row_abstract['billamt'].'</td></tr>';
      $total_cash += $row_abstract['billamt'];
    break;
  
}

} while ($row_agent_id = mysqli_fetch_assoc($agent_id_result));



if($total_neft>0)
{

echo '<div class="page-break"></div>';

echo '<table id="datatable1" width=100%><tr><td colspan="7" align="center"><strong><u>NEFT TRANSFER</u></strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7" align="center"><strong>'.$row_company['comp_name'].'<br>'.$row_company['comp_city'].'</strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7">TO<br>The Proprietor<br>'.$row_company['comp_city'].'</td></tr>
<tr><td colspan="7" style="text-wrap:normal">Sir,
      <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kindly transfer the amount of <strong>Rs.'.$total_neft.'/-</strong> to the following Milk Producers for the peroid from <strong>'.$week_group.'</strong> ('.ucfirst(no_to_words($total_neft)).' only) As Per Statement.</td></tr>
      <tr align=center style=font-weight:bold><td style="border: 1px solid;">S.No</td><td style="border: 1px solid;">Agent Code</td><td style="border: 1px solid;">Name</td><td style="border: 1px solid;">Branch</td><td style="border: 1px solid;">IFSC Code</td><td style="border: 1px solid;">Account No</td><td style="border: 1px solid;">Amount</td></tr>
      '.$neft_string.'
<tr style="border: 1px solid; font-weight:bold; text-align:center;"><td colspan="6" style="border: 1px solid;">TOTAL</td><td style="border: 1px solid;">'.$total_neft.'</td></tr>
      </table>';
}
if($total_internal>0)
{
echo '<div class="page-break"></div>';

echo '<table id="datatable1" width=100%><tr><td colspan="7" align="center"><strong><u>INTERNAL TRANSFER</u></strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7" align="center"><strong>'.$row_company['comp_name'].'<br>'.$row_company['comp_city'].'</strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7">TO<br>The Proprietor<br>'.$row_company['comp_city'].'</td></tr>
<tr><td colspan="7" style="text-wrap:normal">Sir,
      <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kindly transfer the amount of <strong>Rs.'.$total_internal.'/-</strong> to the following Milk Producers for the peroid from <strong>'.$week_group.'</strong> ('.ucfirst(no_to_words($total_internal)).' only) As Per Statement.</td></tr>
      <tr align=center style=font-weight:bold><td style="border: 1px solid;">S.No</td><td style="border: 1px solid;">Agent Code</td><td style="border: 1px solid;">Name</td><td style="border: 1px solid;">Branch</td><td style="border: 1px solid;">IFSC Code</td><td style="border: 1px solid;">Account No</td><td style="border: 1px solid;">Amount</td></tr>'.$internal_string.'
      <tr style="border: 1px solid; font-weight:bold; text-align:center;"><td colspan="6" style="border: 1px solid;">TOTAL</td><td style="border: 1px solid;">'.$total_internal.'</td></tr></table>';
}
if($total_cash>0)
{
echo '<div class="page-break"></div>';

echo '<table id="datatable1" width=100%><tr><td colspan="7" align="center"><strong><u>CASH PAYMENT</u></strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7" align="center"><strong>'.$row_company['comp_name'].'<br>'.$row_company['comp_city'].'</strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7">TO<br>The Proprietor<br>'.$row_company['comp_city'].'</td></tr>
<tr><td colspan="7" style="text-wrap:normal">Sir,
      <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kindly transfer the amount of <strong>Rs.'.$total_cash.'/-</strong> to the following Milk Producers for the peroid from <strong>'.$week_group.'</strong> ('.ucfirst(no_to_words($total_cash)).' only) As Per Statement.</td></tr>
      <tr align=center style=font-weight:bold><td style="border: 1px solid;">S.No</td><td style="border: 1px solid;">Agent Code</td><td style="border: 1px solid;">Name</td><td style="border: 1px solid;">Branch</td><td style="border: 1px solid;">IFSC Code</td><td style="border: 1px solid;">Account No</td><td style="border: 1px solid;">Amount</td></tr>'.$cash_string.'
      <tr style="border: 1px solid; font-weight:bold; text-align:center;"><td colspan="6" style="border: 1px solid;">TOTAL</td><td style="border: 1px solid;">'.$total_cash.'</td></tr></table>';
}


echo '<table id="datatable2" class="d-none" width=97%>';

if($total_neft>0)
{

echo '<tr><td colspan="7" align="center"><strong><u>NEFT TRANSFER</u></strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7" align="center"><strong>'.$row_company['comp_name'].'<br>'.$row_company['comp_city'].'</strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7">TO<br>The Proprietor<br>'.$row_company['comp_city'].'</td></tr>
<tr><td colspan="7" style="text-wrap:normal">Sir,
      <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kindly transfer the amount of <strong>Rs.'.$total_neft.'/-</strong> to the following Milk Producers for the peroid from <strong>'.$week_group.'</strong> ('.ucfirst(no_to_words($total_neft)).' only) As Per Statement.</td></tr>

<tr><td style="border: 1px solid;font-weight:bold">S.No</td><td style="border: 1px solid;font-weight:bold">Agent Code</td><td style="border: 1px solid;font-weight:bold">Name</td><td style="border: 1px solid;font-weight:bold">Branch</td><td style="border: 1px solid;font-weight:bold">IFSC Code</td><td style="border: 1px solid;font-weight:bold">A/C No</td><td style="border: 1px solid;font-weight:bold">Amount</td></tr>
      '.$neft_string.'
<tr><td colspan="6" style="border: 1px solid; font-weight:bold; text-align:center;">TOTAL</td><td style="border: 1px solid; font-weight:bold; text-align:center;">'.$total_neft.'</td></tr>
      ';
}
if($total_internal>0)
{

echo '<tr><td colspan="7" align="center"><strong><u>INTERNAL TRANSFER</u></strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7" align="center"><strong>'.$row_company['comp_name'].'<br>'.$row_company['comp_city'].'</strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7">TO<br>The Proprietor<br>'.$row_company['comp_city'].'</td></tr>
<tr><td colspan="7" style="text-wrap:normal">Sir,
      <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kindly transfer the amount of <strong>Rs.'.$total_internal.'/-</strong> to the following Milk Producers for the peroid from <strong>'.$week_group.'</strong> ('.ucfirst(no_to_words($total_internal)).' only) As Per Statement.</td></tr>
      <tr><td style="border: 1px solid;font-weight:bold">S.No</td><td style="border: 1px solid;font-weight:bold">Agent Code</td><td style="border: 1px solid;font-weight:bold">Name</td><td style="border: 1px solid;font-weight:bold">Branch</td><td style="border: 1px solid;font-weight:bold">IFSC Code</td><td style="border: 1px solid;font-weight:bold">A/C No</td><td style="border: 1px solid;font-weight:bold">Amount</td></tr>'.$internal_string.'
      <tr><td colspan="6" style="border: 1px solid; font-weight:bold; text-align:center;">TOTAL</td><td style="border: 1px solid; font-weight:bold; text-align:center;">'.$total_internal.'</td></tr>';
}
if($total_cash>0)
{

echo '<tr><td colspan="7" align="center"><strong><u>CASH PAYMENT</u></strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7" align="center"><strong>'.$row_company['comp_name'].'<br>'.$row_company['comp_city'].'</strong></td></tr>
<tr><td colspan="7" align="center"><strong></strong></td></tr>
<tr><td colspan="7">TO<br>The Proprietor<br>'.$row_company['comp_city'].'</td></tr>
<tr><td colspan="7" style="text-wrap:normal">Sir,
      <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kindly transfer the amount of <strong>Rs.'.$total_cash.'/-</strong> to the following Milk Producers for the peroid from <strong>'.$week_group.'</strong> ('.ucfirst(no_to_words($total_cash)).' only) As Per Statement.</td></tr>
      <tr><td style="border: 1px solid;font-weight:bold">S.No</td><td style="border: 1px solid;font-weight:bold">Agent Code</td><td style="border: 1px solid;font-weight:bold">Name</td><td style="border: 1px solid;font-weight:bold">Branch</td><td style="border: 1px solid;font-weight:bold">IFSC Code</td><td style="border: 1px solid;font-weight:bold">A/C No</td><td style="border: 1px solid;font-weight:bold">Amount</td></tr>'.$cash_string.'
      <tr><td colspan="6" style="border: 1px solid; font-weight:bold; text-align:center;">TOTAL</td><td style="border: 1px solid; font-weight:bold; text-align:center;">'.$total_cash.'</td></tr>';
}

echo '</table>';


}
else
{
 echo "exit('<script>
 alert('No Records Found');
    window.close();

</script>');";
}
function no_to_words(float $number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
    $digits = array('', 'hundred','thousand','lakh', 'crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
}

  ?>
  