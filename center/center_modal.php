<!---Add Modal---->
<div class="modal fade" id="addcentermodal" tabindex="-1" aria-labelledby="addcentermodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="add_center" id="add_center" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title " id="addcentermodaltitle">Add Center</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        
  <div class="row mb-3">
    <label for="c_code" class="col-sm-4 col-form-label">Center Code</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="c_code" id="c_code" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="c_name" class="col-sm-4 col-form-label">Center Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="c_name" id="c_name" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="c_conv_value" class="col-sm-4 col-form-label">Milk Conversion</label>
    <div class="col-sm-8">
      <input type="text" class="form-control allow_decimal" name="c_conv_value" id="c_conv_value" required>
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
<div class="modal fade" id="editcentermodal" tabindex="-1" aria-labelledby="editcentermodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
       <form name="edit_center" id="edit_center" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="editcentermodaltitle">Edit Center</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
  <div class="modal-body">
         <div class="row mb-3">
    <label for="e_c_code" class="col-sm-4 col-form-label">Center Code</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control allow_decimal" name="e_c_id" id="e_c_id" required>
      <input type="text" class="form-control" name="e_c_code" id="e_c_code" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="e_c_name" class="col-sm-4 col-form-label">Center Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="e_c_name" id="e_c_name" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="e_c_conv_value" class="col-sm-4 col-form-label">Milk Conversion</label>
    <div class="col-sm-8">
      <input type="text" class="form-control allow_decimal" name="e_c_conv_value" id="e_c_conv_value" required>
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



