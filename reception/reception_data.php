<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];

  switch ($_POST['receptionquerytype']) {
  	case 'get_agent':

  		$center_id = $_POST['rec_c_id'];
	$route_id = $_POST['rec_r_id'];
if($route_id>0)
{
  $route_search = 'AND agent_route_id = '.$route_id;
}
else
{
$route_search = '';
}
$result_agent = "SELECT agent_code,agent_name FROM agent_details WHERE agent_center_id = $center_id $route_search  AND agent_comp_id = ".$_SESSION["mp_usercomp"]." AND agent_status = 'ACTIVE' ORDER BY agent_id ASC";
                            $agent_result = $mysqli->query($result_agent); 
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);


if($total_agent_rows>0)
{
  if($_POST['hide_all']=="")
  {
  echo '<option id="0" value="All">';
  }
	do{
                   echo '<option id="'.$row_agent['agent_code'].'" value="'.$row_agent['agent_code'].'-'.$row_agent['agent_name'].'">';
  }while ($row_agent = mysqli_fetch_assoc($agent_result));
}


  		break;

case 'get_route':

        $cid= $_POST['c_id'];
    $result_route1 = "SELECT route_id, route_code, route_name FROM route_details WHERE route_center_id = $cid AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
                            $route1_result = $mysqli->query($result_route1); 
                            $row_route1 = mysqli_fetch_assoc($route1_result);
                $total_route1_rows = mysqli_num_rows($route1_result);
                if($total_route1_rows>0)
                {
                  echo '<option id="0" value="All">';
                do
                {
                    echo '<option id="'.$row_route1['route_id'].'" value="'.$row_route1['route_code'].'-'.$row_route1['route_name'].'">';
                }while($row_route1 = mysqli_fetch_assoc($route1_result));
                }

        break;

      case 'get_dairy_report':

// $c_value = $_POST['c_value'];
$c_id = $_POST['c_id'];
// $r_value = $_POST['r_value'];
if(isset($_POST['r_id']))
{
$r_id = $_POST['r_id'];
}
else
{
$r_id = 0;

}
// $a_value = $_POST['a_value'];
if(isset($_POST['a_id']))
{
$a_id = $_POST['a_id'];
}
else
{
$a_id = 0;

}
$rec_f_date = $_POST['rec_f_date'];
$rec_e_date = $_POST['rec_e_date'];
$sess = $_POST['sess'];

$string ='';
$string .= "SELECT * FROM center_dairy_reception WHERE d_date BETWEEN '$rec_f_date' AND '$rec_e_date'";
if($sess=="both")
{
 
}
else
{
   $string .= " AND d_session = '".$sess."'";
}

if($c_id>-1)
{
 $string .= " AND d_center_id =".$c_id;
}

if($r_id>0)
{
  $string .= " AND d_a_route =".$r_id;
}

