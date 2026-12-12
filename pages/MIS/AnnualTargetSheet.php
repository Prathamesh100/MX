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
//$TargetType		= $_GET['TargetType'];
//$LoggedInUser	= $_GET['LoggedInUser'];

$current_date3         = date('Y-m-d');

$pdo = Database::connect();

$FinYear	='';

$TruncateTempTable = $pdo->prepare("DELETE FROM targetannualentrymis_reagent_temp WHERE LoggedInID=$LoggedInUser "); //WHERE LoggedInID=$LoggedInUser
//TruncateTempTable->bindValue('LoggedInUser',$LoggedInUser);
$TruncateTempTable->execute();

		  $InsertRecordsInTemptxt=" INSERT INTO targetannualentrymis_reagent_temp(MonthRecID,LoggedInID";
		  if($SO!='')
		  {
		 	 $InsertRecordsInTemptxt.=",SORecID ";
		  }
		  if($Region!=-1)
		  {
		 	 $InsertRecordsInTemptxt.=",RegionRecID ";
		  }
		  if($Customer!='')
		  {
		 	 $InsertRecordsInTemptxt.=",CustomerRecID ";
		  }
		  if($Territory!=-1)
		  {
		 	 $InsertRecordsInTemptxt.=",TerritoryRecID ";
		  }
		  if($Headquarter!=-1)
		  {
		 	 $InsertRecordsInTemptxt.=",HQRecID ";
		  }
		   $InsertRecordsInTemptxt.=") ";
			$InsertRecordsInTemptxt.=" SELECT RecID,:LoggedInID ";
		  if($SO!='')
		  {
		 	 $InsertRecordsInTemptxt.=",:SORecID ";
		  }
		  if($Region!=-1)
		  {
		 	 $InsertRecordsInTemptxt.=",:RegionRecID ";
		  }
		  if($Customer!='')
		  {
		  $InsertRecordsInTemptxt.=",:CustomerRecID ";
		  }
		  if($Territory!=-1)
		  {
		  	$InsertRecordsInTemptxt.=",:TerritoryRecID ";
		  }
		  if($Headquarter!=-1)
		  {
		 	 $InsertRecordsInTemptxt.=",:HQRecID ";
		  }
			$InsertRecordsInTemptxt.="	FROM fin_year_month 
										WHERE FinYearRecID=:TargetYear ";
		  $InsertRecordsInTemp = $pdo->prepare($InsertRecordsInTemptxt); 
		  if($Region!=-1)
		  {
		 	 $InsertRecordsInTemp->bindValue('RegionRecID',$Region);
		  }
		  if($Customer!='')
		  {
		 	 $InsertRecordsInTemp->bindValue('CustomerRecID',$Customer);
		  }
		  if($Territory!=-1)
		  {
		  	$InsertRecordsInTemp->bindValue('TerritoryRecID',$Territory);
		  }
		  if($Headquarter!=-1)
		  {
		 	 $InsertRecordsInTemp->bindValue('HQRecID',$Headquarter);
		  }
		 // $InsertRecordsInTemp->bindValue('TargetType',$TargetType);
		  if($SO!='')
		  {
		  $InsertRecordsInTemp->bindValue('SORecID',$SO);
		  }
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
	
	
	$SelectProductSegmentTxt = "SELECT RecID,SerialNo,TargetTypeRecID FROM productsegment ORDER BY SerialNo ";
	$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
	$SelectProductSegmentQry->bindValue('FinYear',$TargetYear);
	$SelectProductSegmentQry->execute();
	$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
	//$totalData 		= count($SelectMonthQryDS);
	//$totalFiltered  = $totalData; 
	
	foreach($SelectProductSegmentQryDS as $psrow)
	{
		$ProductSegmentRecID	 		= $psrow['RecID'];
		$ProductSegmentSerialNo 		= $psrow['SerialNo'];
		$TTRecID						= $psrow['TargetTypeRecID'];
		
		 $UpdateTargetInTempQryTxt="UPDATE targetannualentrymis_reagent_temp t
									INNER JOIN (
									SELECT tc.ProductSegmentRecID,tc.CustomerRecID,tc.TargetTypeRecID,tc.MonthRecID,SUM(tc.TargetAmount) as SUMTargetAmount,th.RegionRecID,
											th.TerritoryRecID,th.HQRecID ,tc.SORecID
									FROM target_child tc
									LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
									WHERE tc.ProductSegmentRecID=:ProductSegmentRecID ";
		if($SO!='')
		{
			 $UpdateTargetInTempQryTxt.=" AND tc.SORecID=:SORecID ";
		}
		if($Region!=-1)
		{
			 $UpdateTargetInTempQryTxt.=" AND th.RegionRecID=:RegionRecID ";
		}
		if($Territory!=-1)
		{
			 $UpdateTargetInTempQryTxt.=" AND th.TerritoryRecID=:TerritoryRecID ";
		}
		if($Headquarter!=-1)
		{
			 $UpdateTargetInTempQryTxt.=" AND th.HQRecID=:HQRecID ";
		}
		if($Customer!='')
		{
			 $UpdateTargetInTempQryTxt.=" AND CustomerRecID=:Customer ";
		}
	   		$UpdateTargetInTempQryTxt.=" AND TargetTypeRecID=:TTRecID AND MonthRecID=:MonthRecID
	   								GROUP BY tc.ProductSegmentRecID";
		
		if($Customer!='')
		{
		 	$UpdateTargetInTempQryTxt.=",tc.CustomerRecID ";
		}
			$UpdateTargetInTempQryTxt.=",tc.MonthRecID ";
		 	$UpdateTargetInTempQryTxt.=") Y ON Y.MonthRecID=t.MonthRecID ";
		if($SO!='')
		{
		 	$UpdateTargetInTempQryTxt.=" AND Y.SORecID=t.SORecID ";
		}
		if($Region!=-1)
		{
			 $UpdateTargetInTempQryTxt.= " AND Y.RegionRecID=t.RegionRecID ";
		}
		if($Territory!=-1)
		{
		 	$UpdateTargetInTempQryTxt.= " AND Y.TerritoryRecID=t.TerritoryRecID ";
		}
		if($Headquarter!=-1)
		{
		 	$UpdateTargetInTempQryTxt.= " AND Y.HQRecID=t.HQRecID ";
		}
		if($Customer!='')
		{
		 	$UpdateTargetInTempQryTxt.= " AND Y.CustomerRecID=t.CustomerRecID ";
		}
		 $UpdateTargetInTempQryTxt.=" SET ProdSegTarget".$ProductSegmentSerialNo."=Y.SUMTargetAmount  ";
		 $UpdateTargetInTempQry = $pdo->prepare($UpdateTargetInTempQryTxt);
		 $UpdateTargetInTempQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
		 if($SO!='')
		 {
		 	$UpdateTargetInTempQry->bindValue('SORecID',$SO);
		 }
		 if($Region!=-1)
		 {
		 	$UpdateTargetInTempQry->bindValue('RegionRecID',$Region);
		 }
		 if($Territory!=-1)
		 {
		 	$UpdateTargetInTempQry->bindValue('TerritoryRecID',$Territory);
		 }
		 if($Headquarter!=-1)
		 {
			 $UpdateTargetInTempQry->bindValue('HQRecID',$Headquarter);
		 }
		 if($Customer!='')
		 {
		 	$UpdateTargetInTempQry->bindValue('Customer',$Customer);
		 }
		 $UpdateTargetInTempQry->bindValue('TTRecID',$TTRecID);
		 $UpdateTargetInTempQry->bindValue('MonthRecID',$MonthRecID);
		 $UpdateTargetInTempQry->execute();
		 
	
	}
	
}
		
	if($Region!=-1)
	{
		$FatchRegionName = $pdo->prepare('SELECT RecID,RegionName FROM region WHERE RecID=:Region');
		$FatchRegionName->bindValue('Region',$Region);
		$FatchRegionName->execute();
		
		$FatchRegionNameResult=$FatchRegionName->fetchAll();
		foreach ($FatchRegionNameResult as $rnrow)
		{
			$RegionName=$rnrow['RegionName'];
		}	
	}
	else
	{
		$RegionName='';
	}	
	
	if($Territory!=-1)
	{
		$FatchTerritoryName = $pdo->prepare('SELECT RecID,TerritoryName FROM region_territory WHERE RecID=:Territory');
		$FatchTerritoryName->bindValue('Territory',$Territory);
		$FatchTerritoryName->execute();
		
		$FatchTerritoryNameResult=$FatchTerritoryName->fetchAll();
		foreach ($FatchTerritoryNameResult as $tnrow)
		{
			$TerritoryName=$tnrow['TerritoryName'];
		}
	}
	else
	{
	$TerritoryName='';
	}	
	
	if($Headquarter!=-1)
	{
		$FatchHeadquarterName = $pdo->prepare('SELECT RecID,RegionTerritoryHQName FROM region_territory_hq WHERE RecID=:Headquarter');
		$FatchHeadquarterName->bindValue('Headquarter',$Headquarter);
		$FatchHeadquarterName->execute();
		
		$FatchHeadquarterNameResult=$FatchHeadquarterName->fetchAll();
		foreach ($FatchHeadquarterNameResult as $hqnrow)
		{
			$HeadquarterName=$hqnrow['RegionTerritoryHQName'];
		}	
	}
	else
	{
		$HeadquarterName='';
	}
	
	if($SO!='')
	{
		$FatchSOName = $pdo->prepare('SELECT RecID,EmployeeName FROM employee WHERE RecID=:SO');
		$FatchSOName->bindValue('SO',$SO);
		$FatchSOName->execute();
		
		$FatchSONameResult=$FatchSOName->fetchAll();
		foreach ($FatchSONameResult as $sorow)
		{
			$SOName=$sorow['EmployeeName'];
		}
	}
	else
	{
		$SOName='';
	}	
				
	
	$FatchFinYear = $pdo->prepare('SELECT RecID,FinYear FROM fin_year WHERE RecID=:FinYear');
	$FatchFinYear->bindValue('FinYear',$TargetYear);
	$FatchFinYear->execute();
	
	$FinYearResult=$FatchFinYear->fetchAll();
	foreach ($FinYearResult as $xrow)
	{
	$FinYear=$xrow['FinYear'];
	}
	
	if($Customer!='')
	{
		$FatchCustomerName = $pdo->prepare('SELECT RecID,CustomerName FROM customer WHERE RecID=:Customer');
		$FatchCustomerName->bindValue('Customer',$Customer);
		$FatchCustomerName->execute();
		
		$FatchCustomerNameResult=$FatchCustomerName->fetchAll();
		foreach ($FatchCustomerNameResult as $crow)
		{
			$CustomerName=$crow['CustomerName'];
		}
	}
	else
	{
		$CustomerName='';
	}	
	
	/*
		$FatchTargetType = $pdo->prepare('SELECT RecID,TargetType FROM target_type WHERE RecID=:TargetType');
		$FatchTargetType->bindValue('TargetType',$TargetType);
		$FatchTargetType->execute();
		
		$FatchTargetTypeResult=$FatchTargetType->fetchAll();
		foreach ($FatchTargetTypeResult as $ttrow)
		{
			$TargetTypeName=$ttrow['TargetType'];
		}
	*/

