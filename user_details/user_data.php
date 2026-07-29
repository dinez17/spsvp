<?php 
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';
$comp_code = $_SESSION['mp_usercomp'];

switch ($_POST['userquerytype']) {
case 'getcenteruser':
$result_center_user = "SELECT
  *
FROM dbo.center_user_details
WHERE center_user_details.user_comp_code = $comp_code AND user_status = 'ACTIVE'
";
                            $center_user_result = $mysqli->query($result_center_user); 
                            $row_center_user = mysqli_fetch_assoc($center_user_result);
                $total_center_user_rows = mysqli_num_rows($center_user_result);
                if($total_center_user_rows>0)
                {
                	do{
                		 echo '<tr>
                <td id="uname-'.$row_center_user['user_id'].'">'.$row_center_user['user_uname'].'</td>
                <td>P001-PLANT</td>';
                echo "<td><button type='button' class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#editusermodal' onclick='u_pass_change(".$row_center_user['user_id'].")'>Edit Password</button>
  <button type='button' class='btn btn-danger btn-sm'  onclick='u_delete(".$row_center_user['user_id'].")'>Delete</button>
  </td>";
                
            echo '</tr>';
                		 }while ($row_center_user = mysqli_fetch_assoc($center_user_result));
}
                	
        
break;


case 'insert_user':

$c_value=$_POST['c_value'];
$c_id=$_POST['c_id'];
$a_user_name=$_POST['a_user_name'];
$a_user_pass=$_POST['a_user_pass'];

$user_insert = "INSERT INTO center_user_details(user_uname,user_upass,user_center_code,user_comp_code) VALUES ('$a_user_name','$a_user_pass',$c_id,".$_SESSION["mp_usercomp"].")";
$user_insert_result = $mysqli->query($user_insert);
  break;

case 'insert_comp_user':

$a_user_name=$_POST['a_user_uname'];
$a_user_pass=$_POST['a_user_pass'];
$a_user_fname=$_POST['a_user_fname'];
$a_user_role=$_POST['a_user_role'];

$comp_user_insert = "INSERT INTO company_user_details(user_uname,user_upass,user_fname, user_role,user_comp_code) VALUES ('$a_user_name','$a_user_pass','$a_user_fname',$a_user_role,".$_SESSION["mp_usercomp"].")";
$comp_user_insert_result = $mysqli->query($comp_user_insert);
  break;

case 'compuserexist':
$uname = $_POST['user'];
$result_user = "SELECT user_id FROM company_user_details WHERE user_uname = '$uname' AND user_comp_code = $comp_code";
                            $user_result = $mysqli->query($result_user);
                            $row_user = mysqli_fetch_assoc($user_result);
                $total_user_rows = mysqli_num_rows($user_result);
                echo $total_user_rows;
break;

case 'centeruserexist':
$uname = $_POST['user'];
$result_user = "SELECT user_id FROM center_user_details WHERE user_uname = '$uname' AND user_comp_code = $comp_code";
                            $user_result = $mysqli->query($result_user);
                            $row_user = mysqli_fetch_assoc($user_result);
                $total_user_rows = mysqli_num_rows($user_result);
                echo $total_user_rows;
break;


case 'getcompuser':
$result_user = "SELECT * FROM company_user_details WHERE user_comp_code = $comp_code AND user_status = 'ACTIVE'";
                            $user_result = $mysqli->query($result_user);
                            $row_user = mysqli_fetch_assoc($user_result);
                $total_user_rows = mysqli_num_rows($user_result);
                if($total_user_rows>0)
                {
                	do{
                    if($row_user['user_uname']<>"dinez17"
                      &&$row_user['user_uname']<>"dinez17_vp"
                    &&$row_user['user_uname']<>"dinez17_us"
                      &&$row_user['user_uname']<>"dinez17_am"
                  )
                    {
                		switch ($row_user['user_role']) {
                			case '1':
                				$role = "Admin";
                				break;
                				case '2':
                				$role = "Manager";
                				break;
                				case '3':
                				$role = "Supervisor";
                				break;
                				case '4':
                				$role = "Reception Entry";
                				break;
                				case '5':
                				$role = "Lab Entry";
                				break;
                		}
                		 echo '<tr>
                <td id="uname-'.$row_user['user_id'].'">'.$row_user['user_uname'].'</td>
                <td>'.$row_user['user_fname'].'</td>
                <td>'.$role.'</td>';
                if($row_user['user_id']==$_SESSION["mp_userid"])
                {
                echo "<td><button type='button' class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#editusermodal' onclick='u_pass_change(".$row_user['user_id'].")'>Edit Password</button></td>";
              }
              else
              {
                echo "<td><button type='button' class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#editusermodal' onclick='u_pass_change(".$row_user['user_id'].")'>Edit Password</button>";
                echo "<button type='button' class='btn btn-danger btn-sm ms-2'  onclick='u_delete(".$row_user['user_id'].")'>Delete</button>
  </td>";
}
            echo '</tr>';
          }
                		 }while ($row_user = mysqli_fetch_assoc($user_result));
}
                    
break;


case 'comp_change_pass':
$user_id = $_POST['user_id'];
$upassword = $_POST['upassword'];
$comp_user_pass_change = "UPDATE company_user_details SET user_upass = '$upassword' WHERE user_id = $user_id AND user_comp_code = ".$_SESSION["mp_usercomp"];
$comp_user_pass_change_result = $mysqli->query($comp_user_pass_change);
  break;

  case 'center_change_pass':
$user_id = $_POST['user_id'];
$upassword = $_POST['upassword'];
$center_user_pass_change = "UPDATE center_user_details SET user_upass = '$upassword' WHERE user_id = $user_id AND user_comp_code = ".$_SESSION["mp_usercomp"];
$center_user_pass_change_result = $mysqli->query($center_user_pass_change);
  break;

  case 'comp_delete_user':
$user_id = $_POST['user_id'];
$comp_user_delete = "UPDATE company_user_details SET user_status = 'INACTIVE' WHERE user_id = $user_id AND user_comp_code = ".$_SESSION["mp_usercomp"];
$comp_user_pass_change_result = $mysqli->query($comp_user_delete);
  break;

  case 'center_delete_user':
$user_id = $_POST['user_id'];
$center_user_delete = "UPDATE center_user_details SET user_status = 'INACTIVE' WHERE user_id = $user_id AND user_comp_code = ".$_SESSION["mp_usercomp"];
$center_user_pass_change_result = $mysqli->query($center_user_delete);
  break;

  case 'profile_update':

$value = $_POST['value'];
$id = $_POST['id'];
$comp_user_profile_update = "UPDATE company_user_details SET ".$id." = '$value' WHERE user_id = ".$_SESSION["mp_userid"]." AND user_comp_code = $comp_code";
$comp_user_profile_update_result = $mysqli->query($comp_user_profile_update);
  break;

   case 'change_user_pass':

$password = $_POST['pass1'];

$comp_user_profile_update = "UPDATE company_user_details SET user_upass = '$password' WHERE user_id = ".$_SESSION["mp_userid"]." AND user_comp_code = $comp_code";
$comp_user_profile_update_result = $mysqli->query($comp_user_profile_update);
$_SESSION["mp_password"] = $password;
  break;
}


?>
      