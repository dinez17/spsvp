<!---Add Modal---->
<div class="modal fade" id="addusermodal" tabindex="-1" aria-labelledby="addusermodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="add_user" id="add_user" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title text-center " id="addusermodaltitle">Add User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body"> 
  <div class="row mb-3">
    <label for="a_user_name" class="col-sm-4 col-form-label">User Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="a_user_name" id="a_user_name" onchange="check_user_exist(this.value)" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="a_user_pass" class="col-sm-4 col-form-label">Password</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="a_user_pass" id="a_user_pass" required>
    </div>
  </div> 
   <div class="row mb-3">
   <label for="a_center_name" class="col-sm-4 col-form-label">Center Name</label>
    <div class="col-sm-8">
      <input list='centers' class="form-control" name="a_center_name" id="a_center_name" required>
      <datalist id="centers">
      
      </datalist>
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



<!---------------------------------------------- Add Model End ----------------------------------------------------------->
<!-------------------------------------- Add company User ----------------------------------------------------------->



<!-- Modal -->
<div class="modal fade" id="usermodal" tabindex="-1" aria-labelledby="usermodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="user_form" id="user_form" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title text-center " id="cmpusermodaltitle">Add User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        
  <div class="row mb-3">
    <label for="user_fname" class="col-sm-4 col-form-label">First Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="user_fname" id="user_fname" required>
    </div>
  </div>
 
  <div class="row mb-3">
    <label for="user_name" class="col-sm-4 col-form-label">User Name</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="user_name" id="user_name" onchange="check_user_exist(this.value)" required>
    </div>
  </div>
  <div class="row mb-3">
    <label for="user_pass" class="col-sm-4 col-form-label">Password</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="user_pass" id="user_pass" required>
    </div>
  </div> 
   <div class="row mb-3">
    <label for="user_role" class="col-sm-4 col-form-label">Role</label>
    <div class="col-sm-8">
      
   <select class="form-control " id="user_role" name="user_role">
    <option value="2">Manager</option>
    <option value="3">Supervisor</option>
    <option value="4">Reception Entry</option>
    <option value="5">Lab Entry</option>
    <option value="6">Billing</option>
  </select>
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









<!--------------------------------- editmodelend------------------------------------>



<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal fade" id="editusermodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <form name="form_change_pass" id="form_change_pass" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title text-center" id="editModeltitle">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <div class="input-group mb-3">
  <span class="input-group-text" id="basic-addon1">New Password</span>
  <input type="password" class="form-control" name="change_pass" id="change_pass" placeholder="New Password" aria-label="change_pass" aria-describedby="basic-addon1" required>
  <input type="hidden" name="change_pass_id" id="change_pass_id" class="change_pass_id">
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