//--------------------------------------------------------------------------------------------------------------------------------------------------------
//Define Styles
$styles1 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'center', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
$styles2 = array( ['font-style'=>'bold'],array(),array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array());
$styles3 = array();
$styles4 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'right', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
$styles5 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#FF3399', 'halign'=>'center', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
//--------------------------------------------------------------------------------------------------------------------------------------------------------

$writer = new XLSXWriter();
$sheet1 = 'Annual Target Report';

//--------------------------------------------------------------------------------------------------------------------------------------------------------
$ReportTypeRow = array(
array('Annual Target Report'),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet1, $reporttypeheaderrow, $styles2);

}
$writer->markMergedCell($sheet1, $start_row=0, $start_col=0, $end_row=0, $end_col=29);

/*array('Region :',$RegionName),*/
$SelectedDisplayData	= array(
array('Region :',$RegionName),
array('Territory :',$TerritoryName),
array('Headquarter :',$HeadquarterName),
array('SO :',$SOName),
array('Year :',$FinYear),
array('Customer :',$CustomerName),
array(),
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet1, $selecteddisplaydatarow, $styles2);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------
//1) Display selected filter options
//Header
$HeaderBlankRow = array(
array('','','Reagents (Actual Value)','','','','','','','','','','','','','','','','','','','','','','Instruments (Actual Value)','','','','',''),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet1, $headerblankrow, $styles1);
}
$writer->markMergedCell($sheet1, $start_row=9, $start_col=0, $end_row=9, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=2, $end_row=9, $end_col=23);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=24, $end_row=9, $end_col=28);
$HeaderRow = array(
array('Sr.No.','Month','DCM','Bases','RPP','Biogram','RPM','RVSEB','Emswab','Colorcult','Instaprep','Easybact','Mycobac','AR','Stains','Ultrapap','BCS-R','AST-R','MIC-R','Accessories','MXPTotal','SD','SDTotal','Reagent Total','AX2','Micropro-BCS','Micropro-AST','Micropro-MIC','Instrument Total','Monthwise Total'),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet1, $headerrow, $styles1);
}
/*$writer->markMergedCell($sheet1, $start_row=9, $start_col=0, $end_row=10, $end_col=0);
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
*/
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
$ProdSegTarget1=$ProdSegTarget2=$ProdSegTarget3=$ProdSegTarget4=$ProdSegTarget5=$ProdSegTarget6=$ProdSegTarget7=$ProdSegTarget8=$ProdSegTarget9=$ProdSegTarget10=$ProdSegTarget11=$ProdSegTarget12=$ProdSegTarget13=$ProdSegTarget14=$ProdSegTarget15=$ProdSegTarget16=$ProdSegTarget17=$ProdSegTarget18=$ProdSegTarget19=$ProdSegTarget20=$ProdSegTarget21=$ProdSegTarget22=$ProdSegTarget23=$MXTargetTotal=$GrandTargetTotal=$MachineTotal=$FinalTargetTotal=0;

