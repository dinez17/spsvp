<?php error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
include("../controller_db/controller_db.php");
 ?>

<?php 
date_default_timezone_set('Asia/Kolkata'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$colname_getdate = "-1";
if (isset($_POST['d1'])) {
  $colname_getdate = $_POST['d1'];
}
mysql_select_db($database_conn, $conn);
$query_getdate = sprintf("SELECT * FROM weekgroup WHERE id = %s", GetSQLValueString($colname_getdate, "int"));
$getdate = mysql_query($query_getdate, $conn) or die(mysql_error());
$row_getdate = mysql_fetch_assoc($getdate);
$totalRows_getdate = mysql_num_rows($getdate);

$sdate=$row_getdate['strdate'];
$edate=$row_getdate['enddate'];
/* $i=1;
		for($x=$sdate;$x<=$edate;)
			{
					$newdate[$i]=$x;
					$i=$i+1;
					$x=strftime("%d-%m-%Y", strtotime("$x +1 day"));
			}
foreach($newdate as $key => $val) {
  $newdate[$key] = mysql_real_escape_string($val);
}
$in_str = "'".implode("', '", $newdate)."'";
*/


echo "<head> <style>
@media all {
	.page-break	{ display: none; }
}

@media print {
	.page-break	{ display: block; page-break-before: always; }
}
</style>   <link rel='shortcut icon' href='images/logo.ico' />
	</head>";


mysql_select_db($database_conn, $conn);
$query_getid = "SELECT `d_a_code` FROM `dairyrecept` WHERE `d_date`>= '$sdate' AND `d_date`<='$edate' GROUP BY `d_a_code` ORDER BY `d_a_route` ASC, `d_a_code`";
$getid = mysql_query($query_getid, $conn) or die(mysql_error());
$pno=1;
if(mysql_num_rows($getid)>0)
{
	while($row_getid = mysql_fetch_assoc($getid))
	{

echo '<div class="page-break"></div>';
		$acode=$row_getid['d_a_code'];
mysql_select_db($database_conn, $conn);
$query_agentdata = "SELECT * FROM agents WHERE a_code = '$acode'";
$agentdata = mysql_query($query_agentdata, $conn) or die(mysql_error());
$row_agentdata = mysql_fetch_assoc($agentdata);
$totalRows_agentdata = mysql_num_rows($agentdata);

mysql_select_db($database_conn, $conn);
$query_dairydata = "SELECT *,sum(d_can_qty),sum(d_litres),avg(d_fat),avg(d_snf),avg(rate_plitre),sum(d_tot_amt) FROM dairyrecept WHERE `d_date`>='$sdate' AND `d_date`<='$edate' AND d_a_code = '$acode' GROUP BY `d_date`,`d_session`,`d_milk_type`";
$dairydata = mysql_query($query_dairydata, $conn) or die(mysql_error());
$row_dairydata = mysql_fetch_assoc($dairydata);
$totalRows_dairydata = mysql_num_rows($dairydata);

mysql_select_db($database_conn, $conn);
$query_cprof = "SELECT * FROM cprofile";
$cprof = mysql_query($query_cprof, $conn) or die(mysql_error());
$row_cprof = mysql_fetch_assoc($cprof);
$totalRows_cprof = mysql_num_rows($cprof);


mysql_select_db($database_conn, $conn);
$query_deduct = "SELECT * FROM deduction WHERE `weekid` = '$colname_getdate' AND acode = '$acode'";
$deduct = mysql_query($query_deduct, $conn) or die(mysql_error());
$row_deduct = mysql_fetch_assoc($deduct);
$totalRows_deduct = mysql_num_rows($deduct);
if($totalRows_deduct<1)
{
$row_deduct['feed']=number_format(0, 2, '.', ',');
$row_deduct['loan']=number_format(0, 2, '.', ',');
$row_deduct['ai']=number_format(0, 2, '.', ',');
$row_deduct['others']=number_format(0, 2, '.', ',');
}
mysql_select_db($database_conn, $conn);
$query_advance = "SELECT * FROM bulkadv WHERE `date`>='$sdate' AND `date`<='$edate' AND acode = '$acode'";
$advance = mysql_query($query_advance, $conn) or die(mysql_error());
$row_advance = mysql_fetch_assoc($advance);
$totalRows_advance = mysql_num_rows($advance);
if($totalRows_advance<1)
{
	$row_advance['advbal']=0;
	$row_advance['advemi']=0;
}

	
	echo "
	<div align=center>";
	echo "<p align=center style=font-size:15px;height:10px;><strong>".$row_cprof['c_name']."</strong></p>";
	echo "<p align=center  style=font-size:13px;height:17px;>".$row_cprof['c_address1'].", ".$row_cprof['c_address2'].", ".$row_cprof['c_city']." - ".$row_cprof['c_pincode'].". Contact:".$row_cprof['c_contact1'].",".$row_cprof['c_contact2'].". GSTIN NO - ".$row_cprof['c_sgst']."</p>";
	echo "<p>";
	echo "<table border=0 align='center' width=95%  style=font-size:13px;>";
	echo "<tr><td colspan='6'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>PAYMENT BILL STATEMENT</strong><hr></td></tr>";
	echo "<tr>";
	echo "<td style=padding-left:10px; width=20%>Agent Code</td>";
	echo "<td >:</td>";
	echo "<td width=25%>".$row_agentdata['a_code']."</td>";
	echo "<td >Bill Period</td>";
	echo "<td >:</td>";
	echo "<td width=33% >".date("d-m-Y", strtotime($row_getdate['strdate']))." TO ".date("d-m-Y", strtotime($row_getdate['enddate']))."</td>";
	echo "</tr><tr>";
		echo "<td style=padding-left:10px;>Agent Name</td>";
	echo "<td>:</td>";
	echo "<td>".$row_agentdata['a_name']."</td>";
	echo "<td>MILK TYPE</td>";
	echo "<td>:</td>";
	echo "<td>COW/BUFFALO MILK</td>";
echo "</tr><tr>";
		echo "<td style=padding-left:10px;>Agent Route</td>";
	echo "<td>:</td>";
	echo "<td>".$row_agentdata['a_route']."</td>";
	echo "<td>Mobile No</td>";
	echo "<td>:</td>";
	echo "<td>".$row_agentdata['a_contact']."</td>";
echo "</tr><tr>";
		echo "<td style=padding-left:10px;>BANK / CASH</td>";
	echo "<td>:</td>";
	echo "<td>".$row_agentdata['a_bank_name']."</td>";
	echo "<td>Account No</td>";
	echo "<td>:</td>";
	echo "<td>".$row_agentdata['a_bank_ac_no']."</td>";
	echo "</tr>";
	echo "<tr><td colspan=10 style=border-top:groove;border-width:.1px></td></tr>";
	echo "<tr style=vertical-align:baseline;padding-top:10px;> <td colspan=6><div style=height:auto;>";
				echo "<table border=0 cellspacing=0 align=center width=95%  style=font-size:13px;>";
				
				echo "<tr>";
				echo "<td align='center'><strong>S.No</strong></td>";
				echo "<td align='center'><strong>Date</strong></td>";
				echo "<td align='center'><strong>Shift</strong></td>";
				echo "<td align='center'><strong>Cans</strong></td>";
				echo "<td align='center'><strong>Type</strong></td>";
				echo "<td align='center'><strong>Litres</strong></td>";
				echo "<td align='center'><strong>FAT</strong></td>";
				echo "<td align='center'><strong>SNF</strong></td>";
				echo "<td align='center'><strong>Rate</strong></td>";
				echo "<td align='center'><strong>Amount</strong></td>";				
				echo "</tr>";
				echo "<tr><td colspan=10 style=border-top:groove;border-width:.1px></td></tr>";
				$scan=0;
				 $slitre=0;			
				 $sinc=0;
				 $savgrate=0;
				 $tamount=0;
				 $sno=1;
				 $inc=0.0;
				 $tinc=0.0;
				 $sfat=0;
				 $ssnf=0;
				 $smtotamount=0;
				 $add_amt=0;

					do
					{
				if($row_dairydata['d_milk_type']==3)
				{
				    $smtempamt = $row_dairydata['sum(d_tot_amt)'];
					$smtotamount+=$smtempamt;
											
				}
				else
				{
					
				echo "<tr>";
				echo "<td align='center'>".$sno."</td>";
				$sno++;
				echo "<td align='center'>".date("d-m-Y", strtotime($row_dairydata['d_date']))."</td>";
				echo "<td align='center'>".$row_dairydata['d_session']."</td>";
				
				echo "<td align='center'>".$row_dairydata['sum(d_can_qty)']."</td>";
				$scan=$scan+$row_dairydata['sum(d_can_qty)'];
				if($row_dairydata['d_milk_type']==1)
				{
					$mt='CM';
				}
				elseif($row_dairydata['d_milk_type']==2)
				{
					$mt='BM';
				}
				elseif($row_dairydata['d_milk_type']==3)
				{
					$mt='SM';
				}
				
				echo "<td align='center'>".$mt."</td>";
				$ltr=$row_dairydata['sum(d_litres)'];
				$ltr = floor($ltr*10)/10;
				$tot_amt = $row_dairydata['sum(d_tot_amt)'];
				$tot_amt = floor($tot_amt*10)/10;
				
				echo "<td align='right'>".number_format($ltr, 1, '.', ',')."</td>";
				$slitre=$slitre+$row_dairydata['sum(d_litres)'];
				echo "<td align='right'>".number_format($row_dairydata['avg(d_fat)'], 1, '.', ',')."</td>";
				$sfat=$sfat+$row_dairydata['avg(d_fat)'];
				echo "<td align='right'>".number_format($row_dairydata['avg(d_snf)'], 1, '.', ',')."</td>";
				$ssnf=$ssnf+$row_dairydata['avg(d_snf)'];
				echo "<td align='right'>".number_format($row_dairydata['avg(rate_plitre)'], 1, '.', ',')."</td>";
				$savgrate = $savgrate + $row_dairydata['avg(rate_plitre)'];
				echo "<td align='right'>".number_format($tot_amt, 1, '.', ',')."</td>";				
				$tamount=$tamount+$tot_amt;
				echo "</tr>";
				
				
				if($row_dairydata['d_milk_type']<2)
				{
						$inc = 0.0;
						$inc=$row_dairydata['sum(d_litres)']*$row_getdate['irate'];
						//$inc=number_format($inc, 1, '.', ',');
						$tinc+=$inc;
				}
				else
				{
					if($row_dairydata['avg(d_fat)']<5)
					{
						$inc1=0.0;
						$tinc+=$inc1;
					}
					else
					{
						$inc2 = 0.0;
						$inc2=$row_dairydata['sum(d_litres)']*$row_getdate['bmirate'];
						//$inc2=number_format($inc2, 1, '.', ',');
						$tinc+=$inc2;
					}
				}
				
					}
			
					}while($row_dairydata = mysql_fetch_assoc($dairydata));

$ded_amt=$row_deduct['feed']+$row_deduct['loan']+$row_deduct['ai']+$row_deduct['others']+$row_advance['advemi'];
$add_amt=$tinc+$smtotamount;

		$tamount1=$tamount+$add_amt-$ded_amt;



$temptamt=round($tamount1);
if($tamount<$temptamt)
{
		$roundamt=$temptamt-$tamount1;
		$roundamt=number_format($roundamt,2,'.',',');
}
else
{
	$roundamt=$tamount1-$temptamt;
	$roundamt=number_format($roundamt,2,'.',',');
}
$net_amount=number_format(round($tamount1), 1, '.', ',');

			
				
				
				echo "</table></div>";
					echo "<hr>";
				echo "<table border=0 cellspacing=0 align=center width=95%  style=font-size:13px;>";
				if($sno>1){ $sno=$sno-1;}
				echo "<tr>";
				echo "<td align='center' style='color:fff;' width=10%><strong>TOTAL</strong></td>";
				echo "<td align='center'><strong>TOTAL</strong></td>";				
				echo "<td align='center' style='color:fff;' width=15%><strong>AM</strong></td>";				
				echo "<td align='center' width=8%><strong>".$scan."</strong></td>";
				echo "<td align='center' style='color:fff;' width=7%><strong>se</strong></td>";
				echo "<td align='right'><strong>".number_format($slitre,1,'.',',')."</strong></td>";
				echo "<td align='right'><strong>".number_format($sfat/($sno),1,'.',',')."</strong></td>";
				echo "<td align='right'><strong>".number_format($ssnf/($sno),1,'.',',')."</strong></td>";
				$savgrate1=$savgrate/($sno);
				echo "<td align='right'><strong>".number_format($savgrate1,1,'.',',')."</strong></td>";
				echo "<td align='right'><strong>".$tamount."</strong></td>";				
				echo "</tr></table>
				";
						echo "</table>";
	echo "<hr width=93%>";

				$damt=$ded_amt;
				$namt = $tamount1;
	$sql2=mysql_query("UPDATE agents SET slitre='$slitre', avgrate='$savgrate1' WHERE a_code = '$acode'");
	$sql3=mysql_query("UPDATE agents SET mamt='$tamount',add_amt='$add_amt' WHERE a_code = '$acode'");
	$sql4=mysql_query("UPDATE agents SET ded_amt = '$damt', net_amount = '$namt' WHERE a_code = '$acode'");
	$sql5=mysql_query("UPDATE agents SET bill_period = '$colname_getdate' WHERE a_code = '$acode'");
	
	


	echo "<table border=0 align=center width=95%  style=font-size:13px;>";
	echo "<tr>";
	echo "<td align=center colspan=3><u>ADDITION</u></td>";
	echo "<td align=center colspan=3><u>DEDUCTION</u></td>";
	echo "<td align=center colspan=3><u>BALANCE</u></td>";
	echo "<td align=center colspan=3><u>AMOUNT DETAILS</u></td>";
	echo "</tr>";
	
	echo "<tr>";
	echo "<td align=center colspan=12>&nbsp;</td>";
	echo "</tr>";
	
	echo "<tr>";
	echo "<td align=center >INCENTIVE</td>";
	echo "<td align=center >:</td>";
	echo "<td align=right >".$tinc."</td>";
	echo "<td align=center >FEED</td>";
	echo "<td align=center >:</td>";
	echo "<td align=right>".number_format($row_deduct['feed'],1,'.',',')."</td>";
	echo "<td align=center ></td>";
	echo "<td align=center ></td>";
	echo "<td align=center ></td>";
	echo "<td>MILK AMOUNT</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right >".$tamount."</td>";		
	echo "</tr>";

	echo "<tr>";
	echo "<td align=center>SOUR MILK</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right>".number_format($smtotamount,1,'.',',')."</td>";
	echo "<td align=center>Loan</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right>".number_format($row_deduct['loan'],1,'.',',')."</td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td>ADDITION</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right >".$add_amt."</td>";		
	echo "</tr>";

	echo "<tr>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center>AI</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right>".number_format($row_deduct['ai'],1,'.',',')."</td>";
	echo "<td align=center></td>";
	echo "<td align=center ></td>";
	echo "<td align=center ></td>";
	echo "<td >DEDUCTION</td>";
	echo "<td align=center >:</td>";
	echo "<td align=right >-".number_format($ded_amt, 1, '.', ',')."</td>";		
	echo "</tr>";

	
	echo "<tr>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center>OTHERS</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right>".number_format($row_deduct['others'],1,'.',',')."</td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";		
	echo "</tr>";

	echo "<tr>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center></td>";
	echo "<td align=center>BULK ADVANCE</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right>".number_format($row_advance['advemi'], 1, '.', ',')."</td>";
	echo "<td align=center>BALANCE</td>";
	echo "<td align=center>:</td>";
	echo "<td align=right>".number_format($row_advance['advbal'], 1, '.', ',')."</td>";
	echo "<td></td>";
	echo "<td align=center ></td>";
	echo "<td align=right ></td>";		
	echo "</tr>";

	echo "<tr>";
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>ADDITION</td>";
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>:</td>";
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>".$add_amt."</td>";			
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>DEDUCTION</td>";
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>:</td>";
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>".number_format($ded_amt, 1, '.', ',')."</td>";			
	echo "<td align=center colspan=3 style=border-width:.1px;border-top:groove;border-bottom:groove;></td>";
	echo "<td style=border-width:.1px;border-top:groove;border-bottom:groove;>Round Off (+ / -) </td>";
	echo "<td align=center style=border-width:.1px;border-top:groove;border-bottom:groove;>:</td>";
	echo "<td align=right style=border-width:.1px;border-top:groove;border-bottom:groove;>".(floor($roundamt*10)/10)."</td>";
	echo "</tr>";
	echo "<tr>";
	if($slitre>1)
	{
	$avginc=$tinc/$slitre;
	}
	else
	{
		$avginc=$tinc;
	}
	
	$totalavgrate=$avginc+$savgrate1;
	echo "<td colspan=3>Avg Rate : ".number_format($savgrate1, 2, '.', ',')."</td><td colspan=6 style=font-weight:bold;>Total Rate : ".number_format($totalavgrate, 2, '.', ',')."</td>";
	echo "<td width=18%><strong>NET AMOUNT</strong></td>";
	echo "<td align=center>:</td>";
	echo "<td align=right style=font-weight:bold>".$net_amount."</td>";
	echo "</tr>";
	
	
	echo "<tr>";
	echo "<td style=font-size:12px; colspan=12><strong>".strtoupper(no_to_words($temptamt))." RUPEES ONLY</strong></td>";
	echo "</tr>";
	
	echo "<tr>";
	echo "<td align=center colspan=12>&nbsp;</td>";
	echo "</tr>";

	echo "<tr>";
	echo "<td align=center colspan=12>&nbsp;</td>";
	echo "</tr>";

	echo "<tr>";
	echo "<td align=center colspan=12>&nbsp;</td>";
	echo "</tr>";


	echo "<tr>";
	echo "<td align=center>&nbsp;</td>";
	echo "<td align=center colspan=3>Supplier Signature</td>";
	echo "<td align=center>&nbsp;</td>";
	echo "<td align=center>&nbsp;</td>";
	echo "<td align=center>&nbsp;</td>";
	echo "<td align=center>&nbsp;</td>";	
	echo "<td align=center colspan=3>Authorized Signature</td>";
	echo "<td align=center>&nbsp;</td>";	
	echo "</tr>";

	echo "</table>
	</p>";
	echo "<br>";
				
				
	echo "<p align=center>--------------------------------THANK YOU--------------------------------</p>
	<p style=text-align:right>Page No : ".$pno." of ".(mysql_num_rows($getid))."</p>";
	$pno++;
	echo "</div>";





	}
}

function no_to_words($no)
{   
 $words = array('0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five','6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten','11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen','16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty','30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy','80' => 'eighty','90' => 'ninty','100' => 'hundred &','1000' => 'thousand','100000' => 'lakh','10000000' => 'crore');
    if($no == 0)
        return ' ';
    else {
	$novalue='';
	$highno=$no;
	$remainno=0;
	$value=100;
	$value1=1000;       
            while($no>=100)    {
                if(($value <= $no) &&($no  < $value1))    {
                $novalue=$words["$value"];
                $highno = (int)($no/$value);
                $remainno = $no % $value;
                break;
                }
                $value= $value1;
                $value1 = $value * 100;
            }       
          if(array_key_exists("$highno",$words))
              return $words["$highno"]." ".$novalue." ".no_to_words($remainno);
          else {
             $unit=$highno%10;
             $ten =(int)($highno/10)*10;            
             return $words["$ten"]." ".$words["$unit"]." ".$novalue." ".no_to_words($remainno);
           }
    }
}

?>
<?php
/*
mysql_free_result($getdate);

mysql_free_result($getid);

mysql_free_result($agentdata);

mysql_free_result($dairydata);

mysql_free_result($cprof);

*/
?>
