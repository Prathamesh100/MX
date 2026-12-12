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
//$Customer		= $_GET['Customer'];
//$TargetType		= $_GET['TargetType'];
//$LoggedInUser	= $_GET['LoggedInUser'];

$current_date3         = date('Y-m-d');

/*echo "R : ".$Region;
echo "T : ".$Territory;
echo "H : ".$Headquarter;
*/

$pdo = Database::connect();

$FinYear	='';

$TruncateTempTable = $pdo->prepare("DELETE FROM annual_target_entry_report WHERE LoggedInID=$LoggedInUser "); //WHERE LoggedInID=$LoggedInUser
//TruncateTempTable->bindValue('LoggedInUser',$LoggedInUser);
$TruncateTempTable->execute();

/********check from here *********************************************************/

$SelectPSTxt = "SELECT RecID,ProductSegmentAlias FROM productsegment ORDER BY SerialNo ";
$SelectPSQry = $pdo->prepare($SelectPSTxt);
$SelectPSQry->execute();
$SelectPSQryDS = $SelectPSQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
foreach($SelectPSQryDS as $psrow)
{
	$ProductSegmentRecID	= $psrow['RecID'];
	$ProductSegmentAlias	= $psrow['ProductSegmentAlias'];

		  $InsertRecordsInTemptxt=" INSERT INTO annual_target_entry_report(CustomerSegmentRecID,YearRecID,ProductSegmentRecID,LoggedInID";
		  if($SO!='')
		  {
		 	 $InsertRecordsInTemptxt.=",SORecID ";
		  }
		 
		   $InsertRecordsInTemptxt.=") ";
			$InsertRecordsInTemptxt.=" SELECT RecID,:TargetYear,:ProductSegmentRecID,:LoggedInID ";
		  if($SO!='')
		  {
		 	 $InsertRecordsInTemptxt.=",:SORecID ";
		  }
		  
			$InsertRecordsInTemptxt.="	FROM customer_segment 
										WHERE RecID!=4 ";
		  $InsertRecordsInTemp = $pdo->prepare($InsertRecordsInTemptxt); 
		 
		 // $InsertRecordsInTemp->bindValue('TargetType',$TargetType);
		  if($SO!='')
		  {
		  $InsertRecordsInTemp->bindValue('SORecID',$SO);
		  }
		  $InsertRecordsInTemp->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
		  $InsertRecordsInTemp->bindValue('LoggedInID',$LoggedInUser);
		  $InsertRecordsInTemp->bindValue('TargetYear',$TargetYear); 
		  $InsertRecordsInTemp->execute();




	$UpdateTargetInTempQryTxt="UPDATE annual_target_entry_report t
									INNER JOIN (
									SELECT SUM(tc.Month1TargetAmount) as SumMonth1TargetAmount,SUM(tc.Month2TargetAmount) as SumMonth2TargetAmount,
									SUM(tc.Month3TargetAmount) as SumMonth3TargetAmount,SUM(tc.Month4TargetAmount) as SumMonth4TargetAmount,SUM(tc.Month5TargetAmount) as SumMonth5TargetAmount,
									SUM(tc.Month6TargetAmount) as SumMonth6TargetAmount,SUM(tc.Month7TargetAmount) as SumMonth7TargetAmount,
									SUM(tc.Month8TargetAmount) as SumMonth8TargetAmount,SUM(tc.Month9TargetAmount) as SumMonth9TargetAmount,
									SUM(tc.Month10TargetAmount) as SumMonth10TargetAmount,SUM(tc.Month11TargetAmount) as SumMonth11TargetAmount,
									SUM(tc.Month12TargetAmount) as SumMonth12TargetAmount,tc.CustomerSegmentRecID,tc.ProductSegmentRecID
									FROM target_child tc
									LEFT JOIN customer_segment cs ON cs.RecID=tc.CustomerSegmentRecID
									LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
									WHERE tc.ProductSegmentRecID=:ProductSegmentRecID ";
									if($Region!=-1)
		  							{
										$UpdateTargetInTempQryTxt.=" AND th.RegionRecID=:Region ";
									}
									if($Territory!=-1)
		  							{
										$UpdateTargetInTempQryTxt.=" AND th.TerritoryRecID=:Territory";
									}
									if($Headquarter!=-1)
		  							{
										$UpdateTargetInTempQryTxt.=" AND th.HQRecID=:Headquarter ";
									}
                                    if($SO!='')
		  							{
										$UpdateTargetInTempQryTxt.=" AND tc.SORecID=:SO ";
									}
										$UpdateTargetInTempQryTxt.=" GROUP BY tc.CustomerSegmentRecID,tc.ProductSegmentRecID
									) Y ON Y.CustomerSegmentRecID=t.CustomerSegmentRecID AND Y.ProductSegmentRecID=t.ProductSegmentRecID 
									SET Month1TargetAmount=Y.SumMonth1TargetAmount,Month2TargetAmount=Y.SumMonth2TargetAmount,Month3TargetAmount=Y.SumMonth3TargetAmount,
										Month4TargetAmount=Y.SumMonth4TargetAmount,Month5TargetAmount=Y.SumMonth5TargetAmount,Month6TargetAmount=Y.SumMonth6TargetAmount,
										Month7TargetAmount=Y.SumMonth7TargetAmount,Month8TargetAmount=Y.SumMonth8TargetAmount,Month9TargetAmount=Y.SumMonth9TargetAmount,
										Month10TargetAmount=Y.SumMonth10TargetAmount,Month11TargetAmount=Y.SumMonth11TargetAmount,Month12TargetAmount=Y.SumMonth12TargetAmount  ";
		 $UpdateTargetInTempQry = $pdo->prepare($UpdateTargetInTempQryTxt);
		 if($Region!=-1)
		 {
		 $UpdateTargetInTempQry->bindValue('Region',$Region);
		 }
		 if($Territory!=-1)
		 {
		 $UpdateTargetInTempQry->bindValue('Territory',$Territory);
		 }
		if($Headquarter!=-1)
		 {
		 $UpdateTargetInTempQry->bindValue('Headquarter',$Headquarter);
		 }
        if($SO!='')
		 {
		 $UpdateTargetInTempQry->bindValue('SO',$SO);
		 }
		 $UpdateTargetInTempQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
		 $UpdateTargetInTempQry->execute();
}		  	
	
	
	
		 		
	 
	/**************************************checked till here************************************************************************/
			
		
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
$writer->markMergedCell($sheet1, $start_row=0, $start_col=0, $end_row=0, $end_col=18);

