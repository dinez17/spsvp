<?php 
$page_id = 999;

include("controller_db/controller_db.php");
  session_start();

$week_group = $_POST['wg_id'];
$center_id = $_POST['center_id'];
$week_id = $_POST['week_id'];
$comp_code = $_SESSION['mp_usercomp'];
$rc_id = $_POST['rc_id'];
$bill_dates = explode(" To ",$week_group);
$s_date = date("Y-m-d", strtotime($bill_dates[0]));
$e_date = date("Y-m-d", strtotime($bill_dates[1]));

//echo $week_id;

if($center_id==0)
{
  ///for Plant
$result_rc = "SELECT * FROM center_ratechart_details WHERE rc_id = $rc_id";
$rc_result = $mysqli->query( $result_rc); 
$row_rate = mysqli_fetch_assoc($rc_result);
$total_rc_rows = mysqli_num_rows($rc_result);


$select_input_agent = "SELECT d_a_code FROM center_dairy_reception WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code GROUP BY d_a_code ORDER BY d_a_code ASC";
$get_input_agent_id = $mysqli->query( $select_input_agent);
$row_get_input_agent_id = mysqli_fetch_assoc($get_input_agent_id);
$total_get_input_agent_id_rows = mysqli_num_rows($get_input_agent_id);



if($total_get_input_agent_id_rows>0)
{
  do
  {
    $agent_code = $row_get_input_agent_id['d_a_code'];
$get_agent_deduction = "SELECT
  deduction_details.feed
 ,deduction_details.loan
 ,deduction_details.ai
 ,deduction_details.others
 ,deduction_details.bulk_adv
FROM dbo.deduction_details
WHERE acode = $agent_code
AND center_id = $center_id
AND comp_code = $comp_code
AND weekid = $week_id
";

$deduction_result = $mysqli->query( $get_agent_deduction);
$row_deduction = mysqli_fetch_assoc($deduction_result);
$total_deduction_rows = mysqli_num_rows($deduction_result);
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
$loan_paid_ded_result = $mysqli->query( $loan_paid_ded);
}

$get_agent_info = 'SELECT TOP(1) agent_loan_emi, agent_spl_inc, agent_spl_inc_bm FROM agent_details WHERE agent_code = $agent_code
AND agent_center_id = $center_id
AND agent_comp_id = $comp_code';

$agent_info_result = $mysqli->query( $get_agent_info);
$row_get_agent_info = mysqli_fetch_assoc($agent_info_result);
$total_get_agent_info_rows = mysqli_num_rows($agent_info_result);

$update_reception_rate = "SELECT * FROM center_dairy_reception WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_a_code = $agent_code AND d_center_id = $center_id AND d_a_comp_id = $comp_code ORDER BY d_id ASC";
$update_reception_rate_result = $mysqli->query( $update_reception_rate);
$row_reception_rate_update = mysqli_fetch_assoc($update_reception_rate_result);
$total_update_reception_rate = mysqli_num_rows($update_reception_rate_result);

$amt=0;
$inc=0;
$spl_inc=0;
$fat=0;
$snf=0;
$ltrs=0;

if($total_update_reception_rate>0)
{
do {
  $rpl = 0;
$d_id = $row_reception_rate_update['d_id'];
$acode = $row_reception_rate_update['d_a_code'];
$fat = $row_reception_rate_update['d_fat'];
$snf = $row_reception_rate_update['d_snf'];
$ltrs = $row_reception_rate_update['d_ltrs'];
$milk_type = $row_reception_rate_update['d_milk_type'];
$tsval = floatval($fat) + floatval($snf);
// echo $acode;


if($milk_type=="SM")
{
$rpl = $row_rate['sm_rate'];
      $rpl = floor($rpl*100)/100;
}
else if ($milk_type=="BM") {
   $rpl = $fat*$row_rate['bm_rate'];
      $rpl = floor($rpl*100)/100;
  $inc = $ltrs * $row_rate['bm_inc'];
  if($total_update_inc>0)
  {
  $spl_inc = floatval($ltrs) * floatval($row_get_agent_info['agent_spl_inc_bm']);
}
else
{
  $spl_inc = 0;
}

}
else
{
  ///milk Type CM
if($row_rate['rc_type'] == 1)
  {
  if($fat>$row_rate['fat_min1'])
  {
    if($snf>=$row_rate['snf_min1'] && $snf <= $row_rate['snf_max1'])
    {
      $rpl = ($tsval*$row_rate['rate1'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min2'] && $snf <= $row_rate['snf_max2'])
    {
      $rpl = ($tsval*$row_rate['rate2'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min3'] && $snf <= $row_rate['snf_max3'])
    {
      $rpl = ($tsval*$row_rate['rate3'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min4'] && $snf <= $row_rate['snf_max4'])
    {
      $rpl = ($tsval*$row_rate['rate4'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min5'] && $snf <= $row_rate['snf_max5'])
    {
      $rpl = ($tsval*$row_rate['rate5'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min6'] && $snf <= $row_rate['snf_max6'])
    {
      $rpl = ($tsval*$row_rate['rate6'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min7'] && $snf <= $row_rate['snf_max7'])
    {
      $rpl = ($tsval*$row_rate['rate7'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min8'] && $snf <= $row_rate['snf_max8'])
    {
      $rpl = ($tsval*$row_rate['rate8'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min9'] && $snf <= $row_rate['snf_max9'])
    {
      $rpl = ($tsval*$row_rate['rate9'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min10'] && $snf <= $row_rate['snf_max10'])
    {
      $rpl = ($tsval*$row_rate['rate10'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min11'] && $snf <= $row_rate['snf_max11'])
    {
      $rpl = ($tsval*$row_rate['rate11'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min12'] && $snf <= $row_rate['snf_max12'])
    {
      $rpl = ($tsval*$row_rate['rate12'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min13'] && $snf <= $row_rate['snf_max13'])
    {
      $rpl = ($tsval*$row_rate['rate13'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($snf>=$row_rate['snf_min14'] && $snf <= $row_rate['snf_max14'])
    {
      $rpl = ($tsval*$row_rate['rate14'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else
    {
      $rpl = ($tsval*$row_rate['rate15'])/100;
      $rpl = floor($rpl*100)/100;
    }
  
  }
  else
  {
    $rpl = 0.00;
  }
  }
  else
  {

    if($tsval<$row_rate['ts_min1'])
    {
      $rpl = 0.00;
    }
    else if($tsval <= $row_rate['ts_max1'])
    {
      $rpl = ($tsval*$row_rate['rate1'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max2'])
    {
      $rpl = ($tsval*$row_rate['rate2'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max3'])
    {
      $rpl = ($tsval*$row_rate['rate3'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max4'])
    {
      $rpl = ($tsval*$row_rate['rate4'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max5'])
    {
      $rpl = ($tsval*$row_rate['rate5'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max6'])
    {
      $rpl = ($tsval*$row_rate['rate6'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max7'])
    {
      $rpl = ($tsval*$row_rate['rate7'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max8'])
    {
      $rpl = ($tsval*$row_rate['rate8'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max9'])
    {
      $rpl = ($tsval*$row_rate['rate9'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max10'])
    {
      $rpl = ($tsval*$row_rate['rate10'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max11'])
    {
      $rpl = ($tsval*$row_rate['rate11'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max12'])
    {
      $rpl = ($tsval*$row_rate['rate12'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max13'])
    {
      $rpl = ($tsval*$row_rate['rate13'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else if($tsval <= $row_rate['ts_max14'])
    {
      $rpl = ($tsval*$row_rate['rate14'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else 
    {
      $rpl = ($tsval*$row_rate['rate15'])/100;
      $rpl = floor($rpl*100)/100;
    }
  }
$inc = $ltrs * $row_rate['cm_inc'];
if($total_update_inc>0)
{
$spl_inc = floatval($ltrs) * floatval($row_get_agent_info['agent_spl_inc']);
}
else
{
  $spl_inc =0;
}

///milk Type CM END
}

$amt = $rpl*$ltrs;
$amt = floor($amt*100)/100;
$inc = floor($inc*100)/100;

$spl_inc = floor($spl_inc*10)/10;

// echo $rpl.'-'.$amt.'-'.$inc.'-'.$spl_inc.'<br>';

$rate_update = "UPDATE center_dairy_reception SET d_rpl = '$rpl', d_amount = '$amt',d_inc='$inc',d_spl_inc='$spl_inc'  WHERE d_id = $d_id";
$rate_update_result = $mysqli->query( $rate_update);
}while ($row_reception_rate_update = mysqli_fetch_assoc($update_reception_rate_result));
//rate update End
}



  }while ($row_get_input_agent_id = mysqli_fetch_assoc($get_input_agent_id));

  
}



$get_billed_agent_id = "SELECT d_a_code,agent_loan_emi, (SUM(d_inc)+SUM(d_spl_inc)+SUM(d_amount))-(feed+loan+ai+others) AS gross FROM center_dairy_reception INNER JOIN agent_details ON d_a_code = agent_code INNER JOIN deduction_details ON acode = d_a_code WHERE weekid=$week_id AND d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code GROUP BY d_a_code,agent_loan_emi,feed,loan,ai,others ORDER BY d_a_code ASC";
$agent_id_result = $mysqli->query( $get_billed_agent_id);
$row_agent_id = mysqli_fetch_assoc($agent_id_result);
$total_agent_id_rows = mysqli_num_rows($agent_id_result);
  
do
{
$acode = $row_agent_id['d_a_code'];

if($row_agent_id['gross']>$row_agent_id['agent_loan_emi'])
{
  $bulk_adv=$row_agent_id['agent_loan_emi'];
}
else
{
  if($row_agent_id['gross']<0)
  {
    $bulk_adv = 0;
  }
  else
  {
  $bulk_adv = $row_agent_id['gross'];
  }
}
$a_code = $row_agent_id['d_a_code'];

$select_loan_bal = "SELECT SUM(deposit)-SUM(withdrawal) AS loan_balance FROM bulk_adv WHERE adate<'$e_date' AND acode = $acode AND center_id = $center_id AND comp_code = $comp_code";
      $loan_bal_result = $mysqli->query( $select_loan_bal); 
                            $row_loan_bal = mysqli_fetch_assoc($loan_bal_result);
                $total_loan_bal_rows = mysqli_num_rows($loan_bal_result);
if($row_loan_bal['loan_balance']<$bulk_adv)
{
  $bulk_adv = $row_loan_bal['loan_balance'];
}
$select_loan_update = "SELECT id FROM bulk_adv WHERE adate='$e_date' AND acode = $a_code AND center_id = $center_id AND comp_code = $comp_code";
      $loan_update_result = $mysqli->query( $select_loan_update); 
                            $row_loan_update = mysqli_fetch_assoc($loan_update_result);
                $total_loan_update_rows = mysqli_num_rows($loan_update_result);

                if($total_loan_update_rows>0)
                {
 $loan_paid = "UPDATE bulk_adv SET withdrawal = '$bulk_adv' WHERE adate = '$e_date' AND center_id = $center_id AND comp_code = $comp_code AND acode=".$row_agent_id['d_a_code'];
$loan_paid_result = $mysqli->query( $loan_paid);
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
            ,$a_code
           ,'EMI'
           ,'0'
           ,'$bulk_adv'
           ,$center_id
           ,$comp_code)";
$loan_paid_result = $mysqli->query( $loan_paid);
                  }
                }
$loan_paid_ded = "UPDATE deduction_details SET bulk_adv = '$bulk_adv' WHERE weekid = $week_id AND center_id = $center_id AND comp_code = $comp_code AND acode=".$row_agent_id['d_a_code'];
$loan_paid_ded_result = $mysqli->query( $loan_paid_ded);
//echo $a_code.'-'.$row_agent_id['agent_loan_emi'].'-'.$row_agent_id['gross'].'-'.$bulk_adv.'<br>';

}while($row_agent_id = mysqli_fetch_assoc($agent_id_result));


}
///plant end

// else
// {
//   /// for center

// $select_input_agent = "SELECT d_a_code FROM center_dairy_reception WHERE d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code GROUP BY d_a_code ORDER BY d_a_code ASC";
// $get_input_agent_id = $mysqli->query( $select_input_agent);
// $row_get_input_agent_id = mysqli_fetch_assoc($get_input_agent_id);
// $total_get_input_agent_id_rows = mysqli_num_rows($get_input_agent_id);

// if($total_get_input_agent_id_rows>0)
// {
//   do
//   {
//     $agent_code = $row_get_input_agent_id['d_a_code'];
// $get_agent_deduction = "SELECT
//   deduction_details.feed
//  ,deduction_details.loan
//  ,deduction_details.ai
//  ,deduction_details.others
//  ,deduction_details.bulk_adv
// FROM dbo.deduction_details
// WHERE acode = $agent_code
// AND center_id = $center_id
// AND comp_code = $comp_code
// AND weekid = $week_id
// ";

// $deduction_result = $mysqli->query( $get_agent_deduction);
// $row_deduction = mysqli_fetch_assoc($deduction_result);
// $total_deduction_rows = mysqli_num_rows($deduction_result);
// if($total_deduction_rows==0)
// {
//   $loan_paid_ded = "
//   INSERT INTO deduction_details 
//   (weekid,
//   acode,
//   center_id,
//   comp_code)
//   VALUES
//   ($week_id,
// $agent_code,
// $center_id,
// $comp_code)";
// $loan_paid_ded_result = $mysqli->query( $loan_paid_ded);
// }
//   }while ($row_get_input_agent_id = mysqli_fetch_assoc($get_input_agent_id));

  
// }

// $get_billed_agent_id = "SELECT d_a_code,agent_loan_emi, (SUM(d_inc)+SUM(d_spl_inc)+SUM(d_amount))-(feed+loan+ai+others) AS gross FROM center_dairy_reception INNER JOIN agent_details ON d_a_code = agent_code INNER JOIN deduction_details ON acode = d_a_code WHERE weekid=$week_id AND d_date BETWEEN '$s_date' AND '$e_date' AND d_center_id = $center_id AND d_a_comp_id = $comp_code GROUP BY d_a_code,agent_loan_emi,feed,loan,ai,others ORDER BY d_a_code ASC";
// $agent_id_result = $mysqli->query( $get_billed_agent_id);
// $row_agent_id = mysqli_fetch_assoc($agent_id_result);
// $total_agent_id_rows = mysqli_num_rows($agent_id_result);
  
// do
// {
// $acode = $row_agent_id['d_a_code'];

// if($row_agent_id['gross']>$row_agent_id['agent_loan_emi'])
// {
//   $bulk_adv=$row_agent_id['agent_loan_emi'];
// }
// else
// {
//   if($row_agent_id['gross']<0)
//   {
//     $bulk_adv = 0;
//   }
//   else
//   {
//   $bulk_adv = $row_agent_id['gross'];
//   }
// }

// $select_loan_bal = "SELECT SUM(deposit)-SUM(withdrawal) AS loan_balance FROM bulk_adv WHERE adate<'$e_date' AND acode = $acode AND center_id = $center_id AND comp_code = $comp_code";
//       $loan_bal_result = $mysqli->query( $select_loan_bal); 
//                             $row_loan_bal = mysqli_fetch_assoc($loan_bal_result);
//                 $total_loan_bal_rows = mysqli_num_rows($loan_bal_result);
// if($row_loan_bal['loan_balance']<$bulk_adv)
// {
//   $bulk_adv = $row_loan_bal['loan_balance'];
// }
// $a_code = $row_agent_id['d_a_code'];
// $select_loan_update = "SELECT id FROM bulk_adv WHERE adate='$e_date' AND center_id = $center_id AND comp_code = $comp_code AND acode = ".$row_agent_id['d_a_code'];
//       $loan_update_result = $mysqli->query( $select_loan_update); 
//                             $row_loan_update = mysqli_fetch_assoc($loan_update_result);
//                 $total_loan_update_rows = mysqli_num_rows($loan_update_result);

//                 if($total_loan_update_rows>0)
//                 {
//  $loan_paid = "UPDATE bulk_adv SET withdrawal = '$bulk_adv' WHERE adate = '$e_date' AND center_id = $center_id AND comp_code = $comp_code AND acode=".$row_agent_id['d_a_code'];
// $loan_paid_result = $mysqli->query( $loan_paid);
//                 }
//                 else
//                 {
//                   if($bulk_adv>0)
//                   {
//                   $loan_paid = "INSERT INTO bulk_adv
//            (adate,
//             acode
//            ,particulars
//            ,deposit
//            ,withdrawal
//            ,center_id
//            ,comp_code)
//      VALUES
//            ('$e_date'
//             ,$a_code
//            ,'EMI'
//            ,'0'
//            ,'$bulk_adv'
//            ,$center_id
//            ,$comp_code)";
// $loan_paid_result = $mysqli->query( $loan_paid);
//                   }
//                 }
// $loan_paid_ded = "UPDATE deduction_details SET bulk_adv = '$bulk_adv' WHERE weekid = $week_id AND center_id = $center_id AND comp_code = $comp_code AND acode=".$row_agent_id['d_a_code'];
// $loan_paid_ded_result = $mysqli->query( $loan_paid_ded);
// //echo $row_agent_id['d_a_code'].'-'.$row_agent_id['agent_loan_emi'].'-'.$row_agent_id['gross'].'-'.$bulk_adv.'<br>';

// }while($row_agent_id = mysqli_fetch_assoc($agent_id_result));


//   ///center end
// }

exit('<script>
 
    window.close();

</script>'); 


  ?>
 