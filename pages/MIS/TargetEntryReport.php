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
$SORecID				= $_GET['SO'];
$TargetYear		= $_GET['TargetYear'];
/*$Customer		= $_GET['Customer'];
$TargetType		= $_GET['TargetType'];
*/
//$LoggedInUser	= $_GET['LoggedInUser'];

$current_date3         = date('Y-m-d');

$pdo = Database::connect();

$FinYear	='';
		
		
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
	$FatchSOName->bindValue('SO',$SORecID);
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
	
	

//--------------------------------------------------------------------------------------------------------------------------------------------------------
//Define Styles
$styles1 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'center', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
$styles2 = array( ['font-style'=>'bold'],array(),array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array());
$styles3 = array();
$styles4 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'right', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
//--------------------------------------------------------------------------------------------------------------------------------------------------------

$writer = new XLSXWriter();
$sheet1 = 'Clinical - Machine';

$sheet2 = 'Industrial - Machine';

$sheet3 = 'Clinical - Reagent';

$sheet4 = 'Industrial - Reagent';

//--------------------------------------------------------------------------------------------------------------------------------------------------------
$ReportTypeRow = array(
array('Target Entry Report - '.$FinYear),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet1, $reporttypeheaderrow, $styles2);

}
$writer->markMergedCell($sheet1, $start_row=0, $start_col=0, $end_row=0, $end_col=37);

