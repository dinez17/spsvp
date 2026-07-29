<?php
$page_id =999;

include("controller_db/controller_db.php");
include 'check_token.php';

switch ($_POST['bankquerytype']) {
    case 'insert':
        $bankname=$_POST['bank'];

    $bank_insert="INSERT INTO our_bank_details(bank_name,bank_comp_code) VALUES ('$bankname',".$_SESSION['mp_usercomp'].")";
    $bank_insert_result=$mysqli->query($bank_insert);
        break;

    case 'delete':
    $d_b_id = $_POST['d_b_id'];

$bank_delete = "UPDATE our_bank_details SET bank_status = 'INACTIVE' WHERE bank_id = ".$d_b_id;
$res_delete = $mysqli->query($bank_delete);
     
            break;    
    case 'getdata':
       $result_bank = "SELECT bank_id, bank_name FROM our_bank_details WHERE bank_status = 'ACTIVE' AND bank_comp_code = ".$_SESSION["mp_usercomp"]."ORDER BY bank_id ASC";
                            $bank_result = $mysqli->query( $result_bank); 
                            $row_bank = mysqli_fetch_assoc($bank_result);
                $total_bank_rows = mysqli_num_rows($bank_result);
                if($total_bank_rows>0)
                {

                    do
                    {
                        echo "<tr><td>".++$sno."</td><td>".$row_bank['bank_name']."</td>
                        <td><input type=hidden id='bank_name[".$row_bank['bank_id']."]' value = ".$row_bank['bank_name'].">
                        
  <button type='button' class='btn btn-danger bankedit'  onclick='bank_delete(".$row_bank['bank_id'].")'>Delete</button></td></tr>";
                    }while($row_bank = mysqli_fetch_assoc($bank_result));
                }
        break;
}



?>