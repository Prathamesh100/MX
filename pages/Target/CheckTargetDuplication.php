<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$FinYear	= $_GET['FinYear'];
$LoggedINRegionRecID			= $_GET['LoggedINRegionRecID'];
$LoggedINTerritoryRecID			= $_GET['LoggedINTerritoryRecID'];
$LoggedINHeadquarterRecID			= $_GET['LoggedINHeadquarterRecID'];

$data 	= array();
$arrCus = array();
$pdo 	= Database::connect();
/*
$SelectDetails = $pdo->prepare("SELECT DistributorRecID,ProductRecID,RetailSaleHDRecID,InvoiceNo FROM retail_sale_ch WHERE RecID=:RecID");
$SelectDetails->bindValue('RecID',$mainchildid);
$SelectDetails->execute();
$SelectDetailsDS 	= $SelectDetails->fetch();
$DistributorRecID 	= $SelectDetailsDS['DistributorRecID'];
$ProductRecID 		= $SelectDetailsDS['ProductRecID'];
$RetailSaleHdRecID	= $SelectDetailsDS['RetailSaleHDRecID'];
$RetailSaleInvoiceNo	= $SelectDetailsDS['InvoiceNo'];
*/
//Check in Tmp
$SelectValTxt = "SELECT COUNT(*) AS DuplicateCount
					FROM targetheader
					WHERE YearRecID=:FinYear AND RegionRecID=:LoggedINRegionRecID 
					AND TerritoryRecID=:LoggedINTerritoryRecID AND HQRecID=:LoggedINHeadquarterRecID";
$SelectValQry = $pdo->prepare($SelectValTxt);
$SelectValQry->bindValue('FinYear',$FinYear);
$SelectValQry->bindValue('LoggedINRegionRecID',$LoggedINRegionRecID);
$SelectValQry->bindValue('LoggedINTerritoryRecID',$LoggedINTerritoryRecID);
$SelectValQry->bindValue('LoggedINHeadquarterRecID',$LoggedINHeadquarterRecID);
$SelectValQry->execute();
$SelectValQryDS = $SelectValQry->fetch();
$DuplicateCount = $SelectValQryDS['DuplicateCount'];


$data['DuplicateCount']	= $DuplicateCount;
$arrCus[] 				= $data;

echo (json_encode($arrCus));
?>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           