/*array('Region :',$RegionName),*/
$SelectedDisplayData	= array(
array('SO :', $SOName),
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
array('','January','','','February','','','March','','','April','','','May','','','June','','','July','','','August','','','September','','','October','','','November','','','December','','',''),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet1, $headerblankrow, $styles1);
}
$writer->markMergedCell($sheet1, $start_row=3, $start_col=1, $end_row=3, $end_col=3);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=4, $end_row=3, $end_col=6);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=7, $end_row=3, $end_col=9);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=10, $end_row=3, $end_col=12);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=13, $end_row=3, $end_col=15);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=16, $end_row=3, $end_col=18);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=19, $end_row=3, $end_col=21);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=22, $end_row=3, $end_col=24);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=25, $end_row=3, $end_col=27);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=28, $end_row=3, $end_col=30);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=31, $end_row=3, $end_col=33);
$writer->markMergedCell($sheet1, $start_row=3, $start_col=34, $end_row=3, $end_col=36);
$HeaderRow = array(
array('Product Segment','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate ','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Grand Total'),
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

$SelectProductSegmentTxt = "SELECT ProductSegmentRecID,Alias,TargetRate FROM productsegmenttemp WHERE TargetTypeRecID=1 ";
$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
$SelectProductSegmentQry->execute();
$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
$Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=0;

$QuarterTarget1=$QuarterTarget2=$QuarterTarget3=$QuarterTarget4=$QuarterTarget5=$QuarterTarget6=$QuarterTarget7=$QuarterTarget8=$QuarterTarget9=$QuarterTarget10=$QuarterTarget11=$QuarterTarget12=$QuarterTarget13=$QuarterTarget14=$QuarterTarget15=$QuarterTarget16=$QuarterTarget17=$QuarterTarget18=$QuarterTarget19=$QuarterTarget20=$QuarterTarget21=$QuarterTarget22=$QuarterTarget23=0;

$FinalGrandTotal=$GrandTargetTotal=$GrandTotal=0;

foreach($SelectProductSegmentQryDS as $psrow)
{
	$ProductSegmentRecID	= $psrow['ProductSegmentRecID'];
	$TargetRate				= $psrow['TargetRate'];
	
	$Printrow['Alias'] 		= $psrow['Alias'];
	
		
			$SelectTargetDataTxt = "SELECT tc.Month1Quantity,tc.Month1TargetAmount,tc.Month2Quantity,tc.Month2TargetAmount,tc.Month3Quantity,tc.Month3TargetAmount,tc.Month4Quantity,tc.Month4TargetAmount,tc.Month5Quantity,tc.Month5TargetAmount,tc.Month6Quantity,tc.Month6TargetAmount,tc.Month7Quantity,tc.Month7TargetAmount,tc.Month8Quantity,tc.Month8TargetAmount,tc.Month9Quantity,tc.Month9TargetAmount,tc.Month10Quantity,tc.Month10TargetAmount,tc.Month11Quantity,tc.Month11TargetAmount,tc.Month12Quantity,tc.Month12TargetAmount FROM target_child tc 
			WHERE TargetTypeRecID=1 AND ProductSegmentRecID=$ProductSegmentRecID AND CustomerSegmentRecID=3 AND SORecID=$SORecID ";
			
			
			//Prepare and bind mandatory values
			$SelectTargetDataQry	= $pdo->prepare($SelectTargetDataTxt);
	//Execute all queries
			$SelectTargetDataQry->execute();
			$EDdata	= $SelectTargetDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $eddrow)
			{
			
				foreach($eddrow as $key=>$val)
				{	
				$MX=0;
					$Printrow['Month1Quantity'] 			= $eddrow['Month1Quantity'];
					$Printrow['Month1TargetRate'] 			= $TargetRate;
					$Printrow['Month1TargetAmount'] 		= $eddrow['Month1TargetAmount'];
					$Printrow['Month2Quantity'] 			= $eddrow['Month2Quantity'];
					$Printrow['Month2TargetRate'] 			= $TargetRate;
					$Printrow['Month2TargetAmount'] 		= $eddrow['Month2TargetAmount'];
					$Printrow['Month3Quantity'] 			= $eddrow['Month3Quantity'];
					$Printrow['Month3TargetRate'] 			= $TargetRate;
					$Printrow['Month3TargetAmount'] 		= $eddrow['Month3TargetAmount'];
					$Printrow['Month4Quantity'] 			= $eddrow['Month4Quantity'];
					$Printrow['Month4TargetRate'] 			= $TargetRate;
					$Printrow['Month4TargetAmount'] 		= $eddrow['Month4TargetAmount'];
					$Printrow['Month5Quantity'] 			= $eddrow['Month5Quantity'];
					$Printrow['Month5TargetRate'] 			= $TargetRate;
					$Printrow['Month5TargetAmount'] 		= $eddrow['Month5TargetAmount'];
					$Printrow['Month6Quantity'] 			= $eddrow['Month6Quantity'];
					$Printrow['Month6TargetRate'] 			= $TargetRate;
					$Printrow['Month6TargetAmount'] 		= $eddrow['Month6TargetAmount'];
					$Printrow['Month7Quantity'] 			= $eddrow['Month7Quantity'];
					$Printrow['Month7TargetRate'] 			= $TargetRate;
					$Printrow['Month7TargetAmount'] 		= $eddrow['Month7TargetAmount'];
					$Printrow['Month8Quantity'] 			= $eddrow['Month8Quantity'];
					$Printrow['Month8TargetRate'] 			= $TargetRate;
					$Printrow['Month8TargetAmount'] 		= $eddrow['Month8TargetAmount'];
					$Printrow['Month9Quantity'] 			= $eddrow['Month9Quantity'];
					$Printrow['Month9TargetRate'] 			= $TargetRate;
					$Printrow['Month9TargetAmount'] 		= $eddrow['Month9TargetAmount'];
					$Printrow['Month10Quantity'] 			= $eddrow['Month10Quantity'];
					$Printrow['Month10TargetRate'] 			= $TargetRate;
					$Printrow['Month10TargetAmount'] 		= $eddrow['Month10TargetAmount'];
					$Printrow['Month11Quantity'] 			= $eddrow['Month11Quantity'];
					$Printrow['Month11TargetRate'] 			= $TargetRate;
					$Printrow['Month11TargetAmount'] 		= $eddrow['Month11TargetAmount'];
					$Printrow['Month12Quantity'] 			= $eddrow['Month12Quantity'];
					$Printrow['Month12TargetRate'] 			= $TargetRate;
					$Printrow['Month12TargetAmount'] 		= $eddrow['Month12TargetAmount'];
					
					
					$Printrow['GrandTotal'] = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					$GrandTotal = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					//$FinalGrandTotal+=$GrandTotal;
					if($key=='Month1TargetAmount')
					{
						$Month1TargetAmount+=$eddrow[$key];
					}
					if($key=='Month2TargetAmount')
					{
						$Month2TargetAmount+=$eddrow[$key];
					}
					if($key=='Month3TargetAmount')
					{
						$Month3TargetAmount+=$eddrow[$key];
					}
					if($key=='Month4TargetAmount')
					{
						$Month4TargetAmount+=$eddrow[$key];
					}
					if($key=='Month5TargetAmount')
					{
						$Month5TargetAmount+=$eddrow[$key];
					}
					if($key=='Month6TargetAmount')
					{
						$Month6TargetAmount+=$eddrow[$key];
					}
					if($key=='Month7TargetAmount')
					{
						$Month7TargetAmount+=$eddrow[$key];
					}
					if($key=='Month8TargetAmount')
					{
						$Month8TargetAmount+=$eddrow[$key];
					}
					if($key=='Month9TargetAmount')
					{
						$Month9TargetAmount+=$eddrow[$key];
					}
					if($key=='Month10TargetAmount')
					{
						$Month10TargetAmount+=$eddrow[$key];
					}
					if($key=='Month11TargetAmount')
					{
						$Month11TargetAmount+=$eddrow[$key];
					}
					if($key=='Month12TargetAmount')
					{
						$Month12TargetAmount+=$eddrow[$key];
					}
				}	
		
				//each row print
				$writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));			
			}
				$GrandTargetTotal+=$GrandTotal;	
			//
			//$FinalTargetTotal=0;
	$i++;		
			
}


