

<!-- Modal -->


<div class="modal fade" id="advance_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="advance_form " id="advance_form" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Agent Loan Detiles</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <div class="row mb-3">
          <div class="col-md-6 "><label for="l_acode">Agent Code</label></div>
          <div class="col-md-6"><input type="text" name="l_acode" id="l_acode" class="l_acode form-control form-control-sm">
            <input type="hidden" name="l_c_id" id="l_c_id" class="l_c_id">
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6 "><label for="l_aname">Agent Name</label></div>
          <div class="col-md-6"><input type="text" name="l_aname" id="l_aname" class="l_aname form-control form-control-sm"></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><label for="prev_loan">Outstanding Loan</label></div>
          <div class="col-md-6"><input type="text" name="prev_loan" id="prev_loan" class="prev_loan form-control form-control-sm" readonly></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><label for="prev_loan">Loan DATE</label></div>
          <div class="col-md-6"><input type="date" name="loan_date" id="loan_date" class="loan_date form-control form-control-sm" format="DD/MM/YYYY" step="1" max="5" value="<?php echo $date_disable;?>" required ></div>
        </div>
     
        <div class="row mb-3">
          <div class="col-md-6"><label for="new_loan">New Loan</label></div>
          <div class="col-md-6"><input type="text" name="new_loan" id="new_loan" class="new_loan form-control form-control-sm"></div>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Save changes</button>
      </div>
</form>
    </div>
  </div>
</div>


<div class="modal fade" id="emi_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="emi_form" id="emi_form" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Agent Loan Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <div class="row mb-3">
          <div class="col-md-6 "><label for="emi_acode">Agent Code</label></div>
          <div class="col-md-6"><input type="text" name="e_acode" id="e_acode" class="e_acode form-control  form-control-sm "></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6 "><label for="emi_aname">Agent Name</label></div>
          <div class="col-md-6"><input type="text" name="e_aname" id="e_aname" class="e_aname form-control form-control-sm "></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><label for="emi">EMI AMOUNT</label></div>
          <div class="col-md-6"><input type="hidden" name="emi_center_id" id="emi_center_id" class="emi_center_id form-control form-control-sm "><input type="text" name="emi_amt" id="emi_amt" class="emi_amt form-control form-control-sm "></div>
        </div>
     
       
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="adj_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form name="adj_form" id="adj_form" enctype="multipart/form-data"> 
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Agent Loan Detiles</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="row mb-3">
          <div class="col-md-6 "><label for="a_acode">Agent Code</label></div>
          <div class="col-md-6"><input type="text" name="a_acode" id="a_acode" class="l_acode form-control  form-control-sm "></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6 "><label for="a_aname">Agent Name</label></div>
          <div class="col-md-6"><input type="text" name="a_aname" id="a_aname" class="l_aname form-control form-control-sm"></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><label for="a_prev_loan">Prev Outstanding </label></div>
          <div class="col-md-6"><input type="text" name="a_prev_loan" id="a_prev_loan" class="prev_loan form-control form-control-sm"></div>
        </div>
     
        <div class="row mb-3">
          <div class="col-md-6"><label for="adj_loan">Adjust Loan</label></div>
          <div class="col-md-6"><input type="text" name="adj_loan" id="adj_loan" class="adj_loan form-control form-control-sm">
          <input type="hidden" name="a_c_id" id="a_c_id" class="a_c_id">
        </div>
        </div>
      </div>
         
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Save changes</button>
      </div>
      </form>
    </div>
      </div>
  </div>
</div>