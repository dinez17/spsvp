<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];

switch ($_POST['procquerytype']) {
  case 'proc_1':
  $date = $_POST['date'];
$sess = $_POST['sess'];
$c_id = $_POST['c_id'];
$sno = 0;
if($sess == "both")
{
$dairy_rec_result =  "SELECT center_dairy_reception.d_a_route,
    route_details.route_name
      ,SUM(center_dairy_reception.d_ltrs) AS ltrs
      ,SUM(center_dairy_reception.d_kgs) AS kgs
      ,SUM(center_dairy_reception.d_wfat) AS wfat
      ,SUM(center_dairy_reception.d_wsnf) AS wsnf
      ,SUM(center_dairy_reception.d_amount) AS amt
  FROM center_dairy_reception INNER JOIN route_details ON route_id = d_a_route WHERE  d_date = '$date' AND d_center_id = $c_id AND d_a_comp_id = $comp_code GROUP BY d_a_route, route_name";
}else
{
  $dairy_rec_result =  "SELECT center_dairy_reception.d_a_route,
    route_details.route_name
      ,SUM(center_dairy_reception.d_ltrs) AS ltrs
      ,SUM(center_dairy_reception.d_kgs) AS kgs
      ,SUM(center_dairy_reception.d_wfat) AS wfat
      ,SUM(center_dairy_reception.d_wsnf) AS wsnf
      ,SUM(center_dairy_reception.d_amount) AS amt
  FROM center_dairy_reception INNER JOIN route_details ON route_id = d_a_route WHERE  d_date = '$date' AND d_session = '$sess' AND d_center_id = $c_id AND d_a_comp_id = $comp_code GROUP BY d_a_route, route_name";
}


$dairy_result = $mysqli->query($dairy_rec_result);
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);
               $t_ltr = 0;
                $t_kgs = 0;
                $t_amt = 0;
                $t_wfat = 0;
                $t_wsnf = 0;
                do
                {
 echo '<tr><td>'.++$sno.'</td><td>'.$row_dairy['route_name'].'</td><td>'.$row_dairy['ltrs'].'</td><td>'.$row_dairy['amt'].'</td><td>'.number_format(($row_dairy['wfat']/$row_dairy['kgs']),2).'</td><td>'.number_format(($row_dairy['wsnf']/$row_dairy['kgs']),2).'</td></tr>';
 $t_ltr += $row_dairy['ltrs'];
 $t_kgs += $row_dairy['kgs'];
 $t_amt += $row_dairy['amt'];
 $t_wfat += $row_dairy['wfat'];
 $t_wsnf += $row_dairy['wsnf'];
                }while($row_dairy = mysqli_fetch_assoc($dairy_result));
   
echo '<tr style=font-weight:bold;><td> </td><td>Total</td><td>'.$t_ltr.'</td><td>'.$t_amt.'</td><td>'.number_format(($t_wfat/$t_kgs),2).'</td><td>'.number_format(($t_wsnf/$t_kgs),2).'</td></tr>';

    break;

    case 'proc_2':
    
$wg_value = $_POST['wg_value'];
$wg_id = $_POST['wg_id'];
$c_id = $_POST['c_id'];
$r_id = $_POST['r_id'];
$a_id = $_POST['a_id'];
$mtype = $_POST['mtype'];
$bill_dates = explode(" To ",$wg_value);

$s_date = date("Y-m-d", strtotime($bill_dates[0]));
$e_date = date("Y-m-d", strtotime($bill_dates[1]));

$datediff = strtotime($bill_dates[1]) - strtotime($bill_dates[0]);
$dayscount = round($datediff / (60 * 60 * 24));

for($i = 0; $i<=$dayscount; $i++)
{
  if($a_id==0)
  {
$tdate = date('Y-m-d',strtotime($s_date . " +".$i." days"));
 $dairy_rec_result = "SELECT SUM(d_cans) AS cans, SUM(d_kgs) AS kgs,SUM(d_ltrs) AS ltrs,SUM(d_wfat) AS fat,SUM(d_wsnf) AS snf,SUM(d_amount) AS amt FROM center_dairy_reception WHERE d_date = '$tdate' AND d_session = 'AM' AND d_milk_type = '$mtype' AND d_center_id = $c_id AND d_a_comp_id = $comp_code " ;
 $dairy_result = $mysqli->query($dairy_rec_result);
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);


$dairy_rec_result1 = "SELECT SUM(d_cans) AS cans, SUM(d_kgs) AS kgs,SUM(d_ltrs) AS ltrs,SUM(d_wfat) AS fat,SUM(d_wsnf) AS snf,SUM(d_amount) AS amt FROM center_dairy_reception WHERE d_date = '$tdate' AND d_session = 'PM' AND d_milk_type = '$mtype' AND d_center_id = $c_id AND d_a_comp_id = $comp_code " ;
 $dairy_result1 = $mysqli->query($dairy_rec_result1);
                            $row_dairy1 = mysqli_fetch_assoc($dairy_result1);
                $total_dairy_rows1 = mysqli_num_rows($dairy_result1);
                
}
else
{
  $tdate = date('Y-m-d',strtotime($s_date . " +".$i." days"));
 $dairy_rec_result = "SELECT SUM(d_cans) AS cans, SUM(d_kgs) AS kgs,SUM(d_ltrs) AS ltrs,SUM(d_wfat) AS fat,SUM(d_wsnf) AS snf,SUM(d_amount) AS amt FROM center_dairy_reception WHERE d_date = '$tdate' AND d_session = 'AM' AND d_milk_type = '$mtype' AND d_a_code = $a_id AND d_center_id = $c_id AND d_a_comp_id = $comp_code " ;
 $dairy_result = $mysqli->query($dairy_rec_result);
                            $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);