$ProductSegTotalRow = array(
array('Grand Total',$Month1TargetAmount,'','',$Month2TargetAmount,'','',$Month3TargetAmount,'','',$Month4TargetAmount,'','',$Month5TargetAmount,'','',$Month6TargetAmount,'','',$Month7TargetAmount,'','',$Month8TargetAmount,'','',$Month9TargetAmount,'','',$Month10TargetAmount,'','',$Month11TargetAmount,'','',$Month12TargetAmount,'','',$GrandTargetTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet1, $pstotalrow, $styles4);
}

$writer->markMergedCell($sheet1, $start_row=9, $start_col=1, $end_row=9, $end_col=3);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=4, $end_row=9, $end_col=6);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=7, $end_row=9, $end_col=9);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=10, $end_row=9, $end_col=12);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=13, $end_row=9, $end_col=15);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=16, $end_row=9, $end_col=18);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=19, $end_row=9, $end_col=21);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=22, $end_row=9, $end_col=24);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=25, $end_row=9, $end_col=27);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=28, $end_row=9, $end_col=30);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=31, $end_row=9, $end_col=33);
$writer->markMergedCell($sheet1, $start_row=9, $start_col=34, $end_row=9, $end_col=36);

//--------------------------------------------------------------------------------------------------------------------------------------------------------



$ReportTypeRow = array(
array('Target Entry Report - '.$FinYear),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet2, $reporttypeheaderrow, $styles2);

}
$writer->markMergedCell($sheet2, $start_row=0, $start_col=0, $end_row=0, $end_col=37);

/*array('Region :',$RegionName),*/
$SelectedDisplayData	= array(
array('SO :', $SOName),
    array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet2, $selecteddisplaydatarow, $styles2);
}



//--------------------------------------------------------------------------------------------------------------------------------------------------------
//1) Display selected filter options
//Header
$HeaderBlankRow = array(
array('','January','','','February','','','March','','','April','','','May','','','June','','','July','','','August','','','September','','','October','','','November','','','December','','',''),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet2, $headerblankrow, $styles1);
}
$writer->markMergedCell($sheet2, $start_row=3, $start_col=1, $end_row=3, $end_col=3);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=4, $end_row=3, $end_col=6);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=7, $end_row=3, $end_col=9);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=10, $end_row=3, $end_col=12);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=13, $end_row=3, $end_col=15);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=16, $end_row=3, $end_col=18);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=19, $end_row=3, $end_col=21);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=22, $end_row=3, $end_col=24);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=25, $end_row=3, $end_col=27);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=28, $end_row=3, $end_col=30);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=31, $end_row=3, $end_col=33);
$writer->markMergedCell($sheet2, $start_row=3, $start_col=34, $end_row=3, $end_col=36);
$HeaderRow = array(
array('Product Segment','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate ','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Quantity','Target Rate','Target Amount','Grand Total'),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet2, $headerrow, $styles1);
}

//Data
$Printrow 		= array();
$datastart_row 	= 2;//Check this value with header
$dataend_row	= 2;
//-----------------------------------------------------------------------------------------------

$SelectProductSegmentTxt = "SELECT ProductSegmentRecID,Alias,TargetRate FROM productsegmenttemp WHERE TargetTypeRecID=1 ";
$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
$SelectProductSegmentQry->execute();
$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
$Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=0;

$QuarterTarget1=$QuarterTarget2=$QuarterTarget3=$QuarterTarget4=$QuarterTarget5=$QuarterTarget6=$QuarterTarget7=$QuarterTarget8=$QuarterTarget9=$QuarterTarget10=$QuarterTarget11=$QuarterTarget12=$QuarterTarget13=$QuarterTarget14=$QuarterTarget15=$QuarterTarget16=$QuarterTarget17=$QuarterTarget18=$QuarterTarget19=$QuarterTarget20=$QuarterTarget21=$QuarterTarget22=$QuarterTarget23=0;

$FinalGrandTotal=$GrandTargetTotal=$GrandTotal=0;

