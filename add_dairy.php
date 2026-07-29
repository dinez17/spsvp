<?php 
$page_id = 23;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Reception Entry";
$d1 = date('Y-m-d',strtotime('today'));
$comp_code = $_SESSION["mp_usercomp"];

$result_de_count = "SELECT d_id FROM center_dairy_reception WHERE d_date='$d1' AND d_center_id = 0 AND d_a_comp_id = $comp_code";
                            $de_count_result = $mysqli->query($result_de_count); 
                $total_de_count = mysqli_num_rows($de_count_result);

$a_code = $_POST['rec_acode'];
$a_name = '';
$route = '';
        $result_agent = "SELECT
  agent_details.agent_name,
  agent_details.agent_route_id,
  route_details.route_name
FROM agent_details
INNER JOIN route_details
  ON agent_details.agent_route_id = route_details.route_id
WHERE agent_code = $a_code AND agent_center_id = 0 AND agent_status = 'ACTIVE' AND agent_comp_id = $comp_code";
                            $agent_result = $mysqli->query($result_agent); 
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);
                if($total_agent_rows>0)
                {
                  $a_name = $row_agent['agent_name'];
                  $route = $row_agent['agent_route_id'].'-'.$row_agent['route_name'];
                }
                else
                {
                    header('Location : reception_entry.php?id=1');
                }
                $kg = 0;
    $ltrs = 0;



    $scaleip = "SELECT * FROM ip_data WHERE comp_id = $comp_code";
                            $scale_ip_result = $mysqli->query($scaleip); 
                $total_scale_ip = mysqli_num_rows($scale_ip_result);
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php';
         ?>

            
        <!-- Page content-->
        <br>
        <div class="container">
        
           
            <div class="card" id="card-pre" style="display: none;">
                
                
                <div class="card-header text-center">
    
    <strong class="test"> <?php echo $export_title;?></strong>
    
  </div>
  
  <div class="card-body">
    <form name="form_reception" id="form_reception" action="dairy_entry/dairy_entry.php" method="post" autocomplete="off">
     
 <div class="row col">
        <div class="col "><label class="col-form-label float-end fw-bold" >S.No :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_sno"><?php echo ++$total_de_count;?></label>
            <input type="hidden" name="rsno" id="rsno" value="<?php echo ++$total_de_count;?>"></div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Date :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_date"><?php echo date('d-m-Y',strtotime($_POST['date']));?></label>
            <input type="hidden" name="rdate" id="rdate" value="<?php echo date('Y-m-d',strtotime($_POST['date']));?>"></div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Session:</label></div>
        <div class="col"><label class="col-form-label  fw-bold" id="rec_sess" ><?php echo $_POST['sess'];?></label>
            <input type="hidden" name="rsess" id="rsess" value="<?php echo $_POST['sess'];?>"></div>
        
    </div>
 <div class="row col">
        <div class="col "><label class="col-form-label float-end fw-bold" >Agent Code :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_sno"><?php echo $_POST['rec_acode'];?></label></div>
        <input type="hidden" name="racode" id="racode" value="<?php echo $a_code;?>">
        <input type="hidden" name="raname" id="raname" value="<?php echo $a_name;?>">
        <input type="hidden" name="rrcode" id="rrcode" value="<?php echo $route;?>">
        <input type="hidden" name="rrid" id="rrid" value="<?php echo $row_agent['agent_route_id'];?>">

        <div class="col"><label class="col-form-label float-end fw-bold" >Name :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_date"><?php echo $a_name;?></label>
            </div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Route:</label></div>
        <div class="col"><label class="col-form-label  fw-bold" id="rec_sess" ><?php echo $route;?></label>
            </div>
        
    </div>

    <div class="row col">
        <div class="col "><label class="col-form-label float-end fw-bold" >Milk Type :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_sno"><?php echo $_POST['rec_mtype'];?></label></div>
        <input type="hidden" name="rmtype" id="rmtype" value="<?php echo $_POST['rec_mtype'];?>">
<input type="hidden" name="dequerytype" id="dequerytype" value="plant_entry">
<?php
if($a_name!='')
{


$host = '"'.$scale_ip_result['scale_ip'].'"';
$port = $scale_ip_result['scale_port'];

// connect to the port
$fp = fsockopen($host, $port, $errno, $errstr);
// don't die
set_time_limit(0);

// if connection not successfull, display error
if (!$fp)
{
    die("no connection");
}
else
{
    // connection successfull, listen for data (1024 bytes by default)
    ini_set("auto_detect_line_endings", true);
    $a = fgets($fp, 15);
    $kgs = $a;
                      $ltrs = number_format(($kgs/$_SESSION['mp_comp_conv_value']),2);
    }
fclose($fp);
}
else
{
    echo "No Scale Stored in the database. Please contact Admin.";

                      
}
?>
        <input class="d-none" type="text" name="rkg" id="rkg" value="<?php echo $kgs;?>">
        <input class="d-none" type="text" name="rltrs" id="rltrs" value="<?php echo $ltrs;?>">
        
        <div class="col"><label class="col-form-label float-end fw-bold" >Kgs :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_date"><?php echo $kgs;?></label>
            </div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Litres:</label></div>
        <div class="col"><label class="col-form-label  fw-bold" id="rec_sess" ><?php echo $ltrs;?></label></div>
        
    </div>
     <div class="row col mt-3">
        <div class="col-6"><label class="col-form-label float-end fw-bold" >CANS :</label></div>
        <div class="col-2">
        <input class="form-control col-1" type="text" name="rcans" id="rcans" autofocus>
        </div>
    </div>

<div class="row m-5">
  
  <button type="submit" class="btn btn-info btn-block fw-bold text-light">Submit</button>
    

</div>
    </form>
</div>
</div>
        </div>
      <?php 
      include 'sessionmodel.php';
      ?>
         <!-- Footer-->
       <?php 
       include 'footer.php';
       ?>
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
    $('#rcans').focus();
    }

        </script>
    </body>
</html>
<?php

die();
?>