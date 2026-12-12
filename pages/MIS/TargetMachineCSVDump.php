<?php 
include '../../common/global.php';
include '../../common/globalrights.php';
//set_include_path( get_include_path().PATH_SEPARATOR."..");
include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

$LoggedInUser=$_SESSION['session_userid_MXRS'];
ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

$Region			= $_GET['Region'];
$Territory		= $_GET['Territory'];
$Headquarter	= $_GET['Headquarter'];
$SO				= $_GET['SO'];
$TargetYear		= $_GET['TargetYear'];
$Customer		= $_GET['Customer'];
$TargetType		= $_GET['TargetType'];
//$LoggedInUser	= $_GET['LoggedInUser'];

$current_date3         = date('Y-m-d');

$pdo = Database::connect();

$FinYear	='';

$TruncateTempTable = $pdo->prepare("DELETE FROM targetentry_machine_mis_temp WHERE LoggedInID=$LoggedInUser"); //WHERE LoggedInID=$LoggedInUser
//TruncateTempTable->bindValue('LoggedInUser',$LoggedInUser);
$TruncateTempTable->execute();

		  $InsertRecordsInTemptxt=" INSERT INTO targetentry_machine_mis_temp(MonthRecID,CustomerRecID,TargetTypeRecID,SORecID,LoggedInID)
										SELECT RecID,:CustomerRecID,:TargetType,:SO,:LoggedInID
										FROM fin_year_month 
										WHERE FinYearRecID=:TargetYear ";
		  $InsertRecordsInTemp = $pdo->prepare($InsertRecordsInTemptxt); 
		  $InsertRecordsInTemp->bindValue('CustomerRecID',$Customer);
		  $InsertRecordsInTemp->bindValue('TargetType',$TargetType);
		  $InsertRecordsInTemp->bindValue('SO',$SO);
		  $InsertRecordsInTemp->bindValue('LoggedInID',$LoggedInUser);
		  $InsertRecordsInTemp->bindValue('TargetYear',$TargetYear); 
		  $InsertRecordsInTemp->execute();
		  	
			
			