foreach($SelectProductSegmentQryDS as $psrow)
{
	$ProductSegmentRecID	= $psrow['ProductSegmentRecID'];
	$TargetRate				= $psrow['TargetRate'];
	
	$Printrow['Alias'] 		= $psrow['Alias'];
	
		
			$SelectTargetDataTxt = "SELECT tc.Month1Quantity,tc.Month1TargetAmount,tc.Month2Quantity,tc.Month2TargetAmount,tc.Month3Quantity,tc.Month3TargetAmount,tc.Month4Quantity,tc.Month4TargetAmount,tc.Month5Quantity,tc.Month5TargetAmount,tc.Month6Quantity,tc.Month6TargetAmount,tc.Month7Quantity,tc.Month7TargetAmount,tc.Month8Quantity,tc.Month8TargetAmount,tc.Month9Quantity,tc.Month9TargetAmount,tc.Month10Quantity,tc.Month10TargetAmount,tc.Month11Quantity,tc.Month11TargetAmount,tc.Month12Quantity,tc.Month12TargetAmount FROM target_child tc 
			WHERE TargetTypeRecID=1 AND ProductSegmentRecID=$ProductSegmentRecID AND CustomerSegmentRecID=2 AND SORecID=$SORecID ";
			
			
			//Prepare and bind mandatory values
			$SelectTargetDataQry	= $pdo->prepare($SelectTargetDataTxt);
	//Execute all queries
			$SelectTargetDataQry->execute();
			$EDdata	= $SelectTargetDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $eddrow)
			{
			
				foreach($eddrow as $key=>$val)
				{	
				$MX=0;
					$Printrow['Month1Quantity'] 			= $eddrow['Month1Quantity'];
					$Printrow['Month1TargetRate'] 			= $TargetRate;
					$Printrow['Month1TargetAmount'] 		= $eddrow['Month1TargetAmount'];
					$Printrow['Month2Quantity'] 			= $eddrow['Month2Quantity'];
					$Printrow['Month2TargetRate'] 			= $TargetRate;
					$Printrow['Month2TargetAmount'] 		= $eddrow['Month2TargetAmount'];
					$Printrow['Month3Quantity'] 			= $eddrow['Month3Quantity'];
					$Printrow['Month3TargetRate'] 			= $TargetRate;
					$Printrow['Month3TargetAmount'] 		= $eddrow['Month3TargetAmount'];
					$Printrow['Month4Quantity'] 			= $eddrow['Month4Quantity'];
					$Printrow['Month4TargetRate'] 			= $TargetRate;
					$Printrow['Month4TargetAmount'] 		= $eddrow['Month4TargetAmount'];
					$Printrow['Month5Quantity'] 			= $eddrow['Month5Quantity'];
					$Printrow['Month5TargetRate'] 			= $TargetRate;
					$Printrow['Month5TargetAmount'] 		= $eddrow['Month5TargetAmount'];
					$Printrow['Month6Quantity'] 			= $eddrow['Month6Quantity'];
					$Printrow['Month6TargetRate'] 			= $TargetRate;
					$Printrow['Month6TargetAmount'] 		= $eddrow['Month6TargetAmount'];
					$Printrow['Month7Quantity'] 			= $eddrow['Month7Quantity'];
					$Printrow['Month7TargetRate'] 			= $TargetRate;
					$Printrow['Month7TargetAmount'] 		= $eddrow['Month7TargetAmount'];
					$Printrow['Month8Quantity'] 			= $eddrow['Month8Quantity'];
					$Printrow['Month8TargetRate'] 			= $TargetRate;
					$Printrow['Month8TargetAmount'] 		= $eddrow['Month8TargetAmount'];
					$Printrow['Month9Quantity'] 			= $eddrow['Month9Quantity'];
					$Printrow['Month9TargetRate'] 			= $TargetRate;
					$Printrow['Month9TargetAmount'] 		= $eddrow['Month9TargetAmount'];
					$Printrow['Month10Quantity'] 			= $eddrow['Month10Quantity'];
					$Printrow['Month10TargetRate'] 			= $TargetRate;
					$Printrow['Month10TargetAmount'] 		= $eddrow['Month10TargetAmount'];
					$Printrow['Month11Quantity'] 			= $eddrow['Month11Quantity'];
					$Printrow['Month11TargetRate'] 			= $TargetRate;
					$Printrow['Month11TargetAmount'] 		= $eddrow['Month11TargetAmount'];
					$Printrow['Month12Quantity'] 			= $eddrow['Month12Quantity'];
					$Printrow['Month12TargetRate'] 			= $TargetRate;
					$Printrow['Month12TargetAmount'] 		= $eddrow['Month12TargetAmount'];
					
					
					$Printrow['GrandTotal'] = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					$GrandTotal = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					
					if($key=='Month1TargetAmount')
					{
						$Month1TargetAmount+=$eddrow[$key];
					}
					if($key=='Month2TargetAmount')
					{
						$Month2TargetAmount+=$eddrow[$key];
					}
					if($key=='Month3TargetAmount')
					{
						$Month3TargetAmount+=$eddrow[$key];
					}
					if($key=='Month4TargetAmount')
					{
						$Month4TargetAmount+=$eddrow[$key];
					}
					if($key=='Month5TargetAmount')
					{
						$Month5TargetAmount+=$eddrow[$key];
					}
					if($key=='Month6TargetAmount')
					{
						$Month6TargetAmount+=$eddrow[$key];
					}
					if($key=='Month7TargetAmount')
					{
						$Month7TargetAmount+=$eddrow[$key];
					}
					if($key=='Month8TargetAmount')
					{
						$Month8TargetAmount+=$eddrow[$key];
					}
					if($key=='Month9TargetAmount')
					{
						$Month9TargetAmount+=$eddrow[$key];
					}
					if($key=='Month10TargetAmount')
					{
						$Month10TargetAmount+=$eddrow[$key];
					}
					if($key=='Month11TargetAmount')
					{
						$Month11TargetAmount+=$eddrow[$key];
					}
					if($key=='Month12TargetAmount')
					{
						$Month12TargetAmount+=$eddrow[$key];
					}
				}	
				
				
				//each row print
				$writer->writeSheetRow($sheet2, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
				
			}
			$GrandTargetTotal+=$GrandTotal;	
	$i++;		
			
}

