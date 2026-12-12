<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description

********************************************************************************************************/
include '../../common/global.php';

$ReportType				= $_GET['ReportType'];
$CalYear				= $_GET['CalYear'];
$MonthFrom		    	= $_GET['MonthFrom'];
$MonthTo		    	= $_GET['MonthTo'];
//$DateRange				= $_GET['DateRange'];
$RegionCmb				= $_GET['RegionCmb'];
$TerritoryCmb			= $_GET['TerritoryCmb'];
$HeadquarterCmb			= $_GET['HeadquarterCmb'];
$Distributor			= $_GET['Distributor'];
$InvoiceNo				= $_GET['InvoiceNo'];
$ProductSegment			= $_GET['ProductSegment'];
$Product				= $_GET['Product'];
$DateRange				= $_GET['daterange'];
$PONumber				= $_GET['PONumber'];
$Customer				= $_GET['Customer'];

$SO						= $_GET['SO'];
$TargetYear				= $_GET['TargetYear'];
$TargetType				= $_GET['TargetType'];

$CustomerSegment		= $_GET['CustomerSegment'];
$TargetMonthFrom		= $_GET['TargetMonthFrom'];
$TargetMonthTo			= $_GET['TargetMonthTo'];

$DRRegionCmb			= $_GET['DRRegionCmb'];
$DRTerritoryCmb			= $_GET['DRTerritoryCmb'];
$DRHeadquarterCmb		= $_GET['DRHeadquarterCmb'];
$DREmployeeCmb          = $_GET['DREmployeeCmb'];
$DRType			        = $_GET['DRType'];
$CompanyCmb             = $_GET['CompanyCmb'];  
$SingleMonth            = $_GET['SingleMonth'];


if($DateRange!='')
{
	$TestDateRangeArr		= explode('-',$DateRange);
	
	$TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	$TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate				= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate					= date('Y-m-d',strtotime($TestDateRangeArr[1]));
}



$data 			= array();
$arrCus 		= array();

$pdo = Database::connect();

$SelectFromDateTxt="SELECT fym.FromDate FROM fin_year_month fym 
				WHERE fym.RecID=:TargetMonthFrom ";
$SelectFromDateQry = $pdo->prepare($SelectFromDateTxt);
$SelectFromDateQry->bindValue('TargetMonthFrom',$TargetMonthFrom);
$SelectFromDateQry->execute();
$SelectFromDateQryDS = $SelectFromDateQry->fetchAll();
foreach($SelectFromDateQryDS as $mfrow)
{
	$TargetFromDate	= $mfrow['FromDate'];
}

$SelectToDateTxt="SELECT fym.ToDate FROM fin_year_month fym 
				WHERE fym.RecID=:TargetMonthTo";
$SelectToDateQry = $pdo->prepare($SelectToDateTxt);
$SelectToDateQry->bindValue('TargetMonthTo',$TargetMonthTo);
$SelectToDateQry->execute();
$SelectToDateQryDS = $SelectToDateQry->fetchAll();
foreach($SelectToDateQryDS as $mtrow)
{
	$TargetToDate	= $mtrow['ToDate'];
}
//$ProductNameTxt = $CustomerNameTxt = $EmployeeNameTxt = 0;

$SelectNoOfRecordsTxt = "";

