<!---Add Modal---->
<div class="modal fade" id="addagentmodal" tabindex="-1" aria-labelledby="addagentmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form name="add_agent" id="add_agent" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title " id="addagentmodaltitle">Add Farmers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <fieldset id="addform" >

      <div class="row">
        <div class="col-md-4">
          <label class="col-form-label" for="a_c_id">Center</label>
          <input list="centers" name="a_c_id" id="a_c_id" onchange="get_route1(this.value);" onfocus="this.value='';" class="form-control form-control-sm a_c_id" required>
        </div>
        <datalist id="r_id_options1">  
        </datalist> 
        <div class="col-md-4">
          <label class="col-form-label" for="a_r_id">Route</label>
          <input list="r_id_options1" name="a_r_id" id="a_r_id" onfocus="this.value='';" class="form-control form-control-sm a_r_id" required>
        </div>
        <div class="col-md-4">
          <label class="col-form-label" for="a_code">Farmer Code</label>
          <input type="text" name="a_code" id="a_code" class="form-control form-control-sm a_code allow_decimal" onchange="get_agent_code(this.value);" required>
        </div>
        
      </div>
      <!--------------------------------------------------------- Row End --------------------------------------->
      <div class="row mt-2">
        <div class="col-md-4">
          <label for="a_name">Farmer Name</label>
          <input type="text" name="a_name" id="a_name" class="form-control form-control-sm a_name" required>
        </div>
        <div class="col-md-8">
          <label for="a_address">Address</label>
          <input type="text" name="a_address" id="a_address" class="form-control form-control-sm a_address" >
        </div>
      </div>
       <div class="row mt-2">
        <div class="col-md-6">
          <label for="a_city">City</label>
          <input type="text" name="a_city" id="a_city" class="form-control form-control-sm a_city" >
        </div>
        <div class="col-md-3">
          <label for="a_pincode">PinCode</label>
          <input type="text" name="a_pincode" id="a_pincode" class="form-control form-control-sm a_pincode" >
        </div>
        <div class="col-md-3">
          <label for="a_pincode">STATE</label>
          <input type="text" name="a_STATE" id="a_STATE" value="33-TAMILNADU" readonly class="form-control form-control-sm " >
        </div>
      </div>
      <!----------------------------------------------------Row End ----------------------------------------->
      <div class="row mt-2">
        <div class="col-md-6">
          <label for="a_email">Email</label>
          <input type="text" name="a_email" id="a_email" class="form-control form-control-sm a_email" >
        </div>
        <div class="col-md-3">
          <label for="a_mobile">Mobile Number</label>
          <input type="text" name="a_mobile" id="a_mobile" class="form-control form-control-sm a_mobile allow_decimal" >
        </div>
        <div class="col-md-3">
         <div class="form-check">
      <input class="form-check-input a_sms_alert" type="checkbox" id="a_sms_alert" name="a_sms_alert">
      <label class="form-check-label" for="a_sms_alert">
        SMS Alert
      </label>
    </div>
      <div class="form-check">
      <input class="form-check-input a_email_alert" type="checkbox" id="a_email_alert" name="a_email_alert">
      <label class="form-check-label" for="a_email_alert">
        Email Alert
      </label>
    </div>
        </div>
      </div>
      <!---------------------------------------------------------- Row End ----------------------------------------->
      <br>
      
      
      <!---------------------------------------------------------- Row End ----------------------------------------->
      <div id="bank-detiles">
        <div class="row">
        <div class="col-md-4">
            <label for="a_mop">Mode Of Payment</label>
          <select class="form-control form-control-sm a_mop" id="a_mop" name="a_mop">
            <option value="1">NEFT Transfer</option>
            <option value="2">Internal Transfer</option>
            <option value="3">Cash Payment</option>
          </select>
          </div>
          <div class="col-md-4">
            <label for="a_ac_name">Account Name</label>
            <input type="text" name="a_ac_name" id="a_ac_name" class="form-control form-control-sm a_ac_name">
          </div>
           <div class="col-md-4">
            <label for="a_ac_no">Account No</label>
            <input type="text" name="a_ac_no" id="a_ac_no" class="form-control form-control-sm a_ac_no allow_decimal">
          </div>
        </div>
          <div class="row">
            <div class="col-md-4">
            <label for="a_ifsc_code">IFSC Code</label>
            <input type="text" name="a_ifsc_code" id="a_ifsc_code" class="form-control form-control-sm a_ifsc_code" onchange="getbranchname()">
          </div>
          <div class="col-md-4">
            <label for="a_bank_name">Bank Name</label>
            <input type="text" name="a_bank_name" id="a_bank_name" class="form-control form-control-sm a_bank_name">
          </div>
           <div class="col-md-4">
            <label for="a_branch">Branch</label>
            <input type="text" name="a_branch" id="a_branch" class="form-control form-control-sm a_branch">
          </div>
          
        </div>
       
        
      </div>
    </fieldset>


    </div>
    <div class="modal-footer" id="addbtn">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-info addsavebtn" id="addsavebtn">Save changes</button>
    </div>
  </form>
  </div>