$ProductSegTotalRow = array(
array('Grand Total',$Month1TargetAmount,'','',$Month2TargetAmount,'','',$Month3TargetAmount,'','',$Month4TargetAmount,'','',$Month5TargetAmount,'','',$Month6TargetAmount,'','',$Month7TargetAmount,'','',$Month8TargetAmount,'','',$Month9TargetAmount,'','',$Month10TargetAmount,'','',$Month11TargetAmount,'','',$Month12TargetAmount,'','',$GrandTargetTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet2, $pstotalrow, $styles4);
}

$writer->markMergedCell($sheet2, $start_row=9, $start_col=1, $end_row=9, $end_col=3);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=4, $end_row=9, $end_col=6);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=7, $end_row=9, $end_col=9);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=10, $end_row=9, $end_col=12);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=13, $end_row=9, $end_col=15);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=16, $end_row=9, $end_col=18);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=19, $end_row=9, $end_col=21);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=22, $end_row=9, $end_col=24);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=25, $end_row=9, $end_col=27);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=28, $end_row=9, $end_col=30);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=31, $end_row=9, $end_col=33);
$writer->markMergedCell($sheet2, $start_row=9, $start_col=34, $end_row=9, $end_col=36);
/*********************************************************************************************/


//sheet 3

$ReportTypeRow = array(
array('Target Entry Report - '.$FinYear),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet3, $reporttypeheaderrow, $styles2);

}
$writer->markMergedCell($sheet3, $start_row=0, $start_col=0, $end_row=0, $end_col=13);

/*array('Region :',$RegionName),*/
$SelectedDisplayData	= array(
    array('SO :', $SOName),
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet3, $selecteddisplaydatarow, $styles2);
}



//--------------------------------------------------------------------------------------------------------------------------------------------------------
//1) Display selected filter options
//Header
$HeaderBlankRow = array(
array('Product Segment','January','February','March','April','May','June','July','August','September','October','November','December','Grand Total'),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet3, $headerblankrow, $styles1);
}
/*
$writer->markMergedCell($sheet3, $start_row=2, $start_col=1, $end_row=2, $end_col=3);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=4, $end_row=2, $end_col=6);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=7, $end_row=2, $end_col=9);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=10, $end_row=2, $end_col=12);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=13, $end_row=2, $end_col=15);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=16, $end_row=2, $end_col=18);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=19, $end_row=2, $end_col=21);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=22, $end_row=2, $end_col=24);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=25, $end_row=2, $end_col=27);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=28, $end_row=2, $end_col=30);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=31, $end_row=2, $end_col=33);
$writer->markMergedCell($sheet3, $start_row=2, $start_col=34, $end_row=2, $end_col=36);
*/

//Data
$Printrow 		= array();
$datastart_row 	= 2;//Check this value with header
$dataend_row	= 2;
//-----------------------------------------------------------------------------------------------

$SelectProductSegmentTxt = "SELECT ProductSegmentRecID,Alias,TargetRate FROM productsegment_reagent_temp WHERE TargetTypeRecID=2 ";
$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
$SelectProductSegmentQry->execute();
$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
$Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=0;

