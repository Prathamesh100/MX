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

$CalYear			= $_GET['CalYear'];
$TargetMonthFrom		= $_GET['TargetMonthFrom'];
$TargetMonthTo	        = $_GET['TargetMonthTo'];
$CustomerSegment		= $_GET['CustomerSegment'];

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


$SelectFromDateTxt = "SELECT FromDate,MonthName FROM fin_year_month WHERE RecID=$TargetMonthFrom ";
$SelectFromDateQry = $pdo->prepare($SelectFromDateTxt);
$SelectFromDateQry->execute();
$SelectFromDateQryDS = $SelectFromDateQry->fetchAll();
foreach($SelectFromDateQryDS as $fdrow)
{
    $FromDate	= $fdrow['FromDate'];
    $FromMonthName	= $fdrow['MonthName'];
}

$VFromMonthArray=explode("-",$FromDate);
$FromMonthInNumber=$VFromMonthArray[1];

$SelectToDateTxt = "SELECT ToDate,MonthName FROM fin_year_month WHERE RecID=$TargetMonthTo ";
$SelectToDateQry = $pdo->prepare($SelectToDateTxt);
$SelectToDateQry->execute();
$SelectToDateQryDS = $SelectToDateQry->fetchAll();
foreach($SelectToDateQryDS as $tdrow)
{
    $ToDate	= $tdrow['ToDate'];
    $ToMonthName= $tdrow['MonthName'];
}
$VToMonthArray=explode("-",$ToDate);
$ToMonthInNumber=$VToMonthArray[1];

$TruncateTempTable = $pdo->prepare("DELETE FROM business_report WHERE LoggedInID=:LoggedInUser "); //WHERE LoggedInID=$LoggedInUser
$TruncateTempTable->bindValue('LoggedInUser',$LoggedInUser);
$TruncateTempTable->execute();

/********check from here *********************************************************/

$SelectPSTxt = "SELECT RecID FROM region_territory WHERE RecID!=18 ORDER BY RecID ";
$SelectPSQry = $pdo->prepare($SelectPSTxt);
$SelectPSQry->execute();
$SelectPSQryDS = $SelectPSQry->fetchAll();
//$totalData 		= count($SelectMonthQryDS);
//$totalFiltered  = $totalData; 

