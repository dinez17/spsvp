<!---Add Modal---->
<div class="modal fade" id="addroutemodal" tabindex="-1" aria-labelledby="addroutemodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="add_route" id="add_route" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title " id="addroutemodaltitle">Add Route</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        
  <div class="row mb-3">
    <label for="r_code" class="col-sm-4 col-form-label">Route Code</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="r_code" id="r_code" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="r_name" class="col-sm-4 col-form-label">Route Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="r_name" id="r_name" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="r_c_id" class="col-sm-4 col-form-label">Center Name</label>
    <div class="col-sm-8">
      <input list="centers" class="form-control" name="r_c_id" id="r_c_id" required value="P001-PLANT" readonly>
      <datalist id="centers">
        <option selected id="0" value="P001-PLANT">
        <?php
        if($total_center_rows>0)
{
  do
  {
    echo '<option id="'.$row_center['center_code'].'" value="'.$row_center['center_suffix_code'].'-'.$row_center['center_name'].'">';
  }while ($row_center = mysqli_fetch_assoc($center_result));
}
  ?>
</datalist>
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
<div class="modal fade" id="editroutemodal" tabindex="-1" aria-labelledby="editroutemodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
       <form name="edit_center" id="edit_route" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="editroutemodaltitle">Edit Route</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
  <div class="modal-body">
         <div class="row mb-3">
    <label for="e_r_code" class="col-sm-4 col-form-label">Route Code</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control allow_decimal" name="e_r_id" id="e_r_id" required>
      <input type="text" class="form-control" name="e_r_code" id="e_r_code" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="e_r_name" class="col-sm-4 col-form-label">Route Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="e_r_name" id="e_r_name" required>
      <input type="hidden" class="form-control allow_decimal" name="e_r_c_id" id="e_r_c_id" required>
    </div>
  </div>
  
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Save changes</button>
      </div>
    </form>
    </div>
  </div>
</div>


<!----------------------------------------------------------- editmodelend ------------------------------------------------------>