$QuarterTarget1=$QuarterTarget2=$QuarterTarget3=$QuarterTarget4=$QuarterTarget5=$QuarterTarget6=$QuarterTarget7=$QuarterTarget8=$QuarterTarget9=$QuarterTarget10=$QuarterTarget11=$QuarterTarget12=$QuarterTarget13=$QuarterTarget14=$QuarterTarget15=$QuarterTarget16=$QuarterTarget17=$QuarterTarget18=$QuarterTarget19=$QuarterTarget20=$QuarterTarget21=$QuarterTarget22=$QuarterTarget23=0;

$FinalGrandTotal=$GrandTargetTotal=$GrandTotal=0;

foreach($SelectProductSegmentQryDS as $psrow)
{
	$ProductSegmentRecID	= $psrow['ProductSegmentRecID'];
	$TargetRate				= $psrow['TargetRate'];
	
	$Printrow['Alias'] 		= $psrow['Alias'];
	
		
			$SelectTargetDataTxt = "SELECT tc.Month1Quantity,tc.Month1TargetAmount,tc.Month2Quantity,tc.Month2TargetAmount,tc.Month3Quantity,tc.Month3TargetAmount,tc.Month4Quantity,tc.Month4TargetAmount,tc.Month5Quantity,tc.Month5TargetAmount,tc.Month6Quantity,tc.Month6TargetAmount,tc.Month7Quantity,tc.Month7TargetAmount,tc.Month8Quantity,tc.Month8TargetAmount,tc.Month9Quantity,tc.Month9TargetAmount,tc.Month10Quantity,tc.Month10TargetAmount,tc.Month11Quantity,tc.Month11TargetAmount,tc.Month12Quantity,tc.Month12TargetAmount FROM target_child tc 
			WHERE TargetTypeRecID=2 AND ProductSegmentRecID=$ProductSegmentRecID AND CustomerSegmentRecID=3 AND SORecID=$SORecID ";
			
			
			//Prepare and bind mandatory values
			$SelectTargetDataQry	= $pdo->prepare($SelectTargetDataTxt);
	//Execute all queries
			$SelectTargetDataQry->execute();
			$EDdata	= $SelectTargetDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $eddrow)
			{
			
				foreach($eddrow as $key=>$val)
				{	
				$MX=0;

					$Printrow['Month1TargetAmount'] 		= $eddrow['Month1TargetAmount'];
					$Printrow['Month2TargetAmount'] 		= $eddrow['Month2TargetAmount'];
					$Printrow['Month3TargetAmount'] 		= $eddrow['Month3TargetAmount'];
					$Printrow['Month4TargetAmount'] 		= $eddrow['Month4TargetAmount'];
					$Printrow['Month5TargetAmount'] 		= $eddrow['Month5TargetAmount'];
					$Printrow['Month6TargetAmount'] 		= $eddrow['Month6TargetAmount'];
					$Printrow['Month7TargetAmount'] 		= $eddrow['Month7TargetAmount'];
					$Printrow['Month8TargetAmount'] 		= $eddrow['Month8TargetAmount'];
					$Printrow['Month9TargetAmount'] 		= $eddrow['Month9TargetAmount'];
					$Printrow['Month10TargetAmount'] 		= $eddrow['Month10TargetAmount'];
					$Printrow['Month11TargetAmount'] 		= $eddrow['Month11TargetAmount'];
					$Printrow['Month12TargetAmount'] 		= $eddrow['Month12TargetAmount'];
					
					
					$Printrow['GrandTotal'] = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					$GrandTotal = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					
					if($key=='Month1TargetAmount')
					{
						$Month1TargetAmount+=$eddrow[$key];
					}
					if($key=='Month2TargetAmount')
					{
						$Month2TargetAmount+=$eddrow[$key];
					}
					if($key=='Month3TargetAmount')
					{
						$Month3TargetAmount+=$eddrow[$key];
					}
					if($key=='Month4TargetAmount')
					{
						$Month4TargetAmount+=$eddrow[$key];
					}
					if($key=='Month5TargetAmount')
					{
						$Month5TargetAmount+=$eddrow[$key];
					}
					if($key=='Month6TargetAmount')
					{
						$Month6TargetAmount+=$eddrow[$key];
					}
					if($key=='Month7TargetAmount')
					{
						$Month7TargetAmount+=$eddrow[$key];
					}
					if($key=='Month8TargetAmount')
					{
						$Month8TargetAmount+=$eddrow[$key];
					}
					if($key=='Month9TargetAmount')
					{
						$Month9TargetAmount+=$eddrow[$key];
					}
					if($key=='Month10TargetAmount')
					{
						$Month10TargetAmount+=$eddrow[$key];
					}
					if($key=='Month11TargetAmount')
					{
						$Month11TargetAmount+=$eddrow[$key];
					}
					if($key=='Month12TargetAmount')
					{
						$Month12TargetAmount+=$eddrow[$key];
					}
				}	
				
				
				//each row print
				$writer->writeSheetRow($sheet3, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
				
			}
			$GrandTargetTotal+=$GrandTotal;	
	$i++;		
			
}

