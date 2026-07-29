<!---Add Modal---->
<div class="modal fade" id="addrcmodal" tabindex="-1" aria-labelledby="addrcmodalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <form name="add_rc" id="add_route" enctype="multipart/form-data">
      <div class="modal-header text-center">
        <h5 class="modal-title " id="addrcmodaltitle">Add Rate Chart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <div class="row">
           <label class="col-md-1 col-form-label"> RC Code</label>
          <div class="col-md-2"><input type="text" name="rc_code" id="rc_code" class="form-control form-control-sm rc_code" required></div>
          
           <label class="col-md-1 col-form-label text-end" >RC Type</label>
          <div class="col-md-3">
            <select class="form-control form-control-sm" id="rc_type" name="rc_type">
              <option value="1">(FAT+SNF) x Rate</option>
              <option value="2">TS Value x Rate</option>
             
            </select>
          </div>
           <label class="col-md-2 col-form-label text-end " >Center Name</label>
          <div class="col-md-3"> <input list="centers" class="form-control" name="rc_center_code" id="rc_center_code" value="P001-PLANT" readonly required>
      <datalist id="centers">
        <option id="0" value="P001-PLANT">
        <?php
        if($total_center_rows>0)
{
  do
  {
    echo '<option id="'.$row_center['center_code'].'" value="'.$row_center['center_suffix_code'].'-'.$row_center['center_name'].'">';
  }while ($row_center = mysqli_fetch_assoc($center_result));
}
  ?>
  
</datalist></div>
         
        </div>
<table class="table text-center table-sm" >
  <thead>
    <tr>
      <th>S.no</th>
      <th>Ts Min</th>
      <th>Ts Max</th>
      <th>Fat Min</th>
      <th>Fat Max</th>
      <th>Snf Min</th>
      <th>Snf Max</th>
      <th>Rate</th>
    </tr>
  </thead>
  <tbody class="text-center">
   <tr>
     <td>1</td>
      <td><input type="text" value="11.00" name="ts_min_1" id="ts_min_1" class="form-control form-control-sm allow_decimal ts_min_1"></td>
      <td><input type="text" value="11.09" name="ts_max_1" id="ts_max_1" class="form-control form-control-sm allow_decimal ts_max_1"></td>
      <td><input type="text" value="2.00" name="f_min_1" id="f_min_1" class="form-control form-control-sm allow_decimal f_min_1" value=""></td>
      <td><input type="text" value="15.00" name="f_max_1" id="f_max_1" class="form-control form-control-sm allow_decimal f_max_1"></td>
      <td><input type="text" value="7.00" name="snf_min_1" id="snf_min_1" class="form-control form-control-sm allow_decimal snf_min_1"></td>
      <td><input type="text" value="7.29" name="snf_max_1" id="snf_max_1" class="form-control form-control-sm allow_decimal snf_max_1"></td>
      <td><input type="text" value="170" name="rc_rate_1" id="rc_rate_1" class="form-control form-control-sm allow_decimal rc_rate_1"></td>
      </tr>
         <tr>
      <td>2</td>
      <td><input type="text" value="11.10" name="ts_min_2" value="11.30" id="ts_min_2" class="form-control form-control-sm allow_decimal ts_min_2"></td>
      <td><input type="text" value="11.19" name="ts_max_2"   id="ts_max_2" class="form-control form-control-sm allow_decimal ts_max_2"></td>
      <td><input type="text" value="2.00" name="f_min_2" id="f_min_2" class="form-control form-control-sm allow_decimal f_min_2"></td>
      <td><input type="text" value="15.00" name="f_max_2" id="f_max_2" class="form-control form-control-sm allow_decimal f_max_2"></td>
      <td><input type="text" value="7.30" name="snf_min_2" id="snf_min_2" class="form-control form-control-sm allow_decimal snf_min_2"></td>
      <td><input type="text" value="7.99" name="snf_max_2" id="snf_max_2" class="form-control form-control-sm allow_decimal snf_max_2"></td>
      <td><input type="text" value="178" name="rc_rate_2" id="rc_rate_2" class="form-control form-control-sm allow_decimal rc_rate_2"></td>
      </tr>
      <tr>
      <td>3</td>
      <td><input type="text" value="11.20" name="ts_min_3" id="ts_min_3" class="form-control form-control-sm allow_decimal ts_min_3"></td>
      <td><input type="text" value="11.29" name="ts_max_3" id="ts_max_3" class="form-control form-control-sm allow_decimal ts_max_3"></td>
      <td><input type="text" value="2.00" name="f_min_3" id="f_min_3" class="form-control form-control-sm allow_decimal f_min_3"></td>
      <td><input type="text" value="15.00" name="f_max_3" id="f_max_3" class="form-control form-control-sm allow_decimal f_max_3"></td>
      <td><input type="text" value="8.00" name="snf_min_3" id="snf_min_3" class="form-control form-control-sm allow_decimal snf_min_3"></td>
      <td><input type="text" value="14.99"  name="snf_max_3" id="snf_max_3" class="form-control form-control-sm allow_decimal snf_max_3"></td>
      <td><input type="text" value="196" name="rc_rate_3" id="rc_rate_3" class="form-control form-control-sm allow_decimal rc_rate_3"></td>
      </tr>
      <tr>
      <td>4</td>
      <td><input type="text" value="11.30" name="ts_min_4" id="ts_min_4" class="form-control form-control-sm allow_decimal ts_min_4"></td>
      <td><input type="text" value="11.39" name="ts_max_4" id="ts_max_4" class="form-control form-control-sm allow_decimal ts_max_4"></td>
      <td><input type="text" value="2.00" name="f_min_4" id="f_min_4" class="form-control form-control-sm allow_decimal f_min_4"></td>
      <td><input type="text" value="15.00" name="f_max_4" id="f_max_4" class="form-control form-control-sm allow_decimal f_max_4"></td>
      <td><input type="text" value="15.00" name="snf_min_4" id="snf_min_4" class="form-control form-control-sm allow_decimal snf_min_4"></td>
      <td><input type="text"value="24.99" name="snf_max_4" id="snf_max_4" class="form-control form-control-sm allow_decimal snf_max_4"></td>
      <td><input type="text" value="199" name="rc_rate_4" id="rc_rate_4" class="form-control form-control-sm allow_decimal rc_rate_4"></td>
      </tr>