if($ReportType=='RetailSaleNew')//---------------------------------------------------------------------------------------------------------
{
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `retail_sale_ch` 
                                WHERE `RetailSaleHdRecID` IN (SELECT rsh.RecID from retail_sale_header rsh
													LEFT JOIN fin_year_month m ON rsh.FinYearMonthRecID=m.RecID
													WHERE m.FinYearRecID=:CalYear ";
	
	if($RegionCmb!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND RegionRecID =:Region ";
	}	
	if($TerritoryCmb!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND TerritoryRecID=:Territory ";
	}
	if($HeadquarterCmb!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND HeadquarterRecID=:Headquarter ";
	}	
	/*if($FromDate!='-1' && $ToDate!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (TrsDate BETWEEN :FromDate AND :ToDate)";
	}*/
	if($MonthFrom!='-1' && $MonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (FinYearMonthRecID BETWEEN :MonthFrom AND :MonthTo)";
	}	
	
    $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	
	if($Distributor!='')
	{
		$SelectNoOfRecordsTxt.=" AND DistributorRecID=:Distributor ";
	}
	
	if($InvoiceNo!='')
	{
		$SelectNoOfRecordsTxt.=" AND InvoiceNo=:InvoiceNo ";
	}
	
	if($ProductSegment!='')
	{
		$SelectNoOfRecordsTxt.=" AND ProductSegmentRecID=:ProductSegment ";
	}	
	if($Product!='')
	{
		$SelectNoOfRecordsTxt.=" AND ProductRecID=:Product ";
	}	
	
  
}
/****************/
else if($ReportType=='POData') {

	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `purchaseorderchild` 
                                WHERE `POHeaderRecID` IN (SELECT rsh.RecID FROM purchaseorderheader rsh
													WHERE rsh.TrsDate BETWEEN '$FromDate' AND '$ToDate' ";
	
	if($PONumber!='')
	{
		//$SelectNoOfRecordsTxt.=" AND  CONCAT(TrsYearRef,'/',TrsNo)=:PONumber";
		$SelectNoOfRecordsTxt.=" AND rsh.OrderRefNo =:PONumber ";
	}
    
    if($Distributor!='')
	{
		//$SelectNoOfRecordsTxt.=" AND  CONCAT(TrsYearRef,'/',TrsNo)=:PONumber";
		$SelectNoOfRecordsTxt.=" AND rsh.DistributorRecID =:Distributor ";
	}
/*    if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND rsh.EmployeeRecID=:SO ";
	} */
    if($CompanyCmb!='')
	{
		$SelectNoOfRecordsTxt.=" AND rsh.CompanyRecID=:CompanyCmb ";
	}
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";

}
/******************/

else if($ReportType=='Target') {
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `target_child` 
                                WHERE `TargetHeaderRecID` IN (SELECT rsh.RecID from targetheader rsh
													LEFT JOIN fin_year m ON rsh.YearRecID=m.RecID
													WHERE m.RecID=:CalYear ";
	 if($RegionCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND rsh.RegionRecID=:RegionCmb ";
	}
	if($TerritoryCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND rsh.TerritoryRecID=:TerritoryCmb ";
	}
	if($HeadquarterCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND rsh.HQRecID=:HeadquarterCmb ";
	}
	
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	 
	/*if($MonthFrom!='-1' && $MonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (MonthRecID BETWEEN :MonthFrom AND :MonthTo)";
	}
	if($Customer!='')
	{
		$SelectNoOfRecordsTxt.=" AND CustomerRecID=:Customer ";
	}*/
	
	if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND SORecID=:SO ";
	}
	/*if($TargetType!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND TargetTypeRecID=:TargetType ";
	}*/

}
/*-----------------------------------------------------------------------------------------------------------------------------------------------------------------------*/
else if($ReportType=='CustomerWiseTarget') {
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `target_child` tc
								LEFT JOIN customer c ON c.RecID=tc.CustomerRecID
                                WHERE `TargetHeaderRecID` IN (SELECT rsh.RecID from targetheader rsh
													LEFT JOIN fin_year m ON rsh.YearRecID=m.RecID
													LEFT JOIN fin_year_month fym ON m.RecID=fym.FinYearRecID
													WHERE m.RecID=:CalYear  ";
	/*if($TargetMonthFrom!='-1' && $TargetMonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND rsh.TrsDate BETWEEN :TargetFromDate AND :TargetToDate ";
	}*/
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	 
	if($TargetMonthFrom!='-1' && $TargetMonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND tc.MonthRecID>=:TargetMonthFrom AND tc.MonthRecID<=:TargetMonthTo ";
	}
	if($CustomerSegment!='')
	{
		$SelectNoOfRecordsTxt.=" AND c.CustomerSegmentRecID=:CustomerSegment ";
	}
	
	if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND SORecID=:SO ";
	}
	if($TargetType!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND TargetTypeRecID=:TargetType ";
	}

}
//------------------------------------------------------------------------------------------------------------------------------------------------------------------

else if($ReportType=='AnnualTarget') {
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `target_child` 
                                WHERE `TargetHeaderRecID` IN (SELECT rsh.RecID from targetheader rsh
													LEFT JOIN fin_year m ON rsh.YearRecID=m.RecID
													WHERE m.RecID=:CalYear ";
	if($RegionCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND rsh.RegionRecID=:RegionCmb ";
	}
	if($TerritoryCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND rsh.TerritoryRecID=:TerritoryCmb ";
	}
	if($HeadquarterCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND rsh.HQRecID=:HeadquarterCmb ";
	}
	
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	
	/*if($MonthFrom!='-1' && $MonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (MonthRecID BETWEEN :MonthFrom AND :MonthTo)";
	}*/
	
	
	if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND SORecID=:SO ";
	}
	

}
//-------------------------------------------------------------------------------------------------------------------
else if($ReportType=='BusinessReport') {
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `target_child` 
                                WHERE `TargetHeaderRecID` IN (SELECT rsh.RecID from targetheader rsh
													LEFT JOIN fin_year m ON rsh.YearRecID=m.RecID
													WHERE m.RecID=:CalYear ";
	
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	
	/*if($MonthFrom!='-1' && $MonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (MonthRecID BETWEEN :MonthFrom AND :MonthTo)";
	}
	
	
	if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND SORecID=:SO ";
	}
	*/

}
//______________________________________________________________________________________________________________

else if($ReportType=='BusinessReport2') {
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `target_child` 
                                WHERE `TargetHeaderRecID` IN (SELECT rsh.RecID from targetheader rsh
													LEFT JOIN fin_year m ON rsh.YearRecID=m.RecID
													WHERE m.RecID=:CalYear ";
	
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	
	/*if($MonthFrom!='-1' && $MonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (MonthRecID BETWEEN :MonthFrom AND :MonthTo)";
	}
	
	
	if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND SORecID=:SO ";
	}
	*/

}
else if($ReportType=='DailyReport') {//DR Change
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM daily_report_header drh 
                                LEFT JOIN employee e ON e.RecID=drh.EmployeeRecID
                                LEFT JOIN region r ON r.RecID=e.RegionRecID
                                WHERE Post=1 AND DailyReportDate BETWEEN '$FromDate' AND '$ToDate' ";
    
        
    if($DRRegionCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND e.RegionRecID=:RegionCmb ";
	}
    if($DRTerritoryCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND e.TerritoryRecID=:TerritoryCmb ";
	}
    if($DRHeadquarterCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND e.RegionTerritoryHQRecID=:RegionTerritoryHQCmb ";
	}
	if($DRType!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND drh.DRTypeRecID=:DRTypeRecID ";
	}
    if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND drh.EmployeeRecID=:SO ";
	}
	
	
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt;
	 
	
	

}
/*--------------------------------------------------------------------------------------------------------------------------------------------------------------*/
else if($ReportType=='DailyReportAttendance') {//DR Change
    
    $SelectMonth = $pdo->prepare("SELECT FromDate,ToDate FROM fin_year_month WHERE RecID=:RecID AND FinYearRecID=:FinYearRecID");
    $SelectMonth->bindValue('FinYearRecID',$CalYear);
    $SelectMonth->bindValue('RecID',$SingleMonth);
    $SelectMonth->execute();
    $SelectMonthDS      = $SelectMonth->fetch();
    $YearMonthFromDate  = $SelectMonthDS['FromDate'];
    $YearMonthToDate    = $SelectMonthDS['ToDate'];
    //select month
	
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM daily_report_header drh 
                                LEFT JOIN employee e ON e.RecID=drh.EmployeeRecID
                                LEFT JOIN region r ON r.RecID=e.RegionRecID
                                WHERE Post=1 AND (DailyReportDate BETWEEN '$YearMonthFromDate' AND '$YearMonthToDate') ";
    
         
    if($DRRegionCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND e.RegionRecID=:RegionCmb ";
	}
    if($DRTerritoryCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND e.TerritoryRecID=:TerritoryCmb ";
	}/*
    if($DRHeadquarterCmb!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND e.RegionTerritoryHQRecID=:RegionTerritoryHQCmb ";
	}
	if($DRType!=-1)
	{
		$SelectNoOfRecordsTxt.=" AND drh.DRTypeRecID=:DRTypeRecID ";
	}
    if($SO!='')
	{
		$SelectNoOfRecordsTxt.=" AND drh.EmployeeRecID=:SO ";
	}*/
	
	
	 $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt;
	 
	
	

}
/*--------------------------------------------------------------------------------------------------------------------------------------------------------------*/

else if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock') //------------------------------------------------------------------
{
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
                                FROM `primarysale` ps
                                LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
                                LEFT JOIN distributor_ch dch ON dch.DistributorRecID=d.RecID
                                LEFT JOIN region r ON r.RecID=dch.RegionRecID
    							LEFT JOIN region_territory tr ON tr.RecID=dch.TerritoryRecID
    							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
    							LEFT JOIN product p ON p.RecID=ppc.ProductRecID
    							LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
                                WHERE ps.RecID!=0 AND (ps.Quantity-ps.QuantitySold)>0 ";
	
	if($RegionCmb!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND dch.RegionRecID =:Region ";
	}	
	if($TerritoryCmb!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND dch.TerritoryRecID=:Territory ";
	}
	if($HeadquarterCmb!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND dch.HeadquarterRecID=:Headquarter ";
	}	
	/*if($FromDate!='-1' && $ToDate!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (TrsDate BETWEEN :FromDate AND :ToDate)";
	}*/
	/*if($MonthFrom!='-1' && $MonthTo!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND (FinYearMonthRecID BETWEEN :MonthFrom AND :MonthTo)";
	}*/	
	
   // $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	
	if($Distributor!='')
	{
		$SelectNoOfRecordsTxt.=" AND ps.DistributorRecID=:Distributor ";
	}
	
	if($InvoiceNo!='')
	{
		$SelectNoOfRecordsTxt.=" AND ps.InvoiceNo LIKE :InvoiceNo ";
	}
	
	if($ProductSegment!='')
	{
		$SelectNoOfRecordsTxt.=" AND p.ProductSegmentRecID=:ProductSegment ";
	}	
	if($Product!='')
	{
		$SelectNoOfRecordsTxt.=" AND ppc.ProductRecID=:Product ";
	}	
	
 // echo $SelectNoOfRecordsTxt;
   // exit;
}
//---------------------------------------------------------------------------------------------------------------------------


else if($ReportType=='primarysale') //------------------------------------------------------------------
{
	$SelectNoOfRecordsTxt=  "SELECT COUNT(*) AS NoOfRecords
						FROM primarysale ps
						LEFT JOIN fin_year_month fym ON fym.RecID=ps.MonthRecID
						LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
						LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
						LEFT JOIN product_packsize_ch ppch ON ppch.RecID=ps.ProductPackSizeRecID
						LEFT JOIN product p ON p.RecID=ppch.ProductRecID
						LEFT JOIN region R ON R.RecID=ps.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=ps.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=ps.HQRecID
                        LEFT JOIN employee e ON ps.EmployeeRecID=e.RecID
						WHERE ps.RecID!=-1 ";
	
	if($SingleMonth!='-1')
	{
		$SelectNoOfRecordsTxt.=" AND ps.MonthRecID =:SingleMonth ";
	}	
	
   // $SelectNoOfRecordsTxt=$SelectNoOfRecordsTxt.")";
	
	if($Distributor!='')
	{
		$SelectNoOfRecordsTxt.=" AND ps.DistributorRecID=:Distributor ";
	}
	
	if($InvoiceNo!='')
	{
		$SelectNoOfRecordsTxt.=" AND ps.InvoiceNo LIKE :InvoiceNo ";
	}
	
	if($ProductSegment!='')
	{
		$SelectNoOfRecordsTxt.=" AND p.ProductSegmentRecID=:ProductSegment ";
	}	
	if($Product!='')
	{
		$SelectNoOfRecordsTxt.=" AND ppc.ProductRecID=:Product ";
	}	
	
 // echo $SelectNoOfRecordsTxt;
   // exit;
}



//----------------------------------------------------------------------------------------------------


//----------------------------------------------------------------------------------------------------------------------------------------------
      
if($ReportType=='RetailSaleNew')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	
	//Bind optional values
	/*if($ReportType=='RetailSaleNew')
	{
		if($FromDate!='-1' && $ToDate!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('FromDate',$FromDate);
				$SelectNoOfRecordsQry->bindValue('ToDate',$ToDate);
		}
	}*/
	
	$SelectNoOfRecordsQry->bindValue('CalYear',$CalYear);
	
	if($ReportType=='RetailSaleNew')
	{
		if($MonthFrom!='-1' && $MonthTo!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('MonthFrom',$MonthFrom);
				$SelectNoOfRecordsQry->bindValue('MonthTo',$MonthTo);
		}
	}
	
	
	
	if($ReportType=='RetailSaleNew')
	{
		if($RegionCmb!='-1')
		{
			
				$SelectNoOfRecordsQry->bindValue('Region',$RegionCmb);
			
		}
	}
	
	if($ReportType=='RetailSaleNew')
	{
		if($TerritoryCmb!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('Territory',$TerritoryCmb);
	
		}
	}
	if($ReportType=='RetailSaleNew')
	{	
		if($HeadquarterCmb!='-1')
		{
			
				$SelectNoOfRecordsQry->bindValue('Headquarter',$HeadquarterCmb);
		}
	}


	if($ReportType=='RetailSaleNew')
	{	
		if($Distributor!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('Distributor',$Distributor);
		}
	}
	if($ReportType=='RetailSaleNew')
	{	
		if($InvoiceNo!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('InvoiceNo',$InvoiceNo);
		}
	}
	
	if($ReportType=='RetailSaleNew')
	{	
		if($ProductSegment!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('ProductSegment',$ProductSegment);
		}
	}
	if($ReportType=='RetailSaleNew')
	{	
		if($Product!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('Product',$Product);
		}
	}
	
	
	$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='RetailSaleNew')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
}

/*********************************/
if($ReportType=='POData')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	

	
	if($ReportType=='POData')
	{
		if($PONumber!='')
		{
				$SelectNoOfRecordsQry->bindValue('PONumber',$PONumber);
		}
	}
    if($ReportType=='POData')
	{
        if($Distributor!='')
        {
            $SelectNoOfRecordsQry->bindValue('Distributor',$Distributor);
        }
    }
    /*if($ReportType=='POData')
	{
        if($SO!='')
        {
            $SelectNoOfRecordsQry->bindValue('SO',$SO);
            
        }
    }*/
    if($ReportType=='POData')
	{
        if($CompanyCmb!='')
        {
            $SelectNoOfRecordsQry->bindValue('CompanyCmb',$CompanyCmb);
        }
    }
    
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='POData')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}
/******************************************/


