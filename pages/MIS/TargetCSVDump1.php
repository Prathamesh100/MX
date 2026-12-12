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

$TruncateTempTable = $pdo->prepare("DELETE FROM targetentrymis_temp WHERE LoggedInID=$LoggedInUser "); //WHERE LoggedInID=$LoggedInUser
//TruncateTempTable->bindValue('LoggedInUser',$LoggedInUser);
$TruncateTempTable->execute();

		  $InsertRecordsInTemptxt=" INSERT INTO targetentrymis_temp(MonthRecID,CustomerRecID,TargetTypeRecID,SORecID,LoggedInID)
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
	
	
	$SelectProductSegmentTxt = "SELECT ProductSegmentRecID,SerialNo FROM productsegment_reagent_temp ORDER BY SerialNo ";
	$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
	$SelectProductSegmentQry->bindValue('FinYear',$TargetYear);
	$SelectProductSegmentQry->execute();
	$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
	//$totalData 		= count($SelectMonthQryDS);
	//$totalFiltered  = $totalData; 
	
	foreach($SelectProductSegmentQryDS as $psrow)
	{
		$ProductSegmentRecID	 		= $psrow['ProductSegmentRecID'];
		$ProductSegmentSerialNo 		= $psrow['SerialNo'];
		
		 $UpdateTargetInTempQryTxt="UPDATE targetentrymis_temp t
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
		 
		 
		 
		 $UpdateRetailSaleInTempQryTxt="UPDATE targetentrymis_temp t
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
$writer->markMergedCell($sheet1, $start_row=0, $start_col=0, $end_row=0, $end_col=45);
$writer->markMergedCell($sheet2, $start_row=0, $start_col=0, $end_row=0, $end_col=23);
$writer->markMergedCell($sheet3, $start_row=0, $start_col=0, $end_row=0, $end_col=23);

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
array('Sr.No.','Month','DCM','','Bases','','RPP','','Biogram','','RPM','','RVSEB','','Emswab','','Colorcult','','Instaprep','','Easybact','','Mycobac','','AR','','Stains','','Ultrapap','','BCS-R','','AST-R','','MIC-R','','Accessories','','SD','','MXPTotal','','SDTotal','','GrandTotal',''),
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
$writer->markMergedCell($sheet1, $start_row=9, $start_col=12, $end_row=9, $end_col=13);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=14, $end_row=9, $end_col=15);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=16, $end_row=9, $end_col=17);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=18, $end_row=9, $end_col=19);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=20, $end_row=9, $end_col=21);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=22, $end_row=9, $end_col=23);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=24, $end_row=9, $end_col=25);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=26, $end_row=9, $end_col=27);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=28, $end_row=9, $end_col=29);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=30, $end_row=9, $end_col=31);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=32, $end_row=9, $end_col=33);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=34, $end_row=9, $end_col=35);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=36, $end_row=9, $end_col=37);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=38, $end_row=9, $end_col=39);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=40, $end_row=9, $end_col=41);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=42, $end_row=9, $end_col=43);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=44, $end_row=9, $end_col=45);
//$writer->markMergedCell($sheet1, $start_row=0, $start_col=46, $end_row=0, $end_col=47);

