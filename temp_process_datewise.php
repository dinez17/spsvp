<?php 
$page_id = 999;

include("controller_db/controller_db.php");
  session_start();

$center_id = $_POST['center_id'];
$week_id = $_POST['week_id'];
$comp_code = $_SESSION['mp_usercomp'];
$rc_id = $_POST['rc_id'];
$s_date = date("Y-m-d", strtotime($_POST['week_id']));
$e_date = date("Y-m-d", strtotime($_POST['week_id']));

//echo $week_id;
if($center_id==0)
{
  ///for Plant
$result_rc = "SELECT * FROM center_ratechart_details WHERE rc_id = $rc_id";
$rc_result = $mysqli->query($result_rc); 
$row_rate = mysqli_fetch_assoc($rc_result);
$total_rc_rows = mysqli_num_rows($rc_result);


$calctype=$row_rate['rc_type'];

$fmin1=$row_rate['fat_min1'];
$fmin2=$row_rate['fat_min2'];
$fmin3=$row_rate['fat_min3'];
$fmin4=$row_rate['fat_min4'];
$fmin5=$row_rate['fat_min5'];
$fmin6=$row_rate['fat_min6'];
$fmin7=$row_rate['fat_min7'];
$fmin8=$row_rate['fat_min8'];
$fmin9=$row_rate['fat_min9'];
$fmin10=$row_rate['fat_min10'];
$fmin11=$row_rate['fat_min11'];
$fmin12=$row_rate['fat_min12'];
$fmin13=$row_rate['fat_min13'];
$fmin14=$row_rate['fat_min14'];
$fmin15=$row_rate['fat_min15'];

$fmax1=$row_rate['fat_max1'];
$fmax2=$row_rate['fat_max2'];
$fmax3=$row_rate['fat_max3'];
$fmax4=$row_rate['fat_max4'];
$fmax5=$row_rate['fat_max5'];
$fmax6=$row_rate['fat_max6'];
$fmax7=$row_rate['fat_max7'];
$fmax8=$row_rate['fat_max8'];
$fmax9=$row_rate['fat_max9'];
$fmax10=$row_rate['fat_max10'];
$fmax11=$row_rate['fat_max11'];
$fmax12=$row_rate['fat_max12'];
$fmax13=$row_rate['fat_max13'];
$fmax14=$row_rate['fat_max14'];
$fmax15=$row_rate['fat_max15'];

$smin1=$row_rate['snf_min1'];
$smin2=$row_rate['snf_min2'];
$smin3=$row_rate['snf_min3'];
$smin4=$row_rate['snf_min4'];
$smin5=$row_rate['snf_min5'];
$smin6=$row_rate['snf_min6'];
$smin7=$row_rate['snf_min7'];
$smin8=$row_rate['snf_min8'];
$smin9=$row_rate['snf_min9'];
$smin10=$row_rate['snf_min10'];
$smin11=$row_rate['snf_min11'];
$smin12=$row_rate['snf_min12'];
$smin13=$row_rate['snf_min13'];
$smin14=$row_rate['snf_min14'];
$smin15=$row_rate['snf_min15'];

$smax1=$row_rate['snf_max1'];
$smax2=$row_rate['snf_max2'];
$smax3=$row_rate['snf_max3'];
$smax4=$row_rate['snf_max4'];
$smax5=$row_rate['snf_max5'];
$smax6=$row_rate['snf_max6'];
$smax7=$row_rate['snf_max7'];
$smax8=$row_rate['snf_max8'];
$smax9=$row_rate['snf_max9'];
$smax10=$row_rate['snf_max10'];
$smax11=$row_rate['snf_max11'];
$smax12=$row_rate['snf_max12'];
$smax13=$row_rate['snf_max13'];
$smax14=$row_rate['snf_max14'];
$smax15=$row_rate['snf_max15'];

$tsmin1=$row_rate['ts_min1'];
$tsmin2=$row_rate['ts_min2'];
$tsmin3=$row_rate['ts_min3'];
$tsmin4=$row_rate['ts_min4'];
$tsmin5=$row_rate['ts_min5'];
$tsmin6=$row_rate['ts_min6'];
$tsmin7=$row_rate['ts_min7'];
$tsmin8=$row_rate['ts_min8'];
$tsmin9=$row_rate['ts_min9'];
$tsmin10=$row_rate['ts_min10'];
$tsmin11=$row_rate['ts_min11'];
$tsmin12=$row_rate['ts_min12'];
$tsmin13=$row_rate['ts_min13'];
$tsmin14=$row_rate['ts_min14'];
$tsmin15=$row_rate['ts_min15'];

$tsmax1=$row_rate['ts_max1'];
$tsmax2=$row_rate['ts_max2'];
$tsmax3=$row_rate['ts_max3'];
$tsmax4=$row_rate['ts_max4'];
$tsmax5=$row_rate['ts_max5'];
$tsmax6=$row_rate['ts_max6'];
$tsmax7=$row_rate['ts_max7'];
$tsmax8=$row_rate['ts_max8'];
$tsmax9=$row_rate['ts_max9'];
$tsmax10=$row_rate['ts_max10'];
$tsmax11=$row_rate['ts_max11'];
$tsmax12=$row_rate['ts_max12'];
$tsmax13=$row_rate['ts_max13'];
$tsmax14=$row_rate['ts_max14'];
$tsmax15=$row_rate['ts_max15'];

$rate1=$row_rate['rate1'];
$rate2=$row_rate['rate2'];
$rate3=$row_rate['rate3'];
$rate4=$row_rate['rate4'];
$rate5=$row_rate['rate5'];
$rate6=$row_rate['rate6'];
$rate7=$row_rate['rate7'];
$rate8=$row_rate['rate8'];
$rate9=$row_rate['rate9'];
$rate10=$row_rate['rate10'];
$rate11=$row_rate['rate11'];
$rate12=$row_rate['rate12'];
$rate13=$row_rate['rate13'];
$rate14=$row_rate['rate14'];
$rate15=$row_rate['rate15'];

$sm_rate = $row_rate['sm_rate'];
$bm_rate = $row_rate['bm_rate'];
$cm_inc = $row_rate['cm_inc'];
$bm_inc = $row_rate['bm_inc'];



$rate_reset_update = "UPDATE center_dairy_reception SET d_rpl = 0, d_amount = 0,d_inc=0 WHERE d_date = '$s_date' AND d_center_id = $center_id";
$rate_reset_update_result = $mysqli->query($rate_reset_update);

// echo $calctype.'<br>'.$fmin1.'<br>'.$fmin2.'<br>'.$fmin3.'<br>'.$fmin4.'<br>'.$fmin5.'<br>'.$fmin6.'<br>'.$fmin7.'<br>'.$fmin8.'<br>'.$fmin9.'<br>'.$fmin10.'<br>'.$fmin11.'<br>'.$fmin12.'<br>'.$fmin13.'<br>'.$fmin14.'<br>'.$fmin15.'<br>'.$fmax1.'<br>'.$fmax2.'<br>'.$fmax3.'<br>'.$fmax4.'<br>'.$fmax5.'<br>'.$fmax6.'<br>'.$fmax7.'<br>'.$fmax8.'<br>'.$fmax9.'<br>'.$fmax10.'<br>'.$fmax11.'<br>'.$fmax12.'<br>'.$fmax13.'<br>'.$fmax14.'<br>'.$fmax15.'<br>'.$smin1.'<br>'.$smin2.'<br>'.$smin3.'<br>'.$smin4.'<br>'.$smin5.'<br>'.$smin6.'<br>'.$smin7.'<br>'.$smin8.'<br>'.$smin9.'<br>'.$smin10.'<br>'.$smin11.'<br>'.$smin12.'<br>'.$smin13.'<br>'.$smin14.'<br>'.$smin15.'<br>'.$smax1.'<br>'.$smax2.'<br>'.$smax3.'<br>'.$smax4.'<br>'.$smax5.'<br>'.$smax6.'<br>'.$smax7.'<br>'.$smax8.'<br>'.$smax9.'<br>'.$smax10.'<br>'.$smax11.'<br>'.$smax12.'<br>'.$smax13.'<br>'.$smax14.'<br>'.$smax15.'<br>'.$tsmin1.'<br>'.$tsmin2.'<br>'.$tsmin3.'<br>'.$tsmin4.'<br>'.$tsmin5.'<br>'.$tsmin6.'<br>'.$tsmin7.'<br>'.$tsmin8.'<br>'.$tsmin9.'<br>'.$tsmin10.'<br>'.$tsmin11.'<br>'.$tsmin12.'<br>'.$tsmin13.'<br>'.$tsmin14.'<br>'.$tsmin15.'<br>'.$tsmax1.'<br>'.$tsmax2.'<br>'.$tsmax3.'<br>'.$tsmax4.'<br>'.$tsmax5.'<br>'.$tsmax6.'<br>'.$tsmax7.'<br>'.$tsmax8.'<br>'.$tsmax9.'<br>'.$tsmax10.'<br>'.$tsmax11.'<br>'.$tsmax12.'<br>'.$tsmax13.'<br>'.$tsmax14.'<br>'.$tsmax15.'<br>'.$rate1.'<br>'.$rate2.'<br>'.$rate3.'<br>'.$rate4.'<br>'.$rate5.'<br>'.$rate6.'<br>'.$rate7.'<br>'.$rate8.'<br>'.$rate9.'<br>'.$rate10.'<br>'.$rate11.'<br>'.$rate12.'<br>'.$rate13.'<br>'.$rate14.'<br>'.$rate15.'<br>'.$sm_rate.'<br>'.$bm_rate;


$update_reception_rate = "SELECT * FROM center_dairy_reception WHERE d_date = '$s_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code ORDER BY d_id ASC";
$update_reception_rate_result = $mysqli->query($update_reception_rate);
$row_reception_rate_update = mysqli_fetch_assoc($update_reception_rate_result);
$total_update_reception_rate = mysqli_num_rows($update_reception_rate_result);

if($total_update_reception_rate>0)
{
do
{
$d_id = $row_reception_rate_update['d_id'];
$fat = $row_reception_rate_update['d_fat'];
$snf = $row_reception_rate_update['d_snf'];
$ltrs = $row_reception_rate_update['d_ltrs'];
$milk_type = $row_reception_rate_update['d_milk_type'];
$tsval = floatval($fat) + floatval($snf);

$inc =0;
$rpl=0;
$amt = 0;

if($milk_type=="SM")
{
$rpl = $sm_rate;
      $rpl = floor($rpl*100)/100;
      $inc =0;
}
else if ($milk_type=="BM") {
   $rpl = $fat*$bm_rate;
      $rpl = floor($rpl*100)/100;
  $inc = $ltrs * $bm_inc;
  
}
else
{

if($calctype==1)
{
  if(($fmin1<=$fat) && ($smin1<=$snf))
  { 
    if($snf>=$smin1 && $snf <= $smax1)
    {
      $rpl = ($tsval*$rate1)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin2 && $snf <= $smax2)
    {
      $rpl = ($tsval*$rate2)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin3 && $snf <= $smax3)
    {
      $rpl = ($tsval*$rate3)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin4 && $snf <= $smax4)
    {
      $rpl = ($tsval*$rate4)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin5 && $snf <= $smax5)
    {
      $rpl = ($tsval*$rate5)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin6 && $snf <= $smax6)
    {
      $rpl = ($tsval*$rate6)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin7 && $snf <= $smax7)
    {
      $rpl = ($tsval*$rate7)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin8 && $snf <= $smax8)
    {
      $rpl = ($tsval*$rate8)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin9 && $snf <= $smax9)
    {
      $rpl = ($tsval*$rate9)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin10 && $snf <= $smax10)
    {
      $rpl = ($tsval*$rate10)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin11 && $snf <= $smax11)
    {
      $rpl = ($tsval*$rate11)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin12 && $snf <= $smax12)
    {
      $rpl = ($tsval*$rate12)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin13 && $snf <= $smax13)
    {
      $rpl = ($tsval*$rate13)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin14 && $snf <= $smax14)
    {
      $rpl = ($tsval*$rate14)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$smin15 && $snf <= $smax15)
    {
      $rpl = ($tsval*$rate15)/100;
      $rpl = floor($rpl*100)/100;
    }
    else
    {
      $rpl = 0;
    }

  }
  else
  {
    $rpl=0;
  }

}
else
{
  //CALC TYPE 2

  if($tsval<$tsmin1)
    {
      $rpl = 0.00;
    }
    else if($tsval <= $tsmax1)
    {
      $rpl = ($tsval*$rate1)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax2)
    {
      $rpl = ($tsval*$rate2)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax3)
    {
      $rpl = ($tsval*$rate3)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax4)
    {
      $rpl = ($tsval*$rate4)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax5)
    {
      $rpl = ($tsval*$rate5)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax6)
    {
      $rpl = ($tsval*$rate6)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax7)
    {
      $rpl = ($tsval*$rate7)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax8)
    {
      $rpl = ($tsval*$rate8)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax9)
    {
      $rpl = ($tsval*$rate9)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax10)
    {
      $rpl = ($tsval*$rate10)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax11)
    {
      $rpl = ($tsval*$rate11)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax12)
    {
      $rpl = ($tsval*$rate12)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax13)
    {
      $rpl = ($tsval*$rate13)/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $tsmax14)
    {
      $rpl = ($tsval*$rate14)/100;
      $rpl = floor($rpl*100)/100;
    }
    else
    {
      $rpl = ($tsval*$rate15)/100;
      $rpl = floor($rpl*100)/100;
    }

}

if($rpl>0)
{
$inc = $ltrs * $cm_inc;
}
else
{
  $inc = 0;
}

}

$amt = $ltrs*$rpl;
// echo ++$i.'-'.$fat.'-'.$snf.'-'.$ltrs.'-'.$rpl.'-'.$amt.'-'.$inc.'<br>';
// echo $tsval.'-'.$rpl.'<br>';


$rate_update = "UPDATE center_dairy_reception SET d_rpl = '$rpl', d_amount = '$amt',d_inc='$inc' WHERE d_id = $d_id";
$rate_update_result = $mysqli->query($rate_update);

}while ($row_reception_rate_update = mysqli_fetch_assoc($update_reception_rate_result));


}


$select_input_agent = "SELECT d_a_code,(SUM(d_inc)+SUM(d_spl_inc)+SUM(d_amount)) AS tot_amt FROM center_dairy_reception WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code GROUP BY d_a_code ORDER BY d_a_code ASC";
$get_input_agent_id = $mysqli->query($select_input_agent);
$row_get_input_agent_id = mysqli_fetch_assoc($get_input_agent_id);
$total_get_input_agent_id_rows = mysqli_num_rows($get_input_agent_id);
 
if($total_get_input_agent_id_rows>0)
{
  do
  {
    $agent_code = $row_get_input_agent_id['d_a_code'];


$get_agent_emi = "SELECT agent_spl_inc,agent_spl_inc_bm,agent_loan_emi FROM agent_details WHERE agent_code = $agent_code
AND agent_center_id = $center_id
AND agent_comp_id = $comp_code AND agent_status = 'ACTIVE'";
$agent_emi_result = $mysqli->query($get_agent_emi);
$row_agent_emi = mysqli_fetch_assoc($agent_emi_result);
$total_agent_emi_rows = mysqli_num_rows($agent_emi_result);

if($total_agent_emi_rows>0)
{

// echo $agent_code.'-'.$row_agent_emi['agent_spl_inc'].'-'.$row_agent_emi['agent_spl_inc_bm'].'-'.$row_agent_emi['agent_loan_emi'].'<br>';

$cm_inc=$row_agent_emi['agent_spl_inc'];
$update_inc_cm = "UPDATE center_dairy_reception SET d_spl_inc = d_ltrs*$cm_inc WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code AND d_a_code = $agent_code AND d_milk_type='CM'";
$update_inc_cm_result = $mysqli->query($update_inc_cm);

$bm_inc=$row_agent_emi['agent_spl_inc_bm'];
$update_inc_bm = "UPDATE center_dairy_reception SET d_spl_inc = d_ltrs*$bm_inc WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code AND d_a_code = $agent_code AND d_milk_type='BM'";
$update_inc_bm_result = $mysqli->query($update_inc_bm);
}



$get_agent_total_pay = "SELECT (SUM(d_inc)+SUM(d_spl_inc)+SUM(d_amount)) AS tot_amt FROM center_dairy_reception WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code AND d_a_code=$agent_code";
$get_agent_total_pay_result = $mysqli->query($get_agent_total_pay);
$row_get_agent_total_pay = mysqli_fetch_assoc($get_agent_total_pay_result);
$total_get_agent_total_pay = mysqli_num_rows($get_agent_total_pay_result);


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
$gross=0;
$bulk_adv=0;
$loan_paid_result=true;


if($total_deduction_rows==0)
{
  $loan_paid_ded = "
  INSERT INTO deduction_details 
  (weekid,
  acode,
  center_id,
  comp_code)
  VALUES
  ($week_id,
$agent_code,
$center_id,
$comp_code)";
$loan_paid_ded_result = $mysqli->query($loan_paid_ded);
$gross = $row_get_agent_total_pay['tot_amt'];
// echo $agent_code.'-'.$gross.'<br>';
}
else
{
  $gross = $row_get_agent_total_pay['tot_amt'] - ($row_deduction['feed']+$row_deduction['loan']+$row_deduction['ai']+$row_deduction['others']);
// echo $agent_code.'-'.$gross.'-<br>';

}

if($gross>=$row_agent_emi['agent_loan_emi'])
{
  $bulk_adv=$row_agent_emi['agent_loan_emi'];
}
else
{
  if($gross<0)
  {
    $bulk_adv = 0;
  }
  else
  {
  $bulk_adv = $gross;
  }
}


$select_loan_bal = "SELECT IFNULL((SUM(deposit)-SUM(withdrawal)),0) AS loan_balance FROM bulk_adv WHERE adate<'$e_date' AND acode = $agent_code AND center_id = $center_id AND comp_code = $comp_code";
      $loan_bal_result = $mysqli->query($select_loan_bal); 
            $row_loan_bal = mysqli_fetch_assoc($loan_bal_result);
                $total_loan_bal_rows = mysqli_num_rows($loan_bal_result);
if($row_loan_bal['loan_balance']<$bulk_adv)
{
  $bulk_adv = $row_loan_bal['loan_balance'];
}

$select_loan_update = "SELECT id FROM bulk_adv WHERE adate='$e_date' AND acode = $agent_code AND center_id = $center_id AND comp_code = $comp_code";
      $loan_update_result = $mysqli->query($select_loan_update); 
                            $row_loan_update = mysqli_fetch_assoc($loan_update_result);
                $total_loan_update_rows = mysqli_num_rows($loan_update_result);


if($total_loan_update_rows>0)
                {
 $loan_paid = "UPDATE bulk_adv SET withdrawal = '$bulk_adv' WHERE adate = '$e_date' AND center_id = $center_id AND comp_code = $comp_code AND acode=$agent_code";
$loan_paid_result = $mysqli->query($loan_paid);
                }
                else
                {
                  if($bulk_adv>0)
                  {
                  $loan_paid = "INSERT INTO bulk_adv
           (adate,
            acode
           ,particulars
           ,deposit
           ,withdrawal
           ,center_id
           ,comp_code)
     VALUES
           ('$e_date'
            ,$agent_code
           ,'EMI'
           ,'0'
           ,'$bulk_adv'
           ,$center_id
           ,$comp_code)";
$loan_paid_result = $mysqli->query($loan_paid);
                  }
                }

// echo $agent_code.'-'.$bulk_adv.'-'.$loan_paid_result.'-<br>';
$loan_paid_ded = "UPDATE deduction_details SET bulk_adv = '$bulk_adv' WHERE weekid = $week_id AND center_id = $center_id AND comp_code = $comp_code AND acode=$agent_code";
$loan_paid_ded_result = $mysqli->query($loan_paid_ded);


  }while ($row_get_input_agent_id = mysqli_fetch_assoc($get_input_agent_id));

  
}


exit('<script>
 
    window.close();

</script>'); 



}

  ?>
 