if($ReportType=='Target')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	$SelectNoOfRecordsQry->bindValue('CalYear',$TargetYear);
	
	/*if($ReportType=='Target')
	{
		if($MonthFrom!='-1' && $MonthTo!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('MonthFrom',$MonthFrom);
				$SelectNoOfRecordsQry->bindValue('MonthTo',$MonthTo);
		}
	}*/
	
	if($ReportType=='Target')
	{
		if($RegionCmb!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('RegionCmb',$RegionCmb);
		}
	}
	if($ReportType=='Target')
	{
		if($TerritoryCmb!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('TerritoryCmb',$TerritoryCmb);
		}
	}
	
	if($ReportType=='Target')
	{
		if($HeadquarterCmb!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('HeadquarterCmb',$HeadquarterCmb);
		}
	}
	/*if($ReportType=='Target')
	{
		if($Customer!='')
		{
			$SelectNoOfRecordsQry->bindValue('Customer',$Customer);
		}
	}*/
	
	if($ReportType=='Target')
	{
		if($SO!='')
		{
			$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}
	}
	
	/*if($ReportType=='Target')
	{
		if($TargetType!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('TargetType',$TargetType);
		}
	}*/
	
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='Target')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}

/********************************************************************************************************************************/

if($ReportType=='CustomerWiseTarget')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	$SelectNoOfRecordsQry->bindValue('CalYear',$TargetYear);
	

	if($ReportType=='CustomerWiseTarget')
	{
		if($TargetMonthFrom!='-1' && $TargetMonthTo!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('TargetMonthFrom',$TargetMonthFrom);
				$SelectNoOfRecordsQry->bindValue('TargetMonthTo',$TargetMonthTo);
		}
	}
	
	if($ReportType=='CustomerWiseTarget')
	{
		if($CustomerSegment!='')
		{
			$SelectNoOfRecordsQry->bindValue('CustomerSegment',$CustomerSegment);
		}
	}
	
	if($ReportType=='CustomerWiseTarget')
	{
		if($SO!='')
		{
			$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}
	}
	
	if($ReportType=='CustomerWiseTarget')
	{
		if($TargetType!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('TargetType',$TargetType);
		}
	}
	
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='CustomerWiseTarget')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}
//--------------------------------------------------------------------------------------------------------------------------------------------------------------------
if($ReportType=='AnnualTarget')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	$SelectNoOfRecordsQry->bindValue('CalYear',$TargetYear);
	
	/*if($ReportType=='Target')
	{
		if($MonthFrom!='-1' && $MonthTo!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('MonthFrom',$MonthFrom);
				$SelectNoOfRecordsQry->bindValue('MonthTo',$MonthTo);
		}
	}*/
	if($ReportType=='AnnualTarget')
	{
		if($RegionCmb!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('RegionCmb',$RegionCmb);
		}
	}
	if($ReportType=='AnnualTarget')
	{
		if($TerritoryCmb!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('TerritoryCmb',$TerritoryCmb);
		}
	}
	
	if($ReportType=='AnnualTarget')
	{
		if($HeadquarterCmb!=-1)
		{
			$SelectNoOfRecordsQry->bindValue('HeadquarterCmb',$HeadquarterCmb);
		}
	}
	
	if($ReportType=='AnnualTarget')
	{
		if($SO!='')
		{
			$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}
	}
	
	
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='AnnualTarget')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}