$i=1;
foreach($SelectPSQryDS as $psrow)
{
	$TerritoryRecID	= $psrow['RecID'];
	

		  $InsertRecordsInTemptxt=" INSERT INTO business_report(ProductSegmentRecID,TerritoryRecID,LoggedInID";
		  $InsertRecordsInTemptxt.=") ";
          $InsertRecordsInTemptxt.=" SELECT RecID,:TerritoryRecID,:LoggedInID ";
		 
		  
          $InsertRecordsInTemptxt.="	FROM productsegment ORDER BY SerialNo ";
		  $InsertRecordsInTemp = $pdo->prepare($InsertRecordsInTemptxt); 
		 
		 // $InsertRecordsInTemp->bindValue('TargetType',$TargetType);
		 
		  $InsertRecordsInTemp->bindValue('TerritoryRecID',$TerritoryRecID);
		  $InsertRecordsInTemp->bindValue('LoggedInID',$LoggedInUser);
		  $InsertRecordsInTemp->execute();
    

  /*  $UpdateTargetInTempQryTxt="UPDATE business_report t
									INNER JOIN (
									SELECT SUM(tc.Month1TargetAmount+tc.Month2TargetAmount+tc.Month3TargetAmount+tc.Month4TargetAmount+tc.Month5TargetAmount+tc.Month6TargetAmount+tc.Month7TargetAmount+tc.Month8TargetAmount+tc.Month9TargetAmount+tc.Month10TargetAmount+tc.Month11TargetAmount+tc.Month12TargetAmount) as TargetSumValue,tc.CustomerSegmentRecID,th.TerritoryRecID
									FROM target_child tc
									LEFT JOIN customer_segment cs ON cs.RecID=tc.CustomerSegmentRecID
									LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
									WHERE th.TerritoryRecID=:TerritoryRecID ";
									
									
								    $UpdateTargetInTempQryTxt.=" GROUP BY tc.CustomerSegmentRecID,th.TerritoryRecID
									) Y ON Y.CustomerSegmentRecID=t.CustomerSegmentRecID AND Y.TerritoryRecID=t.TerritoryRecID 
									SET TargetValue=Y.TargetSumValue ";
		 $UpdateTargetInTempQry = $pdo->prepare($UpdateTargetInTempQryTxt);
		
		 $UpdateTargetInTempQry->bindValue('TerritoryRecID',$TerritoryRecID);
		 $UpdateTargetInTempQry->execute();
*/
	$UpdateTargetInTempQryTxt="UPDATE business_report t
									INNER JOIN (
									SELECT SUM(";
                           if($FromMonthInNumber<=1 && $ToMonthInNumber>=1)
                           {    
                               $UpdateTargetInTempQryTxt.="tc.Month1TargetAmount";
                               if($ToMonthInNumber>1)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           } 
                            if($FromMonthInNumber<=2 && $ToMonthInNumber>=2)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month2TargetAmount";
                                if($ToMonthInNumber>2)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           } 
                            if($FromMonthInNumber<=3 && $ToMonthInNumber>=3)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month3TargetAmount";
                                if($ToMonthInNumber>3)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           } 
                           if($FromMonthInNumber<=4 && $ToMonthInNumber>=4)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month4TargetAmount";
                               if($ToMonthInNumber>4)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           }
                            if($FromMonthInNumber<=5 && $ToMonthInNumber>=5)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month5TargetAmount";
                                if($ToMonthInNumber>5)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           }
                            if($FromMonthInNumber<=6 && $ToMonthInNumber>=6)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month6TargetAmount";
                                if($ToMonthInNumber>6)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           }
                            if($FromMonthInNumber<=7 && $ToMonthInNumber>=7)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month7TargetAmount";
                                if($ToMonthInNumber>7)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           }
                            if($FromMonthInNumber<=8 && $ToMonthInNumber>=8)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month8TargetAmount";
                                if($ToMonthInNumber>8)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           }
                            if($FromMonthInNumber<=9 && $ToMonthInNumber>=9)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month9TargetAmount";
                                if($ToMonthInNumber>9)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           }
                            if($FromMonthInNumber<=10 && $ToMonthInNumber>=10)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month10TargetAmount";
                                if($ToMonthInNumber>10)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           } 
                            if($FromMonthInNumber<=11 && $ToMonthInNumber>=11)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month11TargetAmount";
                                if($ToMonthInNumber>11)
                                {
                                   $UpdateTargetInTempQryTxt.="+";
                                }
                           } 
                            if($FromMonthInNumber<=12 && $ToMonthInNumber>=12)
                           {
                               $UpdateTargetInTempQryTxt.="tc.Month12TargetAmount";
                           } //tc.Month6TargetAmount+tc.Month7TargetAmount+tc.Month8TargetAmount+tc.Month9TargetAmount+tc.Month10TargetAmount+tc.Month11TargetAmount+tc.Month12TargetAmount;
    
        $UpdateTargetInTempQryTxt.=") as TargetSumValue,th.TerritoryRecID,tc.ProductSegmentRecID
									FROM target_child tc
									LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
									WHERE th.TerritoryRecID=:TerritoryRecID AND CustomerSegmentRecID=:CustomerSegment ";
									
									
								    $UpdateTargetInTempQryTxt.=" GROUP BY tc.ProductSegmentRecID,th.TerritoryRecID
									) Y ON Y.ProductSegmentRecID=t.ProductSegmentRecID AND Y.TerritoryRecID=t.TerritoryRecID 
									SET TargetValue=Y.TargetSumValue ";
		 $UpdateTargetInTempQry = $pdo->prepare($UpdateTargetInTempQryTxt);
		
		 $UpdateTargetInTempQry->bindValue('TerritoryRecID',$TerritoryRecID);
         $UpdateTargetInTempQry->bindValue('CustomerSegment',$CustomerSegment);
		 $UpdateTargetInTempQry->execute();
    
    
    
    
    $UpdatePOInTempQryTxt="UPDATE business_report t
									INNER JOIN (
									SELECT SUM(tc.Amount) as POSumValue,th.TerritoryRecID,tc.ProductSegmentRecID
									FROM purchaseorderchild tc
                                    LEFT JOIN purchaseorderheader th ON th.RecID=tc.POHeaderRecID
                                    LEFT JOIN customer c ON c.RecID=th.CustomerRecID
									WHERE th.TerritoryRecID=:TerritoryRecID AND (th.OrderDate BETWEEN :FromDate AND :ToDate) 
                                    AND c.CustomerSegmentRecID=:CustomerSegment  ";
									
									
								    $UpdatePOInTempQryTxt.=" GROUP BY tc.ProductSegmentRecID,th.TerritoryRecID
									) Y ON Y.ProductSegmentRecID=t.ProductSegmentRecID AND Y.TerritoryRecID=t.TerritoryRecID 
									SET POValue=Y.POSumValue ";
		 $UpdatePOInTempQry = $pdo->prepare($UpdatePOInTempQryTxt);
		
		 $UpdatePOInTempQry->bindValue('CustomerSegment',$CustomerSegment);
        $UpdatePOInTempQry->bindValue('TerritoryRecID',$TerritoryRecID);
        $UpdatePOInTempQry->bindValue('FromDate',$FromDate);
        $UpdatePOInTempQry->bindValue('ToDate',$ToDate);
		 $UpdatePOInTempQry->execute();
    
    
    /*
     $UpdatePrimarySaleInTempQryTxt="UPDATE business_report t
									INNER JOIN (
									SELECT SUM(tc.TotalAmount) as PrimarySaleSumValue,dc.TerritoryRecID,p.ProductSegmentRecID
									FROM primarysale tc
                                    LEFT JOIN product_packsize_ch ppch ON ppch.RecID=tc.ProductPackSizeRecID
                                    LEFT JOIN product p ON p.RecID=ppch.ProductRecID
                                    LEFT JOIN productsegment ps ON ps.RecID=p.ProductSegmentRecID
                                    LEFT JOIN distributor d ON d.RecID=tc.DistributorRecID
                                    LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID
									WHERE dc.TerritoryRecID=:TerritoryRecID AND tc.MonthRecID BETWEEN :TargetMonthFrom AND :TargetMonthTo ";
									
									
								    $UpdatePrimarySaleInTempQryTxt.=" GROUP BY p.ProductSegmentRecID,dc.TerritoryRecID
									) Y ON Y.ProductSegmentRecID=t.ProductSegmentRecID AND Y.TerritoryRecID=t.TerritoryRecID 
									SET PrimarySaleValue=Y.PrimarySaleSumValue ";
		 $UpdatePrimarySaleInTempQry = $pdo->prepare($UpdatePrimarySaleInTempQryTxt);
		
		 $UpdatePrimarySaleInTempQry->bindValue('TerritoryRecID',$TerritoryRecID);
         $UpdatePrimarySaleInTempQry->bindValue('TargetMonthFrom',$TargetMonthFrom);
         $UpdatePrimarySaleInTempQry->bindValue('TargetMonthTo',$TargetMonthTo);
		 $UpdatePrimarySaleInTempQry->execute();
         */
}		  	
	
	
	

	/**************************************checked till here************************************************************************/
			
		
	if($CalYear!=-1)
	{
		$FatchYear = $pdo->prepare('SELECT FinYear FROM fin_year WHERE RecID=:CalYear');
		$FatchYear->bindValue('CalYear',$CalYear);
		$FatchYear->execute();
		
		$FatchYearResult=$FatchYear->fetchAll();
		foreach ($FatchYearResult as $yrow)
		{
			$FinYearName=$yrow['FinYear'];
		}	
	}
	else
	{
		$FinYearName='';
	}	
	
	if($TargetMonthFrom!=-1)
	{
		$SelectFromDateTxt = "SELECT MonthName FROM fin_year_month WHERE RecID=$TargetMonthFrom ";
        $SelectFromDateQry = $pdo->prepare($SelectFromDateTxt);
        $SelectFromDateQry->execute();
        $SelectFromDateQryDS = $SelectFromDateQry->fetchAll();
        foreach($SelectFromDateQryDS as $fdrow)
        {
        $FromMonthName	= $fdrow['MonthName'];
        }
	}
	else
	{
	$FromMonthName='';
	}	
	
	if($TargetMonthTo!=-1)
	{
		$SelectToDateTxt = "SELECT MonthName FROM fin_year_month WHERE RecID=$TargetMonthTo ";
        $SelectToDateQry = $pdo->prepare($SelectToDateTxt);
        $SelectToDateQry->execute();
        $SelectToDateQryDS = $SelectToDateQry->fetchAll();
        foreach($SelectToDateQryDS as $tdrow)
        {
        $ToMonthName	= $tdrow['MonthName'];
        }	
	}
	else
	{
		$ToMonthName='';
	}	

    