$QuarterTarget1=$QuarterTarget2=$QuarterTarget3=$QuarterTarget4=$QuarterTarget5=$QuarterTarget6=$QuarterTarget7=$QuarterTarget8=$QuarterTarget9=$QuarterTarget10=$QuarterTarget11=$QuarterTarget12=$QuarterTarget13=$QuarterTarget14=$QuarterTarget15=$QuarterTarget16=$QuarterTarget17=$QuarterTarget18=$QuarterTarget19=$QuarterTarget20=$QuarterTarget21=$QuarterTarget22=$QuarterTarget23=0;

$Quarter2Target1=$Quarter2Target2=$Quarter2Target3=$Quarter2Target4=$Quarter2Target5=$Quarter2Target6=$Quarter2Target7=$Quarter2Target8=$Quarter2Target9=$Quarter2Target10=$Quarter2Target11=$Quarter2Target12=$Quarter2Target13=$Quarter2Target14=$Quarter2Target15=$Quarter2Target16=$Quarter2Target17=$Quarter2Target18=$Quarter2Target19=$Quarter2Target20=$Quarter2Target21=$Quarter2Target22=$Quarter2Target23=0;

$Quarter3Target1=$Quarter3Target2=$Quarter3Target3=$Quarter3Target4=$Quarter3Target5=$Quarter3Target6=$Quarter3Target7=$Quarter3Target8=$Quarter3Target9=$Quarter3Target10=$Quarter3Target11=$Quarter3Target12=$Quarter3Target13=$Quarter3Target14=$Quarter3Target15=$Quarter3Target16=$Quarter3Target17=$Quarter3Target18=$Quarter3Target19=$Quarter3Target20=$Quarter3Target21=$Quarter3Target22=$Quarter3Target23=0;

