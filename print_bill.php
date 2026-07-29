<?php 

$page_id = 999;

include("controller_db/controller_db.php");
error_reporting(E_ERROR | E_PARSE);
  session_start();

echo "<head> <style>
@media all {
  .page-break { display: none; }
}

@media print {
  .page-break { display: block; page-break-before: always; }
}
</style>   <link rel='shortcut icon' href='images/logo.ico' />
  </head>";
 include 'header.php';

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



$abstract_update = "DELETE FROM abstract_details WHERE week_id= $week_id";
$abstract_update_result = $mysqli->query($abstract_update);



$get_billed_agent_id = "
SELECT
  center_dairy_reception.d_a_code
  ,center_dairy_reception.d_center_id
  ,center_dairy_reception.d_a_comp_id
 ,agent_details.agent_name
 ,agent_details.agent_bank
 ,agent_details.agent_center_id
 ,agent_details.agent_ac_no
 ,agent_details.agent_mobile
 ,route_details.route_id
 ,route_details.route_name
FROM center_dairy_reception
INNER JOIN agent_details
  ON agent_details.agent_code = center_dairy_reception.d_a_code
  INNER JOIN route_details
  ON agent_details.agent_route_id = route_details.route_id
WHERE center_dairy_reception.d_center_id = $center_id
AND center_dairy_reception.d_a_comp_id = $comp_code
AND agent_center_id = $center_id
AND center_dairy_reception.d_date BETWEEN '$s_date' AND '$e_date' 
AND agent_details.agent_status = 'ACTIVE'
GROUP BY center_dairy_reception.d_a_code
        ,agent_details.agent_name
        ,agent_details.agent_bank
        ,agent_details.agent_center_id
        ,agent_details.agent_ac_no
        ,agent_details.agent_mobile
  ,center_dairy_reception.d_center_id
  ,center_dairy_reception.d_a_comp_id      
  ,route_details.route_id
 ,route_details.route_name
