<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description

--------------------------------------------------------------------------------------------------------------------------------------------*/
$output="";

$output="CustomerName,Region,Territory,Headquarter,CustomerSegment,SubSegment";

// Download the file
$filename = "CustomerUpload.csv";

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
echo $output;
?>