$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID,FromDate,ToDate FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$TargetYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	$FromDate	= $mprow['FromDate'];
	$ToDate		= $mprow['ToDate'];
	
	
	$SelectProductSegmentTxt = "SELECT ProductSegmentRecID,SerialNo FROM productsegmenttemp WHERE TargetTypeRecID=:TargetType ORDER BY SerialNo ";
	$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
	$SelectProductSegmentQry->bindValue('TargetType',$TargetType);
	$SelectProductSegmentQry->execute();
	$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
	//$totalData 		= count($SelectMonthQryDS);
	//$totalFiltered  = $totalData; 
	
	foreach($SelectProductSegmentQryDS as $psrow)
	{
		$ProductSegmentRecID	 		= $psrow['ProductSegmentRecID'];
		$ProductSegmentSerialNo 		= $psrow['SerialNo'];
		
		 $UpdateTargetInTempQryTxt="UPDATE targetentry_machine_mis_temp t
									INNER JOIN (
									SELECT tc.ProductSegmentRecID,tc.CustomerRecID,tc.TargetTypeRecID,tc.MonthRecID,tc.TargetAmount 
									FROM target_child tc WHERE tc.ProductSegmentRecID=:ProductSegmentRecID AND CustomerRecID=:Customer
																				 AND TargetTypeRecID=:TargetType AND MonthRecID=:MonthRecID
									) Y ON Y.CustomerRecID=t.CustomerRecID AND Y.TargetTypeRecID=t.TargetTypeRecID AND Y.MonthRecID=t.MonthRecID AND Y.CustomerRecID=t.CustomerRecID 
									SET ProdSegTarget".$ProductSegmentSerialNo."=Y.TargetAmount  ";
		 $UpdateTargetInTempQry = $pdo->prepare($UpdateTargetInTempQryTxt);
		 $UpdateTargetInTempQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
		 $UpdateTargetInTempQry->bindValue('Customer',$Customer);
		 $UpdateTargetInTempQry->bindValue('TargetType',$TargetType);
		 $UpdateTargetInTempQry->bindValue('MonthRecID',$MonthRecID);
		 $UpdateTargetInTempQry->execute();
		 
		 
		 
		 $UpdateRetailSaleInTempQryTxt="UPDATE targetentry_machine_mis_temp t
									INNER JOIN (
									SELECT tc.ProductSegmentRecID,ph.CustomerRecID,ps.TargetTypeRecID,SUM(tc.Amount) AS TotalAmount 
									FROM purchaseorderchild tc
									LEFT JOIN purchaseorderheader ph ON ph.RecID=tc.POHeaderRecID
									LEFT JOIN productsegment ps ON ps.RecID=tc.ProductSegmentRecID
									 WHERE tc.ProductSegmentRecID=:ProductSegmentRecID AND ph.CustomerRecID=:Customer
																				 AND ps.TargetTypeRecID=:TargetType AND (TrsDate BETWEEN :FromDate AND :ToDate)
																				 GROUP BY tc.ProductSegmentRecID,ph.CustomerRecID
									) Y ON Y.CustomerRecID=t.CustomerRecID AND Y.TargetTypeRecID=t.TargetTypeRecID AND t.MonthRecID=:MonthRecID 
									SET ProdSegAch".$ProductSegmentSerialNo."=Y.TotalAmount  ";
		 $UpdateRetailSaleInTempQry = $pdo->prepare($UpdateRetailSaleInTempQryTxt);
		 $UpdateRetailSaleInTempQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
		 $UpdateRetailSaleInTempQry->bindValue('Customer',$Customer);
		 $UpdateRetailSaleInTempQry->bindValue('TargetType',$TargetType);
		 $UpdateRetailSaleInTempQry->bindValue('FromDate',$FromDate);
		 $UpdateRetailSaleInTempQry->bindValue('ToDate',$ToDate);
		  $UpdateRetailSaleInTempQry->bindValue('MonthRecID',$MonthRecID);
		 $UpdateRetailSaleInTempQry->execute();
	
	}
	
}
		
		
	$FatchRegionName = $pdo->prepare('SELECT RecID,RegionName FROM region WHERE RecID=:Region');
	$FatchRegionName->bindValue('Region',$Region);
	$FatchRegionName->execute();
	
	$FatchRegionNameResult=$FatchRegionName->fetchAll();
	foreach ($FatchRegionNameResult as $rnrow)
	{
		$RegionName=$rnrow['RegionName'];
	}	
	
	$FatchTerritoryName = $pdo->prepare('SELECT RecID,TerritoryName FROM region_territory WHERE RecID=:Territory');
	$FatchTerritoryName->bindValue('Territory',$Territory);
	$FatchTerritoryName->execute();
	
	$FatchTerritoryNameResult=$FatchTerritoryName->fetchAll();
	foreach ($FatchTerritoryNameResult as $tnrow)
	{
		$TerritoryName=$tnrow['TerritoryName'];
	}	
	
	$FatchHeadquarterName = $pdo->prepare('SELECT RecID,RegionTerritoryHQName FROM region_territory_hq WHERE RecID=:Headquarter');
	$FatchHeadquarterName->bindValue('Headquarter',$Headquarter);
	$FatchHeadquarterName->execute();
	
	$FatchHeadquarterNameResult=$FatchHeadquarterName->fetchAll();
	foreach ($FatchHeadquarterNameResult as $hqnrow)
	{
		$HeadquarterName=$hqnrow['RegionTerritoryHQName'];
	}	
	
	$FatchSOName = $pdo->prepare('SELECT RecID,EmployeeName FROM employee WHERE RecID=:SO');
	$FatchSOName->bindValue('SO',$SO);
	$FatchSOName->execute();
	
	$FatchSONameResult=$FatchSOName->fetchAll();
	foreach ($FatchSONameResult as $sorow)
	{
		$SOName=$sorow['EmployeeName'];
	}	
				
	
	$FatchFinYear = $pdo->prepare('SELECT RecID,FinYear FROM fin_year WHERE RecID=:FinYear');
	$FatchFinYear->bindValue('FinYear',$TargetYear);
	$FatchFinYear->execute();
	
	$FinYearResult=$FatchFinYear->fetchAll();
	foreach ($FinYearResult as $xrow)
	{
	$FinYear=$xrow['FinYear'];
	}
	
	$FatchCustomerName = $pdo->prepare('SELECT RecID,CustomerName FROM customer WHERE RecID=:Customer');
	$FatchCustomerName->bindValue('Customer',$Customer);
	$FatchCustomerName->execute();
	
	$FatchCustomerNameResult=$FatchCustomerName->fetchAll();
	foreach ($FatchCustomerNameResult as $crow)
	{
		$CustomerName=$crow['CustomerName'];
	}	
	
	
	$FatchTargetType = $pdo->prepare('SELECT RecID,TargetType FROM target_type WHERE RecID=:TargetType');
	$FatchTargetType->bindValue('TargetType',$TargetType);
	$FatchTargetType->execute();
	
	$FatchTargetTypeResult=$FatchTargetType->fetchAll();
	foreach ($FatchTargetTypeResult as $ttrow)
	{
		$TargetTypeName=$ttrow['TargetType'];
	}	

