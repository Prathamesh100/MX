<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$TargetRecID			= trim($_GET['TargetRecID']);
$ModalCustomerRecID		= trim($_GET['ModalCustomerRecID']);
$TargetTypeRecID		= trim($_GET['TargetTypeRecID']);
//$FinYear				= trim($_GET['FinYear']);
$SORecID				= trim($_GET['SORecID']);



$pdo = Database::connect();
/*
$totalInsertedRecord=0;
$data 	= array();
$arrCus = array();
*/
$data 	= array();
$arrCus = array();
$arrCus[] = $data;

$DuplicateCount='';
$CheckChildCount = $pdo->prepare("SELECT COUNT(RecID) AS ChildCount FROM target_child tct
									 WHERE tct.TargetHeaderRecID=:TargetRecID AND  tct.TargetTypeRecID=:TargetTypeRecID AND tct.CustomerRecID=:CustomerRecID 
									 AND tct.SORecID=:SORecID ");
$CheckChildCount->bindValue('TargetRecID',$TargetRecID);
$CheckChildCount->bindValue('TargetTypeRecID',$TargetTypeRecID);
$CheckChildCount->bindValue('CustomerRecID',$ModalCustomerRecID);
$CheckChildCount->bindValue('SORecID',$SORecID);
$CheckChildCount->execute();
$CheckChildCountDS = $CheckChildCount->fetch();
$DuplicateCount = $CheckChildCountDS['ChildCount'];


$data['ChildCount']	= $DuplicateCount;
$arrCus[] 				= $data;

?>

<?php

echo json_encode($arrCus);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               