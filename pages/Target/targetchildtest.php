<?php
include '../../common/global.php';
$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$SelectMonthTxt = "SELECT * FROM fin_year_month WHERE FinYearRecID=2 ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	
	$data['MonthName']				= $mprow['MonthName'];	
	
 	$SelectTargetChildTxt = "	SELECT * FROM productsegmenttemp pst 
								LEFT JOIN target_child tc ON tc.ProdSegTempRecID=pst.RecID 
								WHERE tc.MonthRecID=:MonthRecID";
	$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
	$SelectTargetChildQry->bindValue('MonthRecID',$MonthRecID);
	$SelectTargetChildQry->execute();
	$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
		foreach($SelectTargetChildQryDS as $tcrow)
	{
		
		$data['ProductSegment']			= $tcrow['ProductSegment'];	
		$data['ProductSegmentRecID']	= $tcrow['ProductSegmentRecID'];	
		$data['ProdSegTempRecID']		= $tcrow['ProdSegTempRecID'];		
		
		$arrCus[] 			= $data;					
	}
}	
echo (json_encode($arrCus));
?>