$ProductSegTotalRow = array(
array('Grand Total',$Month1TargetAmount,$Month2TargetAmount,$Month3TargetAmount,$Month4TargetAmount,$Month5TargetAmount,$Month6TargetAmount,$Month7TargetAmount,$Month8TargetAmount,$Month9TargetAmount,$Month10TargetAmount,$Month11TargetAmount,$Month12TargetAmount,$GrandTargetTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet3, $pstotalrow, $styles4);
}
/*
$writer->markMergedCell($sheet3, $start_row=23, $start_col=1, $end_row=23, $end_col=3);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=4, $end_row=23, $end_col=6);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=7, $end_row=23, $end_col=9);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=10, $end_row=23, $end_col=12);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=13, $end_row=23, $end_col=15);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=16, $end_row=23, $end_col=18);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=19, $end_row=23, $end_col=21);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=22, $end_row=23, $end_col=24);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=25, $end_row=23, $end_col=27);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=28, $end_row=23, $end_col=30);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=31, $end_row=23, $end_col=33);
$writer->markMergedCell($sheet3, $start_row=23, $start_col=34, $end_row=23, $end_col=36);
*/
/*********************************************************************************************/

//sheet 4



$ReportTypeRow = array(
array('Target Entry Report - '.$FinYear),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet4, $reporttypeheaderrow, $styles2);

}
$writer->markMergedCell($sheet4, $start_row=0, $start_col=0, $end_row=0, $end_col=13);

/*array('Region :',$RegionName),*/
$SelectedDisplayData	= array(
    array('SO :', $SOName),
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet4, $selecteddisplaydatarow, $styles2);
}



//--------------------------------------------------------------------------------------------------------------------------------------------------------
//1) Display selected filter options
//Header
$HeaderBlankRow = array(
array('Product Segment','January','February','March','April','May','June','July','August','September','October','November','December','Grand Total'),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet4, $headerblankrow, $styles1);
}
/*
$writer->markMergedCell($sheet4, $start_row=2, $start_col=1, $end_row=2, $end_col=3);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=4, $end_row=2, $end_col=6);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=7, $end_row=2, $end_col=9);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=10, $end_row=2, $end_col=12);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=13, $end_row=2, $end_col=15);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=16, $end_row=2, $end_col=18);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=19, $end_row=2, $end_col=21);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=22, $end_row=2, $end_col=24);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=25, $end_row=2, $end_col=27);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=28, $end_row=2, $end_col=30);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=31, $end_row=2, $end_col=33);
$writer->markMergedCell($sheet4, $start_row=2, $start_col=34, $end_row=2, $end_col=36);
*/


//Data
$Printrow 		= array();
$datastart_row 	= 2;//Check this value with header
$dataend_row	= 2;
//-----------------------------------------------------------------------------------------------

$SelectProductSegmentTxt = "SELECT ProductSegmentRecID,Alias,TargetRate FROM productsegment_reagent_temp WHERE TargetTypeRecID=2 ";
$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
$SelectProductSegmentQry->execute();
$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
$Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=0;

$QuarterTarget1=$QuarterTarget2=$QuarterTarget3=$QuarterTarget4=$QuarterTarget5=$QuarterTarget6=$QuarterTarget7=$QuarterTarget8=$QuarterTarget9=$QuarterTarget10=$QuarterTarget11=$QuarterTarget12=$QuarterTarget13=$QuarterTarget14=$QuarterTarget15=$QuarterTarget16=$QuarterTarget17=$QuarterTarget18=$QuarterTarget19=$QuarterTarget20=$QuarterTarget21=$QuarterTarget22=$QuarterTarget23=0;

$FinalGrandTotal=$GrandTargetTotal=$GrandTotal=0;

