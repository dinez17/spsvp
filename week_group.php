<?php 
$page_id = 7;
$export_title = "Week Group Details";
$export_column = "0,1";
$datatable_url = "week_group/week_group_data.php";

include("controller_db/controller_db.php");
include 'check_token.php';

   
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php'; ?>


        <!-- Page content-->
        <br>
        <div class="container">
              <div class="text-center"  id="pre_load" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header">
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addwgmodal" >Add Week Group</button> 
  </div>
  <div class="card-body">
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">Week group</th>
                <th scope="col" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
    </table>
  </div>
</div>
        </div>
 
<br>


         <!-- Footer-->
       <?php 
       include 'week_group/week_group_modal.php';
       include 'footer.php';
       ?>

         <script src="js/jquery.min.js"></script>

        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        <!-- <script src="js/jquery-3.5.1.js"></script> -->
        <script src="js/jquery.dataTables.min.js"></script>

        <script src="js/dataTables.bootstrap5.min.js"></script>
<script src="js/dataTables.buttons.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>

<script type="text/javascript">
            window.onload = function() {
            <?php include 'onpageload_script.php';?>
             getdata();
            }

<?php include 'datatable_script.php';?>

function getdata(){
$.ajax({

               url: '<?php echo $datatable_url; ?>',
               
               success: function(data) {
                     $('#getresult').html(data);     
                      datatableresult();

               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

$("#add_weekgroup").submit(function(form) {
    event.preventDefault();
        var wgquerytype = "insert";
        var w_s_date = document.getElementById('w_s_date').value;
        var w_e_date = document.getElementById('w_e_date').value;
        
         $.ajax({
               url: 'week_group/week_group_query.php',
               type: 'POST',
               data: {wgquerytype: wgquerytype,
                    w_s_date: w_s_date,
                    w_e_date: w_e_date
                },
               success: function(data) {
                if(data!=="")
                {
                    alert(data);
                }
                else
                {
                sessionStorage.setItem("reloading", "insert");
                    document.location.reload();    
                }
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

    

 function wg_delete(e){
           var d_wg_id = e;
           var wgquerytype = "delete";
           if(confirm('Are you sure to remove this record ?'))
           {
            $.ajax({
                  url: 'week_group/week_group_query.php',
                  type: 'POST',
                  data: {d_wg_id:d_wg_id,
wgquerytype:wgquerytype },
                  success: function(data) {
                       sessionStorage.setItem("reloading", "delete");
               document.location.reload();      
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
    
           }
       }

            </script>
     
    </body>
</html>