//--------------------------------------------------------------------------------------------------------------------------------------------------------
//Define Styles
$styles1 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'center', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
$styles2 = array( ['font-style'=>'bold'],array(),array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array());
$styles3 = array();
$styles4 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'right', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
//--------------------------------------------------------------------------------------------------------------------------------------------------------

$writer = new XLSXWriter();
$sheet1 = 'Target_Ach_Report';

$sheet2 = 'Target_Report';

$sheet3 = 'Ach_Report';
//--------------------------------------------------------------------------------------------------------------------------------------------------------
$ReportTypeRow = array(
array('Target Data Entry Report'),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet1, $reporttypeheaderrow, $styles2);
	$writer->writeSheetRow($sheet2, $reporttypeheaderrow, $styles2);
	$writer->writeSheetRow($sheet3, $reporttypeheaderrow, $styles2);
}
$writer->markMergedCell($sheet1, $start_row=0, $start_col=0, $end_row=0, $end_col=11);
$writer->markMergedCell($sheet2, $start_row=0, $start_col=0, $end_row=0, $end_col=6);
$writer->markMergedCell($sheet3, $start_row=0, $start_col=0, $end_row=0, $end_col=6);

$SelectedDisplayData	= array(
array('Region :',$RegionName),
array('Territory :',$TerritoryName),
array('Headquarter :',$HeadquarterName),
array('SO :',$SOName),
array('Year :',$FinYear),
array('Customer :',$CustomerName),
array('Target Type :',$TargetTypeName),
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet1, $selecteddisplaydatarow, $styles2);
	$writer->writeSheetRow($sheet2, $selecteddisplaydatarow, $styles2);
	$writer->writeSheetRow($sheet3, $selecteddisplaydatarow, $styles2);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------
//1) Display selected filter options
//Header
$HeaderRow = array(
array('Sr.No.','Month','ACCUBAS AX2','','Micropro-BCS','','Micropro-AST','','Micropro-MIC','','GrandTotal',''),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet1, $headerrow, $styles1);
}
$writer->markMergedCell($sheet1, $start_row=9, $start_col=0, $end_row=10, $end_col=0);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=1, $end_row=10, $end_col=1);

$writer->markMergedCell($sheet1, $start_row=9, $start_col=2, $end_row=9, $end_col=3);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=4, $end_row=9, $end_col=5);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=6, $end_row=9, $end_col=7);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=8, $end_row=9, $end_col=9);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=10, $end_row=9, $end_col=11);

//$writer->markMergedCell($sheet1, $start_row=0, $start_col=46, $end_row=0, $end_col=47);

$SubHeaderRow = array(
array('','','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach'),
);
//,'Target','Ach'
foreach($SubHeaderRow as $subheaderrow)
{
	$writer->writeSheetRow($sheet1, $subheaderrow, $styles1);
}
//Data
$Printrow 		= array();
$datastart_row 	= 2;//Check this value with header
$dataend_row	= 2;
//-----------------------------------------------------------------------------------------------

