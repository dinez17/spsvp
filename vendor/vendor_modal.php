<!---Add Modal---->
<div class="modal fade" id="addvendormodal" tabindex="-1" aria-labelledby="addvendormodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
  <div class="modal-content">
  <form name="add_vendor" id="add_vendor" enctype="multipart/form-data">
  <div class="modal-header text-vendor">
    <h5 class="modal-title " id="addvendormodaltitle">Add Vendor</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>
  
  <div class="modal-body">
     <div class="row">
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="vendor_code">Vendor Code</span>
  </div>
  <input type="text" class="form-control a_v_code allow_decimal" id="a_v_code" name="a_v_code" onchange="v_code_check(this.value)" aria-describedby="vendor_code" required>
</div>
    </div>
  
    <div class="col-md-8">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="vendor_name">Vendor Name</span>
  </div>
  <input type="text" class="form-control a_v_name" id="a_v_name" name="a_v_name" aria-describedby="vendor_name" required>
</div>
    </div>
   
  </div>
  <div class="row mt-3">
    <div class="col-md-6">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="address1">Address 1</span>
  </div>
  <input type="text" class="form-control a_add_1" id="a_add_1" name="a_add_1" value="-" aria-describedby="address1">
</div>
    </div>
    <div class="col-md-6">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="address2">Address 2</span>
  </div>
  <input type="text" class="form-control a_add_2" id="a_add_2" name="a_add_2" value="-" aria-describedby="address2">
</div>
    </div>
  </div>
   <div class="row mt-3">
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="cty">City</span>
  </div>
  <input type="text" class="form-control a_city" id="a_city" name="a_city" aria-describedby="cty" required>
</div>
    </div>
    <div class="col-md-4">

    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="ste">State</span>
  </div>
   <select class="form-control" id="a_state" name="a_state" required >
    <?php
    $select_state = "SELECT * FROM state_list";
 $state_result = $mysqli->query($select_state);
 $row_state = mysqli_fetch_assoc($state_result);

do
 {
  if($row_state['id']==33){
    echo '<option value="'.$row_state['id'].'" selected=selected>'.$row_state['state'].'</option>';

  }else
{

   echo '<option value="'.$row_state['id'].'">'.$row_state['state'].'</option>';
}
    

 }while($row_state = mysqli_fetch_assoc($state_result));
 ?>

        </select>
</div>
    </div>
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="p_code">Pincode</span>
  </div>
  <input type="text" class="form-control a_pincode allow_decimal" id="a_pincode" name="a_pincode" aria-describedby="p_code" required>
</div>
    </div>
  </div>

   <div class="row mt-3">
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="mobile_no">Mobile</span>
  </div>
  <input type="text" class="form-control a_mobile allow_decimal " id="a_mobile" name="a_mobile" aria-describedby="mobile_no" required>
</div>
    </div>
    <!-- <div class="col-md-1"></div> -->
    <div class="col-md-8">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="emailadd">Email Address</span>
  </div>
  <input type="text" class="form-control email" id="a_email" name="a_email" aria-describedby="emailadd" required>
</div>
    </div>
  </div>
  <div class="row mt-3">
    <div class="col-md-8">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="gstno">Gst.No</span>
  </div>
  <input type="text" class="form-control a_gst " id="a_gst" name="a_gst" aria-describedby="gstno" required>
</div>
    </div>
     <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="opbal">Opening Bal </span>
  </div>
  <input type="text" class="form-control a_op_bal allow_decimal" id="a_op_bal" name="a_op_bal" value="0" aria-describedby="opbal" required>
</div>
    </div>
  </div>

  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-primary">Save changes</button>
  </div>
  </form>
  </div>
  </div>
</div>



<!---------------------------------------------- Add Model End ----------------------------------------------------------->
<!---------------------------------------------- Edit Model Start ----------------------------------------------------------->


<!-- Modal -->
<div class="modal fade" id="editvendormodal" tabindex="-1" aria-labelledby="editvendormodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
  <div class="modal-content">
   <form name="edit_vendor" id="edit_vendor" enctype="multipart/form-data">
  <div class="modal-header">
    <h5 class="modal-title" id="editvendormodaltitle">Edit Vendor</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>
  <div class="modal-body">
   <div class="row">
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="vendor_code">Vendor Code</span>
  </div>
  <input type="text" class="form-control e_v_code" id="e_v_code" name="e_v_code" readonly  aria-describedby="vendor_code">
  <input type="hidden" name="e_v_id" id="e_v_id" required>
</div>
    </div>
  
    <div class="col-md-8">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="vendor_name">Vendor Name</span>
  </div>
  <input type="text" class="form-control e_v_name" id="e_v_name" name="e_v_name" aria-describedby="vendor_name">
</div>
    </div>
   
  </div>
  <div class="row mt-3">
    <div class="col-md-6">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="address1">Address 1</span>
  </div>
  <input type="text" class="form-control e_add_1" id="e_add_1" name="e_add_1" aria-describedby="address1">
</div>
    </div>
    <div class="col-md-6">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="address2">Address 2</span>
  </div>
  <input type="text" class="form-control e_add_2" id="e_add_2" name="e_add_2" aria-describedby="address2">
</div>
    </div>
  </div>
   <div class="row mt-3">
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="cty">City</span>
  </div>
  <input type="text" class="form-control e_city" id="e_city" name="e_city" aria-describedby="cty">
</div>
    </div>
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="ste">State</span>
  </div>
  <select class="form-control" id="e_state" name="e_state" required >
    <?php
    $select_state = "SELECT * FROM state_list";
 $state_result = $mysqli->query($select_state);
 $row_state = mysqli_fetch_assoc($state_result);

do
 {
  if($row_state['id']==33){
    echo '<option value="'.$row_state['id'].'" selected>'.$row_state['state'].'</option>';

  }else
{

   echo '<option value="'.$row_state['id'].'">'.$row_state['state'].'</option>';
}
    

 }while($row_state = mysqli_fetch_assoc($state_result));
 ?>

        </select>
</div>
    </div>
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="p_code">Pincode</span>
  </div>
  <input type="text" class="form-control e_pincode allow_decimal" id="e_pincode" name="e_pincode" aria-describedby="p_code">
</div>
    </div>
  </div>

   <div class="row mt-3">
    <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="mobile_no">Mobile</span>
  </div>
  <input type="text" class="form-control e_mobile allow_decimal" id="e_mobile" name="e_mobile" aria-describedby="mobile_no">
</div>
    </div>
    <!-- <div class="col-md-1"></div> -->
    <div class="col-md-8">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="emailadd">Email Address</span>
  </div>
  <input type="text" class="form-control email" id="e_email" name="e_email" aria-describedby="emailadd">
</div>
    </div>
  </div>
  <div class="row mt-3">
    <div class="col-md-8">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="gstno">Gst.No</span>
  </div>
  <input type="text" class="form-control e_gst " id="e_gst" name="e_gst" aria-describedby="gstno">
</div>
    </div>
     <div class="col-md-4">
    <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text" id="opbal">Opening Bal </span>
  </div>
  <input type="text" class="form-control e_op_bal allow_decimal" id="e_op_bal" name="e_op_bal" aria-describedby="opbal">
</div>
    </div>
  </div>
 
    
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-primary">Save changes</button>
  </div>
  </form>
  </div>
  </div>
</div>


<!----------------------------------------------------------- editmodelend ------------------------------------------------------>