$SubHeaderRow = array(
array('','','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach','Target','Ach'),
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
$ProdSegTarget1=$ProdSegTarget2=$ProdSegTarget3=$ProdSegTarget4=$ProdSegTarget5=$ProdSegTarget6=$ProdSegTarget7=$ProdSegTarget8=$ProdSegTarget9=$ProdSegTarget10=$ProdSegTarget11=$ProdSegTarget12=$ProdSegTarget13=$ProdSegTarget14=$ProdSegTarget15=$ProdSegTarget16=$ProdSegTarget17=$ProdSegTarget18=$ProdSegTarget19=$MXTargetTotal=$GrandTargetTotal=0;

$ProdSegAch1=$ProdSegAch2=$ProdSegAch3=$ProdSegAch4=$ProdSegAch5=$ProdSegAch6=$ProdSegAch7=$ProdSegAch8=$ProdSegAch9=$ProdSegAch10=$ProdSegAch11=$ProdSegAch12=$ProdSegAch13=$ProdSegAch14=$ProdSegAch15=$ProdSegAch16=$ProdSegAch17=$ProdSegAch18=$ProdSegAch19=$MXAchTotal=$GrandAchTotal=0;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	$Printrow['SRNo'] 		= $i;
	$Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetentrymis_temp tc ";
			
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
					$Printrow['ProdSegTarget5'] 		= $eddrow['ProdSegTarget5'];
					$Printrow['ProdSegAch5'] 			= $eddrow['ProdSegAch5'];
					$Printrow['ProdSegTarget6'] 		= $eddrow['ProdSegTarget6'];
					$Printrow['ProdSegAch6'] 			= $eddrow['ProdSegAch6'];
					$Printrow['ProdSegTarget7'] 		= $eddrow['ProdSegTarget7'];
					$Printrow['ProdSegAch7'] 			= $eddrow['ProdSegAch7'];
					$Printrow['ProdSegTarget8'] 		= $eddrow['ProdSegTarget8'];
					$Printrow['ProdSegAch8'] 			= $eddrow['ProdSegAch8'];
					$Printrow['ProdSegTarget9'] 		= $eddrow['ProdSegTarget9'];
					$Printrow['ProdSegAch9'] 			= $eddrow['ProdSegAch9'];
					$Printrow['ProdSegTarget10'] 		= $eddrow['ProdSegTarget10'];
					$Printrow['ProdSegAch10'] 			= $eddrow['ProdSegAch10'];
					$Printrow['ProdSegTarget11'] 		= $eddrow['ProdSegTarget11'];
					$Printrow['ProdSegAch11'] 			= $eddrow['ProdSegAch11'];
					$Printrow['ProdSegTarget12'] 		= $eddrow['ProdSegTarget12'];
					$Printrow['ProdSegAch12'] 			= $eddrow['ProdSegAch12'];
					$Printrow['ProdSegTarget13'] 		= $eddrow['ProdSegTarget13'];
					$Printrow['ProdSegAch13'] 			= $eddrow['ProdSegAch13'];
					$Printrow['ProdSegTarget14'] 		= $eddrow['ProdSegTarget14'];
					$Printrow['ProdSegAch14'] 			= $eddrow['ProdSegAch14'];
					$Printrow['ProdSegTarget15'] 		= $eddrow['ProdSegTarget15'];
					$Printrow['ProdSegAch15'] 			= $eddrow['ProdSegAch15'];
					$Printrow['ProdSegTarget16'] 		= $eddrow['ProdSegTarget16'];
					$Printrow['ProdSegAch16'] 			= $eddrow['ProdSegAch16'];
					$Printrow['ProdSegTarget17'] 		= $eddrow['ProdSegTarget17'];
					$Printrow['ProdSegAch17'] 			= $eddrow['ProdSegAch17'];
					$Printrow['ProdSegTarget18'] 		= $eddrow['ProdSegTarget18'];
					$Printrow['ProdSegAch18'] 			= $eddrow['ProdSegAch18'];
					$Printrow['ProdSegTarget19'] 		= $eddrow['ProdSegTarget19'];
					$Printrow['ProdSegAch19'] 			= $eddrow['ProdSegAch19'];
					
					
					$Printrow['MXTargetTotal'] = $eddrow['ProdSegTarget1']+$eddrow['ProdSegTarget2']+$eddrow['ProdSegTarget3']+$eddrow['ProdSegTarget4']+$eddrow['ProdSegTarget5']+$eddrow['ProdSegTarget6']+$eddrow['ProdSegTarget7']+$eddrow['ProdSegTarget8']+$eddrow['ProdSegTarget9']+$eddrow['ProdSegTarget10']+$eddrow['ProdSegTarget11']+$eddrow['ProdSegTarget12']+$eddrow['ProdSegTarget13']+$eddrow['ProdSegTarget14']+$eddrow['ProdSegTarget15']+$eddrow['ProdSegTarget16']+$eddrow['ProdSegTarget17']+$eddrow['ProdSegTarget18'];
					
					$MX=$eddrow['ProdSegTarget1']+$eddrow['ProdSegTarget2']+$eddrow['ProdSegTarget3']+$eddrow['ProdSegTarget4']+$eddrow['ProdSegTarget5']+$eddrow['ProdSegTarget6']+$eddrow['ProdSegTarget7']+$eddrow['ProdSegTarget8']+$eddrow['ProdSegTarget9']+$eddrow['ProdSegTarget10']+$eddrow['ProdSegTarget11']+$eddrow['ProdSegTarget12']+$eddrow['ProdSegTarget13']+$eddrow['ProdSegTarget14']+$eddrow['ProdSegTarget15']+$eddrow['ProdSegTarget16']+$eddrow['ProdSegTarget17']+$eddrow['ProdSegTarget18'];
					
					
					$Printrow['MXAchTotal'] = $eddrow['ProdSegAch1']+$eddrow['ProdSegAch2']+$eddrow['ProdSegAch3']+$eddrow['ProdSegAch4']+$eddrow['ProdSegAch5']+$eddrow['ProdSegAch6']+$eddrow['ProdSegAch7']+$eddrow['ProdSegAch8']+$eddrow['ProdSegAch9']+$eddrow['ProdSegAch10']+$eddrow['ProdSegAch11']+$eddrow['ProdSegAch12']+$eddrow['ProdSegAch13']+$eddrow['ProdSegAch14']+$eddrow['ProdSegAch15']+$eddrow['ProdSegAch16']+$eddrow['ProdSegAch17']+$eddrow['ProdSegAch18'];
					
					$MXAch = $eddrow['ProdSegAch1']+$eddrow['ProdSegAch2']+$eddrow['ProdSegAch3']+$eddrow['ProdSegAch4']+$eddrow['ProdSegAch5']+$eddrow['ProdSegAch6']+$eddrow['ProdSegAch7']+$eddrow['ProdSegAch8']+$eddrow['ProdSegAch9']+$eddrow['ProdSegAch10']+$eddrow['ProdSegAch11']+$eddrow['ProdSegAch12']+$eddrow['ProdSegAch13']+$eddrow['ProdSegAch14']+$eddrow['ProdSegAch15']+$eddrow['ProdSegAch16']+$eddrow['ProdSegAch17']+$eddrow['ProdSegAch18'];
					
					$Printrow['SDTargetTotal'] = $eddrow['ProdSegTarget19'];
					$Printrow['SDAchTotal'] = $eddrow['ProdSegAch19'];
					
					
					$Printrow['GrandTargetTotal']=$Printrow['MXTargetTotal']+$Printrow['SDTargetTotal'];
					$GrandTarget=$Printrow['MXTargetTotal']+$Printrow['SDTargetTotal'];
					
					$Printrow['GrandAchTotal']=$Printrow['MXAchTotal']+$Printrow['SDAchTotal'];
					$GrandAch=$Printrow['MXAchTotal']+$Printrow['SDAchTotal'];
					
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
					if($key=='ProdSegTarget5')
					{
						$ProdSegTarget5+=$eddrow[$key];
					}
					if($key=='ProdSegTarget6')
					{
						$ProdSegTarget6+=$eddrow[$key];
					}
					if($key=='ProdSegTarget7')
					{
						$ProdSegTarget7+=$eddrow[$key];
					}
					if($key=='ProdSegTarget8')
					{
						$ProdSegTarget8+=$eddrow[$key];
					}
					if($key=='ProdSegTarget9')
					{
						$ProdSegTarget9+=$eddrow[$key];
					}
					if($key=='ProdSegTarget10')
					{
						$ProdSegTarget10+=$eddrow[$key];
					}
					if($key=='ProdSegTarget11')
					{
						$ProdSegTarget11+=$eddrow[$key];
					}
					if($key=='ProdSegTarget12')
					{
						$ProdSegTarget12+=$eddrow[$key];
					}
					if($key=='ProdSegTarget13')
					{
						$ProdSegTarget13+=$eddrow[$key];
					}
					if($key=='ProdSegTarget14')
					{
						$ProdSegTarget14+=$eddrow[$key];
					}
					if($key=='ProdSegTarget15')
					{
						$ProdSegTarget15+=$eddrow[$key];
					}
					if($key=='ProdSegTarget16')
					{
						$ProdSegTarget16+=$eddrow[$key];
					}
					if($key=='ProdSegTarget17')
					{
						$ProdSegTarget17+=$eddrow[$key];
					}
					if($key=='ProdSegTarget18')
					{
						$ProdSegTarget18+=$eddrow[$key];
					}
					if($key=='ProdSegTarget19')
					{
						$ProdSegTarget19+=$eddrow[$key];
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
					if($key=='ProdSegAch5')
					{
						$ProdSegAch5+=$eddrow[$key];
					}
					if($key=='ProdSegAch6')
					{
						$ProdSegAch6+=$eddrow[$key];
					}
					if($key=='ProdSegAch7')
					{
						$ProdSegAch7+=$eddrow[$key];
					}
					if($key=='ProdSegAch8')
					{
						$ProdSegAch8+=$eddrow[$key];
					}
					if($key=='ProdSegAch9')
					{
						$ProdSegAch9+=$eddrow[$key];
					}
					if($key=='ProdSegAch10')
					{
						$ProdSegAch10+=$eddrow[$key];
					}
					if($key=='ProdSegAch11')
					{
						$ProdSegAch11+=$eddrow[$key];
					}
					if($key=='ProdSegAch12')
					{
						$ProdSegAch12+=$eddrow[$key];
					}
					if($key=='ProdSegAch13')
					{
						$ProdSegAch13+=$eddrow[$key];
					}
					if($key=='ProdSegAch14')
					{
						$ProdSegAch14+=$eddrow[$key];
					}
					if($key=='ProdSegAch15')
					{
						$ProdSegAch15+=$eddrow[$key];
					}
					if($key=='ProdSegAch16')
					{
						$ProdSegAch16+=$eddrow[$key];
					}
					if($key=='ProdSegAch17')
					{
						$ProdSegAch17+=$eddrow[$key];
					}
					if($key=='ProdSegAch18')
					{
						$ProdSegAch18+=$eddrow[$key];
					}
					if($key=='ProdSegAch19')
					{
						$ProdSegAch19+=$eddrow[$key];
					}
					
				}	
				$MXTargetTotal+=$MX;
				$MXAchTotal+=$MXAch;
				$GrandTargetTotal+=$GrandTarget;
				$GrandAchTotal+=$GrandAch;
				$writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	$i++;		
			
}


