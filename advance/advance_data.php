<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];


switch ($_POST['advancequerytype']) {
  case 'deduction':
   $wg_value = $_POST['wg_value'];
$wg_id = $_POST['wg_id'];
$c_value = $_POST['c_value'];
$c_id = $_POST['c_id'];
$r_value = $_POST['r_value'];
$r_id = $_POST['r_id'];

$string = '';
$string .= "SELECT agent_code,agent_name FROM agent_details WHERE";
if($r_id>0)
{
  $string .=" agent_route_id = $r_id AND";
}
$string .=" agent_center_id = $c_id AND agent_comp_id = $comp_code AND agent_status = 'ACTIVE'";
                $result_agent = $string;
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);


                if($total_agent_rows>0)
                {
                  do
                  {
                    $d_a_code = $row_agent['agent_code'];

                    $result_agent_ded = "SELECT * FROM deduction_details WHERE weekid = $wg_id AND acode=$d_a_code AND center_id = $c_id AND comp_code = $comp_code";
                            $agent_ded_result = $mysqli->query($result_agent_ded);
                            $row_agent_ded = mysqli_fetch_assoc($agent_ded_result);
                $total_agent_ded_rows = mysqli_num_rows($agent_ded_result);
          
                    echo '<tr id='.$row_agent['agent_code'].'>';
                    echo '<td>'.$row_agent['agent_code'].'</td>
                    <td>'.$row_agent['agent_name'].'</td>';
          
                    if($total_agent_ded_rows>0)
                  {
                    echo '<td><input type=text class="form-control form-control-sm feed" name="feed['.$row_agent['agent_code'].']" id="feed-'.$row_agent['agent_code'].'" value='.$row_agent_ded['feed'].' onchange=calc(this.id,this.value);></td>
                    <td><input type=text class="form-control form-control-sm loan" name="loan['.$row_agent['agent_code'].']" id="loan-'.$row_agent['agent_code'].'" value='.$row_agent_ded['loan'].' onchange=calc(this.id,this.value);></td>
                    <td><input type=text class="form-control form-control-sm ai" name="ai['.$row_agent['agent_code'].']" id="ai-'.$row_agent['agent_code'].'" value='.$row_agent_ded['ai'].' onchange=calc(this.id,this.value);></td>
                    <td><input type=text class="form-control form-control-sm others" name="others['.$row_agent['agent_code'].']" id="others-'.$row_agent['agent_code'].'" value='.$row_agent_ded['others'].' onchange=calc(this.id,this.value);></td>';
                  }
                  else
                  {
                    echo '<td><input type=text class="form-control form-control-sm feed" name="feed['.$row_agent['agent_code'].']" id="feed-'.$row_agent['agent_code'].'" value=0.00 onchange=calc(this.id,this.value);></td>
                    <td><input type=text class="form-control form-control-sm loan" name="loan['.$row_agent['agent_code'].']" id="loan-'.$row_agent['agent_code'].'" value=0.00 onchange=calc(this.id,this.value);></td>
                    <td><input type=text class="form-control form-control-sm ai" name="ai['.$row_agent['agent_code'].']" id="ai-'.$row_agent['agent_code'].'" value=0.00 onchange=calc(this.id,this.value);></td>
                    <td><input type=text class="form-control form-control-sm others" name="others['.$row_agent['agent_code'].']" id="others-'.$row_agent['agent_code'].'" value=0.00 onchange=calc(this.id,this.value);></td>';
                  }
                    echo '</tr>';

                  }while($row_agent = mysqli_fetch_assoc($agent_result));
                  echo '<tr><td><input type=hidden class="form-control form-control-sm" name="week_group" id="week_group" value='.$wg_id.'></td><td>
                  <input type=hidden class="form-control form-control-sm" name="center_id" id="center_id" value='.$c_id.'>TOTAL</td>
                  <td><input type=text class="form-control form-control-sm" name="sum_feed" id="sum_feed" value=0 readonly></td>
                  <td><input type=text class="form-control form-control-sm" name="sum_loan" id="sum_loan" value=0 readonly></td>
                  <td><input type=text class="form-control form-control-sm" name="sum_ai" id="sum_ai" value=0 readonly></td>
                  <td><input type=text class="form-control form-control-sm" name="sum_others" id="sum_others" value=0 readonly></td></tr>';
                }

    break;


    case 'deductionreport':
   $wg_value = $_POST['wg_value'];
$wg_id = $_POST['wg_id'];
$c_value = $_POST['c_value'];
$c_id = $_POST['c_id'];
$r_value = $_POST['r_value'];
$r_id = $_POST['r_id'];

$string = '';
$string .= "SELECT agent_code,agent_name FROM agent_details WHERE";
if($r_id>0)
{
  $string .=" agent_route_id = $r_id AND";
}
$string .=" agent_center_id = $c_id AND agent_comp_id = $comp_code AND agent_status = 'ACTIVE'";
                $result_agent = $string;
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);