$Quarter4Target1=$Quarter4Target2=$Quarter4Target3=$Quarter4Target4=$Quarter4Target5=$Quarter4Target6=$Quarter4Target7=$Quarter4Target8=$Quarter4Target9=$Quarter4Target10=$Quarter4Target11=$Quarter4Target12=$Quarter4Target13=$Quarter4Target14=$Quarter4Target15=$Quarter4Target16=$Quarter4Target17=$Quarter4Target18=$Quarter4Target19=$Quarter4Target20=$Quarter4Target21=$Quarter4Target22=$Quarter4Target23=0;

foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
	
	$Printrow['SRNo'] 		= $i;
	$Printrow['MonthName'] 		= $mprow['MonthName'];
	
		
			$SelectTargetDisplayTxt1 = "SELECT *
										FROM targetannualentrymis_reagent_temp tc ";
			
			$SelectTargetDisplayTxt1.="		WHERE tc.MonthRecID=$MonthRecID AND tc.LoggedInID=$LoggedInUser "; //
			if($SO!='')
			{
				$SelectTargetDisplayTxt1.=" AND tc.SORecID='$SO' ";		
			}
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
					$Printrow['ProdSegTarget2'] 		= $eddrow['ProdSegTarget2'];
					$Printrow['ProdSegTarget3'] 		= $eddrow['ProdSegTarget3'];
					$Printrow['ProdSegTarget4'] 		= $eddrow['ProdSegTarget4'];
					$Printrow['ProdSegTarget5'] 		= $eddrow['ProdSegTarget5'];
					$Printrow['ProdSegTarget6'] 		= $eddrow['ProdSegTarget6'];
					$Printrow['ProdSegTarget7'] 		= $eddrow['ProdSegTarget7'];
					$Printrow['ProdSegTarget8'] 		= $eddrow['ProdSegTarget8'];
					$Printrow['ProdSegTarget9'] 		= $eddrow['ProdSegTarget9'];
					$Printrow['ProdSegTarget10'] 		= $eddrow['ProdSegTarget10'];
					$Printrow['ProdSegTarget11'] 		= $eddrow['ProdSegTarget11'];
					$Printrow['ProdSegTarget12'] 		= $eddrow['ProdSegTarget12'];
					$Printrow['ProdSegTarget13'] 		= $eddrow['ProdSegTarget13'];
					$Printrow['ProdSegTarget14'] 		= $eddrow['ProdSegTarget14'];
					$Printrow['ProdSegTarget15'] 		= $eddrow['ProdSegTarget15'];
					$Printrow['ProdSegTarget16'] 		= $eddrow['ProdSegTarget16'];
					$Printrow['ProdSegTarget17'] 		= $eddrow['ProdSegTarget17'];
					$Printrow['ProdSegTarget18'] 		= $eddrow['ProdSegTarget18'];
					
					$Printrow['MXTargetTotal'] = $eddrow['ProdSegTarget1']+$eddrow['ProdSegTarget2']+$eddrow['ProdSegTarget3']+$eddrow['ProdSegTarget4']+$eddrow['ProdSegTarget5']+$eddrow['ProdSegTarget6']+$eddrow['ProdSegTarget7']+$eddrow['ProdSegTarget8']+$eddrow['ProdSegTarget9']+$eddrow['ProdSegTarget10']+$eddrow['ProdSegTarget11']+$eddrow['ProdSegTarget12']+$eddrow['ProdSegTarget13']+$eddrow['ProdSegTarget14']+$eddrow['ProdSegTarget15']+$eddrow['ProdSegTarget16']+$eddrow['ProdSegTarget17']+$eddrow['ProdSegTarget18'];
					
					$Printrow['ProdSegTarget19'] 		= $eddrow['ProdSegTarget19'];
					
					$Printrow['SDTargetTotal'] = $eddrow['ProdSegTarget19'];
					$Printrow['GrandTargetTotal']=$Printrow['MXTargetTotal']+$Printrow['SDTargetTotal'];
					
					$Printrow['ProdSegTarget20'] 		= $eddrow['ProdSegTarget20'];
					$Printrow['ProdSegTarget21'] 		= $eddrow['ProdSegTarget21'];
					$Printrow['ProdSegTarget22'] 		= $eddrow['ProdSegTarget22'];
					$Printrow['ProdSegTarget23'] 		= $eddrow['ProdSegTarget23'];
					
					
					
					
					
					$MX=$eddrow['ProdSegTarget1']+$eddrow['ProdSegTarget2']+$eddrow['ProdSegTarget3']+$eddrow['ProdSegTarget4']+$eddrow['ProdSegTarget5']+$eddrow['ProdSegTarget6']+$eddrow['ProdSegTarget7']+$eddrow['ProdSegTarget8']+$eddrow['ProdSegTarget9']+$eddrow['ProdSegTarget10']+$eddrow['ProdSegTarget11']+$eddrow['ProdSegTarget12']+$eddrow['ProdSegTarget13']+$eddrow['ProdSegTarget14']+$eddrow['ProdSegTarget15']+$eddrow['ProdSegTarget16']+$eddrow['ProdSegTarget17']+$eddrow['ProdSegTarget18'];
					
					$Printrow['MachineTargetTotal'] = $eddrow['ProdSegTarget20']+$eddrow['ProdSegTarget21']+$eddrow['ProdSegTarget22']+$eddrow['ProdSegTarget23'];
					$Machine = $eddrow['ProdSegTarget20']+$eddrow['ProdSegTarget21']+$eddrow['ProdSegTarget22']+$eddrow['ProdSegTarget23'];
					
					
					
					
					
					
					$GrandTarget=$Printrow['MXTargetTotal']+$Printrow['SDTargetTotal'];
					

					$Printrow['FinalTotal']=$Printrow['GrandTargetTotal']+$Printrow['MachineTargetTotal'];
					$FinalTotal=$Printrow['GrandTargetTotal']+$Printrow['MachineTargetTotal'];
					
					
					
					if($key=='ProdSegTarget1')
					{
						$ProdSegTarget1+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget1+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target1+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target1+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target1+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget2')
					{
						$ProdSegTarget2+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget2+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target2+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target2+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target2+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget3')
					{
						$ProdSegTarget3+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget3+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target3+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target3+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target3+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget4')
					{
						$ProdSegTarget4+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget4+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target4+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target4+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target4+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget5')
					{
						$ProdSegTarget5+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget5+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target5+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target5+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target5+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget6')
					{
						$ProdSegTarget6+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget6+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target6+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target6+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target6+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget7')
					{
						$ProdSegTarget7+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget7+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target7+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target7+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target7+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget8')
					{
						$ProdSegTarget8+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget8+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target8+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target8+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target8+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget9')
					{
						$ProdSegTarget9+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget9+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target9+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target9+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target9+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget10')
					{
						$ProdSegTarget10+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget10+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target10+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target10+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target10+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget11')
					{
						$ProdSegTarget11+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget11+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target11+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target11+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target11+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget12')
					{
						$ProdSegTarget12+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget12+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target12+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target12+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target12+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget13')
					{
						$ProdSegTarget13+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget13+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target13+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target13+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target13+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget14')
					{
						$ProdSegTarget14+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget14+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target14+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target14+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target14+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget15')
					{
						$ProdSegTarget15+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget15+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target15+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target15+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target15+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget16')
					{
						$ProdSegTarget16+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget16+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target16+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target16+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target16+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget17')
					{
						$ProdSegTarget17+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget17+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target17+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target17+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target17+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget18')
					{
						$ProdSegTarget18+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget18+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target18+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target18+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target18+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget19')
					{
						$ProdSegTarget19+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget19+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target19+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target19+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target19+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget20')
					{
						$ProdSegTarget20+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget20+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target20+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target20+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target20+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget21')
					{
						$ProdSegTarget21+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget21+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target21+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target21+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target21+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget22')
					{
						$ProdSegTarget22+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget22+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target22+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target22+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target22+=$eddrow[$key];
						}
					}
					if($key=='ProdSegTarget23')
					{
						$ProdSegTarget23+=$eddrow[$key];
						if($i==1 || $i==2 || $i==3)
						{
							$QuarterTarget23+=$eddrow[$key];
						}
						if($i==4 || $i==5 || $i==6)
						{
							$Quarter2Target23+=$eddrow[$key];
						}
						if($i==7 || $i==8 || $i==9)
						{
							$Quarter3Target23+=$eddrow[$key];
						}
						if($i==10 || $i==11 || $i==12)
						{
							$Quarter4Target23+=$eddrow[$key];
						}
					}
					
					
			
					
				}	
				$MXTargetTotal+=$MX;
				$GrandTargetTotal+=$GrandTarget;
				
				$MachineTotal+=$Machine;
				
				$FinalTargetTotal+=$FinalTotal;
				
			
				$Q1MXTargetTotal=$Q1GrandTargetTotal=$Q1MachineTargetTotal=$Q1FinalTargetTotal=0;
				if($i==4)
				{
				
				$Q1MXTargetTotal+=$QuarterTarget1+$QuarterTarget2+$QuarterTarget3+$QuarterTarget4+$QuarterTarget5+$QuarterTarget6+$QuarterTarget7+$QuarterTarget8+$QuarterTarget9+$QuarterTarget10+$QuarterTarget11+$QuarterTarget12+$QuarterTarget13+$QuarterTarget14+$QuarterTarget15+$QuarterTarget16+$QuarterTarget17+$QuarterTarget18;
				
				$Q1GrandTargetTotal+=$Q1MXTargetTotal+$QuarterTarget19;
				
				$Q1MachineTargetTotal+=$QuarterTarget20+$QuarterTarget21+$QuarterTarget22+$QuarterTarget23;
				
				$Q1FinalTargetTotal+=$Q1GrandTargetTotal+$Q1MachineTargetTotal;
				
				
					$Q1TotalRow = array(
					array('Q1 Total','',$QuarterTarget1,$QuarterTarget2,$QuarterTarget3,$QuarterTarget4,$QuarterTarget5,$QuarterTarget6,$QuarterTarget7,$QuarterTarget8,$QuarterTarget9,$QuarterTarget10,$QuarterTarget11,$QuarterTarget12,$QuarterTarget13,$QuarterTarget14,$QuarterTarget15,$QuarterTarget16,$QuarterTarget17,$QuarterTarget18,$Q1MXTargetTotal,$QuarterTarget19,$QuarterTarget19,$Q1GrandTargetTotal,$QuarterTarget20,$QuarterTarget21,$QuarterTarget22,$QuarterTarget23,$Q1MachineTargetTotal,$Q1FinalTargetTotal),
					);
					
					foreach($Q1TotalRow as $q1totalrow)
					{
						$writer->writeSheetRow($sheet1, $q1totalrow, $styles4);
					}
					
				$QuarterTarget1=$QuarterTarget2=$QuarterTarget3=$QuarterTarget4=$QuarterTarget5=$QuarterTarget6=$QuarterTarget7=$QuarterTarget8=$QuarterTarget9=$QuarterTarget10=$QuarterTarget11=$QuarterTarget12=$QuarterTarget13=$QuarterTarget14=$QuarterTarget15=$QuarterTarget16=$QuarterTarget17=$QuarterTarget18=$QuarterTarget19=$QuarterTarget20=$QuarterTarget21=$QuarterTarget22=$QuarterTarget23=0;
				
				}
				
				$Q2MXTargetTotal=$Q2GrandTargetTotal=$Q2MachineTargetTotal=$Q2FinalTargetTotal=0;
				if($i==7)
				{
				
				$Q2MXTargetTotal+=$Quarter2Target1+$Quarter2Target2+$Quarter2Target3+$Quarter2Target4+$Quarter2Target5+$Quarter2Target6+$Quarter2Target7+$Quarter2Target8+$Quarter2Target9+$Quarter2Target10+$Quarter2Target11+$Quarter2Target12+$Quarter2Target13+$Quarter2Target14+$Quarter2Target15+$Quarter2Target16+$Quarter2Target17+$Quarter2Target18;
				
				$Q2GrandTargetTotal+=$Q2MXTargetTotal+$Quarter2Target19;
				
				$Q2MachineTargetTotal+=$Quarter2Target20+$Quarter2Target21+$Quarter2Target22+$Quarter2Target23;
				
				$Q2FinalTargetTotal+=$Q2GrandTargetTotal+$Q2MachineTargetTotal;
				
					$Q2TotalRow = array(
					array('Q2 Total','',$Quarter2Target1,$Quarter2Target2,$Quarter2Target3,$Quarter2Target4,$Quarter2Target5,$Quarter2Target6,$Quarter2Target7,$Quarter2Target8,$Quarter2Target9,$Quarter2Target10,$Quarter2Target11,$Quarter2Target12,$Quarter2Target13,$Quarter2Target14,$Quarter2Target15,$Quarter2Target16,$Quarter2Target17,$Quarter2Target18,$Q2MXTargetTotal,$Quarter2Target19,$Quarter2Target19,$Q2GrandTargetTotal,$Quarter2Target20,$Quarter2Target21,$Quarter2Target22,$Quarter2Target23,$Q2MachineTargetTotal,$Q2FinalTargetTotal),
					);
					foreach($Q2TotalRow as $q2totalrow)
					{
						$writer->writeSheetRow($sheet1, $q2totalrow, $styles4);
					}
					
				
				}
				
				$Q3MXTargetTotal=$Q3GrandTargetTotal=$Q3MachineTargetTotal=$Q3FinalTargetTotal=0;
				if($i==10)
				{
				
				$Q3MXTargetTotal+=$Quarter3Target1+$Quarter3Target2+$Quarter3Target3+$Quarter3Target4+$Quarter3Target5+$Quarter3Target6+$Quarter3Target7+$Quarter3Target8+$Quarter3Target9+$Quarter3Target10+$Quarter3Target11+$Quarter3Target12+$Quarter3Target13+$Quarter3Target14+$Quarter3Target15+$Quarter3Target16+$Quarter3Target17+$Quarter3Target18;
				
				$Q3GrandTargetTotal+=$Q3MXTargetTotal+$Quarter3Target19;
				
				$Q3MachineTargetTotal+=$Quarter3Target20+$Quarter3Target21+$Quarter3Target22+$Quarter3Target23;
				
				$Q3FinalTargetTotal+=$Q3GrandTargetTotal+$Q3MachineTargetTotal;
				
					$Q3TotalRow = array(
					array('Q3 Total','',$Quarter3Target1,$Quarter3Target2,$Quarter3Target3,$Quarter3Target4,$Quarter3Target5,$Quarter3Target6,$Quarter3Target7,$Quarter3Target8,$Quarter3Target9,$Quarter3Target10,$Quarter3Target11,$Quarter3Target12,$Quarter3Target13,$Quarter3Target14,$Quarter3Target15,$Quarter3Target16,$Quarter3Target17,$Quarter3Target18,$Q3MXTargetTotal,$Quarter3Target19,$Quarter3Target19,$Q3GrandTargetTotal,$Quarter3Target20,$Quarter3Target21,$Quarter3Target22,$Quarter3Target23,$Q3MachineTargetTotal,$Q3FinalTargetTotal),
					);
					
					foreach($Q3TotalRow as $q3totalrow)
					{
						$writer->writeSheetRow($sheet1, $q3totalrow, $styles4);
					}	
				}
				
				//each row print
				$writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
				
				//Q4 print start
				$Q4MXTargetTotal=$Q4GrandTargetTotal=$Q4MachineTargetTotal=$Q4FinalTargetTotal=0;
				if($i==12)
				{
				
				$Q4MXTargetTotal+=$Quarter4Target1+$Quarter4Target2+$Quarter4Target3+$Quarter4Target4+$Quarter4Target5+$Quarter4Target6+$Quarter4Target7+$Quarter4Target8+$Quarter4Target9+$Quarter4Target10+$Quarter4Target11+$Quarter4Target12+$Quarter4Target13+$Quarter4Target14+$Quarter4Target15+$Quarter4Target16+$Quarter4Target17+$Quarter4Target18;
				
				$Q4GrandTargetTotal+=$Q4MXTargetTotal+$Quarter4Target19;
				
				$Q4MachineTargetTotal+=$Quarter4Target20+$Quarter4Target21+$Quarter4Target22+$Quarter4Target23;
				
				$Q4FinalTargetTotal+=$Q4GrandTargetTotal+$Q4MachineTargetTotal;
				
					$Q4TotalRow = array(
					array('Q4 Total','',$Quarter4Target1,$Quarter4Target2,$Quarter4Target3,$Quarter4Target4,$Quarter4Target5,$Quarter4Target6,$Quarter4Target7,$Quarter4Target8,$Quarter4Target9,$Quarter4Target10,$Quarter4Target11,$Quarter4Target12,$Quarter4Target13,$Quarter4Target14,$Quarter4Target15,$Quarter4Target16,$Quarter4Target17,$Quarter4Target18,$Q4MXTargetTotal,$Quarter4Target19,$Quarter4Target19,$Q4GrandTargetTotal,$Quarter4Target20,$Quarter4Target21,$Quarter4Target22,$Quarter4Target23,$Q4MachineTargetTotal,$Q4FinalTargetTotal),
					);
					
					foreach($Q4TotalRow as $q4totalrow)
					{
						$writer->writeSheetRow($sheet1, $q4totalrow, $styles4);
					}
					
				
				}
				
			}
	
	$i++;		
			
}


$ProductSegTotalRow = array(
array('Grand Total','',$ProdSegTarget1,$ProdSegTarget2,$ProdSegTarget3,$ProdSegTarget4,$ProdSegTarget5,$ProdSegTarget6,$ProdSegTarget7,$ProdSegTarget8,$ProdSegTarget9,$ProdSegTarget10,$ProdSegTarget11,$ProdSegTarget12,$ProdSegTarget13,$ProdSegTarget14,$ProdSegTarget15,$ProdSegTarget16,$ProdSegTarget17,$ProdSegTarget18,$ProdSegTarget19,$MXTargetTotal,$ProdSegTarget19,$GrandTargetTotal,$ProdSegTarget20,$ProdSegTarget21,$ProdSegTarget22,$ProdSegTarget23,$MachineTotal,$FinalTargetTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet1, $pstotalrow, $styles4);
}
$writer->markMergedCell($sheet1, $start_row=14, $start_col=0, $end_row=14, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=18, $start_col=0, $end_row=18, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=22, $start_col=0, $end_row=22, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=26, $start_col=0, $end_row=26, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=27, $start_col=0, $end_row=27, $end_col=1);
//--------------------------------------------------------------------------------------------------------------------------------------------------------



/*-----------------------------------------------------*/
//Write to file
$xlsFile = 'AnnualTargetReport'.date('Y-m-d His').'.xlsx';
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