if($CustomerSegment!=-1)
	{
		$SelectCustomerSegmentTxt = "SELECT CustomerSegment FROM customer_segment WHERE RecID=$CustomerSegment ";
        $SelectCustomerSegmentQry = $pdo->prepare($SelectCustomerSegmentTxt);
        $SelectCustomerSegmentQry->execute();
        $SelectCustomerSegmentQryDS = $SelectCustomerSegmentQry->fetchAll();
        foreach($SelectCustomerSegmentQryDS as $csdrow)
        {
        $CustomerSegmentName	= $csdrow['CustomerSegment'];
        }	
	}
	else
	{
		$CustomerSegmentName='';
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
$sheet1 = 'Business Report';

//--------------------------------------------------------------------------------------------------------------------------------------------------------
$ReportTypeRow = array(
array('Business Report'),
);

foreach($ReportTypeRow as $reporttypeheaderrow)
{
	$writer->writeSheetRow($sheet1, $reporttypeheaderrow, $styles2);

}
$writer->markMergedCell($sheet1, $start_row=0, $start_col=0, $end_row=0, $end_col=30);

/*array('Regi7on :',$RegionName),*/
$SelectedDisplayData	= array(
array('Year :',$FinYearName),
array('From Month :',$FromMonthName),
array('To Month :',$ToMonthName),
array('Customer Segment :',$CustomerSegmentName),
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet1, $selecteddisplaydatarow, $styles2);
}

