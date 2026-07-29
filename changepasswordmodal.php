

<!-- Modal -->
<div class="modal fade" id="loginchangepasswordModal" tabindex="-1" aria-labelledby="changepasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="login_change_password" id="login_change_password" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="form-group row">
          <div class="col-md-6"><label class="col-form-label">Old Password</label></div>
          <div class="col-md-6"> 
            <input type="hidden" name="loginid" id="loginid" class="form-control form-control-sm" value="<?php echo $_SESSION['mp_userid']; ?>" required>
            <input type="text" name="oldpass" id="oldpass" class="form-control form-control-sm" required></div>
        </div>
        <div class="form-group row">
          <div class="col-md-6"><label class="col-form-label">New Password</label></div>
          <div class="col-md-6"> <input type="text" name="newpass" id="newpass" class="form-control form-control-sm" required></div>
        </div>
        <div class="form-group row">
          <div class="col-md-6"><label class="col-form-label">Confirm Password</label></div>
          <div class="col-md-6"> <input type="text" name="newpass1" id="newpass1" class="form-control form-control-sm" required></div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id="changepass">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="sessionModal" tabindex="-1" aria-labelledby="sessionModalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      
    </div>
  </div>
</div>