$tot_feed=0;
$tot_loan=0;
$tot_ai=0;
$tot_others=0;
                if($total_agent_rows>0)
                {
                  do
                  {
                    $d_a_code = $row_agent['agent_code'];

                    $result_agent_ded = "SELECT * FROM deduction_details WHERE weekid = $wg_id AND acode=$d_a_code AND center_id = $c_id AND comp_code = $comp_code";
                            $agent_ded_result = $mysqli->query($result_agent_ded);
                            $row_agent_ded = mysqli_fetch_assoc($agent_ded_result);
                $total_agent_ded_rows = mysqli_num_rows($agent_ded_result);
           if($total_agent_ded_rows>0)
                  {
                    if($row_agent_ded['feed']==0 &&
$row_agent_ded['loan']==0 &&
$row_agent_ded['ai']==0 &&
$row_agent_ded['others']==0)
                    {

                    }
                    else
                    {

                    echo '<tr id='.$row_agent['agent_code'].'>';
                    echo '<td>'.$row_agent['agent_code'].'</td>
                    <td>'.$row_agent['agent_name'].'</td>';
          
                   
                    echo '<td class="feed">'.$row_agent_ded['feed'].'</td>
                    <td class="">'.$row_agent_ded['loan'].'</td>
                    <td class="">'.$row_agent_ded['ai'].'</td>
                    <td class="">'.$row_agent_ded['others'].'</td>';
                 
                 
                    echo '</tr>';

$tot_feed += $row_agent_ded['feed'];
$tot_loan += $row_agent_ded['loan'];
$tot_ai += $row_agent_ded['ai'];
$tot_others += $row_agent_ded['others'];
                  }
                     }
                  }while($row_agent = mysqli_fetch_assoc($agent_result));
                  echo '<tr style=font-weight:bold><td></td>
                  <td>TOTAL</td>
                  <td>'.$tot_feed.'</td>
                  <td>'.$tot_loan.'</td>
                  <td>'.$tot_ai.'</td>
                  <td>'.$tot_others.'</td></tr>';
                }

    break;



    case 'deduction_update':
    $advancequerytype = $_POST['advancequerytype'];
$c_id = $_POST['c_id'];
$wd_id = $_POST['wd_id'];
$for = $_POST['update_for'];
$acode = $_POST['update_to'];
$value = $_POST['update_value'];

            $result_agent_ded = "SELECT * FROM deduction_details WHERE weekid = $wd_id AND acode=$acode AND center_id = $c_id AND comp_code = $comp_code";
                            $agent_ded_result = $mysqli->query($result_agent_ded);
                            $row_agent_ded = mysqli_fetch_assoc($agent_ded_result);
                $total_agent_ded_rows = mysqli_num_rows($agent_ded_result);

      if($total_agent_ded_rows>0)
      {
        $deduction_update = "UPDATE deduction_details SET $for = '$value' WHERE acode = $acode AND center_id = $c_id AND weekid = $wd_id AND comp_code = $comp_code";
        $deduction_update_result = $mysqli->query($deduction_update);
      }
      else
      {
          $deduction_insert = "INSERT INTO deduction_details(weekid,acode,$for,center_id,comp_code) VALUES ($wd_id,$acode,'$value',$c_id,$comp_code)";
        $deduction_insert_result = $mysqli->query($deduction_insert);
      }
      break;
  

  case 'advance':
$c_value = $_POST['c_value'];
$c_id = $_POST['c_id'];
$r_value = $_POST['r_value'];
$r_id = $_POST['r_id'];

$string = '';
$string .= "SELECT agent_code,agent_name,agent_loan_emi FROM agent_details WHERE";
if($r_id>0)
{
  $string .=" agent_route_id = $r_id AND";
}
$string .=" agent_center_id = $c_id AND agent_comp_id = $comp_code AND agent_status = 'ACTIVE'";
                $result_agent = $string;
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);

                if($total_agent_rows>0)
                {
                  do
                  {
                    $d_a_code = $row_agent['agent_code'];

     $select_loan_bal = "SELECT SUM(deposit)-SUM(withdrawal) AS loan_balance FROM bulk_adv WHERE acode = $d_a_code ";
      $loan_bal_result = $mysqli->query($select_loan_bal);
                            $row_loan_bal = mysqli_fetch_assoc($loan_bal_result);
                $total_loan_bal_rows = mysqli_num_rows($loan_bal_result);
          
                    echo '<tr id='.$row_agent['agent_code'].'>';
                    echo '<td><input type=hidden class="form-control form-control-sm" name="acode['.$row_agent['agent_code'].']" id="acode['.$row_agent['agent_code'].']" value='.$d_a_code.'>'.$row_agent['agent_code'].'</td>
                    <td><input type=hidden class="form-control form-control-sm" name="aname['.$row_agent['agent_code'].']" id="aname['.$row_agent['agent_code'].']" value='.$row_agent['agent_name'].'>'.$row_agent['agent_name'].'</td>';
        
          echo '<td><input type=hidden class="form-control form-control-sm aclosingbal" name="aclosingbal['.$row_agent['agent_code'].']" id="aclosingbal['.$row_agent['agent_code'].']" value='.floatval($row_loan_bal['loan_balance']).'>'.number_format($row_loan_bal['loan_balance'],2).'</td>';
       
                    
                    echo '<td><input type=hidden class="form-control form-control-sm aemi" name="aemi['.$row_agent['agent_code'].']" id="aemi['.$row_agent['agent_code'].']" value='.floatval($row_agent['agent_loan_emi']).'>'.number_format($row_agent['agent_loan_emi'],2).'</td>';
                    echo "<td>
                    <button type='button' class='btn btn-success' data-bs-toggle='modal' data-bs-target='#advance_modal' onclick='loan_deposit(".$row_agent['agent_code'].")'>Deposit</button>
                    <button type='button' class='btn btn-info' data-bs-toggle='modal' data-bs-target='#emi_modal' onclick='loan_emi(".$row_agent['agent_code'].")'>EMI</button>
                    <button type='button' class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#adj_modal' onclick='loan_adjust(".$row_agent['agent_code'].")'>Adjust</button>
                    </td>";
                  
                    echo '</tr>';

                  }while($row_agent = mysqli_fetch_assoc($agent_result));
                  echo '<tr class="fw-bold"><td></td><td>
                  <input type=hidden class="form-control form-control-sm" name="center_id" id="center_id" value='.$c_id.'>TOTAL</td>
                  <td id=sum_adv_amt></td>
                  <td id=sum_emi></td>
                  <td></td></tr>
                  ';
                }

    break;
  
}

?>