/****checked till here********************/



//--------------------------------------------------------------------------------------------------------------------------------------------------------
//1) Display selected filter options
//Header
$HeaderBlankRow = array(
array('Business Report','','','','','','','','','','','','','','','','','','','','','','','','','','','','','',''),
);

foreach($HeaderBlankRow as $headerblankrow)
{
	
	$writer->writeSheetRow($sheet1, $headerblankrow, $styles1);
}
$writer->markMergedCell($sheet1, $start_row=6, $start_col=0, $end_row=6, $end_col=30);
$HeaderRow = array(
array('Product Segment','Delhi','','Uttar Pradesh','','Gujarat','','Madhya Pradesh','','Karnataka','','Tamil Nadu','','Telangana','','Andhra Pradesh','','Kerala','','West Bengal','','Chandigarh','','Pune','','Mumbai','','Rajasthan','','National',''),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet1, $headerrow, $styles1);
}
$writer->markMergedCell($sheet1, $start_row=7, $start_col=0, $end_row=8, $end_col=0);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=1, $end_row=7, $end_col=2);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=3, $end_row=7, $end_col=4);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=5, $end_row=7, $end_col=6);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=7, $end_row=7, $end_col=8);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=9, $end_row=7, $end_col=10);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=11, $end_row=7, $end_col=12);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=13, $end_row=7, $end_col=14);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=15, $end_row=7, $end_col=16);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=17, $end_row=7, $end_col=18);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=19, $end_row=7, $end_col=20);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=21, $end_row=7, $end_col=22);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=23, $end_row=7, $end_col=24);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=25, $end_row=7, $end_col=26);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=27, $end_row=7, $end_col=28);
$writer->markMergedCell($sheet1, $start_row=7, $start_col=29, $end_row=7, $end_col=30);


$HeaderxRow = array(
array('','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value','Target Value','PO Value'),
);

foreach($HeaderxRow as $headerxrow)
{
	$writer->writeSheetRow($sheet1, $headerxrow, $styles1);
}



//Data
$Printrow 		= array();
$PrintrowMX 		= array();
$PrintrowReagent   = array();
$PrintrowInst       = array();
$PrintrowGrandTotal =array();
$datastart_row 	= 2;//Check this value with header
$dataend_row	= 2;
//-----------------------------------------------------------------------------------------------


$i=1;
$Month1TargetAmount=$Month2TargetAmount=$Month3TargetAmount=$Month4TargetAmount=$Month5TargetAmount=$Month6TargetAmount=$Month7TargetAmount=$Month8TargetAmount=$Month9TargetAmount=$Month10TargetAmount=$Month11TargetAmount=$Month12TargetAmount=$GrandTargetTotal=0;

$Month1TargetAmountVal=$Month2TargetAmountVal=$Month3TargetAmountVal=$Month4TargetAmountVal=$Month5TargetAmountVal=$Month6TargetAmountVal=$Month7TargetAmountVal=$Month8TargetAmountVal=$Month9TargetAmountVal=$Month10TargetAmountVal=$Month11TargetAmountVal=$Month12TargetAmountVal=$GrandTargetTotal=0;

	$Q1=$Q2=$Q3=$Q4=$GrandTotal=0;


