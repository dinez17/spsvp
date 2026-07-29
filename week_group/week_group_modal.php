  <?php
    $d1 = date('Y-m-d',strtotime('Sunday this week'));
    $d2 = date('Y-m-d',strtotime('next saturday'));
    
    ?>
    <!---Add Modal---->
<div class="modal fade" id="addwgmodal" tabindex="-1" aria-labelledby="addwgmodalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <form name="add_weekgroup" id="add_weekgroup" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title " id="addcentermodaltitle">Add Weekgroup</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        
  <div class="row mb-3">
    <div class="col-md-6"><label for="w_s_date" class=" col-form-label">Starting Date</label></div>
    
    <div class="col-md-6">
      <input type="date" class="form-control" name="w_s_date" id="w_s_date" value="<?php echo $d1;?>" required >
    </div>
  </div>
  <div class="row mb-3">
   
    <div class="col-md-6"><label for="w_e_date" class=" col-form-label">End Date</label></div>
    
    <div class="col-md-6">
      <input type="date" class="form-control" name="w_e_date" id="w_e_date" value="<?php echo $d2;?>" required >
    </div>
  </div>
  
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal" >Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>



<!---------------------------------------------- Add Model End ----------------------------------------------------------->
<!---------------------------------------------- Edit Model Start ----------------------------------------------------------->


<!----------------------------------------------------------- editmodelend ------------------------------------------------------>