$dairy_rec_result1 = "SELECT SUM(d_cans) AS cans, SUM(d_kgs) AS kgs,SUM(d_ltrs) AS ltrs,SUM(d_wfat) AS fat,SUM(d_wsnf) AS snf,SUM(d_amount) AS amt FROM center_dairy_reception WHERE d_date = '$tdate' AND d_session = 'PM' AND d_milk_type = '$mtype' AND d_a_code = $a_id AND d_center_id = $c_id AND d_a_comp_id = $comp_code " ;
 $dairy_result1 = $mysqli->query($dairy_rec_result1);
                            $row_dairy1 = mysqli_fetch_assoc($dairy_result1);
                $total_dairy_rows1 = mysqli_num_rows($dairy_result1);
           

}


  echo '<tr>
                <td>'.date('d-m-Y',strtotime($tdate)).'</td>
                <td>AM</td>
                <td>'.$mtype.'</td>';
                if($row_dairy['kgs']>0)
                {
                echo '<td>'.$row_dairy['cans'].'</td>
                <td>'.$row_dairy['kgs'].'</td>
                <td>'.$row_dairy['ltrs'].'</td>
                <td>'.number_format(($row_dairy['fat']/$row_dairy['kgs']),2).'</td>
                <td>'.number_format(($row_dairy['snf']/$row_dairy['kgs']),2).'</td>
                <td>'.$row_dairy['amt'].'</td>';

$tcans +=$row_dairy['cans'];
$tkgs +=$row_dairy['kgs'];
$tlrs +=$row_dairy['ltrs'];
$tfat +=$row_dairy['fat'];
$tsnf +=$row_dairy['snf'];
$tamt +=$row_dairy['amt'];
              }
              else
              {
                echo '<td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>';
              }
                echo '<td>PM</td>
                <td>'.$mtype.'</td>';
                if($row_dairy1['kgs']>0)
                {
                echo '<td>'.$row_dairy1['cans'].'</td>
                <td>'.$row_dairy1['kgs'].'</td>
                <td>'.$row_dairy1['ltrs'].'</td>
                <td>'.number_format(($row_dairy1['fat']/$row_dairy1['kgs']),2).'</td>
                <td>'.number_format(($row_dairy1['snf']/$row_dairy1['kgs']),2).'</td>
                <td>'.$row_dairy1['amt'].'</td>';

$tcans1 +=$row_dairy1['cans'];
$tkgs1 +=$row_dairy1['kgs'];
$tlrs1 +=$row_dairy1['ltrs'];
$tfat1 +=$row_dairy1['fat'];
$tsnf1 +=$row_dairy1['snf'];
$tamt1 +=$row_dairy1['amt'];
              }
              else
              {
                echo '<td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>';
              }
            echo '</tr>';

}

echo '<tr style=font-weight:bold>
<td>TOTAL</td>
<td>AM</td>
<td>'.$mtype.'</td>
<td>'.$tcans.'</td>
                <td>'.$tkgs.'</td>
                <td>'.$tlrs.'</td>
                <td>'.number_format(($tfat/$tkgs),2).'</td>
                <td>'.number_format(($tsnf/$tkgs),2).'</td>
                <td>'.$tamt.'</td>
                <td>PM</td>
                <td>'.$mtype.'</td>
                <td>'.$tcans1.'</td>
                <td>'.$tkgs1.'</td>
                <td>'.$tlrs1.'</td>
                <td>'.number_format(($tfat1/$tkgs1),2).'</td>
                <td>'.number_format(($tsnf1/$tkgs1),2).'</td>
                <td>'.$tamt1.'</td>
                </tr>';


      break;
    
  
}



?>