/*array('Regi7on :',$RegionName),*/
$SelectedDisplayData	= array(
array('Region :',$RegionName),
array('Territory :',$TerritoryName),
array('Headquarter :',$HeadquarterName),
array('SO :',$SOName),
array('Year :',$FinYear),
array(),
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
array('MEDIA & REAGENT VALUES','','','','','','','','','','','','','','','','','',''),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet1, $headerblankrow, $styles1);
}
$writer->markMergedCell($sheet1, $start_row=9, $start_col=0, $end_row=9, $end_col=18);
$HeaderRow = array(
array('Product Segment','Customer Segment','January','February','March','Q1 Total','April','May','June','Q2 Total','July','August','September','Q3 Total','October','November','December','Q4 Total','Grand Total'),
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


$i=1;
$Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=$GrandTargetTotal=0;

$Month1TargetAmountVal=$Month2TargetAmountVal=$Month3TargetAmountVal=$Month4TargetAmountVal=$Month5TargetAmountVal=$Month6TargetAmountVal=$Month7TargetAmountVal=$Month8TargetAmountVal=$Month9TargetAmountVal=$Month10TargetAmountVal=$Month11TargetAmountVal=$Month12TargetAmountVal=$GrandTargetTotal=0;

	$Q1=$Q2=$Q3=$Q4=$GrandTotal=0;
		
			$SelectTargetDisplayTxt1 = "SELECT ps.ProductSegmentAlias,cs.CustomerSegment,ps.SerialNo,cs.RecID as CSRecID,tc.*
										FROM annual_target_entry_report tc 
                                        LEFT JOIN productsegment ps ON ps.RecID=tc.ProductSegmentRecID
                                        LEFT JOIN customer_segment cs ON cs.RecID=tc.CustomerSegmentRecID ";
			
			$SelectTargetDisplayTxt1.="		WHERE tc.LoggedInID=$LoggedInUser 
                                        ORDER BY ps.SerialNo,cs.RecID"; //
			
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
			//	$GrandTotal=0;
					$Printrow['ProductSegmentAlias'] 		= $eddrow['ProductSegmentAlias'];
                    $Printrow['CustomerSegment'] 		    = $eddrow['CustomerSegment'];
                    $Printrow['Month1TargetAmount'] 		= $eddrow['Month1TargetAmount'];
                    $Printrow['Month2TargetAmount'] 		= $eddrow['Month2TargetAmount'];
					$Printrow['Month3TargetAmount'] 		= $eddrow['Month3TargetAmount'];
                    $Printrow['Q1']          		        = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount'];
					$Printrow['Month4TargetAmount'] 		= $eddrow['Month4TargetAmount'];
					$Printrow['Month5TargetAmount'] 		= $eddrow['Month5TargetAmount'];
					$Printrow['Month6TargetAmount'] 		= $eddrow['Month6TargetAmount'];
                    $Printrow['Q2']          		        = $eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount'];
					$Printrow['Month7TargetAmount'] 		= $eddrow['Month7TargetAmount'];
					$Printrow['Month8TargetAmount'] 		= $eddrow['Month8TargetAmount'];
					$Printrow['Month9TargetAmount'] 		= $eddrow['Month9TargetAmount'];
                    $Printrow['Q3']          		        = $eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount'];
					$Printrow['Month10TargetAmount'] 		= $eddrow['Month10TargetAmount'];
					$Printrow['Month11TargetAmount'] 		= $eddrow['Month11TargetAmount'];
					$Printrow['Month12TargetAmount'] 		= $eddrow['Month12TargetAmount'];
                    $Printrow['Q4']          		        = $eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					
					
					$Printrow['GrandTotal'] = $eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
					

					
					$SerialNo=$eddrow['SerialNo'];
                    $CSRecID=$eddrow['CSRecID'];
                    
                    /* $Month1TargetAmountVal+=$Month1TargetAmount;
                    $Month2TargetAmountVal+=$Month2TargetAmount;
                    $Month3TargetAmountVal+=$Month3TargetAmount;
                    $Q1Val+=$Q1;
                    $Month4TargetAmountVal+=$Month4TargetAmount;
                    $Month5TargetAmountVal+=$Month5TargetAmount;
                    $Month6TargetAmountVal+=$Month6TargetAmount;
                    $Q2Val+=$Q2;
                    $Month7TargetAmountVal+=$Month7TargetAmount;
                    $Month8TargetAmountVal+=$Month8TargetAmount;
                    $Month9TargetAmountVal+=$Month9TargetAmount;
                    $Q3Val+=$Q3;
                    $Month10TargetAmountVal+=$Month10TargetAmount;
                    $Month11TargetAmountVal+=$Month11TargetAmount;
                    $Month12TargetAmountVal+=$Month12TargetAmount;
                    $Q4Val+=$Q4;
				*/
                    
					
				}
                
                
                if($SerialNo==19 && $CSRecID==2){
                   
                   $Month1TargetAmountMX=$Month1TargetAmount;
                   $Month2TargetAmountMX=$Month2TargetAmount;
                   $Month3TargetAmountMX=$Month3TargetAmount;
                   $Q1MX=$Q1;
                   $Month4TargetAmountMX=$Month4TargetAmount;
                   $Month5TargetAmountMX=$Month5TargetAmount;
                   $Month6TargetAmountMX=$Month6TargetAmount;
                   $Q2MX=$Q2;
                   $Month7TargetAmountMX=$Month7TargetAmount;
                   $Month8TargetAmountMX=$Month8TargetAmount;
                   $Month9TargetAmountMX=$Month9TargetAmount;
                   $Q3MX=$Q3;
                   $Month10TargetAmountMX=$Month10TargetAmount;
                   $Month11TargetAmountMX=$Month11TargetAmount;
                   $Month12TargetAmountMX=$Month12TargetAmount;
                   $Q4MX=$Q4;
                   $GrandTotalMX=$GrandTargetTotal;
                   
                     
                     $MXTotalRow = array(
                    array('MICROXPRESS Total','',$Month1TargetAmountMX,$Month2TargetAmountMX,$Month3TargetAmountMX,$Q1MX,$Month4TargetAmountMX,$Month5TargetAmountMX,$Month6TargetAmountMX,$Q2MX,$Month7TargetAmountMX,$Month8TargetAmountMX,$Month9TargetAmountMX,$Q3MX,$Month10TargetAmountMX,$Month11TargetAmountMX,$Month12TargetAmountMX,$Q4MX,$GrandTotalMX),
                    );

                    foreach($MXTotalRow as $mxtotalrow)
                    {
                        $writer->writeSheetRow($sheet1, $mxtotalrow, $styles4);
                    }
                    $writer->markMergedCell($sheet1, $start_row=47, $start_col=0, $end_row=47, $end_col=1); 
               
               }
                
               if($SerialNo==20 && $CSRecID==2){
                   
                   $Month1TargetAmountReagent=$Month1TargetAmount;
                   $Month2TargetAmountReagent=$Month2TargetAmount;
                   $Month3TargetAmountReagent=$Month3TargetAmount;
                   $Q1Reagent=$Q1;
                   $Month4TargetAmountReagent=$Month4TargetAmount;
                   $Month5TargetAmountReagent=$Month5TargetAmount;
                   $Month6TargetAmountReagent=$Month6TargetAmount;
                   $Q2Reagent=$Q2;
                   $Month7TargetAmountReagent=$Month7TargetAmount;
                   $Month8TargetAmountReagent=$Month8TargetAmount;
                   $Month9TargetAmountReagent=$Month9TargetAmount;
                   $Q3Reagent=$Q3;
                   $Month10TargetAmountReagent=$Month10TargetAmount;
                   $Month11TargetAmountReagent=$Month11TargetAmount;
                   $Month12TargetAmountReagent=$Month12TargetAmount;
                   $Q4Reagent=$Q4;
                   $GrandTotalReagent=$GrandTargetTotal;
                   
                     
                     $ProductSegTotalRow = array(
                    array('Grand Total','',$Month1TargetAmountReagent,$Month2TargetAmountReagent,$Month3TargetAmountReagent,$Q1Reagent,$Month4TargetAmountReagent,$Month5TargetAmountReagent,$Month6TargetAmountReagent,$Q2Reagent,$Month7TargetAmountReagent,$Month8TargetAmountReagent,$Month9TargetAmountReagent,$Q3Reagent,$Month10TargetAmountReagent,$Month11TargetAmountReagent,$Month12TargetAmountReagent,$Q4Reagent,$GrandTotalReagent),
                    );

                    foreach($ProductSegTotalRow as $pstotalrow)
                    {
                        $writer->writeSheetRow($sheet1, $pstotalrow, $styles4);
                    }
                      $writer->markMergedCell($sheet1, $start_row=50, $start_col=0, $end_row=50, $end_col=1); 
                     $InstHeaderBlankRow = array(
                        array('INSTRUMENT VALUES','','','','','','','','','','','','','','','','','',''),
                        );

                        foreach($InstHeaderBlankRow as $instheaderblankrow)
                        {

                            $writer->writeSheetRow($sheet1, $instheaderblankrow, $styles1);
                        }
                        $writer->markMergedCell($sheet1, $start_row=51, $start_col=0, $end_row=51, $end_col=18);
                     
               
                   $Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Q1=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Q2=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Q3=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=$Q4=$GrandTargetTotal=0;  
               }
				
                     $GrandTotal=$eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount']+$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount']+$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount']+$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];	
					
                    
                    
                
                $Month1TargetAmount+=$eddrow['Month1TargetAmount'];
                    $Month2TargetAmount+=$eddrow['Month2TargetAmount'];
                    $Month3TargetAmount+=$eddrow['Month3TargetAmount'];
                    $Q1+=$eddrow['Month1TargetAmount']+$eddrow['Month2TargetAmount']+$eddrow['Month3TargetAmount'];
                    $Month4TargetAmount+=$eddrow['Month4TargetAmount'];
                    $Month5TargetAmount+=$eddrow['Month5TargetAmount'];
                    $Month6TargetAmount+=$eddrow['Month6TargetAmount'];
                    $Q2+=$eddrow['Month4TargetAmount']+$eddrow['Month5TargetAmount']+$eddrow['Month6TargetAmount'];
                    $Month7TargetAmount+=$eddrow['Month7TargetAmount'];
                    $Month8TargetAmount+=$eddrow['Month8TargetAmount'];
                    $Month9TargetAmount+=$eddrow['Month9TargetAmount'];
                    $Q3+=$eddrow['Month7TargetAmount']+$eddrow['Month8TargetAmount']+$eddrow['Month9TargetAmount'];
                    $Month10TargetAmount+=$eddrow['Month10TargetAmount'];
                    $Month11TargetAmount+=$eddrow['Month11TargetAmount'];
                    $Month12TargetAmount+=$eddrow['Month12TargetAmount'];
                    $Q4+=$eddrow['Month10TargetAmount']+$eddrow['Month11TargetAmount']+$eddrow['Month12TargetAmount'];
				 $GrandTargetTotal+=$GrandTotal;  
				//each row print
                
                
                 
                
				$writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
				
			}
	
	$i++;		

