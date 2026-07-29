<?php
include("controller_db/controller_db.php");

$select_state = "SELECT * FROM state_list";
 $state_result = $mysqli->query($select_state);
 $row_state = mysqli_fetch_assoc($state_result);

 do
 {
$stateid[]=$row_state['id'];
$statename[] = $row_state['state'];
 }while($row_state = mysqli_fetch_assoc($state_result));


 foreach ($stateid as $key => $value) {
        echo "<option value='".$statename[$key]."'";

        echo 'selected="selected"';
      
        echo ">".$statename[$key]."</option>";
      }
?>