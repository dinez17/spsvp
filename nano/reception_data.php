<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];

  switch ($_POST['receptionquerytype']) {
  
      case 'get_dairy_report':

$c_id = $_POST['c_id'];
$rec_f_date = $_POST['rec_f_date'];
$rec_e_date = $_POST['rec_e_date'];
$sess = $_POST['sess'];

$string ='';
$string .= "SELECT * FROM nano_dairy_reception WHERE d_date BETWEEN '$rec_f_date' AND '$rec_e_date'";
if($sess=="both")
{
 
}
else
{
   $string .= " AND d_session = '".$sess."'";
}

if($c_id>0)
{
 $string .= " AND d_center_id =".$c_id;
}

$string .= " AND d_a_comp_id = $comp_code ORDER BY d_id DESC";
 
$dairy_rec_result =  $string;

$dairy_result = $mysqli->query($dairy_rec_result); 
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);
$t_cans=0;
$t_kgs=0;
$t_ltrs=0;
$t_wfat=0;
$t_wsnf=0;
$t_amt=0;
$sno = 0;
if($total_dairy_rows>0)
{
                do
                {

                

                  echo '
<tr>
<td width=15px>'.++$sno.'</td>
<td><div align="center">'.$row_dairy['d_id'].'</div></td>
            <td><div align="center">'.date('d-m-Y',strtotime($row_dairy['d_date'])).'</div></td>
            <td><div align="center">'.$row_dairy['d_session'].'</div></td>
            <td><div align="center">'.$row_dairy['d_a_code'].'</div></td>
            <td><div align="center">'.$row_dairy['d_a_name'].'</div></td>
            <td><div align="center">'.$row_dairy['d_a_route_name'].'</div></td>
            <td><div align="center">'.$row_dairy['d_milk_type'].'</div></td>
            <td><div align="center">'.$row_dairy['d_cans'].'</div></td>
            <td><div align="center">'.$row_dairy['d_kgs'].'</div></td>
            <td><div align="center">'.$row_dairy['d_ltrs'].'</div></td>
            <td><div align="center">'.$row_dairy['d_fat'].'</div></td>
            <td><div align="center">'.$row_dairy['d_snf'].'</div></td>
            <td><div align="center">'.$row_dairy['d_rpl'].'</div></td>
            <td><div align="center">'.$row_dairy['d_amount'].'</div></td>
          </tr>';
$t_cans += $row_dairy['d_cans'];
$t_kgs += $row_dairy['d_kgs'];
$t_ltrs += $row_dairy['d_ltrs'];
$t_wfat += $row_dairy['d_wfat'];
$t_wsnf += $row_dairy['d_wsnf'];
$t_amt += $row_dairy['d_amount'];
                }while($row_dairy = mysqli_fetch_assoc($dairy_result));

                echo '
<tr>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
            <td><div align="center"><strong>TOTAL</td>
            <td><div align="center"><strong>'.$t_cans.'</strong></div></td>
            <td><div align="center"><strong>'.$t_kgs.'</strong></div></td>
            <td><div align="center"><strong>'.$t_ltrs.'</strong></div></td>
            <td><div align="center"><strong>'.number_format(($t_wfat/$t_kgs),2).'</strong></div></td>
            <td><div align="center"><strong>'.number_format(($t_wsnf/$t_kgs),2).'</strong></div></td>
            <td><div align="center"><strong>'.number_format(($t_amt/$t_ltrs),2).'</strong></div></td>
            <td><div align="center"><strong>'.$t_amt.'</strong></div></td>
          </tr>';

}



      break;


      case 'nano_comparision_report':
      $c_id = $_POST['c_id'];
$w_id = $_POST['w_id'];
$w_value = $_POST['w_value'];


$select_center = "SELECT * FROM center_details WHERE center_code = $c_id";
$select_center_result = $mysqli->query($select_center);
$row_select_center = mysqli_fetch_assoc($select_center_result);
$total_select_center_rows = mysqli_num_rows($select_center_result);



$ts_amt = $row_select_center['center_ts'];

$bill_dates = explode(" To ",$w_value);
$s_date = date("Y-m-d", strtotime($bill_dates[0]));
$e_date = date("Y-m-d", strtotime($bill_dates[1]));

$current_date = $s_date;


