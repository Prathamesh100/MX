<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$doctypeid	= $_GET['doctypeid'];

$pdo 	= Database::connect();
$data 	= '';
$arrCus = '';


$data['SubTypeAppl']		= '';

$arrCus = $data;

$SelectRTTxt = "SELECT * FROM document_type ";
if($doctypeid!='')
{
	$SelectRTTxt.=" WHERE RecID=:doctypeid ";
}
$SelectRTTxt.=" ORDER BY DocumentType";

$SelectRT = $pdo->prepare($SelectRTTxt);

if($doctypeid!='')
{
	$SelectRT->bindValue('doctypeid',$doctypeid);
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['SubTypeAppl']				= $sst['SubTypeAppl'];
	
	$arrCus = $data;
}				


echo (json_encode($arrCus));
?>