$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$TargetYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
$ProdSegTarget1=$ProdSegTarget2=$ProdSegTarget3=$ProdSegTarget4=$GrandTargetTotal=0;

$ProdSegAch1=$ProdSegAch2=$ProdSegAch3=$ProdSegAch4=$GrandAchTotal=0;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	$Printrow['SRNo'] 		= $i;
	$Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetentry_machine_mis_temp tc ";
			
			$SelectTargetDisplayTxt1.="		WHERE tc.MonthRecID=$MonthRecID AND tc.SORecID=$SO AND tc.TargetTypeRecID=$TargetType AND tc.LoggedInID=$LoggedInUser "; //
			if($Customer!='')
			{
				$SelectTargetDisplayTxt1.=" AND tc.CustomerRecID='$Customer' ";		
			}
			
			
			//Prepare and bind mandatory values
			$SelectTargetDetailsDataQry	= $pdo->prepare($SelectTargetDisplayTxt1);
	//Execute all queries
			$SelectTargetDetailsDataQry->execute();
			$EDdata	= $SelectTargetDetailsDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $eddrow)
			{
			
				foreach($eddrow as $key=>$val)
				{	
				$MX=0;
					$Printrow['ProdSegTarget1'] 		= $eddrow['ProdSegTarget1'];
					$Printrow['ProdSegAch1'] 			= $eddrow['ProdSegAch1'];
					$Printrow['ProdSegTarget2'] 		= $eddrow['ProdSegTarget2'];
					$Printrow['ProdSegAch2'] 			= $eddrow['ProdSegAch2'];
					$Printrow['ProdSegTarget3'] 		= $eddrow['ProdSegTarget3'];
					$Printrow['ProdSegAch3'] 			= $eddrow['ProdSegAch3'];
					$Printrow['ProdSegTarget4'] 		= $eddrow['ProdSegTarget4'];
					$Printrow['ProdSegAch4'] 			= $eddrow['ProdSegAch4'];
					
					
					
					$Printrow['GrandTargetTotal'] = $eddrow['ProdSegTarget1']+$eddrow['ProdSegTarget2']+$eddrow['ProdSegTarget3']+$eddrow['ProdSegTarget4'];
					
					$MX=$eddrow['ProdSegTarget1']+$eddrow['ProdSegTarget2']+$eddrow['ProdSegTarget3']+$eddrow['ProdSegTarget4'];
					
					
					$Printrow['GrandAchTotal'] = $eddrow['ProdSegAch1']+$eddrow['ProdSegAch2']+$eddrow['ProdSegAch3']+$eddrow['ProdSegAch4'];
					
					$MXAch = $eddrow['ProdSegAch1']+$eddrow['ProdSegAch2']+$eddrow['ProdSegAch3']+$eddrow['ProdSegAch4'];
					
					
		
					
					if($key=='ProdSegTarget1')
					{
						$ProdSegTarget1+=$eddrow[$key];
					}
					if($key=='ProdSegTarget2')
					{
						$ProdSegTarget2+=$eddrow[$key];
					}
					if($key=='ProdSegTarget3')
					{
						$ProdSegTarget3+=$eddrow[$key];
					}
					if($key=='ProdSegTarget4')
					{
						$ProdSegTarget4+=$eddrow[$key];
					}
					
					
					
					
					if($key=='ProdSegAch1')
					{
						$ProdSegAch1+=$eddrow[$key];
					}
					if($key=='ProdSegAch2')
					{
						$ProdSegAch2+=$eddrow[$key];
					}
					if($key=='ProdSegAch3')
					{
						$ProdSegAch3+=$eddrow[$key];
					}
					if($key=='ProdSegAch4')
					{
						$ProdSegAch4+=$eddrow[$key];
					}
										
				}	
				$GrandTargetTotal+=$MX;
				$GrandAchTotal+=$MXAch;
				
				$writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	$i++;		
			
}


