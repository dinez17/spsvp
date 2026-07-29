<?php

$page_id = 999;

include("controller_db/controller_db.php");


 require_once 'dompdf/autoload.inc.php';

// reference the Dompdf namespace

use Dompdf\Dompdf;
use Dompdf\Options;
//initialize dompdf class
$options = new Options();
$options->set('defaultFont', 'Open Sans');

$options->setIsFontSubsettingEnabled(true);
$document = new Dompdf($options);


//initialize dompdf class
include 'print_bill1.php';
// $document = new Dompdf();
// include ;
// echo $output;
$document->loadHtml($output);


// // //set page size and orientation

$document->setPaper('A5', 'portrait');


// // //Render the HTML as PDF

$document->render();



// // Get output of generated pdf in Browser
if($_GET['p']==1)
{
$document->stream($billid, array("Attachment"=>0));
//1  = Download
//0 = Preview

$filename = preg_replace('/[^\p{L}\p{N}\s]/u', '', $_POST['wg_id']);
$filename = 'pdffiles/'.$filename.'.pdf';
file_put_contents($filename,$file);
}
else
{
$document->stream($_POST['wg_id'], array("Attachment"=>1));
$filename = preg_replace('/[^\p{L}\p{N}\s]/u', '', $_POST['wg_id']);
$filename = 'pdffiles/'.$filename.'.pdf';
file_put_contents($filename,$file);
	
}
 ?>