$t_ltr_am = 0;
$t_fat_am = 0;
$t_snf_am = 0;
$t_ts_am = 0;
$t_ltr_cc_am = 0;
$t_fat_cc_am = 0;
$t_snf_cc_am = 0;
$t_ts_cc_am = 0;
$df_t_ltr_am = 0;
$df_t_fat_am = 0;
$df_t_snf_am = 0;
$df_t_ts_am = 0;
$t_ltr_pm = 0;
$t_fat_pm = 0;
$t_snf_pm = 0;
$t_ts_pm = 0;
$t_ltr_cc_pm = 0;
$t_fat_cc_pm = 0;
$t_snf_cc_pm = 0;
$t_ts_cc_pm = 0;
$df_t_ltr_pm = 0;
$df_t_fat_pm = 0;
$df_t_snf_pm = 0;
$df_t_ts_pm = 0;
$t_ts_tot_amt = 0;
$t_ltr_tot_amt = 0;
$t_tot_tot_amt = 0;
$i=0;
while (strtotime($current_date) <= strtotime($e_date)) {
    $i = $i+2;
$dairy_rec_result = "SELECT 
IFNULL(SUM(d_ltrs),0) AS ltr, 
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs),0),2) AS fat, 
FORMAT(IFNULL(SUM(d_wsnf)/SUM(d_kgs),0),2) AS snf,
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs) + SUM(d_wsnf)/SUM(d_kgs),0),2) AS ts 
FROM nano_dairy_reception WHERE d_date = '$current_date' AND d_session = 'AM' AND d_center_id = $c_id";
$dairy_result = $mysqli->query($dairy_rec_result); 
$row_dairy = mysqli_fetch_assoc($dairy_result);
$total_dairy_rows = mysqli_num_rows($dairy_result);

$ltr_am = $row_dairy['ltr'];
$fat_am = $row_dairy['fat'];
$snf_am = $row_dairy['snf'];
$ts_am = $row_dairy['fat']+$row_dairy['snf'];




echo '<tr>
            <td width=100px>'.date("d-m-Y", strtotime($current_date)).'</td>
            <td>AM</td>
            <td>'.$ltr_am.'</td>
            <td>'.$fat_am.'</td>
            <td>'.$snf_am.'</td>
            <td>'.$ts_am.'</td>
            <td> </td>';

$dairy_rec_result_c_am = "SELECT 
IFNULL(SUM(d_ltrs),0) AS ltr, 
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs),0),2) AS fat, 
FORMAT(IFNULL(SUM(d_wsnf)/SUM(d_kgs),0),2) AS snf,
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs) + SUM(d_wsnf)/SUM(d_kgs),0),2) AS ts
FROM center_dairy_reception WHERE d_date = '$current_date' AND d_session = 'AM' AND d_a_code = $c_id";
$dairy_result_c_am = $mysqli->query($dairy_rec_result_c_am); 
$row_dairy_c_am = mysqli_fetch_assoc($dairy_result_c_am);
$total_dairy_rows_c_am = mysqli_num_rows($dairy_result_c_am);
$cc_ltr_am = $row_dairy_c_am['ltr'];
$cc_fat_am = $row_dairy_c_am['fat'];
$cc_snf_am = $row_dairy_c_am['snf'];
$cc_ts_am = $row_dairy_c_am['ts'];


$df_ltr_am = $cc_ltr_am-$ltr_am;
$df_fat_am = $cc_fat_am-$fat_am;
$df_snf_am = $cc_snf_am-$snf_am;
$df_ts_am = $cc_ts_am-$ts_am;


$t_ltr_am += $ltr_am;
$t_fat_am += $fat_am;
$t_snf_am += $snf_am;
$t_ts_am += $ts_am;
$t_ltr_cc_am += $cc_ltr_am;
$t_fat_cc_am += $cc_fat_am;
$t_snf_cc_am += $cc_snf_am;
$t_ts_cc_am += $cc_ts_am;
$df_t_ltr_am += $df_ltr_am;
$df_t_fat_am += $df_fat_am;
$df_t_snf_am += $df_snf_am;
$df_t_ts_am += $df_ts_am;

$t_ts_tot_amt += number_format((($df_ts_am*$ts_amt*$ltr_am)/100),2);
$t_ltr_tot_amt += ($ts_am*$ts_amt*$df_ltr_am)/100;

$t_tot_tot_amt += (($df_ts_am*$ts_amt*$row_dairy['ltr'])/100)+
            (($ts_am*$ts_amt*$df_ltr_am)/100);


           echo '<td>'.$row_dairy_c_am['ltr'].'</td>
            <td>'.$row_dairy_c_am['fat'].'</td>
            <td>'.$row_dairy_c_am['snf'].'</td>
            <td>'.$row_dairy_c_am['ts'].'</td>
            <td> </td>
            <td>'.number_format($df_ltr_am,2).'</td>
            <td>'.number_format($df_ts_am,2).'</td>
            <td>'.number_format((($df_ts_am*$ts_amt*$row_dairy['ltr'])/100),2).'</td>
            <td>'.number_format((($ts_am*$ts_amt*$df_ltr_am)/100),2).'</td>
          <td>'.number_format(
            (($df_ts_am*$ts_amt*$row_dairy['ltr'])/100)+
            (($ts_am*$ts_amt*$df_ltr_am)/100),2).'</td>
            
          </tr>';

        

$dairy_rec_result = "SELECT 
IFNULL(SUM(d_ltrs),0) AS ltr, 
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs),0),2) AS fat, 
FORMAT(IFNULL(SUM(d_wsnf)/SUM(d_kgs),0),2) AS snf,
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs) + SUM(d_wsnf)/SUM(d_kgs),0),2) AS ts 
FROM nano_dairy_reception WHERE d_date = '$current_date' AND d_session = 'PM' AND d_center_id = $c_id";
$dairy_result = $mysqli->query($dairy_rec_result); 
$row_dairy = mysqli_fetch_assoc($dairy_result);
$total_dairy_rows = mysqli_num_rows($dairy_result);