foreach($SelectProductSegmentQryDS as $psrow)
{
	$ProductSegmentRecID	= $psrow['ProductSegmentRecID'];
	$TargetRate				= $psrow['TargetRate'];
	
	$Printrow['Alias'] 		= $psrow['Alias'];
	
		
			$SelectTargetDataTxt = "SELECT tc.Month1Quantity,tc.Month1TargetAmount,tc.Month2Quantity,tc.Month2TargetAmount,tc.Month3Quantity,tc.Month3TargetAmount,tc.Month4Quantity,tc.Month4TargetAmount,tc.Month5Quantity,tc.Month5TargetAmount,tc.Month6Quantity,tc.Month6TargetAmount,tc.Month7Quantity,tc.Month7TargetAmount,tc.Month8Quantity,tc.Month8TargetAmount,tc.Month9Quantity,tc.Month9TargetAmount,tc.Month10Quantity,tc.Month10TargetAmount,tc.Month11Quantity,tc.Month11TargetAmount,tc.Month12Quantity,tc.Month12TargetAmount FROM target_child tc 
			WHERE TargetTypeRecID=2 AND ProductSegmentRecID=$ProductSegmentRecID AND CustomerSegmentRecID=2 AND SORecID=$SORecID ";
			
			
			//Prepare and bind mandatory values
			$SelectTargetDataQry	= $pdo->prepare($SelectTargetDataTxt);
	//Execute all queries
			$SelectTargetDataQry->execute();
			$EDdata	= $SelectTargetDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $eddrow)
			{
			
				foreach($eddrow as $key=>$val)
				{	
				$MX=0;
					
					$Printrow['Month1TargetAmount'] 		= $eddrow['Month1TargetAmount'];
					$Printrow['Month2TargetAmount'] 		= $eddrow['Month2TargetAmount'];
					$Printrow['Month3TargetAmount'] 		= $eddrow['Month3TargetAmount'];
					$Printrow['Month4TargetAmount'] 		= $eddrow['Month4TargetAmount'];
					$Printrow['Month5TargetAmount'] 		= $eddrow['Month5TargetAmount'];
					$Printrow['Month6TargetAmount'] 		= $eddrow['Month6TargetAmount'];
					$Printrow['Month7TargetAmount'] 		= $eddrow['Month7TargetAmount'];
					$Printrow['Month8TargetAmount'] 		= $eddrow['Month8TargetAmount'];
					$Printrow['Month9TargetAmount'] 		= $eddrow['Month9TargetAmount'];
					$Printrow['Month10TargetAmount'] 		= $eddrow['Month10TargetAmount'];
					$Printrow['Month11TargetAmount'] 		= $eddrow['Month11TargetAmount'];
					$Printrow['Month12TargetAmount'] 		= $eddrow['Month12TargetAmount'];
					
					
					$Printrow['GrandTotal'] = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					$GrandTotal = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					if($key=='Month1TargetAmount')
					{
						$Month1TargetAmount+=$eddrow[$key];
					}
					if($key=='Month2TargetAmount')
					{
						$Month2TargetAmount+=$eddrow[$key];
					}
					if($key=='Month3TargetAmount')
					{
						$Month3TargetAmount+=$eddrow[$key];
					}
					if($key=='Month4TargetAmount')
					{
						$Month4TargetAmount+=$eddrow[$key];
					}
					if($key=='Month5TargetAmount')
					{
						$Month5TargetAmount+=$eddrow[$key];
					}
					if($key=='Month6TargetAmount')
					{
						$Month6TargetAmount+=$eddrow[$key];
					}
					if($key=='Month7TargetAmount')
					{
						$Month7TargetAmount+=$eddrow[$key];
					}
					if($key=='Month8TargetAmount')
					{
						$Month8TargetAmount+=$eddrow[$key];
					}
					if($key=='Month9TargetAmount')
					{
						$Month9TargetAmount+=$eddrow[$key];
					}
					if($key=='Month10TargetAmount')
					{
						$Month10TargetAmount+=$eddrow[$key];
					}
					if($key=='Month11TargetAmount')
					{
						$Month11TargetAmount+=$eddrow[$key];
					}
					if($key=='Month12TargetAmount')
					{
						$Month12TargetAmount+=$eddrow[$key];
					}
				}	
				
				
				//each row print
				$writer->writeSheetRow($sheet4, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
				
			}
			$GrandTargetTotal+=$GrandTotal;	
	$i++;		
			
}

$ProductSegTotalRow = array(
array('Grand Total',$Month1TargetAmount,$Month2TargetAmount,$Month3TargetAmount,$Month4TargetAmount,$Month5TargetAmount,$Month6TargetAmount,$Month7TargetAmount,$Month8TargetAmount,$Month9TargetAmount,$Month10TargetAmount,$Month11TargetAmount,$Month12TargetAmount,$GrandTargetTotal),
);

foreach($ProductSegTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet4, $pstotalrow, $styles4);
}
//Write to file
$xlsFile = 'TargetEntryDataReport'.date('Y-m-d His').'.xlsx';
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
