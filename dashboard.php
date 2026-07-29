<?php 
$page_id = 999;
$export_title = "DashBoard";
include("controller_db/controller_db.php");
include 'check_token.php';
$today = date('Y-m-d');

$result_center = "SELECT center_code, center_suffix_code, center_name, center_milk_conversion_value FROM center_details WHERE center_status = 'ACTIVE' AND center_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY center_code ASC";
$center_result = $mysqli->query($result_center); 
$row_center = mysqli_fetch_assoc($center_result);
$total_center_rows = mysqli_num_rows($center_result);

$result_route = "SELECT route_id FROM route_details WHERE route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
$route_result = $mysqli->query($result_route); 
$total_route_rows = mysqli_num_rows($route_result);

$result_agent = "SELECT * FROM agent_details WHERE agent_status = 'ACTIVE' AND agent_comp_id = ".$_SESSION["mp_usercomp"]." ORDER BY agent_id ASC";
$agent_result = $mysqli->query($result_agent); 
$total_agent_rows = mysqli_num_rows($agent_result);

$result_rc = "SELECT * FROM center_ratechart_details WHERE rc_center_code = 0 AND rc_default = 1 AND rc_comp_code = ".$_SESSION["mp_usercomp"]." LIMIT 1";
                            $rc_result = $mysqli->query($result_rc); 
                            $row_rc = mysqli_fetch_assoc($rc_result);
                $total_rc_rows = mysqli_num_rows($rc_result);


     

?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
   
    <body>
        <?php include 'nav_bar.php';
         ?>

            
        <!-- Page content-->
        <br>
        <div class="container-fluid">
            <div class="text-center bg-faded" id="pre_load"><progress id="p"  style="width:50%; color: #32be8f;" max=100><span>0</span>%</progress>
      <p>Loading... Please Wait....</p></div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header"> <strong class="test"><i class="fa fa-list"></i> <?php echo $export_title;?></strong> </div>
  
  <div class="card-body">
    <div class="row g-6 mb-6">
        <div class="col-xl-2 col-sm-6 col-12" id="cc_coll">
            <div class="card border-primary shadow h-100">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-primary text-sm d-block mb-2">CC COLLECTION</span>
                             <span class="h3 font-bold mb-0" id="p_collection"><div class="spinner-border spinner-border-sm" role="status">
  <span class="visually-hidden">Loading...</span>
</div></span>
                         </div>
                         <div class="col-auto">
                            <div class="fas fa-weight fa-3x text-primary"><i class="bi bi-credit-card"></i></div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-sm-6 col-12" id="c_coll">
            <div class="card shadow h-100" style="border-color:#d63384;">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-sm d-block mb-2" style="color:#d63384;">CENTER COLLECTION</span>
                             <span class="h3 font-bold mb-0" id="c_collection"><div class="spinner-border spinner-border-sm" role="status">
  <span class="visually-hidden">Loading...</span>
</div></span>
                         </div>
                         <div class="col-auto">
                            <div class="fa fa-weight fa-3x" style="color:#d63384;"><i class="bi bi-credit-card"></i></div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-sm-6 col-12" id="centre">
            <div class="card border-success shadow h-100">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-success text-sm d-block mb-2">CENTERS</span>
                             <span class="h3 font-bold mb-0"><?php echo $total_center_rows;?></span>
                         </div>
                         <div class="col-auto">
                            <div class="fas fa-hand-holding-water fa-3x text-success"><i class="bi bi-credit-card"></i></div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-sm-6 col-12" id="route">
            <div class="card shadow h-100" style="border-color: #6f42c1;">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-sm d-block mb-2" style="color:#6f42c1;">ROUTES</span>
                             <span class="h3 font-bold mb-0"><?php echo $total_route_rows;?></span>
                         </div>
                         <div class="col-auto">
                            <div class="fas fa-route fa-3x" style="color:#6f42c1;"></div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-sm-6 col-12" id="agent">
            <div class="card shadow h-100" style="border-color:#20c997;">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-sm d-block mb-2" style="color:#20c997;">AGENTS</span>
                             <span class="h3 font-bold mb-0"><?php echo $total_agent_rows;?></span>
                         </div>
                         <div class="col-auto">
                            <div class="fas fa-users fa-3x" style="color:#20c997;"></div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-sm-6 col-12" id="ratechart" data-id="<?php echo $row_rc['rc_id']; ?>">
            <div class="card border-warning shadow h-100">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-warning text-sm d-block mb-2">RATE CHART</span>
                             <span class="h3 font-bold mb-0"><?php if($total_rc_rows>0)echo $row_rc['rc_code']; ?></span>
                         </div>
                         <div class="col-auto">
                            <div class="fas fa-wallet fa-3x text-warning"></div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="card-body">