ORDER BY route_details.route_id,center_dairy_reception.d_a_code";
$agent_id_result = $mysqli->query($get_billed_agent_id);
$row_agent_id = mysqli_fetch_assoc($agent_id_result);
$total_agent_id_rows = mysqli_num_rows($agent_id_result);
if($total_agent_id_rows>0)
{
do {
echo '<div class="page-break"></div>';

?>
<table width="100%" style="font-size: 13px;">
  <tr><td colspan="4" rowspan="2" width="30%" align="center"><img src="assets/avthar.png" width="105" height="100"></td><td colspan="4" style="font-size:15px; font-weight: bold;" align="center"><?php echo $_SESSION['mp_comp_name'];?></td><td colspan="4" width="30%"></td></tr>
  <tr><td colspan="4" style="font-size:13px;" align="center"><?php echo $row_company['comp_address1'].','.$row_company['comp_address2'].','.$row_company['comp_city'].'-'.$row_company['comp_pincode'].'.<br>Mobile :'.$row_company['comp_mobile'].'<br>GST No :'.$row_company['comp_gst'];?></td><td colspan="4" width="30%"></td></tr>
  <tr><td colspan="12" style="font-size:15px; font-weight: bold;" align="left">&nbsp;</td></tr>
  <tr><td colspan="12" style="font-size:13px; font-weight: bold; border-bottom:1px solid #000;" align="left">PAYMENT BILL STATEMENT</td></tr>
  <tr>
    <td width="20%" colspan="2" align="left">Agent Code</td>
    <td colspan="1" align="left">:</td>
    <td width="20%" colspan="2" align="left"><?php echo $row_agent_id['d_a_code'];?></td>
    <td colspan="2" align="left"></td>
    <td width="20%" colspan="2" align="left">Bill Period</td>
    <td colspan="1" align="left">:</td>
    <td width="30%" colspan="2" align="left"><?php echo $week_group; ?></td>
  </tr>
  <tr>
    <td colspan="2" align="left">Agent Name</td>
    <td colspan="1" align="left">:</td>
    <td colspan="2" align="left"><?php
    $a_name = $row_agent_id['agent_name'];
     echo $row_agent_id['agent_name'];?></td>
    <td colspan="2" align="left"></td>
    <td colspan="2" align="left">Milk Type</td>
    <td colspan="1" align="left">:</td>
    <td colspan="2" align="left">Cow/Baffalo</td>
  </tr>
  <tr>
    <td colspan="2" align="left">Agent Route</td>
    <td colspan="1" align="left">:</td>
    <td colspan="2" align="left"><?php echo $row_agent_id['route_name']; ?></td>
    <td colspan="2" align="left"></td>
    <td colspan="2" align="left">Mobile</td>
    <td colspan="1" align="left">:</td>
    <td colspan="2" align="left"><?php echo $row_agent_id['agent_mobile'];?></td>
  </tr>
  <tr>
    <td colspan="2" align="left">BANK/CASH</td>
    <td colspan="1" align="left">:</td>
    <td colspan="2" align="left"><?php echo $row_agent_id['agent_bank'];?></td>
    <td colspan="2" align="left"></td>
    <td colspan="2" align="left">Account No</td>
    <td colspan="1" align="left">:</td>
    <td colspan="2" align="left"><?php echo $row_agent_id['agent_ac_no'];?></td>
  </tr>
  <tr><td colspan="12" style="font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
  <tr>
        <td align='center'><strong></strong></td>
        <td align='center' width="10px"><strong>S.No</strong></td>
        <td width="13%" align='center'><strong>Date</strong></td>
        <td align='center'><strong>Shift</strong></td>
        <td align='center'><strong>Cans</strong></td>
        <td align='center'><strong>Type</strong></td>
        <td align='center'><strong>Litres</strong></td>
        <td align='center'><strong>FAT</strong></td>
        <td align='center'><strong>SNF</strong></td>
        <td align='center'><strong>Rate</strong></td>
        <td align='center'><strong>Amount</strong></td>   
        <td align='center'><strong></strong></td>
        </tr>
  <tr><td colspan="12" style="font-size:15px; font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
 <?php  

 $agent_code = $row_agent_id['d_a_code'];

 $get_agent_deduction = "SELECT
  deduction_details.feed
 ,deduction_details.loan
 ,deduction_details.ai
 ,deduction_details.others
 ,deduction_details.bulk_adv
FROM deduction_details
WHERE acode = $agent_code
AND center_id = $center_id
AND comp_code = $comp_code
AND weekid = $week_id
";

$deduction_result = $mysqli->query($get_agent_deduction);
$row_deduction = mysqli_fetch_assoc($deduction_result);
$total_deduction_rows = mysqli_num_rows($deduction_result);
if($total_deduction_rows==0)
{
  $row_deduction['feed'] =number_format(0,2);
  $row_deduction['loan'] =number_format(0,2);
  $row_deduction['ai'] =number_format(0,2);
  $row_deduction['others'] =number_format(0,2);
  $row_deduction['bulk_adv'] =number_format(0,2);
}

  $select_reception = "SELECT
  center_dairy_reception.d_milk_type
 ,center_dairy_reception.d_date
 ,SUM(center_dairy_reception.d_cans) AS cans
 ,SUM(center_dairy_reception.d_kgs) AS kgs
 ,SUM(center_dairy_reception.d_ltrs) AS ltrs
 ,SUM(center_dairy_reception.d_wfat) AS fat
 ,SUM(center_dairy_reception.d_wsnf) AS snf
 ,SUM(center_dairy_reception.d_amount) AS amt
 ,SUM(center_dairy_reception.d_inc) AS inc
 ,SUM(center_dairy_reception.d_spl_inc) AS spl_inc
 ,center_dairy_reception.d_session
FROM center_dairy_reception
WHERE center_dairy_reception.d_date BETWEEN '$s_date' AND '$e_date'
AND center_dairy_reception.d_a_code = $agent_code
AND d_center_id = $center_id
AND d_a_comp_id = $comp_code
GROUP BY center_dairy_reception.d_milk_type
        ,center_dairy_reception.d_date
        ,center_dairy_reception.d_session
ORDER BY center_dairy_reception.d_date, center_dairy_reception.d_session, center_dairy_reception.d_milk_type
";
$dairy_result = $mysqli->query($select_reception); 
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);
$sno = 0;
$tamt = 0.0;
$daily_amount = 0;
$temp_total = 0;
$t_sour_milk=0;
$temp_rpl =0;
$total_cans = 0;
$tinc = 0;
$t_sp_inc = 0;
$tltrs = 0;
$wfat = 0;
$wsnf = 0;
if($center_id==0)
{
do
{
if($row_dairy['d_milk_type']=="SM")
    {
      $t_sour_milk+=$row_dairy['amt'];
    }
    else
    {
      ?>
      <tr>
        <td align='center'></td>
        <td align='center'><?php echo ++$sno;?></td>
        <td align='center' style="white-space: nowrap;"><?php
        $temp_date = $row_dairy['d_date']; echo date("d-m-Y",strtotime($row_dairy['d_date']));?></td>
        <td align='center'><?php echo $row_dairy['d_session'];?></td>
        <td align='center'><?php

        echo $row_dairy['cans']; ?></td>
        <td align='center'><?php
        echo $row_dairy['d_milk_type'];
          ?></td>
        <td align='center'><?php
       $ltrs = 0;
        $ltrs = number_format($row_dairy['ltrs'],2); 
        echo $ltrs;
           ?></td>
        <td align='center'><?php
        $fat = number_format(($row_dairy['fat']/$row_dairy['kgs']),1);
         echo $fat;
          ?></td>
        <td align='center'><?php 
        $snf = number_format(($row_dairy['snf']/$row_dairy['kgs']),1);
        echo $snf;
         ?></td>
        <td align='center'><?php
        
        $temp_rpl = number_format($row_dairy['amt']/$row_dairy['ltrs'],2);
        echo number_format($temp_rpl,2);?></td>
        <td align='center'><?php
        echo number_format($row_dairy['amt'],2); ?></td>   
        <td align='center'></td>
        </tr>
      <?php 
      $total_cans += $row_dairy['cans']; 
         $tinc += $row_dairy['inc'];
        $t_sp_inc += $row_dairy['spl_inc'];
        $tltrs += floatval($row_dairy['ltrs']);
        $wfat += floatval($fat*$row_dairy['ltrs']);
        $wsnf += floatval($snf*$row_dairy['ltrs']);
        $temp_total += $row_dairy['amt'];
    }
    
}while($row_dairy = mysqli_fetch_assoc($dairy_result));
}
else
{
 do
{
if($row_dairy['d_milk_type']=="SM")
    {
      $t_sour_milk+=$row_dairy['amt'];
    }
    else
    {
      ?>
      <tr>
        <td align='center'></td>
        <td align='center'><?php echo ++$sno;?></td>
        <td align='center'><?php
        $temp_date = $row_dairy['d_date']; echo date_format($row_dairy['d_date'],"d-m-Y");?></td>
        <td align='center'><?php echo $row_dairy['d_session'];?></td>
        <td align='center'><?php

        echo $row_dairy['cans']; ?></td>
        <td align='center'><?php
        echo $row_dairy['d_milk_type'];
          ?></td>
        <td align='center'><?php
       $ltrs = 0;
        $ltrs = number_format($row_dairy['ltrs'],1); 
        echo $ltrs;
           ?></td>
        <td align='center'><?php
        $fat = number_format(($row_dairy['fat']/$row_dairy['kgs']),1);
         echo $fat;
          ?></td>
        <td align='center'><?php 
        $snf = number_format(($row_dairy['snf']/$row_dairy['kgs']),1);
        echo $snf;
         ?></td>
        <td align='center'><?php
        
        $temp_rpl = number_format(($row_dairy['amt']/$ltrs),2);
        echo number_format($temp_rpl,2);?></td>
        <td align='center'><?php
        echo number_format($row_dairy['amt'],2); ?></td>   
        <td align='center'></td>
        </tr>
      <?php 
      $total_cans += $row_dairy['cans']; 
         $tinc += $row_dairy['inc'];
        $t_sp_inc += $row_dairy['spl_inc'];
        $tltrs += floatval($row_dairy['ltrs']);
         $wfat += floatval($fat*$row_dairy['ltrs']);
        $wsnf += floatval($snf*$row_dairy['ltrs']);
        $temp_total += $row_dairy['amt'];
    }
}while($row_dairy = mysqli_fetch_assoc($dairy_result)); 
}
?>
<tr style="font-weight:bold;"><td colspan="12" style="font-size:15px; font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
        <tr style="font-weight: bold;">
        <td align='center'></td>
        <td align='center' colspan="3">TOTAL</td>
        <td align='center'><?php echo $total_cans; ?></td>
        <td align='center'></td>
        <td align='center'><?php echo $tltrs; ?></td>
        <td align='center'><?php echo number_format((floor(($wfat/$tltrs)*10)/10),1); ?></td>
        <td align='center'><?php echo number_format((floor(($wsnf/$tltrs)*10)/10),1); ?></td>
        <td align='center'><?php echo number_format((floor(($temp_total/$tltrs)*100)/100),2); ?></td>
        <td align='center'><?php echo number_format($temp_total,2); ?></td>   
        <td align='center'></td>
        </tr>

  <tr><td colspan="12" style="font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
  <tr><td colspan="12">
    <table width="100%" style="font-size:13px;">
      <tr style="font-weight:bold;text-decoration: underline;">
        <td colspan="3" width="25%" align="center">ADDITION</td>
        <td colspan="3" width="25%" align="center">DEDUCTION</td>
        <td colspan="3" width="25%" align="center">BALANCE</td>   
        <td colspan="3" width="25%" align="center">AMOUNT DETAILS</td>
        </tr>
<?php
$addition = $tinc+$t_sp_inc+$t_sour_milk;
        $deduction = $row_deduction['feed']+$row_deduction['loan']+$row_deduction['ai']+$row_deduction['others']+$row_deduction['bulk_adv'];
        $netamt = ($temp_total + $addition) - $deduction;
        $rtamt = round($netamt);
        $roundoff = $rtamt - $netamt;
        

$avg_rate = (($temp_total+$tinc+$t_sp_inc)/$tltrs);
        $select_loan_bal = "SELECT IFNULL((SUM(deposit)-SUM(withdrawal)),0) AS loan_balance FROM bulk_adv WHERE adate<='$e_date' AND acode = ".$row_agent_id['d_a_code'];
      $loan_bal_result = $mysqli->query($select_loan_bal); 
                            $row_loan_bal = mysqli_fetch_assoc($loan_bal_result);
                $total_loan_bal_rows = mysqli_num_rows($loan_bal_result);
?>
<tr>
        <td colspan="1" align="right" width="12%">Incentive</td>
        <td colspan="1" width="1%">:</td>
        <td colspan="1" width="12%"><?php echo number_format($tinc,2); ?></td>
        <td colspan="1" align="right" width="12%">FEED</td>
        <td colspan="1" width="1%">:</td>
        <td colspan="1" width="12%"><?php echo $row_deduction['feed'];?></td>
        <td colspan="1" width="12%"></td>
        <td colspan="1" width="1%"></td>   
        <td colspan="1" width="12%"></td>   
        <td colspan="1" align="right" width="12%">Milk Amount</td>   
        <td colspan="1" width="1%">:</td>   
        <td colspan="1" width="12%"><?php
        echo number_format((floor($temp_total*10)/10),1); ?></td>
        </tr>
        <tr>
        <td colspan="1" align="right">Others</td>
        <td colspan="1">:</td>   
        <td colspan="1"><?php echo number_format($t_sp_inc,2); ?></td>
        <td colspan="1" align="right">Loan</td>
        <td colspan="1">:</td>   
        <td colspan="1"><?php echo $row_deduction['loan'];?></td>
        <td colspan="1"></td>   
        <td colspan="1"></td>   
        <td colspan="1"></td>   
        <td colspan="1" align="right">Addtion</td>   
        <td colspan="1">:</td>   
        <td colspan="1"><?php 
        echo number_format($addition,2);?></td>
        </tr>
        <tr>
        <td colspan="1" align="right">Sour Milk</td>
        <td colspan="1">:</td>
        <td colspan="1"><?php echo number_format($t_sour_milk,2); ?></td>
        <td colspan="1" align="right">AI</td>
        <td colspan="1">:</td>
        <td colspan="1"><?php echo $row_deduction['ai'];?></td>
        <td colspan="1"></td>
        <td colspan="1"></td>   
        <td colspan="1"></td>   
        <td colspan="1" align="right">Deduction</td>   
        <td colspan="1">:</td>
        <td colspan="1"><?php echo number_format($deduction,2); ?></td>
        </tr>
        <tr>
        <td colspan="1"></td>
        <td colspan="1"></td>
        <td colspan="1"></td>
        <td colspan="1" align="right">Others</td>
        <td colspan="1">:</td>
        <td colspan="1"><?php echo $row_deduction['others'];?></td>
        <td colspan="1"></td>
        <td colspan="1"></td>   
        <td colspan="1"></td>   
        <td colspan="1"></td>
        <td colspan="1"></td>   
        <td colspan="1"></td>
        </tr>
        <tr>
        <td colspan="1"></td>
        <td colspan="1"></td>
        <td colspan="1"></td>
        <td colspan="1" align="right">Bulk Advance</td>
        <td colspan="1">:</td>
        <td colspan="1"><?php echo $row_deduction['bulk_adv'];?></td>
        <td colspan="1" align="right">Balance</td>   
        <td colspan="1">:</td>
        <td colspan="1"><?php echo $row_loan_bal['loan_balance'];?></td>   
        <td colspan="1"></td>
        <td colspan="1"></td>   
        <td colspan="1"></td>
        </tr>
  <tr style="font-weight:bold;"><td colspan="12" style="font-size:15px; font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
        <tr>
        <td colspan="1" align="right">ADDITION</td>
        <td colspan="1">:</td>
        <td colspan="1"><?php echo number_format($addition,2); ?></td>
        <td colspan="1" align="right">DEDUCTION</td>
        <td colspan="1">:</td>
        <td colspan="1"><?php echo number_format($deduction,2); ?></td>
        <td colspan="1"></td>
        <td colspan="1"></td>   
        <td colspan="1"></td>   
        <td colspan="1" align="right">Round Off (+/-)</td>   
        <td colspan="1">:</td>
        <td colspan="1"><?php
    
          echo number_format($roundoff,2);
        ?></td>
        </tr>
  <tr style="font-weight:bold;"><td colspan="12" style="font-size:15px; font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
        <tr style="font-weight:bold;">
        <td colspan="6"><?php echo strtoupper(no_to_words($rtamt));?></td>
        <td colspan="2" style="white-space: nowrap;"><?php echo 'AVG RATE : ';?></td>
        <td><?php echo number_format((floor($avg_rate*100)/100),2);?></td>
        <td colspan="1" align="right">NET AMOUNT</td>   
        <td colspan="1">:</td>   
        <td colspan="1"><?php echo $rtamt;?></td>
        </tr>
  <tr style="font-weight:bold;"><td colspan="12" style="font-size:15px; font-weight: bold; border-bottom:1px solid #000;" align="left"></td></tr>
    </table>
  </td></tr>


       <tr>
       <td align=center colspan=12>&nbsp;</td>
       </tr>

       <tr>
       <td align=center colspan=12>&nbsp;</td>
       </tr>

       <tr>
       <td align=center colspan=12>&nbsp;</td>
       </tr>


       <tr>
       <td align=center></td>
       <td align=center colspan=3>Supplier Signature</td>
       <td align=center></td>
       <td align=center></td>
       <td align=center></td>
       <td align=center></td>      
       <td align=center colspan=3>Authorized Signature</td>
       <td align=center></td>      
       </tr>
       <tr>
       <td align=center colspan=12><p align=center>--------------------------------THANK YOU--------------------------------</p>
  <p style=text-align:right>Page No : <?php echo ++$pno.' of '.$total_agent_id_rows; ?></p>
  </td>
       </tr>
</table>
<?php
$a_code = $row_agent_id['d_a_code'];
$route_id = $row_agent_id['route_id'];
$result_abstract = "SELECT * FROM abstract_details WHERE week_id = $week_id AND acode =".$row_agent_id['d_a_code']." AND $row center_id = $center_id AND comp_code = ".$_SESSION["mp_usercomp"];
$abstract_result = $mysqli->query($result_abstract);
$row_abstract = mysqli_fetch_assoc($abstract_result);
$total_abstract_rows = mysqli_num_rows($abstract_result);
$rate = number_format((floor(($netamt/$tltrs)*100)/100),2);

// echo $a_code.'-'.$week_id.'-'.$a_name.'-'.$tltrs.'-'.$rate.'-'.$temp_total.'-'.$netamt.'-'.$addition.'-'.$deduction.'-'.$rtamt.'-'.$route_id.'-'.$center_id.'-'.$comp_code;
if($total_abstract_rows>0)
{
$abstract_update = "UPDATE abstract_details SET aname= '$a_name',ltrs= '$tltrs',rate= '$rate',amount='$temp_total',addition= '$addition',deduction= '$deduction',net_rounded='$rtamt', route_id = $route_id WHERE acode= $a_code AND week_id= $week_id AND center_id= $center_id AND comp_code= $comp_code";
$abstract_update_result = $mysqli->query($abstract_update);

}
else
{

$abstract_insert = "INSERT INTO abstract_details(acode, week_id, aname, ltrs, rate, amount, addition, deduction, net_rounded, route_id, center_id, comp_code) VALUES ($a_code, $week_id ,'$a_name', '$tltrs', '$rate', '$temp_total', '$addition', '$deduction', '$rtamt', $route_id, $center_id, $comp_code)";
$abstract_insert_result = $mysqli->query($abstract_insert);
}
  }while($row_agent_id = mysqli_fetch_assoc($agent_id_result));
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