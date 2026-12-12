<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';
/*
$a=array("a"=>"TDMD\/2238\/1819","b"=>"green","c"=>"TDMD\/2238\/1819");
print_r(array_unique($a));
exit;
*/

$Distributor	= $_GET['Distributor'];
$LoggedInUser	= $_GET['LoggedInUser'];
$MonthRecID	= $_GET['MonthRecID'];
$RetailSaleRecID=$_GET['RetailSaleRecID'];

ini_set('max_execution_time',500);
/*
$Distributor	= $_POST['Distributor'];
$LoggedInUser	= $_POST['LoggedInUser'];
$MonthRecID	= $_POST['MonthRecID'];
$RetailSaleRecID=$_POST['RetailSaleRecID'];
*/
$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();

$InvoiceArray = array();

$data['RTRecID']		= '';
$data['InvoiceNo'] 	= 'SELECT';


$arrCus[] = $data;
/*
$data['RTRecID']		= -1;
$data['InvoiceNo'] 	= 'ONDistributorChange'; 
$arrCus[] = $data;
*/

	///////////////////
	/*
	SELECT DISTINCT InvoiceNo FROM primarysale ps 
								LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
								LEFT JOIN distributor_ch ch ON ch.DistributorRecID=d.RecID
								LEFT JOIN employee e ON e.RegionRecID=ch.RegionRecID AND e.TerritoryRecID=ch.TerritoryRecID AND e.RegionTerritoryHQRecID=ch.HeadquarterRecID
								LEFT JOIN user u ON u.EmployeeRecID=e.RecID
								WHERE ps.DistributorRecID=:Distributor 
						
								AND u.RecID=$LoggedInUser AND QuantitySold < PackSizeQty ";
		if($InvoiceCount>0)
		{
		$SelectRTTxt.="	AND ps.RecID NOT IN (SELECT PrimarySaleRecID FROM retail_sale_ch 
													WHERE DistributorRecID=:Distributorx
													AND RetailSaleHDRecID=:RetailSaleRecID)";
		}
		
		
		$SelectRTTxt.="	AND ps.InvoiceNo IN (SELECT InvoiceNo FROM retail_sale_ch_temp 
													WHERE DistributorRecID=:Distributory
													AND RetailSaleHdRecID=:RetailSaleRecIDy AND AvailableQuantity>0)
								ORDER BY InvoiceNo
                                          
UNION 

					SELECT DISTINCT ps.InvoiceNo
					FROM primarysale ps
					WHERE ps.MonthRecID<=:MonthRecIDz 
					AND ps.InvoiceNo IN(SELECT InvoiceNo FROM retail_sale_ch_temp 
							WHERE DistributorRecID=:Distributory
							AND RetailSaleHdRecID=:RetailSaleRecIDy AND AvailableQuantity>0 )
	*/
	

	///////
	
	//} 
	
	 $SelectRTTxt = "SELECT ps.InvoiceNo,ps.RecID AS PSRecID,ps.QuantitySold,ps.PackSizeQty
					FROM primarysale ps
					LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
					LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
					LEFT JOIN product p ON ppc.ProductRecID=p.RecID
					WHERE QuantitySold<PackSizeQty AND ppc.Active=1 AND ps.DistributorRecID=:Distributor 
					AND ps.MonthRecID<=:MonthRecID 
					AND ps.RecID NOT IN(SELECT PrimarySaleRecID FROM retail_sale_ch 
											WHERE DistributorRecID=:Distributor 
											AND RetailSaleHdRecID=:RetailSaleHDRecID)";

	$SelectRT=$pdo->prepare($SelectRTTxt);
	$SelectRT->bindValue('Distributor',$Distributor);
	$SelectRT->bindValue('MonthRecID',$MonthRecID);
	$SelectRT->bindValue('RetailSaleHDRecID',$RetailSaleRecID);
	$SelectRT->execute();
	$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
	foreach($SelectRTArr as $sst)
	{
		$PSRecID			= html_entity_decode($sst['PSRecID']);
		$InvoiceNo 			= $sst['InvoiceNo'];
		$QuantitySold 		= html_entity_decode($sst['QuantitySold']);
		$PackSizeQty 		= html_entity_decode($sst['PackSizeQty']);
	
		
		$SelectRT2Txt = "SELECT SUM(IFNULL(rsc.Quantity,0)) AS RSCQuantity 
							FROM retail_sale_ch rsc
						 	LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID 
						 	WHERE rsc.PrimarySaleRecID=:PSRecID AND rsh.Post=0 AND rsc.DistributorRecID=:Distributor 
							AND rsh.FinYearMonthRecID<=:MonthRecID AND rsc.RetailSaleHDRecID!=:RetailSaleRecID
						 	GROUP BY rsc.PrimarySaleRecID ";

		$SelectRT2=$pdo->prepare($SelectRT2Txt);
		$SelectRT2->bindValue('PSRecID',$PSRecID);
		$SelectRT2->bindValue('Distributor',$Distributor);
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
	
	/*
	$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
	foreach($SelectRTArr as $sst)
	{
		$data['RTRecID']			= html_entity_decode($sst['InvoiceNo']);
		$data['InvoiceNo'] 			= html_entity_decode($sst['InvoiceNo']);
	*/
		/*$data['RTRecID']			= $InvoiceArray;
		$data['InvoiceNo'] 			= $InvoiceArray;*/
		
	//}				


echo (json_encode($arrCus));
?>