<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$packsizelbl				= $_GET['Packsize'];
$PurchaseOrderRecID		= $_GET['PurchaseOrderRecID'];
/*
$Product	= $_POST['Product'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];
*/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();



$arrCus[] = $data;


$SelectRTTxt = "SELECT count(*) AS ChildCount FROM purchaseorderchild WHERE ProductPacksizeRecID=:packsizelbl AND POHeaderRecID=:PurchaseOrderRecID ";
						 
$SelectRT=$pdo->prepare($SelectRTTxt);
//$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
$SelectRT->bindValue('packsizelbl', $packsizelbl);
$SelectRT->bindValue('PurchaseOrderRecID', $PurchaseOrderRecID);

$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetch();

	//$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	$data['ChildCount'] 			= $SelectRTArr['ChildCount'];



echo (json_encode($data));
?>