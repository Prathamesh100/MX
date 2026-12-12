<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$TargetRecID			= $_GET['TargetRecID'];
$Value					= $_GET['Value'];

$pdo = Database::connect();
$LoggedInUser=$_SESSION['session_userid_MXRS'];
/*
$totalInsertedRecord=0;
$data 	= array();
$arrCus = array();
*/
$SubmittedDateTime = date('Y-m-d H:i:s');

if($Value==1)
{
$UpdateInTargetTxt="UPDATE targetheader
							  SET Submit=1,SubmitedByUserRecID=:LoggedInUser,SubmittedDateTime=:SubmittedDateTime
							  WHERE RecID=:TargetRecID";
}	

if($Value==2)
{
$UpdateInTargetTxt="UPDATE targetheader
							  SET Submit=0,SubmitedByUserRecID=0,SubmittedDateTime='0000-00-00'
							  WHERE RecID=:TargetRecID";
}
if($Value==3)
{
$UpdateInTargetTxt="UPDATE targetheader
							  SET Post=1,PostedByUserRecID=:LoggedInUser,PostedDateTime=:SubmittedDateTime
							  WHERE RecID=:TargetRecID";
}							
$UpdateInTarget = $pdo->prepare($UpdateInTargetTxt);
if($Value==1 || $Value==3)
{
$UpdateInTarget->bindValue('LoggedInUser',$LoggedInUser);
$UpdateInTarget->bindValue('SubmittedDateTime',$SubmittedDateTime);
}
$UpdateInTarget->bindValue('TargetRecID',$TargetRecID);

$UpdateInTarget->execute();

?>

<?php
$html = '';
echo json_encode($html);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               