if($a_id>0)
{
  $string .= " AND d_a_code = $a_id";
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

                  $result_route = "SELECT route_name FROM route_details WHERE route_id =".$row_dairy['d_a_route'];
                            $route_result = $mysqli->query($result_route); 
                            $row_route = mysqli_fetch_assoc($route_result);
                $total_route_rows = mysqli_num_rows($route_result);


                  echo '
<tr>
<td width=15px>'.++$sno.'</td>
<td><div align="center">'.$row_dairy['d_id'].'</div></td>
            <td><div align="center">'.date('d-m-Y',strtotime($row_dairy['d_date'])).'</div></td>
            <td><div align="center">'.$row_dairy['d_session'].'</div></td>
            <td><div align="center">'.$row_dairy['d_a_code'].'</div></td>
            <td><div align="center">'.$row_dairy['d_a_name'].'</div></td>
            <td><div align="center">'.$row_route['route_name'].'</div></td>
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
case 'loan_ledger':
$c_value = $_POST['c_value'];
$c_id = $_POST['c_id'];
$a_value = $_POST['a_value'];
$a_id = $_POST['a_id'];
$rec_f_date = $_POST['rec_f_date'];
$rec_e_date = $_POST['rec_e_date'];

$get_op_bal = "SELECT
  SUM(bulk_adv.deposit)-SUM(bulk_adv.withdrawal) AS op_bal
FROM bulk_adv
WHERE bulk_adv.adate < '$rec_f_date'
AND bulk_adv.acode = $a_id
";
$op_bal_result = $mysqli->query($get_op_bal); 
                            $row_op_bal = mysqli_fetch_assoc($op_bal_result);
                $total_op_bal_rows = mysqli_num_rows($op_bal_result);
echo '<tr>
            <td width="15%"><div align="center"><strong></strong></div></td>
            <td><div align="center"><strong></strong></div></td>
            <td><div align="center"><strong></strong></div></td>
            <td><div align="center"><strong>Opening Balance</strong></div></td>
            <td><div align="center"><strong>'.floatval($row_op_bal['op_bal']).'</strong></div></td>
          </tr>';

$op_bal = $row_op_bal['op_bal'];
          $get_ledger = "SELECT
  adate
 ,particulars
 ,deposit
 ,withdrawal
FROM bulk_adv
WHERE adate BETWEEN '$rec_f_date' AND '$rec_e_date'
AND acode = $a_id ORDER BY adate ASC
";
$ledger_result = $mysqli->query($get_ledger); 
                            $row_ledger = mysqli_fetch_assoc($ledger_result);
                $total_ledger_rows = mysqli_num_rows($ledger_result);
do
{
  $op_bal = ($op_bal+floatval($row_ledger['deposit']))-floatval($row_ledger['withdrawal']);
echo '<tr>
            <td width="15%"><div align="center"><strong>'.date("d-m-Y",strtotime($row_ledger['adate'])).'</strong></div></td>
            <td><div align="center"><strong>'.$row_ledger['particulars'].'</strong></div></td>
            <td><div align="center"><strong>'.floatval($row_ledger['deposit']).'</strong></div></td>
            <td><div align="center"><strong>'.floatval($row_ledger['withdrawal']).'</strong></div></td>
            <td><div align="center"><strong>'.$op_bal.'</strong></div></td>
          </tr>';
}while ($row_ledger = mysqli_fetch_assoc($ledger_result));
echo '<tr>
            <td width="15%"><div align="center"><strong></strong></div></td>
            <td><div align="center"><strong></strong></div></td>
            <td><div align="center"><strong></strong></div></td>
            <td><div align="center"><strong>Closing Balance</strong></div></td>
            <td><div align="center"><strong>'.floatval($op_bal).'</strong></div></td>
          </tr>';


break;


case 'loan_ledger1':

$get_given_loan = "SELECT acode, SUM(deposit) as deposit
FROM bulk_adv
WHERE bulk_adv.comp_code = '$comp_code' AND particulars='NEW' GROUP BY acode
";
$get_given_loan_result = $mysqli->query($get_given_loan); 
                            $row_given_loan = mysqli_fetch_assoc($get_given_loan_result);
                $total_given_loan_rows = mysqli_num_rows($get_given_loan_result);
$sno = 0;
  $total_given=0;
  $total_received=0;
  $total_bal=0;
  $total_emi=0;
do
{
  $acode = $row_given_loan['acode'];

  $agent_details = "SELECT * FROM agent_details WHERE agent_code = $acode AND agent_comp_id = $comp_code";
  $agent_details_result = $mysqli->query($agent_details); 
  $row_agent_details = mysqli_fetch_assoc($agent_details_result);
  $total_agent_details_rows = mysqli_num_rows($agent_details_result);

  $get_received_loan = "SELECT SUM(withdrawal) as withdrawal
FROM bulk_adv
WHERE bulk_adv.comp_code = '$comp_code' AND particulars!='NEW' AND acode = $acode
";
$get_received_loan_result = $mysqli->query($get_received_loan); 
              $row_received_loan = mysqli_fetch_assoc($get_received_loan_result);
                $total_received_loan_rows = mysqli_num_rows($get_received_loan_result);

echo '<tr>
            <td width="15%"><div align="center">'.++$sno.'</div></td>
            <td><div align="center">'.$acode.'</div></td>
            <td><div align="center">'.$row_agent_details['agent_name'].'</div></td>
            <td><div align="center">'.$row_given_loan['deposit'].'</div></td>
            <td><div align="center">'.$row_received_loan['withdrawal'].'</div></td>
            <td><div align="center">'.($row_given_loan['deposit']-$row_received_loan['withdrawal']).'</div></td>
            <td><div align="center">'.$row_agent_details['agent_loan_emi'].'</div></td>
          </tr>';

$total_given += $row_given_loan['deposit'];
$total_received += $row_received_loan['withdrawal'];
$total_bal += ($row_given_loan['deposit']-$row_received_loan['withdrawal']);
$total_emi += $row_agent_details['agent_loan_emi'];
}while ($row_given_loan = mysqli_fetch_assoc($get_given_loan_result));

echo '<tr>
            <td width="15%"><div align="center"><strong></strong></div></td>
            <td width="15%"><div align="center"><strong></strong></div></td>
            <td width="15%"><div align="center"><strong>TOTAL</strong></div></td>
            
            <td><div align="center"><strong>'.$total_given.'</strong></div></td>
            <td><div align="center"><strong>'.$total_received.'</strong></div></td>
            <td><div align="center"><strong>'.$total_bal.'</strong></div></td>
            <td><div align="center"><strong>'.$total_emi.'</strong></div></td>
          </tr>';

break;

  }


?>