$ProductSegTotalRow = array(
array('Grand Total','',$ProdSegTarget1,$ProdSegAch1,$ProdSegTarget2,$ProdSegAch2,$ProdSegTarget3,$ProdSegAch3,$ProdSegTarget4,$ProdSegAch4,$ProdSegTarget5,$ProdSegAch5,$ProdSegTarget6,$ProdSegAch6,$ProdSegTarget7,$ProdSegAch7,$ProdSegTarget8,$ProdSegAch8,$ProdSegTarget9,$ProdSegAch9,$ProdSegTarget10,$ProdSegAch10,$ProdSegTarget11,$ProdSegAch11,$ProdSegTarget12,$ProdSegAch12,$ProdSegTarget13,$ProdSegAch13,$ProdSegTarget14,$ProdSegAch14,$ProdSegTarget15,$ProdSegAch15,$ProdSegTarget16,$ProdSegAch16,$ProdSegTarget17,$ProdSegAch17,$ProdSegTarget18,$ProdSegAch18,$ProdSegTarget19,$ProdSegAch19,$MXTargetTotal,$MXAchTotal,$ProdSegTarget19,$ProdSegAch19,$GrandTargetTotal,$GrandAchTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet1, $pstotalrow, $styles4);
}
$writer->markMergedCell($sheet1, $start_row=23, $start_col=0, $end_row=23, $end_col=1);
//--------------------------------------------------------------------------------------------------------------------------------------------------------

