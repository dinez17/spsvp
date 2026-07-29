<!---Add Modal---->
<div class="modal fade" id="addproductmodal" tabindex="-1" aria-labelledby="addproductmodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="add_product" id="add_product" enctype="multipart/form-data">
      <div class="modal-header text-product">
        <h5 class="modal-title " id="addproductmodaltitle">Add Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        
  <div class="row mb-3">
    <label for="p_code" class="col-sm-4 col-form-label">Product Code</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="p_code" id="p_code" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="p_name" class="col-sm-4 col-form-label">Product Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="p_name" id="p_name" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="op_stock" class="col-sm-4 col-form-label">Opening Stock</label>
    <div class="col-sm-8">
      <input type="text" class="form-control allow_decimal" name="op_stock" id="op_stock" required>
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
<div class="modal fade" id="editproductmodal" tabindex="-1" aria-labelledby="editproductmodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
       <form name="edit_product" id="edit_product" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="editproductmodaltitle">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
  <div class="modal-body">
         <div class="row mb-3">
    <label for="e_p_code" class="col-sm-4 col-form-label">Product Code</label>
    <div class="col-sm-8">
      <input type="hidden" class="form-control allow_decimal" name="e_p_id" id="e_p_id" required>
      <input type="text" class="form-control" name="e_p_code" id="e_p_code" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="e_p_name" class="col-sm-4 col-form-label">Product Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="e_p_name" id="e_p_name" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="e_op_stock" class="col-sm-4 col-form-label">Opning Stock</label>
    <div class="col-sm-8">
      <input type="text" class="form-control allow_decimal" name="e_op_stock" id="e_op_stock" required>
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