//---------------------------------------------------------------------------------------------------
if($ReportType=='BusinessReport')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	$SelectNoOfRecordsQry->bindValue('CalYear',$CalYear);
	
	/*if($ReportType=='Target')
	{
		if($MonthFrom!='-1' && $MonthTo!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('MonthFrom',$MonthFrom);
				$SelectNoOfRecordsQry->bindValue('MonthTo',$MonthTo);
		}
	}
	
	
	
	
	if($ReportType=='AnnualTarget')
	{
		if($SO!='')
		{
			$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}
	}*/
	
	
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='BusinessReport')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}
//-----------------------------------------------------------------------------------------------------------


if($ReportType=='BusinessReport2')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	$SelectNoOfRecordsQry->bindValue('CalYear',$CalYear);
	
	/*if($ReportType=='Target')
	{
		if($MonthFrom!='-1' && $MonthTo!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('MonthFrom',$MonthFrom);
				$SelectNoOfRecordsQry->bindValue('MonthTo',$MonthTo);
		}
	}
	
	
	
	
	if($ReportType=='AnnualTarget')
	{
		if($SO!='')
		{
			$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}
	}*/
	
	
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='BusinessReport2')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}


/*********************************/
if($ReportType=='DailyReport')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
 
	
	if($ReportType=='DailyReport')
	{
		if($DRRegionCmb!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('RegionCmb',$DRRegionCmb);
		}
        if($DRTerritoryCmb!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('TerritoryCmb',$DRTerritoryCmb);
		}
        if($DRHeadquarterCmb!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('RegionTerritoryHQCmb',$DRHeadquarterCmb);
		}
        if($DRType!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('DRTypeRecID',$DRType);
		}
        if($SO!='')
		{
				$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}
        
	
        
	}
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='DailyReport')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}

    
        
    
/******************************************/

