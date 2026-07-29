<?php
$page_id = 999;
include("../controller_db/controller_db.php");
  session_start();
$comp_code = $_SESSION["mp_usercomp"];

switch ($_POST['dequerytype']) {
      
        case 'get_agent':
        $a_code = $_POST['a_code'];
   

        $result_agent = "SELECT
  agent_details.agent_name
 ,agent_details.agent_route_id
 ,route_details.route_name
FROM agent_details
INNER JOIN route_details
  ON agent_details.agent_route_id = route_details.route_id
 WHERE agent_code = $a_code AND agent_center_id = 0 AND agent_status = 'ACTIVE' AND agent_comp_id = $comp_code";
                            $agent_result = $mysqli->query($result_agent);
                            $row_agent = mysqli_fetch_assoc($agent_result);
                $total_agent_rows = mysqli_num_rows($agent_result);
                if($total_agent_rows>0)
                {
                  echo $row_agent['agent_name'].'-'.$row_agent['agent_route_id'].'-'.$row_agent['route_name'];
                }
                else
                {
                  echo "-";
                }
        break;
          case 'get_fat_snf':
          $analyzer = $_POST['analyzer_no'];
$scaleip = "SELECT * FROM ip_data WHERE comp_id = ".$_SESSION["mp_usercomp"];
                            $scale_ip_result = $mysqli->query($scaleip);
                            $row_scaleip = mysqli_fetch_assoc($scale_ip_result);
                $total_scale_ip = mysqli_num_rows($scale_ip_result);
if($analyzer==1)
{
                    $host = $row_scaleip['analyzer1_ip'];
$port = $row_scaleip['analyzer1_port'];

}
else
{
                    $host = $row_scaleip['analyzer2_ip'];
$port = $row_scaleip['analyzer2_port'];

}

                    // connect to the port
                    $fp = fsockopen($host, $port, $errno, $errstr);

                    // don't die
                    set_time_limit(0);

                    // if connection not successfull, display error
                    if (!$fp)
                    {
                        die("no connection");
                        $a=000000000;
                    }
                    else
                    {
                        // connection successfull, listen for data (1024 bytes by default)
                      ini_set("auto_detect_line_endings", true);
                      $a = fgets($fp, 200);
                        $fs = explode("(",$a);

                        $a = $fs[count($fs) - 2];
                    }
                    fclose($fp);
                    
                      echo (substr($a, 0,4)/100).'-'.(floatval(substr($a, 4,4)/100)).'-('.$a;
          break;
      }
?>