$Sheet2HeaderRow = array(
array('Sr.No.','Month','DCM','Bases','RPP','Biogram','RPM','RVSEB','Emswab','Colorcult','Instaprep','Easybact','Mycobac','AR','Stains','Ultrapap','BCS-R','AST-R','MIC-R','Accessories','SD','MXPTotal','SDTotal','GrandTotal'),
);

foreach($Sheet2HeaderRow as $sheet2headerrow)
{
	$writer->writeSheetRow($sheet2, $sheet2headerrow, $styles1);
}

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
$ProdSegTarget1=$ProdSegTarget2=$ProdSegTarget3=$ProdSegTarget4=$ProdSegTarget5=$ProdSegTarget6=$ProdSegTarget7=$ProdSegTarget8=$ProdSegTarget9=$ProdSegTarget10=$ProdSegTarget11=$ProdSegTarget12=$ProdSegTarget13=$ProdSegTarget14=$ProdSegTarget15=$ProdSegTarget16=$ProdSegTarget17=$ProdSegTarget18=$ProdSegTarget19=$MXTargetTotal=$GrandTargetTotal=0;

foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	$Sheet2Printrow['SRNo'] 		= $i;
	$Sheet2Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetentrymis_temp tc ";
			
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
			foreach($EDdata as $sheet2eddrow)
			{
			
				foreach($sheet2eddrow as $key=>$val)
				{	
				$MX=0;
					$Sheet2Printrow['ProdSegTarget1'] 		= $sheet2eddrow['ProdSegTarget1'];
					$Sheet2Printrow['ProdSegTarget2'] 		= $sheet2eddrow['ProdSegTarget2'];
					$Sheet2Printrow['ProdSegTarget3'] 		= $sheet2eddrow['ProdSegTarget3'];
					$Sheet2Printrow['ProdSegTarget4'] 		= $sheet2eddrow['ProdSegTarget4'];
					$Sheet2Printrow['ProdSegTarget5'] 		= $sheet2eddrow['ProdSegTarget5'];
					$Sheet2Printrow['ProdSegTarget6'] 		= $sheet2eddrow['ProdSegTarget6'];
					$Sheet2Printrow['ProdSegTarget7'] 		= $sheet2eddrow['ProdSegTarget7'];
					$Sheet2Printrow['ProdSegTarget8'] 		= $sheet2eddrow['ProdSegTarget8'];
					$Sheet2Printrow['ProdSegTarget9'] 		= $sheet2eddrow['ProdSegTarget9'];
					$Sheet2Printrow['ProdSegTarget10'] 		= $sheet2eddrow['ProdSegTarget10'];
					$Sheet2Printrow['ProdSegTarget11'] 		= $sheet2eddrow['ProdSegTarget11'];
					$Sheet2Printrow['ProdSegTarget12'] 		= $sheet2eddrow['ProdSegTarget12'];
					$Sheet2Printrow['ProdSegTarget13'] 		= $sheet2eddrow['ProdSegTarget13'];
					$Sheet2Printrow['ProdSegTarget14'] 		= $sheet2eddrow['ProdSegTarget14'];
					$Sheet2Printrow['ProdSegTarget15'] 		= $sheet2eddrow['ProdSegTarget15'];
					$Sheet2Printrow['ProdSegTarget16'] 		= $sheet2eddrow['ProdSegTarget16'];
					$Sheet2Printrow['ProdSegTarget17'] 		= $sheet2eddrow['ProdSegTarget17'];
					$Sheet2Printrow['ProdSegTarget18'] 		= $sheet2eddrow['ProdSegTarget18'];
					$Sheet2Printrow['ProdSegTarget19'] 		= $sheet2eddrow['ProdSegTarget19'];
					
					
					$Sheet2Printrow['MXTargetTotal'] = $sheet2eddrow['ProdSegTarget1']+$sheet2eddrow['ProdSegTarget2']+$sheet2eddrow['ProdSegTarget3']+$sheet2eddrow['ProdSegTarget4']+$sheet2eddrow['ProdSegTarget5']+$sheet2eddrow['ProdSegTarget6']+$sheet2eddrow['ProdSegTarget7']+$sheet2eddrow['ProdSegTarget8']+$sheet2eddrow['ProdSegTarget9']+$sheet2eddrow['ProdSegTarget10']+$sheet2eddrow['ProdSegTarget11']+$sheet2eddrow['ProdSegTarget12']+$sheet2eddrow['ProdSegTarget13']+$sheet2eddrow['ProdSegTarget14']+$sheet2eddrow['ProdSegTarget15']+$sheet2eddrow['ProdSegTarget16']+$sheet2eddrow['ProdSegTarget17']+$sheet2eddrow['ProdSegTarget18'];
					
					$MX=$sheet2eddrow['ProdSegTarget1']+$sheet2eddrow['ProdSegTarget2']+$sheet2eddrow['ProdSegTarget3']+$sheet2eddrow['ProdSegTarget4']+$sheet2eddrow['ProdSegTarget5']+$sheet2eddrow['ProdSegTarget6']+$sheet2eddrow['ProdSegTarget7']+$sheet2eddrow['ProdSegTarget8']+$sheet2eddrow['ProdSegTarget9']+$sheet2eddrow['ProdSegTarget10']+$sheet2eddrow['ProdSegTarget11']+$sheet2eddrow['ProdSegTarget12']+$sheet2eddrow['ProdSegTarget13']+$sheet2eddrow['ProdSegTarget14']+$sheet2eddrow['ProdSegTarget15']+$sheet2eddrow['ProdSegTarget16']+$sheet2eddrow['ProdSegTarget17']+$sheet2eddrow['ProdSegTarget18'];
					
					
				
					
					$Sheet2Printrow['SDTargetTotal'] = $sheet2eddrow['ProdSegTarget19'];
					
					
					
					$Sheet2Printrow['GrandTargetTotal']=$Sheet2Printrow['MXTargetTotal']+$Sheet2Printrow['SDTargetTotal'];
					$GrandTarget=$Sheet2Printrow['MXTargetTotal']+$Sheet2Printrow['SDTargetTotal'];
					
				
					
					if($key=='ProdSegTarget1')
					{
						$ProdSegTarget1+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget2')
					{
						$ProdSegTarget2+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget3')
					{
						$ProdSegTarget3+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget4')
					{
						$ProdSegTarget4+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget5')
					{
						$ProdSegTarget5+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget6')
					{
						$ProdSegTarget6+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget7')
					{
						$ProdSegTarget7+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget8')
					{
						$ProdSegTarget8+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget9')
					{
						$ProdSegTarget9+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget10')
					{
						$ProdSegTarget10+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget11')
					{
						$ProdSegTarget11+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget12')
					{
						$ProdSegTarget12+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget13')
					{
						$ProdSegTarget13+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget14')
					{
						$ProdSegTarget14+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget15')
					{
						$ProdSegTarget15+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget16')
					{
						$ProdSegTarget16+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget17')
					{
						$ProdSegTarget17+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget18')
					{
						$ProdSegTarget18+=$sheet2eddrow[$key];
					}
					if($key=='ProdSegTarget19')
					{
						$ProdSegTarget19+=$sheet2eddrow[$key];
					}
				/*	if($key=='MXTargetTotal')
					{
						$MXTargetTotal+=$eddrow[$key];
					}*/
					
					
					
				}	
				$MXTargetTotal+=$MX;
				
				$GrandTargetTotal+=$GrandTarget;
			
				$writer->writeSheetRow($sheet2, $Sheet2Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	$i++;		
			
}


$Sheet2ProductSegTotalRow = array(
array('Grand Total','',$ProdSegTarget1,$ProdSegTarget2,$ProdSegTarget3,$ProdSegTarget4,$ProdSegTarget5,$ProdSegTarget6,$ProdSegTarget7,$ProdSegTarget8,$ProdSegTarget9,$ProdSegTarget10,$ProdSegTarget11,$ProdSegTarget12,$ProdSegTarget13,$ProdSegTarget14,$ProdSegTarget15,$ProdSegTarget16,$ProdSegTarget17,$ProdSegTarget18,$ProdSegTarget19,$MXTargetTotal,$ProdSegTarget19,$GrandTargetTotal),
);

foreach($Sheet2ProductSegTotalRow as $sheet2pstotalrow)
{
	$writer->writeSheetRow($sheet2, $sheet2pstotalrow, $styles4);
}
$writer->markMergedCell($sheet2, $start_row=22, $start_col=0, $end_row=22, $end_col=1);
/*-------------------sheet 2 ends here-------------------------------------------------------------------------------*/

$AchHeaderRow = array(
array('Sr.No.','Month','DCM','Bases','RPP','Biogram','RPM','RVSEB','Emswab','Colorcult','Instaprep','Easybact','Mycobac','AR','Stains','Ultrapap','BCS-R','AST-R','MIC-R','Accessories','SD','MXPTotal','SDTotal','GrandTotal'),
);

foreach($AchHeaderRow as $achheaderrow)
{
	$writer->writeSheetRow($sheet3, $achheaderrow, $styles1);
}


//Data
$Sheet3Printrow 		= array();

//-----------------------------------------------------------------------------------------------

$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$TargetYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;

$ProdSegAch1=$ProdSegAch2=$ProdSegAch3=$ProdSegAch4=$ProdSegAch5=$ProdSegAch6=$ProdSegAch7=$ProdSegAch8=$ProdSegAch9=$ProdSegAch10=$ProdSegAch11=$ProdSegAch12=$ProdSegAch13=$ProdSegAch14=$ProdSegAch15=$ProdSegAch16=$ProdSegAch17=$ProdSegAch18=$ProdSegAch19=$MXAchTotal=$GrandAchTotal=0;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	$Sheet3Printrow['SRNo'] 		= $i;
	$Sheet3Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetentrymis_temp tc ";
			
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
			foreach($EDdata as $sheet3eddrow)
			{
			
				foreach($sheet3eddrow as $key=>$val)
				{	
				$MX=0;
					$Sheet3Printrow['ProdSegAch1'] 		= $sheet3eddrow['ProdSegAch1'];
					$Sheet3Printrow['ProdSegAch2'] 			= $sheet3eddrow['ProdSegAch2'];
					$Sheet3Printrow['ProdSegAch3'] 			= $sheet3eddrow['ProdSegAch3'];
					$Sheet3Printrow['ProdSegAch4'] 			= $sheet3eddrow['ProdSegAch4'];
					$Sheet3Printrow['ProdSegAch5'] 			= $sheet3eddrow['ProdSegAch5'];
					$Sheet3Printrow['ProdSegAch6'] 			= $sheet3eddrow['ProdSegAch6'];
					$Sheet3Printrow['ProdSegAch7'] 			= $sheet3eddrow['ProdSegAch7'];
					$Sheet3Printrow['ProdSegAch8'] 			= $sheet3eddrow['ProdSegAch8'];
					$Sheet3Printrow['ProdSegAch9'] 			= $sheet3eddrow['ProdSegAch9'];
					$Sheet3Printrow['ProdSegAch10'] 		= $sheet3eddrow['ProdSegAch10'];
					$Sheet3Printrow['ProdSegAch11'] 		= $sheet3eddrow['ProdSegAch11'];
					$Sheet3Printrow['ProdSegAch12'] 		= $sheet3eddrow['ProdSegAch12'];
					$Sheet3Printrow['ProdSegAch13'] 		= $sheet3eddrow['ProdSegAch13'];
					$Sheet3Printrow['ProdSegAch14'] 		= $sheet3eddrow['ProdSegAch14'];
					$Sheet3Printrow['ProdSegAch15'] 		= $sheet3eddrow['ProdSegAch15'];
					$Sheet3Printrow['ProdSegAch16'] 		= $sheet3eddrow['ProdSegAch16'];
					$Sheet3Printrow['ProdSegAch17'] 		= $sheet3eddrow['ProdSegAch17'];
					$Sheet3Printrow['ProdSegAch18'] 		= $sheet3eddrow['ProdSegAch18'];
					$Sheet3Printrow['ProdSegAch19'] 		= $sheet3eddrow['ProdSegAch19'];
					
					
					
					
					$Sheet3Printrow['MXAchTotal'] = $sheet3eddrow['ProdSegAch1']+$sheet3eddrow['ProdSegAch2']+$sheet3eddrow['ProdSegAch3']+$sheet3eddrow['ProdSegAch4']+$sheet3eddrow['ProdSegAch5']+$sheet3eddrow['ProdSegAch6']+$sheet3eddrow['ProdSegAch7']+$sheet3eddrow['ProdSegAch8']+$sheet3eddrow['ProdSegAch9']+$sheet3eddrow['ProdSegAch10']+$sheet3eddrow['ProdSegAch11']+$sheet3eddrow['ProdSegAch12']+$sheet3eddrow['ProdSegAch13']+$sheet3eddrow['ProdSegAch14']+$sheet3eddrow['ProdSegAch15']+$sheet3eddrow['ProdSegAch16']+$sheet3eddrow['ProdSegAch17']+$sheet3eddrow['ProdSegAch18'];
					
					$MXAch =  $sheet3eddrow['ProdSegAch1']+$sheet3eddrow['ProdSegAch2']+$sheet3eddrow['ProdSegAch3']+$sheet3eddrow['ProdSegAch4']+$sheet3eddrow['ProdSegAch5']+$sheet3eddrow['ProdSegAch6']+$sheet3eddrow['ProdSegAch7']+$sheet3eddrow['ProdSegAch8']+$sheet3eddrow['ProdSegAch9']+$sheet3eddrow['ProdSegAch10']+$sheet3eddrow['ProdSegAch11']+$sheet3eddrow['ProdSegAch12']+$sheet3eddrow['ProdSegAch13']+$sheet3eddrow['ProdSegAch14']+$sheet3eddrow['ProdSegAch15']+$sheet3eddrow['ProdSegAch16']+$sheet3eddrow['ProdSegAch17']+$sheet3eddrow['ProdSegAch18'];
					
	
					$Sheet3Printrow['SDAchTotal'] = $sheet3eddrow['ProdSegAch19'];
					

					
					$Sheet3Printrow['GrandAchTotal']=$Sheet3Printrow['MXAchTotal']+$Sheet3Printrow['SDAchTotal'];
					$GrandAch=$Sheet3Printrow['MXAchTotal']+$Sheet3Printrow['SDAchTotal'];
					
	
					if($key=='ProdSegAch1')
					{
						$ProdSegAch1+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch2')
					{
						$ProdSegAch2+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch3')
					{
						$ProdSegAch3+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch4')
					{
						$ProdSegAch4+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch5')
					{
						$ProdSegAch5+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch6')
					{
						$ProdSegAch6+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch7')
					{
						$ProdSegAch7+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch8')
					{
						$ProdSegAch8+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch9')
					{
						$ProdSegAch9+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch10')
					{
						$ProdSegAch10+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch11')
					{
						$ProdSegAch11+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch12')
					{
						$ProdSegAch12+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch13')
					{
						$ProdSegAch13+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch14')
					{
						$ProdSegAch14+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch15')
					{
						$ProdSegAch15+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch16')
					{
						$ProdSegAch16+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch17')
					{
						$ProdSegAch17+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch18')
					{
						$ProdSegAch18+=$sheet3eddrow[$key];
					}
					if($key=='ProdSegAch19')
					{
						$ProdSegAch19+=$sheet3eddrow[$key];
					}
					
				}	
				$MXAchTotal+=$MXAch;
				$GrandAchTotal+=$GrandAch;
				$writer->writeSheetRow($sheet3, $Sheet3Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	$i++;		
			
}


$Sheet3ProductSegTotalRow = array(
array('Grand Total','',$ProdSegAch1,$ProdSegAch2,$ProdSegAch3,$ProdSegAch4,$ProdSegAch5,$ProdSegAch6,$ProdSegAch7,$ProdSegAch8,$ProdSegAch9,$ProdSegAch10,$ProdSegAch11,$ProdSegAch12,$ProdSegAch13,$ProdSegAch14,$ProdSegAch15,$ProdSegAch16,$ProdSegAch17,$ProdSegAch18,$ProdSegAch19,$MXAchTotal,$ProdSegAch19,$GrandAchTotal),
);

foreach($Sheet3ProductSegTotalRow as $sheet3pstotalrow)
{
	$writer->writeSheetRow($sheet3, $sheet3pstotalrow, $styles4);
}
$writer->markMergedCell($sheet3, $start_row=22, $start_col=0, $end_row=22, $end_col=1);
/*-----------------------------------------------------*/
//Write to file
$xlsFile = 'TargetEntryDataReport[Reagent]'.date('Y-m-d His').'.xlsx';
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
