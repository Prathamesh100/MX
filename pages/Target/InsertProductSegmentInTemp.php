<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';



$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();

$CurrentYear=date("Y");


$arrCus[] = $data;


		  $InserProductSegmenttxt=" INSERT INTO productsegmenttemp(ProductSegment,ProductSegmentRecID,Alias)
										SELECT ProductSegment,RecID,ProductSegmentAlias
										FROM productsegment 
										WHERE RecID NOT IN (SELECT ProductSegmentRecID FROM productsegmenttemp) ";
		  $InsertIntoProductSegment = $pdo->prepare($InserProductSegmenttxt);  
		  $InsertIntoProductSegment->execute();
		  
		  $UpdateQryTxt="UPDATE productsegmenttemp tct
						INNER JOIN (
						SELECT tc.RecID,tc.ProductSegmentAlias FROM productsegment tc
						) X ON X.RecID=tct.ProductSegmentRecID
						SET tct.Alias=X.ProductSegmentAlias ";
		 $UpdateQry = $pdo->prepare($UpdateQryTxt);
		 $UpdateQry->execute();

echo (json_encode($arrCus));
?>