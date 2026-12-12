<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description

--------------------------------------------------------------------------------------------------------------------------------------------*/
$output="";

$output="DistributorCode,DistributorName,Region,Territory,Headquarter";

// Download the file
$filename = "DistributorUpload.csv";

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
echo $output;
?>