<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$Distributor	= $_GET['Distributor'];
$LoggedInUser	= $_GET['LoggedInUser'];
$MonthRecID		= $_GET['MonthRecID'];
$ProductSegment	= $_GET['ProductSegment'];
$RetailSaleRecID= $_GET['RetailSaleRecID'];


/*$Distributor	= $_POST['Distributor'];
$LoggedInUser	= $_POST['LoggedInUser'];
$MonthRecID		= $_POST['MonthRecID'];
$ProductSegment	= $_POST['ProductSegment'];
$RetailSaleRecID= $_POST['RetailSaleRecID'];*/
$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['RTRecID']		= '';
$data['InvoiceNo'] 	= 'SELECT';

$arrCus[] = $data;
/*
$data['RTRecID']		= -1;
$data['InvoiceNo'] 	= 'ONProductSegmentChange'; 
$arrCus[] = $data;
*/
	
	
/*
	$SelectRTTxt = "SELECT DISTINCT ps.InvoiceNo
					
					FROM primarysale ps
					LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
					LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
					
					LEFT JOIN product p ON ppc.ProductRecID=p.RecID
					LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
					WHERE ps.RecID NOT IN(SELECT PrimarySaleRecID FROM retail_sale_ch )
					AND QuantitySold<PackSizeQty AND ppc.Active=1 AND ps.DistributorRecID=:Distributor AND pseg.RecID=:ProductSegment AND ps.MonthRecID<=:MonthRecIDx
					
UNION 

SELECT DISTINCT ps.InvoiceNo
					FROM primarysale ps
					LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
					LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
					LEFT JOIN product p ON ppc.ProductRecID=p.RecID
					LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
					WHERE ps.RecID IN(SELECT PrimarySaleRecID FROM retail_sale_ch rsc
										LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID
										  WHERE rsh.Post=1)
					AND QuantitySold<PackSizeQty AND ppc.Active=1 AND ps.DistributorRecID=:Distributorx AND pseg.RecID=:ProductSegmentx AND ps.MonthRecID<=:MonthRecIDy
UNION 

SELECT DISTINCT ps.InvoiceNo
											FROM primarysale ps
											
											WHERE ps.InvoiceNo IN(SELECT InvoiceNo FROM retail_sale_ch_temp 
													WHERE DistributorRecID=:Distributory
													AND ProductSegmentRecID=:ProductSegmenty
													AND RetailSaleHdRecID=:RetailSaleRecIDy AND AvailableQuantity>0) 
											AND ps.MonthRecID<=:MonthRecIDz";
		
	*/							
//	}
	$SelectRTTxt = "SELECT ps.InvoiceNo,ps.RecID AS PSRecID,ps.QuantitySold,ps.PackSizeQty
						FROM primarysale ps
						LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
						LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
						LEFT JOIN product p ON ppc.ProductRecID=p.RecID	
						LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
						WHERE QuantitySold<PackSizeQty AND ppc.Active=1 AND ps.DistributorRecID=:Distributor 
						AND pseg.RecID=:ProductSegment AND ps.MonthRecID<=:MonthRecID
						AND ps.RecID NOT IN(SELECT PrimarySaleRecID FROM retail_sale_ch 
												WHERE DistributorRecID=:Distributor 
												AND RetailSaleHdRecID=:RetailSaleHDRecID) ";
	
	
	$SelectRT=$pdo->prepare($SelectRTTxt);
	$SelectRT->bindValue('Distributor',$Distributor);
	$SelectRT->bindValue('ProductSegment',$ProductSegment);
	$SelectRT->bindValue('MonthRecID',$MonthRecID);
	$SelectRT->bindValue('RetailSaleHDRecID',$RetailSaleRecID);
	$SelectRT->execute();
	$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
	foreach($SelectRTArr as $sst)
	{
		$PSRecID			= $sst['PSRecID'];
		$InvoiceNo 			= $sst['InvoiceNo'];
		$QuantitySold 		= $sst['QuantitySold'];
		$PackSizeQty 		= $sst['PackSizeQty'];
	
		
		$SelectRT2Txt = "SELECT SUM(IFNULL(rsc.Quantity,0)) AS RSCQuantity FROM retail_sale_ch rsc
							 LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID 
							 WHERE rsc.PrimarySaleRecID=:PSRecID AND rsh.Post=0 AND rsc.DistributorRecID=:Distributor 
							 AND rsc.ProductSegmentRecID=:ProductSegment AND rsh.FinYearMonthRecID<=:MonthRecID AND rsc.RetailSaleHDRecID!=:RetailSaleRecID
							 GROUP BY rsc.PrimarySaleRecID ";

		$SelectRT2=$pdo->prepare($SelectRT2Txt);
		$SelectRT2->bindValue('PSRecID',$PSRecID);
		$SelectRT2->bindValue('Distributor',$Distributor);
		$SelectRT2->bindValue('ProductSegment',$ProductSegment);
		$SelectRT2->bindValue('MonthRecID',$MonthRecID);
		$SelectRT2->bindValue('RetailSaleRecID',$RetailSaleRecID);
		$SelectRT2->execute();
		$Count= $SelectRT2->rowCount();
		$SelectRT2Arr	= $SelectRT2->fetch(PDO::FETCH_ASSOC);
		
			$RSCQuantity 			= $SelectRT2Arr['RSCQuantity'];
			$AvailableQuantity=$PackSizeQty-$QuantitySold-$RSCQuantity;	
			if($AvailableQuantity>0)
			{
			
				/*$InvoiceArray[]= $InvoiceNo;
				array_unique($InvoiceArray);*/
				if (!in_array($InvoiceNo, $data))
				{
					$data['RTRecID']			= $InvoiceNo;
					$data['InvoiceNo']			= $InvoiceNo;
					$arrCus[] = $data;
				}
				/*$x= array_unique($data);
				$arrCus[] = $x;
				
				$data['InvoiceNo'] 			= $InvoiceNo;
				$y= array_unique($data);*/
				
				
			}
	//array_unique($arrCus);
	
	
	

		
	}	

echo (json_encode($arrCus));
?>