<tr>
  <td>5</td>
      <td><input type="text" value="11.40" name="ts_min_5" id="ts_min_5" class="form-control form-control-sm allow_decimal ts_min_5"></td>
      <td><input type="text" value="11.49" name="ts_max_5" id="ts_max_5" class="form-control form-control-sm allow_decimal ts_max_5"></td>
      <td><input type="text" value="2.00" name="f_min_5" id="f_min_5" class="form-control form-control-sm allow_decimal f_min_5"></td>
      <td><input type="text" value="15.00" name="f_max_5" id="f_max_5" class="form-control form-control-sm allow_decimal f_max_5"></td>
      <td><input type="text" value="25.00" name="snf_min_5" id="snf_min_5" class="form-control form-control-sm allow_decimal snf_min_5"></td>
      <td><input type="text" value="35.99" name="snf_max_5" id="snf_max_5" class="form-control form-control-sm allow_decimal snf_max_5"></td>
      <td><input type="text" value="199" name="rc_rate_5" id="rc_rate_5" class="form-control form-control-sm allow_decimal rc_rate_5"></td>
      </tr>
      <tr>
  <td>6</td>
      <td><input type="text" value="11.50" name="ts_min_6" id="ts_min_6" class="form-control form-control-sm allow_decimal ts_min_6"></td>
      <td><input type="text" value="11.59" name="ts_max_6" id="ts_max_6" class="form-control form-control-sm allow_decimal ts_max_6"></td>
      <td><input type="text" value="2.00" name="f_min_6" id="f_min_6" class="form-control form-control-sm allow_decimal f_min_6"></td>
      <td><input type="text" value="15.00" name="f_max_6" id="f_max_6" class="form-control form-control-sm allow_decimal f_max_6"></td>
      <td><input type="text" value="36.00" name="snf_min_6" id="snf_min_6" class="form-control form-control-sm allow_decimal snf_min_6"></td>
      <td><input type="text" value="39.99" name="snf_max_6" id="snf_max_6" class="form-control form-control-sm allow_decimal snf_max_6"></td>
      <td><input type="text" value="199" name="rc_rate_6" id="rc_rate_6" class="form-control form-control-sm allow_decimal rc_rate_6"></td>
      </tr>
     <tr>
  <td>7</td>
      <td><input type="text" value="11.60" name="ts_min_7" id="ts_min_7" class="form-control form-control-sm allow_decimal ts_min_7"></td>
      <td><input type="text" value="11.69" name="ts_max_7" id="ts_max_7" class="form-control form-control-sm allow_decimal ts_max_7"></td>
      <td><input type="text" value="2.00" name="f_min_7" id="f_min_7" class="form-control form-control-sm allow_decimal f_min_7"></td>
      <td><input type="text" value="16.00" name="f_max_7" id="f_max_7" class="form-control form-control-sm allow_decimal f_max_7"></td>
      <td><input type="text" value="40.00" name="snf_min_7" id="snf_min_7" class="form-control form-control-sm allow_decimal snf_min_7"></td>
      <td><input type="text" value="44.99" name="snf_max_7" id="snf_max_7" class="form-control form-control-sm allow_decimal snf_max_7"></td>
      <td><input type="text" value="199" name="rc_rate_7" id="rc_rate_7" class="form-control form-control-sm allow_decimal rc_rate_7"></td>
      </tr> 
      <tr>
  <td>8</td>
      <td><input type="text" value="11.70" name="ts_min_8" id="ts_min_8" class="form-control form-control-sm allow_decimal ts_min_8"></td>
      <td><input type="text" value="11.79" name="ts_max_8" id="ts_max_8" class="form-control form-control-sm allow_decimal ts_max_8"></td>
      <td><input type="text" value="2.00" name="f_min_8" id="f_min_8" class="form-control form-control-sm allow_decimal f_min_8"></td>
      <td><input type="text" value="17.00" name="f_max_8" id="f_max_8" class="form-control form-control-sm allow_decimal f_max_8"></td>
      <td><input type="text" value="45.00" name="snf_min_8" id="snf_min_8" class="form-control form-control-sm allow_decimal snf_min_8"></td>
      <td><input type="text" value="49.99" name="snf_max_8" id="snf_max_8" class="form-control form-control-sm allow_decimal snf_max_8"></td>
      <td><input type="text" value="199" name="rc_rate_8" id="rc_rate_8" class="form-control form-control-sm allow_decimal rc_rate_8"></td>
      </tr>
      <tr>
  <td>9</td>
      <td><input type="text" value="11.80" name="ts_min_9" id="ts_min_9" class="form-control form-control-sm allow_decimal ts_min_9"></td>
      <td><input type="text" value="11.89" name="ts_max_9" id="ts_max_9" class="form-control form-control-sm allow_decimal ts_max_9"></td>
      <td><input type="text" value="2.00" name="f_min_9" id="f_min_9" class="form-control form-control-sm allow_decimal f_min_9"></td>
      <td><input type="text" value="18.00" name="f_max_9" id="f_max_9" class="form-control form-control-sm allow_decimal f_max_9"></td>
      <td><input type="text" value="50.00" name="snf_min_9" id="snf_min_9" class="form-control form-control-sm allow_decimal snf_min_9"></td>
      <td><input type="text" value="54.99" name="snf_max_9" id="snf_max_9" class="form-control form-control-sm allow_decimal snf_max_9"></td>
      <td><input type="text" value="199" name="rc_rate_9" id="rc_rate_9" class="form-control form-control-sm allow_decimal rc_rate_9"></td>
      </tr><tr>
        <td>10</td>
      <td><input type="text" value="11.90" name="ts_min_10" id="ts_min_10" class="form-control form-control-sm allow_decimal ts_min_10"></td>
      <td><input type="text" value="13.00" name="ts_max_10" id="ts_max_10" class="form-control form-control-sm allow_decimal ts_max_10"></td>
      <td><input type="text" value="2.00" name="f_min_10" id="f_min_10" class="form-control form-control-sm allow_decimal f_min_10"></td>
      <td><input type="text" value="19.00" name="f_max_10" id="f_max_10" class="form-control form-control-sm allow_decimal f_max_10"></td>
      <td><input type="text" value="55.00" name="snf_min_10" id="snf_min_10" class="form-control form-control-sm allow_decimal snf_min_10"></td>
      <td><input type="text" value="70.00" name="snf_max_10" id="snf_max_10" class="form-control form-control-sm allow_decimal snf_max_10"></td>
      <td><input type="text" value="199" name="rc_rate_10" id="rc_rate_10" class="form-control form-control-sm allow_decimal rc_rate_10"></td>
      </tr><tr>
      <td>11</td>
      <td><input type="text" value="11.90" name="ts_min_11" id="ts_min_11" class="form-control form-control-sm allow_decimal ts_min_11"></td>
      <td><input type="text" value="13.00" name="ts_max_11" id="ts_max_11" class="form-control form-control-sm allow_decimal ts_max_11"></td>
      <td><input type="text" value="2.00" name="f_min_11" id="f_min_11" class="form-control form-control-sm allow_decimal f_min_11"></td>
      <td><input type="text" value="19.00" name="f_max_11" id="f_max_11" class="form-control form-control-sm allow_decimal f_max_11"></td>
      <td><input type="text" value="55.00" name="snf_min_11" id="snf_min_11" class="form-control form-control-sm allow_decimal snf_min_11"></td>
      <td><input type="text" value="70.00" name="snf_max_11" id="snf_max_11" class="form-control form-control-sm allow_decimal snf_max_11"></td>
      <td><input type="text" value="199" name="rc_rate_11" id="rc_rate_11" class="form-control form-control-sm allow_decimal rc_rate_11"></td>
      </tr><tr>
      <td>12</td>
      <td><input type="text" value="11.90" name="ts_min_12" id="ts_min_12" class="form-control form-control-sm allow_decimal ts_min_12"></td>
      <td><input type="text" value="13.00" name="ts_max_12" id="ts_max_12" class="form-control form-control-sm allow_decimal ts_max_12"></td>
      <td><input type="text" value="2.00" name="f_min_12" id="f_min_12" class="form-control form-control-sm allow_decimal f_min_12"></td>
      <td><input type="text" value="19.00" name="f_max_12" id="f_max_12" class="form-control form-control-sm allow_decimal f_max_12"></td>
      <td><input type="text" value="55.00" name="snf_min_12" id="snf_min_12" class="form-control form-control-sm allow_decimal snf_min_12"></td>
      <td><input type="text" value="70.00" name="snf_max_12" id="snf_max_12" class="form-control form-control-sm allow_decimal snf_max_12"></td>
      <td><input type="text" value="199" name="rc_rate_12" id="rc_rate_12" class="form-control form-control-sm allow_decimal rc_rate_12"></td>
      </tr><tr>
      <td>13</td>
      <td><input type="text" value="11.90" name="ts_min_13" id="ts_min_13" class="form-control form-control-sm allow_decimal ts_min_13"></td>
      <td><input type="text" value="13.00" name="ts_max_13" id="ts_max_13" class="form-control form-control-sm allow_decimal ts_max_13"></td>
      <td><input type="text" value="2.00" name="f_min_13" id="f_min_13" class="form-control form-control-sm allow_decimal f_min_13"></td>
      <td><input type="text" value="19.00" name="f_max_13" id="f_max_13" class="form-control form-control-sm allow_decimal f_max_13"></td>
      <td><input type="text" value="55.00" name="snf_min_13" id="snf_min_13" class="form-control form-control-sm allow_decimal snf_min_13"></td>
      <td><input type="text" value="70.00" name="snf_max_13" id="snf_max_13" class="form-control form-control-sm allow_decimal snf_max_13"></td>
      <td><input type="text" value="199" name="rc_rate_13" id="rc_rate_13" class="form-control form-control-sm allow_decimal rc_rate_13"></td>
      </tr><tr>
      <td>14</td>
      <td><input type="text" value="11.90" name="ts_min_14" id="ts_min_14" class="form-control form-control-sm allow_decimal ts_min_14"></td>
      <td><input type="text" value="13.00" name="ts_max_14" id="ts_max_14" class="form-control form-control-sm allow_decimal ts_max_14"></td>
      <td><input type="text" value="2.00" name="f_min_14" id="f_min_14" class="form-control form-control-sm allow_decimal f_min_14"></td>
      <td><input type="text" value="19.00" name="f_max_14" id="f_max_14" class="form-control form-control-sm allow_decimal f_max_14"></td>
      <td><input type="text" value="55.00" name="snf_min_14" id="snf_min_14" class="form-control form-control-sm allow_decimal snf_min_14"></td>
      <td><input type="text" value="70.00" name="snf_max_14" id="snf_max_14" class="form-control form-control-sm allow_decimal snf_max_14"></td>
      <td><input type="text" value="199" name="rc_rate_14" id="rc_rate_14" class="form-control form-control-sm allow_decimal rc_rate_14"></td>
      </tr><tr>
      <td>15</td>
      <td><input type="text" value="11.90" name="ts_min_15" id="ts_min_15" class="form-control form-control-sm allow_decimal ts_min_15"></td>
      <td><input type="text" value="13.00" name="ts_max_15" id="ts_max_15" class="form-control form-control-sm allow_decimal ts_max_15"></td>
      <td><input type="text" value="2.00" name="f_min_15" id="f_min_15" class="form-control form-control-sm allow_decimal f_min_15"></td>
      <td><input type="text" value="19.00" name="f_max_15" id="f_max_15" class="form-control form-control-sm allow_decimal f_max_15"></td>
      <td><input type="text" value="55.00" name="snf_min_15" id="snf_min_15" class="form-control form-control-sm allow_decimal snf_min_15"></td>
      <td><input type="text" value="70.00" name="snf_max_15" id="snf_max_15" class="form-control form-control-sm allow_decimal snf_max_15"></td>
      <td><input type="text" value="199" name="rc_rate_15" id="rc_rate_15" class="form-control form-control-sm allow_decimal rc_rate_15"></td>
      </tr>
      <tr>
      <td colspan="2">Baffalo Milk Rate</td>
      <td><input type="text" value="9.00" name="bm_rate" id="bm_rate" class="form-control form-control-sm allow_decimal bm_rate"></td>
      <td>Sour Milk Rate</td>
      <td><input type="text" value="15.00" name="sm_rate" id="sm_rate" class="form-control form-control-sm allow_decimal sm_rate"></td>
      <td>Incentive</td>
      <td>
        <div class="input-group input-group-sm mb-3">
  <span class="input-group-text" id="basic-addon1">CM</span>
  <input type="text" class="form-control" value="0.00" name="cm_inc" id="cm_inc" aria-label="CM Inc" aria-describedby="cm-inc">
</div>
      </td>
      <td>
        <div class="input-group input-group-sm mb-3">
  <span class="input-group-text" id="basic-addon1">BM</span>
  <input type="text" class="form-control" value="0.00" name="bm_inc" id="bm_inc" aria-label="BM Inc" aria-describedby="bm-inc">
</div>
      </td>
      </tr>
      <tr>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td> </td>
      <td></td>
      <td><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></td>
      <td><button type="submit" class="btn btn-primary">Save changes</button></td>
      </tr>

  </tbody>
  
</table>        
  
      </div>
     
      </form>
    </div>
  </div>
</div>



<!---------------------------------------------- Add Model End ----------------------------------------------------------->