$TotalTargetValue=$TotalPOValue=$TotalPrimarySaleValue=0;

$SelectProductSegmentTxt = "SELECT RecID,ProductSegment,SerialNo FROM productsegment ORDER BY SerialNo";
$SelectProductSegmentQry = $pdo->prepare($SelectProductSegmentTxt);
$SelectProductSegmentQry->execute();
$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
foreach($SelectProductSegmentQryDS as $psrow)
{
	$ProductSegmentRecID	= $psrow['RecID'];
	$Printrow['Alias'] 		= $psrow['ProductSegment'];
    $SerialNo           	= $psrow['SerialNo'];

    $NationalTarget=$NationalPO=$NationalPrimarySale=0;
    
    
        $SelectRegionIDTxt = "SELECT TerritoryRecID FROM business_report WHERE ProductSegmentRecID=$ProductSegmentRecID ORDER BY TerritoryRecID";
        $SelectRegionIDQry = $pdo->prepare($SelectRegionIDTxt);
        $SelectRegionIDQry->execute();
        $SelectRegionIDQryDS = $SelectRegionIDQry->fetchAll();
        foreach($SelectRegionIDQryDS as $psrow)
        {
            $TerritoryRecID	= $psrow['TerritoryRecID'];
            
			
         /*   $PrintrowMX['TotalTargetValue'.$TerritoryRecID]=0;
            $PrintrowMX['TotalPOValue'.$TerritoryRecID]=0;
            $PrintrowMX['TotalPrimarySaleValue'.$TerritoryRecID]=0;
           */
           $SelectBusinessReportDisplayTxt = "SELECT TargetValue,POValue,PrimarySaleValue,tc.*
										FROM business_report tc ";
			
			$SelectBusinessReportDisplayTxt.="	WHERE tc.LoggedInID=$LoggedInUser AND TerritoryRecID=$TerritoryRecID 
                                        AND ProductSegmentRecID=$ProductSegmentRecID 
                                         "; 
			
			//Prepare and bind mandatory values
			$SelectBusinessReportDataQry	= $pdo->prepare($SelectBusinessReportDisplayTxt);
	//Execute all queries
			$SelectBusinessReportDataQry->execute();
			$EDdata	= $SelectBusinessReportDataQry->fetchAll(PDO::FETCH_ASSOC);	
			$n = 1;
			
			
			
			//print_r($EDdata);
			foreach($EDdata as $eddrow)
			{
			
				foreach($eddrow as $key=>$val)
				{	
			//	$GrandTotal=0;
					$Printrow['TargetValue'.$TerritoryRecID] 		= $eddrow['TargetValue'];
                    $Printrow['POValue'.$TerritoryRecID] 		    = $eddrow['POValue'];
                 //   $Printrow['PrimarySaleValue'.$TerritoryRecID] 	= $eddrow['PrimarySaleValue'];
                    
                    $TargetValue 		= $eddrow['TargetValue'];
                    $POValue 		    = $eddrow['POValue'];
                   // $PrimarySaleValue	= $eddrow['PrimarySaleValue'];
                    
                    
                    
                 //   $PrintrowMX['TotalTargetValue'.$TerritoryRecID]+= $eddrow['TargetValue'];
                   // $PrintrowMX['TotalPOValue'.$TerritoryRecID]+= $eddrow['POValue'];
                    //$PrintrowMX['TotalPrimarySaleValue'.$TerritoryRecID]+= $eddrow['PrimarySaleValue'];
                   
					
                    //$Printrow['GrandTotal'] = $TargetValue.$TerritoryRecID+$POValue.$TerritoryRecID+$PrimarySaleValue.$TerritoryRecID;
                    
                    
					/*
					$SerialNo=$eddrow['SerialNo'];
                    $CSRecID=$eddrow['CSRecID'];
                    
                   */
                    
					
				}
                     $NationalTarget+= $TargetValue;
                     $NationalPO+= $POValue;
                     //$NationalPrimarySale+= $PrimarySaleValue;
                
                
                
                
				
			}
          
        }//territory foreach loop ends
    
            $Printrow['NationalTarget']=$NationalTarget;
            $Printrow['NationalPO']=$NationalPO;
          //  $Printrow['NationalPrimarySale']=$NationalPrimarySale;
            
          if($SerialNo==19){
                   $MXNationalTarget=$MXNationalPO=$MXNationalPrimarySale=0;
               $SelectRegionIDTxt = "SELECT DISTINCT TerritoryRecID FROM business_report  Order By TerritoryRecID ";
                $SelectRegionIDQry = $pdo->prepare($SelectRegionIDTxt);
                $SelectRegionIDQry->execute();
                $SelectRegionIDQryDS = $SelectRegionIDQry->fetchAll();
                foreach($SelectRegionIDQryDS as $psrow)
                {
                    $TerritoryRecID	= $psrow['TerritoryRecID'];

                     $PrintrowMX['MX']='MICROEXPRESS TOTAL';
                   $SelectMXSumDisplayTxt = "SELECT SUM(TargetValue) as TargetMXSum,SUM(POValue) as POMXSum,SUM(PrimarySaleValue) as PrimarySaleMXSum
                                                FROM business_report tc 
                                                LEFT JOIN productsegment ps ON ps.RecID=tc.ProductSegmentRecID";

                    $SelectMXSumDisplayTxt.="	WHERE tc.LoggedInID=$LoggedInUser AND TerritoryRecID=$TerritoryRecID AND ps.SerialNo<19
                                                GROUP BY TerritoryRecID "; 

                    //Prepare and bind mandatory values
                    $SelectMXSumDataQry	= $pdo->prepare($SelectMXSumDisplayTxt);
                        //Execute all queries
                    $SelectMXSumDataQry->execute();
                    $MXdata	= $SelectMXSumDataQry->fetchAll(PDO::FETCH_ASSOC);
                
                    foreach($MXdata as $mxrow)
                    {

                        foreach($mxrow as $key=>$val)
                        {	
                    //	$GrandTotal=0;
                            $PrintrowMX['MXTargetValue'.$TerritoryRecID] 		= $mxrow['TargetMXSum'];
                            $PrintrowMX['MXPOValue'.$TerritoryRecID] 		    = $mxrow['POMXSum'];
            //                $PrintrowMX['MXPrimarySaleValue'.$TerritoryRecID] 	= $mxrow['PrimarySaleMXSum'];
                            
                             $MXTargetValue 		= $mxrow['TargetMXSum'];
                             $MXPOValue 		    = $mxrow['POMXSum'];
              //               $MXPrimarySaleValue	= $mxrow['PrimarySaleMXSum'];

                        }
                         $MXNationalTarget+= $MXTargetValue;
                         $MXNationalPO+= $MXPOValue;
                //         $MXNationalPrimarySale+= $MXPrimarySaleValue;
                    }
               
                }
                    $PrintrowMX['MXNationalTarget']=$MXNationalTarget;
                    $PrintrowMX['MXNationalPO']=$MXNationalPO;
                  //  $PrintrowMX['MXNationalPrimarySale']=$MXNationalPrimarySale;

                    $writer->writeSheetRow($sheet1, $PrintrowMX,$styles4);	
        
               
               }
    
    
    
    
            if($SerialNo==20){
                    $ReagentNationalTarget=$ReagentNationalPO=$ReagentNationalPrimarySale=0;
               $SelectRegionIDTxt = "SELECT DISTINCT TerritoryRecID FROM business_report Order By TerritoryRecID ";
                $SelectRegionIDQry = $pdo->prepare($SelectRegionIDTxt);
                $SelectRegionIDQry->execute();
                $SelectRegionIDQryDS = $SelectRegionIDQry->fetchAll();
                foreach($SelectRegionIDQryDS as $psrow)
                {
                    $TerritoryRecID	= $psrow['TerritoryRecID'];

                     $PrintrowReagent['Reagent']='REAGENT TOTAL';
                   $SelectReagentSumDisplayTxt = "SELECT SUM(TargetValue) as TargetReagentSum,SUM(POValue) as POReagentSum,SUM(PrimarySaleValue) as PrimarySaleReagentSum
                                                FROM business_report tc 
                                                LEFT JOIN productsegment ps ON ps.RecID=tc.ProductSegmentRecID";

                    $SelectReagentSumDisplayTxt.="	WHERE tc.LoggedInID=$LoggedInUser AND TerritoryRecID=$TerritoryRecID AND ps.SerialNo<20
                                                GROUP BY TerritoryRecID "; 

                    //Prepare and bind mandatory values
                    $SelectReagentSumDataQry	= $pdo->prepare($SelectReagentSumDisplayTxt);
                        //Execute all queries
                    $SelectReagentSumDataQry->execute();
                    $Reagentdata	= $SelectReagentSumDataQry->fetchAll(PDO::FETCH_ASSOC);
                
                    foreach($Reagentdata as $reagentrow)
                    {

                        foreach($reagentrow as $key=>$val)
                        {	
                    //	$GrandTotal=0;
                            $PrintrowReagent['ReagentTargetValue'.$TerritoryRecID] 		= $reagentrow['TargetReagentSum'];
                            $PrintrowReagent['ReagentPOValue'.$TerritoryRecID] 		    = $reagentrow['POReagentSum'];
                    //        $PrintrowReagent['ReagentPrimarySaleValue'.$TerritoryRecID] 	= $reagentrow['PrimarySaleReagentSum'];
                            
                             $ReagentTargetValue 		= $reagentrow['TargetReagentSum'];
                             $ReagentPOValue 		    = $reagentrow['POReagentSum'];
                      //       $ReagentPrimarySaleValue	= $reagentrow['PrimarySaleReagentSum'];

                        }
                         $ReagentNationalTarget+= $ReagentTargetValue;
                         $ReagentNationalPO+= $ReagentPOValue;
                        // $ReagentNationalPrimarySale+= $ReagentPrimarySaleValue;
                    }
               
                }
                    $PrintrowReagent['ReagentNationalTarget']=$ReagentNationalTarget;
                    $PrintrowReagent['ReagentNationalPO']=$ReagentNationalPO;
                    //$PrintrowReagent['ReagentNationalPrimarySale']=$ReagentNationalPrimarySale;

                    $writer->writeSheetRow($sheet1, $PrintrowReagent,$styles4);	
               
               }
    
  $writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));	
    
    
            if($SerialNo==23){
                    $InstNationalTarget=$InstNationalPO=$InstNationalPrimarySale=0;
               $SelectRegionIDTxt = "SELECT DISTINCT TerritoryRecID FROM business_report Order By TerritoryRecID ";
                $SelectRegionIDQry = $pdo->prepare($SelectRegionIDTxt);
                $SelectRegionIDQry->execute();
                $SelectRegionIDQryDS = $SelectRegionIDQry->fetchAll();
                foreach($SelectRegionIDQryDS as $psrow)
                {
                    $TerritoryRecID	= $psrow['TerritoryRecID'];

                     $PrintrowInst['Instrument']='INSTRUMENT TOTAL';
                   $SelectInstSumDisplayTxt = "SELECT SUM(TargetValue) as TargetInstSum,SUM(POValue) as POInstSum,SUM(PrimarySaleValue) as PrimarySaleInstSum
                                                FROM business_report tc 
                                                LEFT JOIN productsegment ps ON ps.RecID=tc.ProductSegmentRecID";

                    $SelectInstSumDisplayTxt.="	WHERE tc.LoggedInID=$LoggedInUser AND TerritoryRecID=$TerritoryRecID AND ps.SerialNo>=20 AND SerialNo<=23
                                                GROUP BY TerritoryRecID "; 

                    //Prepare and bind mandatory values
                    $SelectInstSumDataQry	= $pdo->prepare($SelectInstSumDisplayTxt);
                        //Execute all queries
                    $SelectInstSumDataQry->execute();
                    $Instdata	= $SelectInstSumDataQry->fetchAll(PDO::FETCH_ASSOC);
                
                    foreach($Instdata as $instrow)
                    {

                        foreach($instrow as $key=>$val)
                        {	
                    //	$GrandTotal=0;
                            $PrintrowInst['InstTargetValue'.$TerritoryRecID] 		= $instrow['TargetInstSum'];
                            $PrintrowInst['InstPOValue'.$TerritoryRecID] 		    = $instrow['POInstSum'];
                      //      $PrintrowInst['InstPrimarySaleValue'.$TerritoryRecID] 	= $instrow['PrimarySaleInstSum'];
                            
                             $InstTargetValue 		= $instrow['TargetInstSum'];
                             $InstPOValue 		    = $instrow['POInstSum'];
                        //     $InstPrimarySaleValue	= $instrow['PrimarySaleInstSum'];

                        }
                         $InstNationalTarget+= $InstTargetValue;
                         $InstNationalPO+= $InstPOValue;
                         //$InstNationalPrimarySale+= $InstPrimarySaleValue;
                    }
               
                }
                    $PrintrowInst['InstNationalTarget']=$InstNationalTarget;
                    $PrintrowInst['InstNationalPO']=$InstNationalPO;
                //    $PrintrowInst['InstNationalPrimarySale']=$InstNationalPrimarySale;

                    $writer->writeSheetRow($sheet1, $PrintrowInst,$styles4);	
               
               }
    
    
    
                if($SerialNo==23){
                    $GrandTotalNationalTarget=$GrandTotalNationalPO=$GrandTotalNationalPrimarySale=0;
               $SelectRegionIDTxt = "SELECT DISTINCT TerritoryRecID FROM business_report Order By TerritoryRecID ";
                $SelectRegionIDQry = $pdo->prepare($SelectRegionIDTxt);
                $SelectRegionIDQry->execute();
                $SelectRegionIDQryDS = $SelectRegionIDQry->fetchAll();
                foreach($SelectRegionIDQryDS as $psrow)
                {
                    $TerritoryRecID	= $psrow['TerritoryRecID'];

                     $PrintrowGrandTotal['GrandTotal']='GRAND TOTAL';
                   $SelectGrandSumDisplayTxt = "SELECT SUM(TargetValue) as TargetGrandTotalSum,SUM(POValue) as POGrandTotalSum,SUM(PrimarySaleValue) as PrimarySaleGrandTotalSum
                                                FROM business_report tc 
                                                LEFT JOIN productsegment ps ON ps.RecID=tc.ProductSegmentRecID";

                    $SelectGrandSumDisplayTxt.="	WHERE tc.LoggedInID=$LoggedInUser AND TerritoryRecID=$TerritoryRecID AND SerialNo<=23
                                                GROUP BY TerritoryRecID "; 

                    //Prepare and bind mandatory values
                    $SelectGrandSumDataQry	= $pdo->prepare($SelectGrandSumDisplayTxt);
                        //Execute all queries
                    $SelectGrandSumDataQry->execute();
                    $Granddata	= $SelectGrandSumDataQry->fetchAll(PDO::FETCH_ASSOC);
                
                    foreach($Granddata as $grandrow)
                    {

                        foreach($grandrow as $key=>$val)
                        {	
                    //	$GrandTotal=0;
                            $PrintrowGrandTotal['GrandTotalTargetValue'.$TerritoryRecID] 		= $grandrow['TargetGrandTotalSum'];
                            $PrintrowGrandTotal['GrandTotalPOValue'.$TerritoryRecID] 		    = $grandrow['POGrandTotalSum'];
                  //          $PrintrowGrandTotal['GrandTotalPrimarySaleValue'.$TerritoryRecID] 	= $grandrow['PrimarySaleGrandTotalSum'];
                            
                             $GrandTotalTargetValue 		= $grandrow['TargetGrandTotalSum'];
                             $GrandTotalPOValue 		    = $grandrow['POGrandTotalSum'];
                    //         $GrandTotalPrimarySaleValue	= $grandrow['PrimarySaleGrandTotalSum'];

                        }
                         $GrandTotalNationalTarget+= $GrandTotalTargetValue;
                         $GrandTotalNationalPO+= $GrandTotalPOValue;
                      //   $GrandTotalNationalPrimarySale+= $GrandTotalPrimarySaleValue;
                    }
               
                }
                    $PrintrowGrandTotal['GrandTotalNationalTarget']=$GrandTotalNationalTarget;
                    $PrintrowGrandTotal['GrandTotalNationalPO']=$GrandTotalNationalPO;
    //                $PrintrowGrandTotal['GrandTotalNationalPrimarySale']=$GrandTotalNationalPrimarySale;

                    $writer->writeSheetRow($sheet1, $PrintrowGrandTotal,$styles4);	
               
               }
}
$i++;		



/*
$writer->markMergedCell($sheet1, $start_row=14, $start_col=0, $end_row=14, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=18, $start_col=0, $end_row=18, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=22, $start_col=0, $end_row=22, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=26, $start_col=0, $end_row=26, $end_col=1);
$writer->markMergedCell($sheet1, $start_row=27, $start_col=0, $end_row=27, $end_col=1);

*///---------------------------------------------------------------------------------------------------------------------------------



/*-----------------------------------------------------*/
//Write to file
$xlsFile = 'BusinessReport_['.$CustomerSegmentName.']_'.date('Y-m-d His').'.xlsx';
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
