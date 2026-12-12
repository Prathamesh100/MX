<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$DocTypeRecID	= $_GET['DocType'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['RTRecID']		= '';
$data['DocTypeName'] 	= 'SELECT';
$arrCus[] = $data;

$SelectRTTxt = "SELECT * FROM doc_sub_type rt";
if($DocTypeRecID!=-1)
{
	$SelectRTTxt.=" WHERE rt.DocumentTypeRecID=:DocTypeRecID ";
}
$SelectRTTxt.=" ORDER BY SubType";

$SelectRT = $pdo->prepare($SelectRTTxt);

if($DocTypeRecID!=-1)
{
	$SelectRT->bindValue('DocTypeRecID',$DocTypeRecID);
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['RTRecID']				= $sst['RecID'];
	$data['DocTypeName'] 			= htmlspecialchars($sst['SubType']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>