</div>
</div>



<!---------------------------------------------- Add Model End ----------------------------------------------------------->
<!---------------------------------------------- Edit Model Start ----------------------------------------------------------->



<!-- Modal -->
<div class="modal fade" id="editagentmodal" tabindex="-1" aria-labelledby="aeditagentmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form name="edit_agent" id="edit_agent" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title " id="addagentmodaltitle">Edit Farmer Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <fieldset id="editform" >

      <div class="row">
        <div class="col-md-4">
          <label for="e_a_code">Farmer Code</label>
          <input type="hidden" name="e_a_id" id="e_a_id" class="form-control form-control-sm e_a_id" readonly>
          <input type="text" name="e_a_code" id="e_a_code" class="form-control form-control-sm e_a_code" readonly>
          
        </div>
        <div class="col-md-8">
          <label for="e_a_name">Farmer Name</label>
          <input type="text" name="e_a_name" id="e_a_name" class="form-control form-control-sm e_a_name" required>
        </div>

      </div>
      <!--------------------------------------------------------- Row End --------------------------------------->
      <div class="row mt-2">
        <div class="col-md-6">
          <label for="e_a_address">Address</label>
          <input type="text" name="e_a_address" id="e_a_address" class="form-control form-control-sm e_a_address" >
        </div>
        <div class="col-md-3">
          <label for="e_a_city">City</label>
          <input type="text" name="e_a_city" id="e_a_city" class="form-control form-control-sm e_a_city" >
        </div>
        <div class="col-md-3">
          <label for="e_a_pincode">PinCode</label>
          <input type="text" name="e_a_pincode" id="e_a_pincode" class="form-control form-control-sm e_a_pincode" >
        </div>
      </div>
      <!----------------------------------------------------Row End ----------------------------------------->
      <div class="row mt-2">
        <div class="col-md-6">
          <label for="e_a_email">Email</label>
          <input type="text" name="e_a_email" id="e_a_email" class="form-control form-control-sm e_a_email" >
        </div>
        <div class="col-md-3">
          <label for="e_a_mobile">Mobile Number</label>
          <input type="text" name="e_a_mobile" id="e_a_mobile" class="form-control form-control-sm e_a_mobile allow_decimal" >
        </div>
        <div class="col-md-3">
         <div class="form-check">
      <input class="form-check-input e_a_sms_alert" type="checkbox" id="e_a_sms_alert" name="e_a_sms_alert">
      <label class="form-check-label" for="e_a_sms_alert">
        SMS Alert
      </label>
    </div>
      <div class="form-check">
      <input class="form-check-input e_a_email_alert" type="checkbox" id="e_a_email_alert" name="e_a_email_alert">
      <label class="form-check-label" for="e_a_email_alert">
        Email Alert
      </label>
    </div>
        </div>
      </div>
      <!---------------------------------------------------------- Row End ----------------------------------------->
      <br>
      
  
      <div id="bank-detiles">
        <div class="row">
          <div class="col-md-4">
          <label class="col-form-label" for="e_a_mop">Mode Of Payment</label>
          <select class="form-control form-control-sm e_a_mop" id="e_a_mop" name="e_a_mop">
            <option value="1">NEFT Transfer</option>
            <option value="2">Internal Transfer</option>
            <option value="3">Cash Payment</option>
          </select>
        </div>
          <div class="col-md-4">
            <label for="e_a_ac_name">Account Name</label>
            <input type="text" name="e_a_ac_name" id="e_a_ac_name" class="form-control form-control-sm e_a_ac_name">
          </div>
           <div class="col-md-4">
            <label for="e_a_ac_no">Account No</label>
            <input type="text" name="e_a_ac_no" id="e_a_ac_no" class="form-control form-control-sm e_a_ac_no allow_decimal">
          </div>
        </div>
          <div class="row">
            <div class="col-md-4">
            <label for="e_a_ifsc_code">IFSC Code</label>
            <input type="text" name="e_a_ifsc_code" id="e_a_ifsc_code" class="form-control form-control-sm e_a_ifsc_code" onchange="getbranchname1()">
          </div>
          <div class="col-md-4">
            <label for="e_a_bank_name">Bank Name</label>
            <input type="text" name="e_a_bank_name" id="e_a_bank_name" class="form-control form-control-sm e_a_bank_name">
          </div>
           <div class="col-md-4">
            <label for="e_a_branch">Branch</label>
            <input type="text" name="e_a_branch" id="e_a_branch" class="form-control form-control-sm e_a_branch">
          </div>
          
        </div>
         <div class="row">
          <div class="col-md-4">
          <label class="col-form-label" for="e_a_r_id">Route</label>
         <select class="form-control form-control-sm e_a_r_id" id="e_a_r_id" name="e_a_r_id">
         <?php