$ltr_pm = $row_dairy['ltr'];
$fat_pm = $row_dairy['fat'];
$snf_pm = $row_dairy['snf'];
$ts_pm = $row_dairy['ts'];

echo '<tr>
            <td width=100px>'.date("d-m-Y", strtotime($current_date)).'</td>
            <td>PM</td>
            <td>'.$ltr_pm.'</td>
            <td>'.$fat_pm.'</td>
            <td>'.$snf_pm.'</td>
            <td>'.$ts_pm.'</td>
            <td> </td>';

$dairy_rec_result_c_pm = "SELECT 
IFNULL(SUM(d_ltrs),0) AS ltr, 
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs),0),2) AS fat, 
FORMAT(IFNULL(SUM(d_wsnf)/SUM(d_kgs),0),2) AS snf,
FORMAT(IFNULL(SUM(d_wfat)/SUM(d_kgs) + SUM(d_wsnf)/SUM(d_kgs),0),2) AS ts
FROM center_dairy_reception WHERE d_date = '$current_date' AND d_session = 'PM' AND d_a_code = $c_id";
$dairy_result_c_pm = $mysqli->query($dairy_rec_result_c_pm); 
$row_dairy_c_pm = mysqli_fetch_assoc($dairy_result_c_pm);
$total_dairy_rows_c_pm = mysqli_num_rows($dairy_result_c_pm);
$cc_ltr_pm = $row_dairy_c_pm['ltr'];
$cc_fat_pm = $row_dairy_c_pm['fat'];
$cc_snf_pm = $row_dairy_c_pm['snf'];
$cc_ts_pm = $row_dairy_c_pm['ts'];


$df_ltr_pm = $cc_ltr_pm-$ltr_pm;
$df_fat_pm = $cc_fat_pm-$fat_pm;
$df_snf_pm = $cc_snf_pm-$snf_pm;
$df_ts_pm = $cc_ts_pm-$ts_pm;


$t_ltr_am += $ltr_pm;
$t_fat_am += $fat_pm;
$t_snf_am += $snf_pm;
$t_ts_am += $ts_pm;
$t_ltr_cc_am += $cc_ltr_pm;
$t_fat_cc_am += $cc_fat_pm;
$t_snf_cc_am += $cc_snf_pm;
$t_ts_cc_am += $cc_ts_pm;
$df_t_ltr_am += $df_ltr_pm;
$df_t_fat_am += $df_fat_pm;
$df_t_snf_am += $df_snf_pm;
$df_t_ts_am += $df_ts_pm;


           echo '<td>'.$row_dairy_c_pm['ltr'].'</td>
            <td>'.$row_dairy_c_pm['fat'].'</td>
            <td>'.$row_dairy_c_pm['snf'].'</td>
            <td>'.$row_dairy_c_pm['ts'].'</td>
            <td> </td>
            <td>'.number_format($df_ltr_pm,2).'</td>
            <td>'.number_format($df_ts_pm,2).'</td>
            <td>'.number_format((($df_ts_pm*$ts_amt*$row_dairy['ltr'])/100),2).'</td>
            <td>'.number_format((($ts_pm*$ts_amt*$df_ltr_pm)/100),2).'</td>
            <td>'.number_format((($df_ts_pm*$ts_amt*$row_dairy['ltr'])/100)+(($ts_pm*$ts_amt*$df_ltr_pm)/100),2).'</td>
            
          </tr>';


$t_ts_tot_amt += number_format((($df_ts_pm*$ts_amt*$ltr_pm)/100),2);
$t_ltr_tot_amt += ($ts_pm*$ts_amt*$df_ltr_pm)/100;
$t_tot_tot_amt += (($df_ts_pm*$ts_amt*$row_dairy['ltr'])/100)+(($ts_pm*$ts_amt*$df_ltr_pm)/100);


    $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
}

echo '<tr style="font-weight: bold;">
<td colspan=2>TOTAL</td>
<td>'.number_format(($t_ltr_am),2).'</td>
<td>'.number_format(($t_fat_am/$i),2).'</td>
<td>'.number_format(($t_snf_am/$i),2).'</td>
<td>'.number_format(($t_ts_am/$i),2).'</td>
<td></td>
<td>'.number_format(($t_ltr_cc_am),2).'</td>
<td>'.number_format(($t_fat_cc_am/$i),2).'</td>
<td>'.number_format(($t_snf_cc_am/$i),2).'</td>
<td>'.number_format(($t_ts_cc_am/$i),2).'</td>
<td></td>
<td>'.number_format(($df_t_ltr_am),2).'</td>
<td>'.number_format(($df_t_ts_am/$i),2).'</td>
<td>'.number_format(($t_ts_tot_amt),2).'</td>
<td>'.number_format(($t_ltr_tot_amt),2).'</td>
<td>'.number_format(($t_tot_tot_amt),2).'</td>
          </tr>';













      
      break;

  }


?>
