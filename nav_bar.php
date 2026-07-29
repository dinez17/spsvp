<?php
?>  <!-- Responsive navbar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-info" style="font-weight: 600;">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php"><strong><?php echo $_SESSION['mp_comp_sname']; ?></strong></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        


                        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Home</a></li>


<?php

if($_SESSION["mp_usergroup"]<=2 || $_SESSION["mp_usergroup"]==6)
{
    ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">INVOCIE</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="invoice.php">SALES</a></li>
                        <!-- <li><a class="dropdown-item" href="pinvoice.php">PURCHASE</a></li> -->
                        <li><a class="dropdown-item" href="receipt.php">RECEIPT</a></li>

                               
                                </ul>
                        </li>

<li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">LIST INVOICE</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="list-invoice.php">SALES</a></li>
                        <!-- <li><a class="dropdown-item" href="list-pinvoice.php">PURCHSE</a></li> -->
                        <li><a class="dropdown-item" href="list-receipt.php">RECEIPT</a></li>
                               
                                </ul>
                        </li>
                        

                        <?php
}
if($_SESSION["mp_usergroup"]==4)
{
?>
<li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Transactions</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                                <li><a class="dropdown-item" href="dairy_reception.php">Dairy Reception</a></li>
                                <li><a class="dropdown-item" href="route.php">Route Details</a></li>
                                <li><a class="dropdown-item" href="agent.php">Agent Details</a></li>
                                </ul>
                        </li>
<?php
}
if($_SESSION["mp_usergroup"]<=3)
{
?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Transactions</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                                <li><a class="dropdown-item" href="dairy_reception.php">Dairy Reception</a></li>
                                <li><a class="dropdown-item" href="dairy_fs_update.php">Dairy Update</a></li>
                                 <?php
                                if($_SESSION["mp_usergroup"]<=2)
{
                                ?>
                                <li><a class="dropdown-item" href="reception_entry_manual.php">Manual Entry</a></li>
                                <li><a class="dropdown-item" href="rateprocess.php">Rate Process</a></li>
                                <li><a class="dropdown-item" href="rateprocess1.php">Rate Process Date Wise</a></li>
                                <li><a class="dropdown-item" href="advance.php">Loan Advance</a></li>
                                <li><a class="dropdown-item" href="deduction.php">Deductions</a></li>
                                <li><a class="dropdown-item" href="txn_delete.php">Delete Entry</a></li>
                                <li><a class="dropdown-item" href="cc_import_data.php">Bulk Import</a></li>
                                 <?php
                                }
                                ?>
                            </ul>
                        </li>

<li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Reports</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                 
                                <li><a class="dropdown-item" href="reception_report.php">Dairy Reception</a></li>
                                
                                <?php
                                if($_SESSION["mp_usergroup"]<=2)
{
                                ?>
                                <li><a class="dropdown-item" href="generate_bill.php">Generate Bill</a></li>
                                <li><a class="dropdown-item" href="abstract_report.php">Abstract report</a></li>
                                <li><a class="dropdown-item" href="pro_analysis1.php">Proc Analysis I</a></li>
                                <li><a class="dropdown-item" href="pro_analysis2.php">Proc Analysis II</a></li>
                                <li><a class="dropdown-item" href="generate_bulkfile.php">Bulk File Process</a></li>
                                <li><a class="dropdown-item" href="loan_report.php">Agent Loan Report</a></li>
                                <?php
                                }
                                ?>
                    <li><a class="dropdown-item" href="loan_report1.php">Agentwise Loan Report</a></li>
                    <li><a class="dropdown-item" href="deduction_report.php">Agentwise Deduction Report</a></li>

                            </ul>
                        </li>
<?php
                                if($_SESSION["mp_usergroup"]<=3)
{
                                ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">NANO DATA</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="center.php">Center Details</a></li>
                                
                                <li><a class="dropdown-item" href="center-agent.php">Producer Details</a></li>
                                <li><a class="dropdown-item" href="nano-reception-download.php">Download Center Collection</a></li>
                            <li><a class="dropdown-item" href="nano_reception_report.php">Reception Report</a></li>
                            <li><a class="dropdown-item" href="nano_comparision_report.php">Comparision Report</a></li>
                                
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Master</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <?php
                                if($_SESSION["mp_usergroup"]<=2)
{
                                ?>
                                <li><a class="dropdown-item" href="profile.php">Company Profile</a></li>
                                <?php
                            }
                                ?>
                                <li><a class="dropdown-item" href="route.php">Route Details</a></li>
                                <li><a class="dropdown-item" href="agent.php">Agents Details</a></li>
                                <li><a class="dropdown-item" href="week_group.php">Week Details</a></li>
                                <?php
                                if($_SESSION["mp_usergroup"]<=2)
{
                                ?>
                                <li><a class="dropdown-item" href="rate-chart.php">Rate Chart Details</a></li>
                                <li><a class="dropdown-item" href="comp_user.php">Company User Details</a></li>
                                <li><a class="dropdown-item" href="product.php">Product Details</a></li>
                                <li><a class="dropdown-item" href="vendor.php">Vendor Details</a></li>
                                <?php
                                }
                                ?>
                            </ul>
                        </li>

<?php
}

}

?>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg width="25" height="25" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
  <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
</svg>
<?php echo strtoupper($_SESSION['mp_username']); ?></a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                           
                                <li><a  class="dropdown-item" href="user_profile.php">Profile</a></li>
                                <li><a  class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                        
                    </ul>
                </div>
            </div>
         
        </nav>
        <?php
    ?>


<div class="position-fixed end-0" style="z-index: 1;">

    <div class="toast" id="insert" role="alert" aria-live="assertive" aria-atomic="true">
  
  <div class="toast-body bg-success text-white">
    Inserted Successfully!
  </div>
</div>

 <div class="toast" id="update" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-body bg-success text-dark">
    Updated Successfully!
  </div>
</div>

<div class="toast" id="delete" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body bg-danger text-white">
    Deleted Successfully!
  </div>
</div>

<div class="toast" id="invalid_agent" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body bg-danger text-white">
    Agent Blocked / Not Registered!
  </div>
</div>

<div class="toast" id="insertfailed" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body bg-warning text-white">
    Insert Failed!
  </div>
</div>
<div class="toast" id="updatefailed" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body bg-warning text-white">
    Update Failed!
  </div>
</div>

</div>