/*********************************/
if($ReportType=='DailyReportAttendance')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
 
	
	if($ReportType=='DailyReportAttendance')
	{
		if($DRRegionCmb!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('RegionCmb',$DRRegionCmb);
		}
        if($DRTerritoryCmb!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('TerritoryCmb',$DRTerritoryCmb);
		}
        /*if($DRHeadquarterCmb!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('RegionTerritoryHQCmb',$DRHeadquarterCmb);
		}
        if($DRType!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('DRTypeRecID',$DRType);
		}
        if($SO!='')
		{
				$SelectNoOfRecordsQry->bindValue('SO',$SO);
		}*/
        
	
        
	}
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='DailyReportAttendance')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}

/********************************************************************************************/

                            
 if($ReportType=='primarysale')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
 
	
	if($ReportType=='primarysale')
	{
		if($SingleMonth!=-1)
		{
				$SelectNoOfRecordsQry->bindValue('SingleMonth',$SingleMonth);
		}
        if($Distributor!='')
		{
				$SelectNoOfRecordsQry->bindValue('Distributor',$Distributor);
		}
        if($InvoiceNo!='')
		{
				$SelectNoOfRecordsQry->bindValue('InvoiceNo',$InvoiceNo);
		}
        if($ProductSegment!='')
		{
				$SelectNoOfRecordsQry->bindValue('ProductSegment',$ProductSegment);
		}
        if($Product!='')
		{
				$SelectNoOfRecordsQry->bindValue('Product',$Product);
		}
      
	
        
	}
