<?php
$page_id = 999;

include("../controller_db/controller_db.php");
include '../check_token.php';

if(!empty($_FILES["file"]["name"]))
{
 
    // Allowed mime types
    $fileMimes = array(
        
        
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        
    );
 
    // Validate whether selected file is a CSV file
    if (!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $fileMimes))
    {
    	 if (is_uploaded_file($_FILES['file']['tmp_name'])) {
    	 	$csvFile=fopen($_FILES['file']['tmp_name'], 'r');
   	         fgetcsv($csvFile);
   	            	while (($line=fgetcsv($csvFile)) !=false) {
   		echo"<tr>
   		<td>".$line[0]."</td>
   		<td>".$line[2]."</td>
   		<td>".$line[3]."</td>
   		<td>".$line[4]."</td>
   		<td>".$line[5]."</td>
   		<td>".$line[6]."</td>
   		<td>".$line[7]."</td>
   		<td>".$line[8]."</td>
   		<td>".$line[9]."</td>
   		<td>".$line[10]."</td>
   		<td>".$line[11]."</td>
   		<td>".$line[12]."</td>
   		</tr>";
   		

   	    
   	}


   
    	 }

   	     
            
         
    }
    else
    {
        echo "Error1";
    }
}else{
  echo "Error2";  
}
?>