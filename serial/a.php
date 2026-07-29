<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
	
<?php

$host = "172.16.224.15";
$port = 4321;

// connect to the port
$fp = fsockopen($host, $port, $errno, $errstr);

// don't die
set_time_limit(0);

// if connection not successfull, display error
if (!$fp)
{
    die("no connection");
}
else
{
    // connection successfull, listen for data (1024 bytes by default)
	ini_set("auto_detect_line_endings", true);
    $a = fgets($fp, 15);
	print_r ($a);

	

	/*list($fat1,$snf1)=explode(',',$a);
	list($fat11,$fat)=explode('=',$fat1);
	list($snf11,$snf)=explode('=',$snf1);
	echo "<br>".$fat;
	echo "<br>".$snf;
	*/

    
}


fclose($fp);
die();
?>

</body>
</html>
