<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$YearRecID	= $_GET['YearRecID'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['MRecID']		= '-1';
$data['MonthName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectMonth = $pdo->prepare("SELECT * FROM fin_year_month 
								WHERE FinYearRecID=:YearRecID 
								ORDER BY RecID");

$SelectMonth->bindValue('YearRecID',$YearRecID);
$SelectMonth->execute();
$SelectMonthArr	= $SelectMonth->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectMonthArr as $sst)
{
	$data['MRecID']				= $sst['RecID'];
	$data['MonthName'] 			= htmlspecialchars($sst['MonthName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>