$ProductSegTotalRow = array(
array('Grand Total','',$ProdSegTarget1,$ProdSegAch1,$ProdSegTarget2,$ProdSegAch2,$ProdSegTarget3,$ProdSegAch3,$ProdSegTarget4,$ProdSegAch4,$GrandTargetTotal,$GrandAchTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet1, $pstotalrow, $styles4);
}
$writer->markMergedCell($sheet1, $start_row=23, $start_col=0, $end_row=23, $end_col=1);

/*-------------------2nd sheet starts----------------------------------*/

$HeaderRow = array(
array('Sr.No.','Month','ACCUBAS AX2','Micropro-BCS','Micropro-AST','Micropro-MIC','GrandTotal'),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet2, $headerrow, $styles1);
}

//Data
$Sheet2Printrow 		= array();

//-----------------------------------------------------------------------------------------------

$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$TargetYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
$ProdSegTarget1=$ProdSegTarget2=$ProdSegTarget3=$ProdSegTarget4=$GrandTargetTotal=0;

$ProdSegAch1=$ProdSegAch2=$ProdSegAch3=$ProdSegAch4=$GrandAchTotal=0;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	$Sheet2Printrow['SRNo'] 		= $i;
	$Sheet2Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetentry_machine_mis_temp tc ";
			
			$SelectTargetDisplayTxt1.="		WHERE tc.MonthRecID=$MonthRecID AND tc.SORecID=$SO AND tc.TargetTypeRecID=$TargetType AND tc.LoggedInID=$LoggedInUser "; //
			if($Customer!='')
			{
				$SelectTargetDisplayTxt1.=" AND tc.CustomerRecID='$Customer' ";		
			}
			
			
			//Prepare and bind mandatory values
			$SelectTargetDetailsDataQry	= $pdo->prepare($SelectTargetDisplayTxt1);
	//Execute all queries
			$SelectTargetDetailsDataQry->execute();
			$EDdata	= $SelectTargetDetailsDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $Sheet2eddrow)
			{
			
				foreach($Sheet2eddrow as $key=>$val)
				{	
				$MX=0;
					$Sheet2Printrow['ProdSegTarget1'] 		= $Sheet2eddrow['ProdSegTarget1'];
					$Sheet2Printrow['ProdSegTarget2'] 		= $Sheet2eddrow['ProdSegTarget2'];
					$Sheet2Printrow['ProdSegTarget3'] 		= $Sheet2eddrow['ProdSegTarget3'];
					$Sheet2Printrow['ProdSegTarget4'] 		= $Sheet2eddrow['ProdSegTarget4'];
					
					
					
					$Sheet2Printrow['GrandTargetTotal'] = $Sheet2eddrow['ProdSegTarget1']+$Sheet2eddrow['ProdSegTarget2']+$Sheet2eddrow['ProdSegTarget3']+$Sheet2eddrow['ProdSegTarget4'];
					
					$MX=$Sheet2eddrow['ProdSegTarget1']+$Sheet2eddrow['ProdSegTarget2']+$Sheet2eddrow['ProdSegTarget3']+$Sheet2eddrow['ProdSegTarget4'];
					

					
					if($key=='ProdSegTarget1')
					{
						$ProdSegTarget1+=$Sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget2')
					{
						$ProdSegTarget2+=$Sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget3')
					{
						$ProdSegTarget3+=$Sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget4')
					{
						$ProdSegTarget4+=$Sheet2eddrow[$key];
					}
					
					
					
										
				}	
				$GrandTargetTotal+=$MX;
				
				$writer->writeSheetRow($sheet2, $Sheet2Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	$i++;		
			
}


$Sheet2ProductSegTotalRow = array(
array('Grand Total','',$ProdSegTarget1,$ProdSegTarget2,$ProdSegTarget3,$ProdSegTarget4,$GrandTargetTotal),
);

foreach($Sheet2ProductSegTotalRow as $sheet2pstotalrow)
{
	$writer->writeSheetRow($sheet2, $sheet2pstotalrow, $styles4);
}
$writer->markMergedCell($sheet2, $start_row=22, $start_col=0, $end_row=22, $end_col=1);
/*------------------------------------------------*/



$HeaderRow = array(
array('Sr.No.','Month','ACCUBAS AX2','Micropro-BCS','Micropro-AST','Micropro-MIC','GrandTotal'),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet3, $headerrow, $styles1);
}

//Data
$Sheet2Printrow 		= array();

//-----------------------------------------------------------------------------------------------

$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$TargetYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;

$ProdSegAch1=$ProdSegAch2=$ProdSegAch3=$ProdSegAch4=$GrandAchTotal=0;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	$Sheet3Printrow['SRNo'] 		= $i;
	$Sheet3Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetentry_machine_mis_temp tc ";
			
			$SelectTargetDisplayTxt1.="		WHERE tc.MonthRecID=$MonthRecID AND tc.SORecID=$SO AND tc.TargetTypeRecID=$TargetType AND tc.LoggedInID=$LoggedInUser "; //
			if($Customer!='')
			{
				$SelectTargetDisplayTxt1.=" AND tc.CustomerRecID='$Customer' ";		
			}
			
			
			//Prepare and bind mandatory values
			$SelectTargetDetailsDataQry	= $pdo->prepare($SelectTargetDisplayTxt1);
	//Execute all queries
			$SelectTargetDetailsDataQry->execute();
			$EDdata	= $SelectTargetDetailsDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $Sheet3eddrow)
			{
			
				foreach($Sheet3eddrow as $key=>$val)
				{	
				$MX=0;
					$Sheet3Printrow['ProdSegAch1'] 		= $Sheet3eddrow['ProdSegAch1'];
					$Sheet3Printrow['ProdSegAch2'] 		= $Sheet3eddrow['ProdSegAch2'];
					$Sheet3Printrow['ProdSegAch3'] 		= $Sheet3eddrow['ProdSegAch3'];
					$Sheet3Printrow['ProdSegAch4'] 		= $Sheet3eddrow['ProdSegAch4'];
					
					
					
					$Sheet3Printrow['GrandAchTotal'] = $Sheet3eddrow['ProdSegAch1']+$Sheet3eddrow['ProdSegAch2']+$Sheet3eddrow['ProdSegAch3']+$Sheet3eddrow['ProdSegAch4'];
					
					$MXAch=$Sheet3eddrow['ProdSegAch1']+$Sheet3eddrow['ProdSegAch2']+$Sheet3eddrow['ProdSegAch3']+$Sheet3eddrow['ProdSegAch4'];
					

					
					if($key=='ProdSegAch1')
					{
						$ProdSegAch1+=$Sheet3eddrow[$key];
					}
					if($key=='ProdSegAch2')
					{
						$ProdSegAch2+=$Sheet3eddrow[$key];
					}
					if($key=='ProdSegAch3')
					{
						$ProdSegAch3+=$Sheet3eddrow[$key];
					}
					if($key=='ProdSegAch4')
					{
						$ProdSegAch4+=$Sheet3eddrow[$key];
					}
					
					
					
										
				}	
				$GrandAchTotal+=$MXAch;
				
				$writer->writeSheetRow($sheet3, $Sheet3Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	$i++;		
			
}


$Sheet3ProductSegTotalRow = array(
array('Grand Total','',$ProdSegAch1,$ProdSegAch2,$ProdSegAch3,$ProdSegAch4,$GrandAchTotal),
);

foreach($Sheet3ProductSegTotalRow as $sheet3pstotalrow)
{
	$writer->writeSheetRow($sheet3, $sheet3pstotalrow, $styles4);
}
$writer->markMergedCell($sheet3, $start_row=22, $start_col=0, $end_row=22, $end_col=1);

//Write to file
$xlsFile = 'TargetEntryDataReport[Machine]'.date('Y-m-d His').'.xlsx';
$writer->writeToFile($xlsFile);
//$writer->writeToStdOut();
//echo $writer->writeToString();


//File Download
header("Content-Type: application/vnd.ms-excel");
header('Content-Disposition: attachment; filename="' . $xlsFile . '"');
readfile($xlsFile);

//Unlink File
unlink($xlsFile);
exit(0);


?>
