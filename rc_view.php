<?php 
$page_id = 999;
$export_title = "Rate Chart Details";

include("controller_db/controller_db.php");
include 'check_token.php';

$rc_id = $_GET['rc_id'];
$rc_center = $_GET['rc_center'];

$result_rc = "SELECT * FROM center_ratechart_details WHERE rc_id = $rc_id AND rc_center_code = $rc_center AND rc_comp_code = ".$_SESSION["mp_usercomp"];
                            $rc_result = $mysqli->query($result_rc); 
                            $row_rc = mysqli_fetch_assoc($rc_result);
                $total_rc_rows = mysqli_num_rows($rc_result);
   include 'header.php';
?>

<div id="dvData">
  <table id="datatable1" class="table table-striped" data-SheetName="Rate Chart" style="width:100%">
      <tr>
      	<input type="hidden" name="rc_code" id="rc_code" value="<?php echo $row_rc['rc_code'];?>">
        <td colspan="2"><div align="center"><strong>RATE Type - <?php if($row_rc['rc_type']==1)
        {
            echo "FAT+SNFxRATE";
        }
        else
            {
                echo "TS VALUE + RATE";
            }?></strong></div></td>
        <td colspan="3"><div align="center"><strong>RATE CHART - <?php echo $row_rc['rc_code'];?></strong></div></td>
        <td colspan="3"><div align="center"><strong>Date : <?php echo date('d-m-Y',strtotime($row_rc['rc_date']));?>
		</strong></div></td>
      </tr>
      <tr>
        <td><div align="center"><strong>S.No</strong></div></td>
        <td><div align="center"><strong>FAT MIN</strong></div></td>
        <td><div align="center"><strong>FAT MAX</strong></div></td>
        <td><div align="center"><strong>SNF MIN</strong></div></td>
        <td><div align="center"><strong>SNF MAX</strong></div></td>
        <td><div align="center"><strong>TS MIN</strong></div></td>
        <td><div align="center"><strong>TS MAX</strong></div></td>        
        <td><div align="center"><strong>Rate</strong></div></td>
      </tr>
      <?php 
      for ($i=1; $i <= 15; $i++) { 
      
      ?>
      <tr>
        <td><div align="center"><strong><?php echo $i;?></strong></div></td>
        <td><div align="center"><?php echo $row_rc['fat_min'.$i];?></div></td>
        <td><div align="center"><?php echo $row_rc['fat_max'.$i];?></div></td>        
        <td><div align="center"><?php echo $row_rc['snf_min'.$i];?></div></td>
        <td><div align="center"><?php echo $row_rc['snf_max'.$i];?></div></td>
        <td><div align="center"><?php echo $row_rc['ts_min'.$i];?></div></td>
        <td><div align="center"><?php echo $row_rc['ts_max'.$i];?></div></td>
        <td><div align="center"><?php echo $row_rc['rate'.$i];?></div></td>
      </tr>
      <?php
      }
      ?>
      <tr>
        <td colspan="3"><div align="center">Baffalo Milk Rate</div></td>
        <td><div align="center"><?php echo $row_rc['bm_rate'];?></div></td>
        <td colspan="2"><div align="center">Sour Milk Rate</div></td>
        <td><div align="center"><?php echo $row_rc['sm_rate'];?></div></td>
        <td><div align="center"></div></td>
      </tr>
      <tr>
        <td colspan="3"><div align="center">Cow Milk Inc.</div></td>
        <td><div align="center"><?php echo $row_rc['cm_inc'];?></div></td>
        <td colspan="2"><div align="center">Baffalo Milk Inc.</div></td>
        <td><div align="center"><?php echo $row_rc['bm_inc'];?></div></td>
        <td><div align="center"></div></td>
      </tr>
    </table>
    <div align="center">
     <button id="btnExport" class="btn btn-success" onclick="tablesToExcel('#datatable1,#datatable2', 'WorkSheet.xls');">Generate Excel</button>
     </div>
    <table id="datatable2" class="table table-striped d-none" data-SheetName="Rate Chart 2" style="width:100%">
      <tr>
      	<input type="hidden" name="rc_code" id="rc_code" value="<?php echo $row_rc['rc_code'];?>">
        <td colspan="5"><div align="center"><strong>RATE CHART - <?php echo $row_rc['rc_code'];?></strong></div></td>
        <td colspan="3"><div align="center"><strong>Date : <?php echo date_format($row_rc['rc_date'],'d-m-Y');?>
		</strong></div></td>
      </tr>
      <tr>
        <td><div align="center"><strong>FAT / SNF</strong></div></td>
        <?php 

        $fmin1=$row_rc['fat_min1'];
		  $fmax15=$row_rc['fat_max15'];
		  for ($x=$fmin1; $x<=$fmax15;$x=$x+.10)
		  {
		  ?>
          <td><?php echo $x; ?></td>
          <?php }?>
      </tr>
      	<?php
      	if($row_rc['rc_type']==1)
      {
      	for ($rate=1; $rate <= 10 ; $rate++) { 
      	$smin = $row_rc['snf_min'.$rate];
      	$smax = $row_rc['snf_max'.$rate];
      	$rpl = $row_rc['rate'.$rate];
      	for ($s=$smin; $s <= $smax; $s = $s+.1) { 
      		echo '<tr>';
      		echo '<td>'.$s.'</td>';
      		for ($x=$fmin1; $x<=$fmax15;$x=$x+.10)
		  	{
		  		$a_rpl = ((($x+$s)*$rpl)/100);
		  		$a_rpl = floor($a_rpl*100)/100; 
		  		echo '<td>'.$a_rpl.'</td>';
		  	}
		  	echo '</tr>';
      	}


      	}
    }
    else
    {
      	$smin = $row_rc['snf_min1'];
      	$smax = $row_rc['snf_max10'];
      	for ($s=$smin; $s <= $smax; $s = $s+.1) { 
      		echo '<tr>';
      		echo '<td>'.$s.'</td>';
      		for ($x=$fmin1; $x<=$fmax15;$x=$x+.10)
		  	{
		  		$ts_value = $x+$s;
		  		if(number_format($ts_value,1) < $row_rc['ts_min1'])
		  		{
		  		echo '<td>0</td>';
		  		}
		  				  		elseif(number_format($ts_value,1)>=$row_rc['ts_min1'] && number_format($ts_value,1)<=$row_rc['ts_max1'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate1'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min2'] && number_format($ts_value,1)<=$row_rc['ts_max2'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate2'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min3'] && number_format($ts_value,1)<=$row_rc['ts_max3'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate3'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min4'] && number_format($ts_value,1)<=$row_rc['ts_max4'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate4'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min5'] && number_format($ts_value,1)<=$row_rc['ts_max5'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate5'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min6'] && number_format($ts_value,1)<=$row_rc['ts_max6'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate6'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min7'] && number_format($ts_value,1)<=$row_rc['ts_max7'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate7'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min8'] && number_format($ts_value,1)<=$row_rc['ts_max8'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate8'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min9'] && number_format($ts_value,1)<=$row_rc['ts_max9'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate9'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>=$row_rc['ts_min10'] && number_format($ts_value,1)<=$row_rc['ts_max10'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate10'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		elseif(number_format($ts_value,1)>$row_rc['ts_max10'])
		  		{
		  			$tsrpl = ($ts_value*$row_rc['rate10'])/100;
		  			$tsrpl = floor($tsrpl*100)/100; 
		  		echo '<td>'.$tsrpl.'</td>';
		  		}
		  		
		  	}
		  	echo '</tr>';
      	}      	

    }
  ?>
    </table>
                 

</div>

   <?php 
       include 'footer.php';
       ?>
         <script src="js/jquery.min.js"></script>

<script src="js/table2excel.js" type="text/javascript"></script>        
<script type="text/javascript">
	var tablesToExcel = (function ($) {
    var uri = 'data:application/vnd.ms-excel;base64,'
    , html_start = `<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">`
    , template_ExcelWorksheet = `<x:ExcelWorksheet><x:Name>{SheetName}</x:Name><x:WorksheetSource HRef="sheet{SheetIndex}.htm"/></x:ExcelWorksheet>`
    , template_ListWorksheet = `<o:File HRef="sheet{SheetIndex}.htm"/>`
    , template_HTMLWorksheet = `
------=_NextPart_dummy
Content-Location: sheet{SheetIndex}.htm
Content-Type: text/html; charset=windows-1252

` + html_start + `
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
    <link id="Main-File" rel="Main-File" href="../WorkBook.htm">
    <link rel="File-List" href="filelist.xml">
</head>
<body><table>{SheetContent}</table></body>
</html>`
    , template_WorkBook = `MIME-Version: 1.0
X-Document-Type: Workbook
Content-Type: multipart/related; boundary="----=_NextPart_dummy"

------=_NextPart_dummy
Content-Location: WorkBook.htm
Content-Type: text/html; charset=windows-1252

` + html_start + `
<head>
<meta name="Excel Workbook Frameset">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<link rel="File-List" href="filelist.xml">
<!--[if gte mso 9]><xml>
 <x:ExcelWorkbook>
    <x:ExcelWorksheets>{ExcelWorksheets}</x:ExcelWorksheets>
    <x:ActiveSheet>0</x:ActiveSheet>
 </x:ExcelWorkbook>
</xml><![endif]-->
</head>
<frameset>
    <frame src="sheet0.htm" name="frSheet">
    <noframes><body><p>This page uses frames, but your browser does not support them.</p></body></noframes>
</frameset>
</html>
{HTMLWorksheets}
Content-Location: filelist.xml
Content-Type: text/xml; charset="utf-8"

<xml xmlns:o="urn:schemas-microsoft-com:office:office">
    <o:MainFile HRef="../WorkBook.htm"/>
    {ListWorksheets}
    <o:File HRef="filelist.xml"/>
</xml>
------=_NextPart_dummy--
`
    , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
    return function (tables, filename) {
        var context_WorkBook = {
            ExcelWorksheets:''
        ,   HTMLWorksheets: ''
        ,   ListWorksheets: ''
        };
        var tables = jQuery(tables);
        $.each(tables,function(SheetIndex){
            var $table = $(this);
            var SheetName = $table.attr('data-SheetName');
            if($.trim(SheetName) === ''){
                SheetName = 'Sheet' + SheetIndex;
            }
            context_WorkBook.ExcelWorksheets += format(template_ExcelWorksheet, {
                SheetIndex: SheetIndex
            ,   SheetName: SheetName
            });
            context_WorkBook.HTMLWorksheets += format(template_HTMLWorksheet, {
                SheetIndex: SheetIndex
            ,   SheetContent: $table.html()
            });
            context_WorkBook.ListWorksheets += format(template_ListWorksheet, {
                SheetIndex: SheetIndex
            });
        });

        var link = document.createElement("A");
        link.href = uri + base64(format(template_WorkBook, context_WorkBook));
        link.download = filename || 'Workbook.xls';
        link.target = '_blank';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
})(jQuery);
</script>