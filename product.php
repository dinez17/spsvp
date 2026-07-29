<?php 
$page_id = 3;
$export_title = "Product Details";
$export_column = "0,1,2";
$datatable_url = "product/product_data.php";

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
    
    <strong class="test"><i class="fa fa-list"></i> <?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addproductmodal" onclick="document.getElementById('p_code').value='';
document.getElementById('p_name').value='';
document.getElementById('op_stock').value='';">Add products</button> 
  </div>
  <div class="card-body">
  <table id="datatable1" class="table table-striped" style="width:100%," >
        <thead>
            <tr>
                <th  scope="col">Product Code</th>
                <th scope="col">Product Name</th>
                <th scope="col">Opning Stock</th>
                <th scope="col">Rate</th>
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
       include 'product/product_modal.php';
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
    $('#card-pre').hide();
    $('#pre_load').show();
    var table = $('#datatable1').DataTable();
     table.destroy();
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

$("#add_product").submit(function(form) {
    event.preventDefault();
        var productquerytype = "insert";
        var p_code = document.getElementById('p_code').value;
        var p_name = document.getElementById('p_name').value;
        var op_stock = document.getElementById('op_stock').value;
        
         $.ajax({
               url: 'product/product_query.php',
               type: 'POST',
               data: {productquerytype: productquerytype,
                    p_code: p_code,
                    p_name: p_name,
                op_stock: op_stock},
               success: function(data) {
$('#addproductmodal').modal('hide');
                getdata();
               $('#insert').toast('show');      
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

            $("#edit_product").submit(function(form) {
                event.preventDefault();
        var productquerytype = "update";
        var e_p_id = document.getElementById('e_p_id').value;
        var e_p_code = document.getElementById('e_p_code').value;
        var e_p_name = document.getElementById('e_p_name').value;
        var e_op_stock = document.getElementById('e_op_stock').value;
         $.ajax({
               url: 'product/product_query.php',
               type: 'POST',
               data: {productquerytype: productquerytype,
                    e_p_id:e_p_id,
                    e_p_code:e_p_code,
                    e_p_name:e_p_name,
                    e_op_stock:e_op_stock},
               success: function(data) {
                $('#editproductmodal').modal('hide');
                getdata();
               $('#update').toast('show');      
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

           

function p_edit(e)
{

 
    document.getElementById('e_p_id').value = e;
        document.getElementById('e_p_code').value= document.getElementById('t_p_code['+e+']').value;
        document.getElementById('e_p_name').value = document.getElementById('t_p_name['+e+']').value ;
        document.getElementById('e_op_stock').value = document.getElementById('t_op_stock['+e+']').value ;

        
}

 function p_delete(e){
           var d_p_id = e;
            var productquerytype = "delete";
           if(confirm('Are you sure to remove this record ?'))
           {
            $.ajax({
                  url: 'product/product_query.php',
                  type: 'POST',
                  data: {d_p_id:d_p_id,
productquerytype:productquerytype },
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