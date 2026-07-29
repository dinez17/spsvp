<?php 
$page_id = 26;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "CC BULK IMPORT";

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
    
     <div class="card-body " id="data_result">
    
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
            <th width="15%"><div align="center"><strong>Date</strong></div></th>
            <th><div align="center"><strong>Sess</strong></div></th>
            <th><div align="center"><strong>Agent code</strong></div></th>
            <th><div align="center"><strong>Agent name</strong></div></th>
            <th><div align="center"><strong>Route</strong></div></th>
            <th><div align="center"><strong>Type</strong></div></th>
            <th><div align="center"><strong>Kgs</strong></div></th>
            <th><div align="center"><strong>Lrs</strong></div></th>
            <th><div align="center"><strong>Cans</strong></div></th>
            <th><div align="center"><strong>Fat</strong></div></th>
            <th><div align="center"><strong>SNF</strong></div></th>
            <th><div align="center"><strong>Uploaded By</strong></div></th>
            <th><div align="center"><strong>Status</strong></div></th>
           
          </tr>

            
        </thead>
        <tbody id="getresult">
            <?php

$comp_code = $_SESSION["mp_usercomp"];

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the file was uploaded without errors
    if ($_FILES["exl_file"]["name"] != '') {
        // // Set the upload directory and file name
$extension = pathinfo($_FILES["exl_file"]["name"], PATHINFO_EXTENSION);
if ($extension == "csv") {
        $upload_dir = "uploads/";
        $file_name = basename($_FILES["exl_file"]["name"]);
        $target_file = $upload_dir . $file_name;
      // echo "uploaded successfully. ".$target_file;



        // Check if the file already exists
        if (file_exists($target_file)) {
            echo "<tr><td colspan=13 align=center>File already Uploaded.</td></tr>";
        } else {
            // Move the uploaded file to the target directory
            if (move_uploaded_file($_FILES["exl_file"]["tmp_name"], $target_file)) {
                // echo "File uploaded successfully.";
  $csvFile=fopen($target_file, 'r');
             fgetcsv($csvFile);
           
                  while (($line=fgetcsv($csvFile)) !=false) {
      
$a_code = $line[2];

      $result_agent = "SELECT
  agent_details.agent_name
 ,agent_details.agent_route_id
 ,route_details.route_name
FROM agent_details
INNER JOIN route_details
  ON agent_details.agent_route_id = route_details.route_id
 WHERE agent_code = $a_code AND agent_center_id = 0 AND agent_status = 'ACTIVE' AND agent_comp_id = $comp_code";
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);




if($total_agent_rows>0)
{



  $rec_date = date('Y-m-d',strtotime($line[0]));
$r_sno = 0;
$rec_sess = $line[1];
$rec_acode = $a_code;
$rec_aname = $row_agent['agent_name'];
$rec_route = $row_agent['agent_route_id'];
$rec_route_name = $row_agent['route_name'];
$rec_kg = number_format($line[4],2);
$rec_ltr = floor(($rec_kg/$_SESSION["mp_comp_conv_value"])*10)/10;
$rec_mtype = strval($line[8]);
$rec_cans = $line[7];
$rec_fat = $line[5];
$rec_wfat = $line[5]*$rec_kg;
$rec_snf = $line[6];
$rec_wsnf = $line[6]*$rec_kg;
$rec_rid = $_SESSION["mp_userid"];


$insert_reception = "INSERT INTO center_dairy_reception_test(
  d_date, d_session, d_sno,
  d_a_code, d_a_name, 
  d_a_route, d_milk_type, 
  d_kgs, d_ltrs, d_cans, d_fat, d_snf, d_wfat, d_wsnf,
  d_center_id, d_a_comp_id, d_created_by) VALUES (
  '$rec_date','$rec_sess', $r_sno,
  $rec_acode, '$rec_aname', 
  $rec_rid, '$rec_mtype', 
  '$rec_kg', '$rec_ltr', $rec_cans, '$rec_fat','$rec_snf','$rec_wfat','$rec_wsnf',
  0, $comp_code, $rec_rid)";
  $reception_insert_result = $mysqli->query($insert_reception);


echo"<tr>";
echo '<td style="white-space:nowrap;">'.$rec_date.'</td>';

echo '<td style="white-space:nowrap;">'.$rec_sess.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_acode.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_aname.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_route_name.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_mtype.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_kg.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_ltr.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_cans.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_fat.'</td>';
// echo '<td>'.$rec_wfat.'</td>';
echo '<td style="white-space:nowrap;">'.$rec_snf.'</td>';
// echo '<td>'.$rec_wsnf.'</td>';
echo '<td style="white-space:nowrap;">'.$_SESSION["mp_username"].'</td>';
if ($reception_insert_result) {
echo '<td style="white-space:nowrap;">Imported successfully</td>';
}
else
{
echo '<td style="background-color:red;">Import Failed</td>';

}
    
echo "</tr>";


    }
    else
    {
      echo '<tr style="background-color:yellow;">';
echo '<td>'.$line[0].'</td>';
echo '<td>'.$line[1].'</td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';
echo '<td></td>';

    
echo "</tr>";

    }
     
      

        
    }
             



            } else {
                echo "Error uploading file.";
            }
        }
      }
      else
      {
        echo "<tr><td colspan=13 align=center>Please Upload CSV File Format.</td></tr>";
        
      }
    } else {
        echo "Error uploading file 1.";
    }
}

?>
        </tbody>
    </table>
  </div>




</div>

</div>
        </div>
 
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
    <?php include 'onpageload_script.php';?>

    $('#pre_load').hide();
    
    $('#card-pre').show();
    $('#rec_acode').focus();
     var agentquerytype = "getcenter";
        $.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype},
               success: function(data) {
                  $('#centers').html(data); 
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
};

// $('#import_excel_form').on("submit", function(e){
//   e.preventDefault();
//   var c_value = $('#a_c_id').val();
//    var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
//    alert(c_id);
//   $.ajax({
//                     url:'center/center_importdata.php',  
//                     method:"POST",  
//                     data:new FormData(this),  
//                     contentType:false,          // The content type used when sending data to the server.  
//                     cache:false,                // To unable request pages to be cached  
//                     processData:false, 
//                       success: function(data){
//                       $("#result").html(data);  
//                         alert(data); 
//                     }      
         
              
              

//      })

// });



        </script>
    </body>
</html>