<div class="row g-6 mb-6">
<div class="col-xl-2 col-sm-6 col-12">
            <div class="card shadow h-100" style="border-color:#d63384;">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h6 font-semibold fw-bold text-sm d-block mb-2" style="color:#d63384;">RAW MILK STOCK</span>
                             <span class="h4 font-bold mb-0" id="stock"><div class="spinner-border spinner-border-sm" role="status">
  <span class="visually-hidden">Loading...</span>
</div></span><sub class="fa-1x fw-bold" style="color:#d63384;"> Ltrs</sub>
                         </div>
                         <div class="col-auto">
                           
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div></div>
 
        </div>
      
         <!-- Footer-->
       <?php 
       include 'footer.php';
       ?>
        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/jquery-3.5.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.min.js"></script>



        <script type="text/javascript">

            window.onload = function() {
                $('#pre_load').hide();
    $('#card-pre').show();

    pcollection();
              ccollection();
  

    pcollection();
    ccollection();
    stock();
}

function pcollection()
{
    var dashboard_query= "p_collection";
        $.ajax({
               url: 'dashboard_data.php',
               type: 'POST',
               data: {
                dashboard_query:dashboard_query
                },
               success: function(data) {
                   $('#p_collection').text(data);
                     
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}
function stock()
{
    var dashboard_query= "milk_stock";
        $.ajax({
               url: 'dashboard_data.php',
               type: 'POST',
               data: {
                dashboard_query:dashboard_query
                },
               success: function(data) {
                   $('#stock').text(data);
                     
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}
function ccollection()
{
    var dashboard_query= "c_collection";
        $.ajax({
               url: 'dashboard_data.php',
               type: 'POST',
               data: {
                dashboard_query:dashboard_query
                },
               success: function(data) {
                   $('#c_collection').text(data);
                 
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

var xValues = [<?php 
    for ($i = -6; $i = 0; $i++) {
         echo '"'.date('d-m-Y',strtotime($i.' days',strtotime($today))).'",';
    }
    ?>];
var yValues = [15000,25000,10000,12500,30800,20000,22000];
var barColors = ["red", "green","blue","orange","brown","cyan","gray"];

new Chart("myChart", {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    legend: {display: false},
    title: {
      display: true,
      text: "World Wine Production 2018"
    }
  }
});

$('.col-xl-2').click(function(){
switch(this.id)
{
    case "ratechart":
    var id = $(this).data('id');
    window.open('rc_view.php?rc_id='+id+'&rc_center='+0,'winname','directories=no,titlebar=no,toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=no');
    break;
    case "agent":
    window.location.href = "agent.php";
    break;
    case "route":
    window.location.href = "route.php";
    break;
    case "centre":
    window.location.href = "center.php";
    break;
    case "cc_coll":
    window.location.href = "dairy_reception.php";
    break;
    case "c_coll":
    window.location.href = "dairy_reception.php";
    break;
    case "stock":
    window.location.href = "product.php";
    break;
   
}

});
        </script>
      
    </body>
</html>
