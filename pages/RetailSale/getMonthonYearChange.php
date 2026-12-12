<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ModalYearRecID	= $_GET['ModalYearRecID'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['MRecID']		= '';
$data['MonthName'] 	= 'SELECT';
$arrCus[] = $data;

$SelectRTTxt = "SELECT * FROM fin_year_month m WHERE m.FinYearRecID=:ModalYearRecID ";

$SelectRTTxt.=" ORDER BY m.RecID ";

$SelectRT = $pdo->prepare($SelectRTTxt);
$SelectRT->bindValue('ModalYearRecID',$ModalYearRecID);

$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['MRecID']				= $sst['RecID'];
	$data['MonthName'] 			= htmlspecialchars($sst['MonthName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>