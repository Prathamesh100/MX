<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description

--------------------------------------------------------------------------------------------------------------------------------------------*/
include '../../common/global.php';
include '../../common/globalrights.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
/*
if($EmployeeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
*/

$output = "";

$output="InvoiceNo,Invoice_Date (DD/MM/YYYY),Distributor_Code,Distributor_Name,Product_Code,Mfg_Date (DD/MM/YYYY),Expiry_Date (DD/MM/YYYY),Quantity,Rate,Category";


// Download the file
$filename = "PrimarySaleUpload.csv";

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
echo $output;
?>