$cid= 0;
    $result_route1 = "SELECT route_id, route_code, route_name FROM route_details WHERE route_center_id = $cid AND route_status = 'ACTIVE' AND route_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY route_id ASC";
                            $route1_result = $mysqli->query($result_route1);
                            $row_route1 = mysqli_fetch_assoc($route1_result);
                $total_route1_rows = mysqli_num_rows($route1_result);

                if($total_route1_rows>0)
                {
                do
                {
                    echo '<option value="'.$row_route1['route_id'].'">'.$row_route1['route_code'].'-'.$row_route1['route_name'].'</option>';
                }while($row_route1 = mysqli_fetch_assoc($route1_result));
                }
         ?>
         </select>
        </div>
        </div>
      </div>
    </fieldset>


    </div>
    <div class="modal-footer" id="addbtn">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-info editsavebtn" id="editsavebtn" data-bs-dismiss="modal">Save changes</button>
    </div>
  </form>
  </div>
</div>
</div>
<!----------------------------------------------------------- editmodelend ------------------------------------------------------>

<div class="modal fade" id="splincmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
           <form name="edit_agent_splinc" id="edit_agent_splinc" enctype="multipart/form-data">

      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Spl.Incentive </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <div class="row">
          <div class="col-6">
            <label for="splinc_a_code" class="text-center ml-5">Special Incentive</label>
          </div>
          <div class="col-6">
            <input type="hidden" name="splinc_a_id" id="splinc_a_id" class="form-control form-control-sm" readonly>
            <input type="text" name="splinc_a_code" id="splinc_a_code" class="form-control form-control-sm" readonly>
          </div>
        </div>
        <br>
        <div class="row">
          <div class="col-6">
            <label for="splinc_value" class="text-center ml-5">Special Incentive (CM)</label>
          </div>
          <div class="col-6">
            <input type="text" name="splinc_value" id="splinc_value" class="form-control form-control-sm" required>
          </div>
        </div>
        <div class="row">
          <div class="col-6">
            <label for="splinc_value_bm" class="text-center ml-5">Special Incentive(BM)</label>
          </div>
          <div class="col-6">
            <input type="text" name="splinc_value_bm" id="splinc_value_bm" class="form-control form-control-sm" required>
          </div>
        </div>
     
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id="save_inc" data-bs-dismiss="modal">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Bulk Add Model Star-->

<div class="modal fade" id="bulkAddModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="bulkAddagent" id="bulkAddagent" enctype="multipart/form-data">
        
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Generate Temp Farmers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <div class="row">
        <div class="col-md-6">
          <label class="col-form-label fw-bold" for="b_a_c_id">Center</label>
        </div><div class="col-md-6">
          <input list="centers" name="b_a_c_id" id="b_a_c_id" onchange="get_route1(this.value);" onfocus="this.value='';" class="form-control form-control-sm a_c_id" required>
        </div>
        <datalist id="r_id_options1">  
        </datalist> 
        <div class="col-md-6 ">
          <label class="col-form-label fw-bold" for="b_a_r_id">Route</label>
        </div><div class="col-md-6">
          <input list="r_id_options1" name="b_a_r_id" id="b_a_r_id" onfocus="this.value='';" class="form-control form-control-sm b_a_r_id" required>
        </div>
        <div class="col-md-6">
          <label class="col-form-label fw-bold" for="a_count">Number Of Farmers</label>
        </div><div class="col-md-6">
          <input type="text" name="a_count" id="a_count" class="form-control form-control-sm a_count allow_decimal"  required>
        </div>
        
      </div>
       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Generate Farmers</button>
      </div>
      </form>
    </div>
  </div>
</div>


<!-- Bulk Add Model End-->
