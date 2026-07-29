<?php

$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';
$comp_code = $_SESSION['mp_usercomp'];

if(isset($_POST['dairyquerytype']) && $_POST['dairyquerytype'] == "fatsnf"){

	$c_id = $_POST['c_id'];
    $r_id = $_POST['r_id'];
    $d_u_date = $_POST['d_u_date'];
    $sess = $_POST['sess'];
if($r_id==0)
{
$dairy_rec_result= "SELECT * FROM center_dairy_reception WHERE d_date = '$d_u_date' AND d_session = '$sess' AND d_center_id = $c_id AND d_a_comp_id = $comp_code";
}
else
{
$dairy_rec_result= "SELECT * FROM center_dairy_reception WHERE d_date = '$d_u_date' AND d_session = '$sess' AND d_a_route = $r_id AND d_center_id = $c_id AND d_a_comp_id = $comp_code";
}
   $dairy_result = $mysqli->query($dairy_rec_result);
     $row_dairy = mysqli_fetch_assoc($dairy_result);
                $total_dairy_rows = mysqli_num_rows($dairy_result);

                if ($total_dairy_rows>0) {
                	
              switch ($_SESSION["mp_usergroup"]) {
                    case 1:
                    do{
                    echo '<tr>
                    <td>'.$row_dairy['d_a_code'].'</td>
                    <td>'.$row_dairy['d_a_name'].'</td>
                    <td id="up_type-'.$row_dairy['d_id'].'">'.$row_dairy['d_milk_type'].'</td>';
                      echo '<td><input type="text" class="form-control up_kgs" name="up_kgs['.$row_dairy['d_id'].']" id="up_kgs-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_kgs'].'" onchange="kg_update(this.value,this.id)" required></td>
                    <td>
                    <input type="hidden" class="form-control up_c_id" name="up_c_id['.$row_dairy['d_id'].']" id="up_c_id-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_center_id'].'" readonly required>
                    <input type="hidden" class="form-control up_wfat" name="up_wfat['.$row_dairy['d_id'].']" id="up_wfat-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_wfat'].'" readonly required>
                    <input type="hidden" class="form-control up_wsnf" name="up_wsnf['.$row_dairy['d_id'].']" id="up_wsnf-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_wsnf'].'" readonly required>
                    <input type="text" class="form-control up_ltrs" name="up_ltrs['.$row_dairy['d_id'].']" id="up_ltrs-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_ltrs'].'" onchange="ltr_update(this.value,this.id)" required></td>
                    <td><input type="text" class="form-control up_fat" name="up_fat['.$row_dairy['d_id'].']" id="up_fat-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_fat'].'" onchange="fs_update(this.id)" required></td>
                    <td><input type="text" class="form-control up_snf" name="up_snf['.$row_dairy['d_id'].']" id="up_snf-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_snf'].'" onchange="fs_update(this.id)" required></td>
                    <td id="up_rpl-'.$row_dairy['d_id'].'">'.$row_dairy['d_rpl'].'</td>
                    <td id="up_amt-'.$row_dairy['d_id'].'"><input type="hidden" class="form-control up_amt" name="up_amt['.$row_dairy['d_id'].']" id="up_amt-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_amount'].'" readonly required>'.$row_dairy['d_amount'].'<td>
                        </tr>';
                         }while($row_dairy = mysqli_fetch_assoc($dairy_result));
                      break;
                      case 2:
                      do{
                    echo '<tr>
                    <td>'.$row_dairy['d_a_code'].'</td>
                    <td>'.$row_dairy['d_a_name'].'</td>
                    <td id="up_type-'.$row_dairy['d_id'].'">'.$row_dairy['d_milk_type'].'</td>';
                       echo '<td><input type="hidden" class="form-control up_kgs" name="up_kgs['.$row_dairy['d_id'].']" id="up_kgs-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_kgs'].'" onchange="kg_update(this.value,this.id)" required>'.$row_dairy['d_kgs'].'</td>
                    <td>
                    <input type="hidden" class="form-control up_c_id" name="up_c_id['.$row_dairy['d_id'].']" id="up_c_id-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_center_id'].'" readonly required>
                    <input type="hidden" class="form-control up_wfat" name="up_wfat['.$row_dairy['d_id'].']" id="up_wfat-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_wfat'].'" readonly required>
                    <input type="hidden" class="form-control up_wsnf" name="up_wsnf['.$row_dairy['d_id'].']" id="up_wsnf-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_wsnf'].'" readonly required>
                    <input type="hidden" class="form-control up_ltrs" name="up_ltrs['.$row_dairy['d_id'].']" id="up_ltrs-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_ltrs'].'" readonly required>'.$row_dairy['d_ltrs'].'</td>
                    <td><input type="text" class="form-control up_fat" name="up_fat['.$row_dairy['d_id'].']" id="up_fat-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_fat'].'" onchange="fs_update(this.id)" required></td>
                    <td><input type="text" class="form-control up_snf" name="up_snf['.$row_dairy['d_id'].']" id="up_snf-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_snf'].'" onchange="fs_update(this.id)" required></td>
                    <td id="up_rpl-'.$row_dairy['d_id'].'">'.$row_dairy['d_rpl'].'</td>
                    <td id="up_amt-'.$row_dairy['d_id'].'"><input type="hidden" class="form-control up_amt" name="up_amt['.$row_dairy['d_id'].']" id="up_amt-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_amount'].'" readonly required>'.$row_dairy['d_amount'].'<td>
                        </tr>';
                         }while($row_dairy = mysqli_fetch_assoc($dairy_result));
                      break;
                      case 3:
                      do{
                    echo '<tr>
                    <td>'.$row_dairy['d_a_code'].'</td>
                    <td>'.$row_dairy['d_a_name'].'</td>
                    <td id="up_type-'.$row_dairy['d_id'].'">'.$row_dairy['d_milk_type'].'</td>';
                       echo '<td><input type="hidden" class="form-control up_kgs" name="up_kgs['.$row_dairy['d_id'].']" id="up_kgs-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_kgs'].'" onchange="kg_update(this.value,this.id)" required>'.$row_dairy['d_kgs'].'</td>
                    <td>
                    <input type="hidden" class="form-control up_c_id" name="up_c_id['.$row_dairy['d_id'].']" id="up_c_id-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_center_id'].'" readonly required>
                    <input type="hidden" class="form-control up_wfat" name="up_wfat['.$row_dairy['d_id'].']" id="up_wfat-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_wfat'].'" readonly required>
                    <input type="hidden" class="form-control up_wsnf" name="up_wsnf['.$row_dairy['d_id'].']" id="up_wsnf-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_wsnf'].'" readonly required>
                    <input type="hidden" class="form-control up_ltrs" name="up_ltrs['.$row_dairy['d_id'].']" id="up_ltrs-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_ltrs'].'" readonly required>'.$row_dairy['d_ltrs'].'</td>
                    <td><input type="text" class="form-control up_fat" name="up_fat['.$row_dairy['d_id'].']" id="up_fat-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_fat'].'" onchange="fs_update(this.id)" required></td>
                    <td><input type="text" class="form-control up_snf" name="up_snf['.$row_dairy['d_id'].']" id="up_snf-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_snf'].'" onchange="fs_update(this.id)" required></td>
                    <td id="up_rpl-'.$row_dairy['d_id'].'">'.$row_dairy['d_rpl'].'</td>
                    <td id="up_amt-'.$row_dairy['d_id'].'"><input type="hidden" class="form-control up_amt" name="up_amt['.$row_dairy['d_id'].']" id="up_amt-'.$row_dairy['d_id'].'" value="'.$row_dairy['d_amount'].'" readonly required>'.$row_dairy['d_amount'].'<td>
                        </tr>';
                         }while($row_dairy = mysqli_fetch_assoc($dairy_result));
                      break;
                   
              }
  
                    echo ' <tr class="fw-bold">
 
    <td></td>
    <td></td>
    <td>TOTAL</td>
    <td id="s_kgs"></td>
    <td id="s_ltrs"></td>
    <td id="s_fat"></td>
    <td id="s_snf"></td>
    <td id="s_rpl"></td>
    <td id="s_amt"></td>
  </tr>';                
               
                }
                else
                {
                  echo "";
                }

}


?>