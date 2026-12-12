<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description

--------------------------------------------------------------------------------------------------------------------------------------------*/
include '../../common/global.php';
include '../../common/globalrights.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($EmployeeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$output = "";

$output="EmployeeCode,EmployeeName,Username,Password,Designation,Region,Territory,Headquarter,PhoneNo,EmailID,DateOfJoining (DD/MM/YYYY),UserRole";


// Download the file
$filename = "EmployeeUpload.csv";

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
echo $output;
?>