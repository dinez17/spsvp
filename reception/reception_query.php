<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();


switch ($_POST['receptionquerytype']) {
      
        case 'get_route':

        $cid= $_POST['c_id'];
    $result_route1 = "SELECT route_id, route_code, route_name FROM route_details WHERE route_center_id = $cid AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
                            $route1_result = $mysqli->query($result_route1);
                            $row_route1 = mysqli_fetch_assoc($route1_result);
                $total_route1_rows = mysqli_num_rows($route1_result);
                if($total_route1_rows>0)
                {
                do
                {
                    echo '<option id="'.$row_route1['route_id'].'" value="'.$row_route1['route_code'].'-'.$row_route1['route_name'].'">';
                }while($row_route1 = mysqli_fetch_assoc($route1_result));
                }

        break;
        case 'dairy_fs_up_kg':
$d_id = $_POST['d_id'];
$kgs = $_POST['kgs'];
$ltrs = $_POST['ltrs'];
$amt = $_POST['amt'];

$kg_update = "UPDATE center_dairy_reception SET d_kgs = '$kgs',d_ltrs='$ltrs', d_amount = '$amt' WHERE d_id = $d_id";
$kg_update_result = $mysqli->query($kg_update);
            break;

            case 'dairy_fs_up':
               
$d_id = $_POST['d_id'];

$kgs = $_POST['kgs'];
$ltrs = $_POST['ltrs'];
$fat = $_POST['fat'];
$snf = $_POST['snf'];
$wfat = $kgs * $fat;
$wsnf = $kgs * $snf;
$c_id = $_POST['c_id'];
$milk_type = $_POST['type'];

$result_rc = "SELECT * FROM center_ratechart_details WHERE rc_center_code = $c_id AND rc_default = 1";
$rc_result = $mysqli->query($result_rc);
$row_rate = mysqli_fetch_assoc($rc_result);
$total_rc_rows = mysqli_num_rows($rc_result);

$tsval = floatval($fat) + floatval($snf);
if($milk_type=="SM")
{
$rpl = $row_rate['sm_rate'];
      $rpl = floor($rpl*100)/100;
}
else if ($milk_type=="BM") {
   $rpl = $row_rate['bm_rate'];
      $rpl = floor($rpl*100)/100;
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
    else if($snf>$row_rate['snf_min1'])
    {
      $rpl = ($tsval*$row_rate['rate10'])/100;
      $rpl = floor($rpl*100)/100;
    }
    else
    {
      $rpl = 0.00;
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

///milk Type CM END
}

$amt = $rpl*$ltrs;
$amt = floor($amt*100)/100;

$rate_update_qry = "UPDATE center_dairy_reception SET d_kgs = '$kgs', d_ltrs = '$ltrs',d_fat = '$fat', d_snf = '$snf', d_wfat = '$wfat', d_wsnf = '$wsnf', d_rpl = '$rpl', d_amount = '$amt'  WHERE d_id = $d_id";
$rate_update_qry_result = $mysqli->query($rate_update_qry);
echo $rpl.'-'.$amt;
            break;

case 'dairy_delete':
  # code...
$txn = $_POST['txn'];

$delete_qry = "DELETE FROM center_dairy_reception WHERE d_id = $txn";
$delete_qry_result = $mysqli->query($delete_qry);
  break;
     
     
}


?>