$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='primarysale')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
	
}   
/******************************************/

/******************************************pending stock report **************************************************************/

if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
{
	$SelectNoOfRecordsQry = $pdo->prepare($SelectNoOfRecordsTxt);
	
	
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{
		if($RegionCmb!='-1')
		{
			
				$SelectNoOfRecordsQry->bindValue('Region',$RegionCmb);
			
		}
	}
	
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{
		if($TerritoryCmb!='-1')
		{
				$SelectNoOfRecordsQry->bindValue('Territory',$TerritoryCmb);
	
		}
	}
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{	
		if($HeadquarterCmb!='-1')
		{
			
				$SelectNoOfRecordsQry->bindValue('Headquarter',$HeadquarterCmb);
		}
	}


	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{	
		if($Distributor!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('Distributor',$Distributor);
		}
	}
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{	
		if($InvoiceNo!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('InvoiceNo',$InvoiceNo);
		}
	}
	
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{	
		if($ProductSegment!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('ProductSegment',$ProductSegment);
		}
	}
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{	
		if($Product!='')
		{
			
				$SelectNoOfRecordsQry->bindValue('Product',$Product);
		}
	}
	
	
	$SelectNoOfRecordsQry->execute();
	
	if($ReportType=='pendingstock' || $ReportType=='pendingsummarystock')
	{	
		$vNoOfRecords = $NoOfRecordsTarget = 0;
		
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$vNoOfRecords		= $row['NoOfRecords'];
		}
		
	
		
		$data['NoOfRecords']	= $vNoOfRecords;
		$arrCus[] 				= $data;
	}
	else
	{
		$SelectNoOfRecordsQryDS	= $SelectNoOfRecordsQry->fetchAll();
		foreach($SelectNoOfRecordsQryDS as $row)
		{
			$data['NoOfRecords']	= $row['NoOfRecords'];
			$arrCus[] 				= $data;
		}
	}
}


/********************************************************************************************************************************************/


echo (json_encode($arrCus));
?>