$InstTotalRow = array(
array('Instrument Total','',$Month1TargetAmount,$Month2TargetAmount,$Month3TargetAmount,$Q1,$Month4TargetAmount,$Month5TargetAmount,$Month6TargetAmount,$Q2,$Month7TargetAmount,$Month8TargetAmount,$Month9TargetAmount,$Q3,$Month10TargetAmount,$Month11TargetAmount,$Month12TargetAmount,$Q4,$GrandTargetTotal),
);

foreach($InstTotalRow as $insttotalrow)
{
	$writer->writeSheetRow($sheet1, $insttotalrow, $styles4);
}
 $writer->markMergedCell($sheet1, $start_row=60, $start_col=0, $end_row=60, $end_col=1); 

$GrandTotalMonth1=$Month1TargetAmount+$Month1TargetAmountReagent;
$GrandTotalMonth2=$Month2TargetAmount+$Month2TargetAmountReagent;
$GrandTotalMonth3=$Month3TargetAmount+$Month3TargetAmountReagent;
$GrandQ1=$Q1+$Q1Reagent;
$GrandTotalMonth4=$Month4TargetAmount+$Month4TargetAmountReagent;
$GrandTotalMonth5=$Month5TargetAmount+$Month5TargetAmountReagent;
$GrandTotalMonth6=$Month6TargetAmount+$Month6TargetAmountReagent;
$GrandQ2=$Q2+$Q2Reagent;
$GrandTotalMonth7=$Month7TargetAmount+$Month7TargetAmountReagent;
$GrandTotalMonth8=$Month8TargetAmount+$Month8TargetAmountReagent;
$GrandTotalMonth9=$Month9TargetAmount+$Month9TargetAmountReagent;
$GrandQ3=$Q3+$Q3Reagent;
$GrandTotalMonth10=$Month10TargetAmount+$Month10TargetAmountReagent;
$GrandTotalMonth11=$Month11TargetAmount+$Month11TargetAmountReagent;
$GrandTotalMonth12=$Month12TargetAmount+$Month12TargetAmountReagent;
$GrandQ4=$Q4+$Q4Reagent;
$FinalTotal=$GrandTargetTotal+$GrandTotalReagent;


$FinalTotalRow = array(
array('Monthwise Total','',$GrandTotalMonth1,$GrandTotalMonth2,$GrandTotalMonth3,$GrandQ1,$GrandTotalMonth4,$GrandTotalMonth5,$GrandTotalMonth6,$GrandQ2,$GrandTotalMonth7,$GrandTotalMonth8,$GrandTotalMonth9,$GrandQ3,$GrandTotalMonth10,$GrandTotalMonth11,$GrandTotalMonth12,$GrandQ4,$FinalTotal),
);

foreach($FinalTotalRow as $pstotalrow)
{
	$writer->writeSheetRow($sheet1, $pstotalrow, $styles4);
}
 $writer->markMergedCell($sheet1, $start_row=61, $start_col=0, $end_row=61, $end_col=1); 
/*
$writer->markMergedCell($sheet1, $start_row=14, $start_col=0, $end_row=14, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=18, $start_col=0, $end_row=18, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=22, $start_col=0, $end_row=22, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=26, $start_col=0, $end_row=26, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=27, $start_col=0, $end_row=27, $end_col=1);

*///--------------------------------------------------------------------------------------------------------------------------------------------------------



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
