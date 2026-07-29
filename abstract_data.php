<?php 
$page_id = 999;
$export_title = "Abstract Report Details - ".$_POST['c_id'];
$export_column = "0,1,2,3,4,5,6,7,8";

include("controller_db/controller_db.php");
include 'check_token.php';
$week_grp = $_POST['wg_id'];
$center_name = $_POST['c_id'];
$center_id = $_POST['center_id'];
$week_id = $_POST['week_id'];
$comp_code = $_SESSION["mp_usercomp"];
//echo $week_grp.'-'.$center_name.'-'.$center_id.'-'.$week_id;
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
   <script src="js/tableToExcel.js"></script>
   
    <body>
        <!-- Page content-->
        <br>
        <div class="container-fluid">
                    <div align="center"> 
<input type="button" onclick="tableToExcel('datatable1', 'BULK FILE')" value="Export to Excel" class="button"></div>
<table id="datatable1" class="table table-striped " style="width:100%" align="center">
        <thead>
            <tr>
                 <th colspan="9"><?php echo "CENTER NAME : ".$center_name; ?></th>
            </tr>
            <tr>
                 <th colspan="9">Abstract Report Period (<?php echo $week_grp;?>)</th>
            </tr>
            <?php
            $totalltrs=0;
$totalamt=0;
$totaladd=0;
$totalded=0;
$totalrtotamt=0;

    $result_route1 = "SELECT route_id, route_code, route_name FROM route_details WHERE route_center_id = $center_id AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
                            $route1_result = $mysqli->query($result_route1);  
                            $row_route1 = mysqli_fetch_assoc($route1_result);
                $total_route1_rows = mysqli_num_rows($route1_result);
                do
                {
                    $route_id = $row_route1['route_id'];
                echo '<tbody>';    


  $result_abstract = "SELECT * FROM abstract_details WHERE week_id = $week_id AND route_id = $route_id AND center_id = $center_id AND comp_code = $comp_code ORDER BY acode ASC";
                            $abstract_result = $mysqli->query($result_abstract); 
                            $row_abstract = mysqli_fetch_assoc($abstract_result);
                $total_abstract_rows = mysqli_num_rows($abstract_result);
                if($total_abstract_rows>0)
                {
                  echo '<tr>
                 <th colspan="9">'.$row_route1['route_code'].'-'.$row_route1['route_name'].'</th>
            </tr><tr>
  <td><b>ACode</b></td>
  <td><b>Name</b></td>
  <td><b>Ltrs</b></td>
  <td><b>Rate</b></td>
  <td><b>Amount</b></td>
  <td><b>ADD</b></td>
  <td><b>Total</b></td>
  <td><b>Ded</b></td>
  <td><b>N.Total</b></td>
  </tr> </thead>';
                do
                {
                    $trimmed_rate = 0;
                    $addition = $row_abstract['amount'] + $row_abstract['addition'];
                    $rate = (float)($addition) / (float)($row_abstract['ltrs']);
$trimmed_rate = floor($rate * 100) / 100;
                   echo '<tr>
                        <td>'.$row_abstract['acode'].'</td>
                        <td>'.$row_abstract['aname'].'</td>
                        <td>'.$row_abstract['ltrs'].'</td>                    
                        <td>'.number_format($trimmed_rate,2).'</td>                    
                        <td>'.$row_abstract['amount'].'</td>                    
                        <td>'.$row_abstract['addition'].'</td>                    
                        <td>'.number_format($addition,2).'</td>                    
                        <td>'.$row_abstract['deduction'].'</td>                    
                        <td>'.$row_abstract['net_rounded'].'</td>                    
                        </tr>
                        ';

                }while($row_abstract = mysqli_fetch_assoc($abstract_result));

                 $result_abstract1 = "SELECT SUM(ltrs) AS ltrs, SUM(amount) AS amount, SUM(addition) AS addition, SUM(deduction) AS deduction, SUM(net_rounded) AS net_rounded FROM abstract_details WHERE week_id = $week_id AND route_id = $route_id AND center_id = $center_id AND comp_code = $comp_code";
                            $abstract_result1 = $mysqli->query($result_abstract1); 
                            $row_abstract1 = mysqli_fetch_assoc($abstract_result1);
                $total_abstract_rows1 = mysqli_num_rows($abstract_result1);

                    $addition1 = (float)($row_abstract1['amount'])+(float)($row_abstract1['addition']);
                    $rate1 = (float)($addition1) / (float)($row_abstract1['ltrs']);

                    echo '<thead><tr>
                        <th colspan = 2>TOTAL</th>
                        <th>'.$row_abstract1['ltrs'].'</th>                    
                        <th>'.number_format($rate1,2).'</th>                    
                        <th>'.$row_abstract1['amount'].'</th>                    
                        <th>'.$row_abstract1['addition'].'</th>                    
                        <th>'.$addition1.'</th>                   
                        <th>'.$row_abstract1['deduction'].'</th>                    
                        <th>'.$row_abstract1['net_rounded'].'</th>                    
                        </tr></thead>
                        ';
                        $totalltrs += $row_abstract1['ltrs'];  
                   $totalamt += $row_abstract1['amount'];
                  $totaladd +=$row_abstract1['addition'];
                  $totalded += $row_abstract1['deduction'];
                  $totalrtotamt += $row_abstract1['net_rounded'];
                }
               
                }while($row_route1 = mysqli_fetch_assoc($route1_result));
                echo '<thead><tr>
                        <th colspan = 2>TOTAL</th>
                        <th>'.$totalltrs.'</th>                    
                        <th>'.number_format(($totalrtotamt/$totalltrs),2).'</th>                    
                        <th>'.$totalamt.'</th>                    
                        <th>'.$totaladd.'</th>                    
                        <th>'.($totalamt+$totaladd).'</th>                   
                        <th>'.$totalded.'</th>                    
                        <th>'.$totalrtotamt.'</th>                    
                        </tr></thead>
                        ';
            ?>
            </tbody>
  </table>
        </div>
        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/jquery-3.5.1.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/dataTables.bootstrap5.min.js"></script>
        <script src="js/custom.js"></script>

<script src="js/dataTables.buttons.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>

        <script type="text/javascript">

            window.onload = function() {
                 $('#pre_load').hide();
    $('#card-pre').show();
}

        </script>
    </body>
</html>
