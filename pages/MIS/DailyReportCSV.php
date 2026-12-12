<?php 
//require '../../common/database.php';
include '../../common/global.php';
include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(1400);

include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';


$DateRange		    = $_GET['DateRange'];
$RegionRecID 		= $_GET['DRRegion'];
$TerritoryRecID 	= $_GET['DRTerritory'];
$HQRecID 		    = $_GET['DRHeadquarter'];
$DRTypeRecID 		= $_GET['DRType'];
$EmployeeRecID		= $_GET['DREmployeeCmb'];

$current_date3  = date('Y-m-d');

$pdo = Database::connect();

$DisplayDateRange = '';

if($DateRange!='')
{
	$TestDateRangeArr		= explode('-',$DateRange);
	
	$TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	$TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate				= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate					= date('Y-m-d',strtotime($TestDateRangeArr[1]));
	
/*	$FromDate				= '2024-03-27'; 
	$ToDate					= '2024-04-02';
  */  
    $DisplayDateRange = $DateRange;
}

function FetchColumnNameFromID($ColumnName,$TableName,$RecID)
{
    $pdo = Database::connect();
    $QryTxt = "SELECT $ColumnName AS fetchedColumnName FROM $TableName WHERE RecID=:RecID";
    $Qry = $pdo->prepare($QryTxt);
    $Qry->bindValue('RecID',$RecID);
    $Qry->execute();
    $QryDS = $Qry->fetch();
    $fetchedColumnName = $QryDS['fetchedColumnName'];
    return $fetchedColumnName;
}

$RegionName     = FetchColumnNameFromID('RegionName','region',$RegionRecID);
$TerritoryName  = FetchColumnNameFromID('TerritoryName','region_territory',$TerritoryRecID);
$HQName         = FetchColumnNameFromID('RegionTerritoryHQName','region_territory_hq',$HQRecID);
$EmployeeName   = FetchColumnNameFromID('EmployeeName','employee',$EmployeeRecID);
$DRTypeName     = FetchColumnNameFromID('DRType','dr_type',$DRTypeRecID);

//-------------------------------------------------------------------------------------------------------------------------------------------
//Define Styles
$styles1 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'center', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
$styles2 = array( ['font-style'=>'bold'],array(),array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array());
$styles3 = array();
$styles4 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'right', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
//---------------------------------------------------------------------------------------------------------------------------------------------

$writer = new XLSXWriter();
$sheet1 = 'Daily_Report';
//---------------------------------------------------------------------------------------------------------------------------------------------

//Filter
$SelectedDisplayData	= array(
array('DR Date Range :',$DateRange),
array('Region :',$RegionName),
array('Territory :',$TerritoryName),
array('Headquarter :',$HQName),
array('Employee :',$EmployeeName),
array('DR Type :',$DRTypeName), 
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet1, $selecteddisplaydatarow, $styles2);
}
//---------------------------------------------------------------------------------------------------------------------------------------------
//Header Row
$HeaderRow = array(
array('Sr.No.','Trs Date','Trs No','DR Date','Region','Territory','Headquarter','DR Type','Duration','Employee','Distributor1','Distributor2','Distributor3','Call Type','Colleague1','Colleague2','Colleague3','Header Remark','Customer','Product Segment','Product','Contact Person','Phone No','Email ID','Sample Provided','Remark'),
);

foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet1, $headerrow, $styles1);
}
//---------------------------------------------------------------------------------------------------------------------------------------------
//Header Data
$i=0;
$Printrow = array();
$MainArray = array();

$SelectTrsDataTxt = "SELECT DRHeaderRecID,TrsDate,TrsYrRef,TrsNo,Post,EmployeeRecID,DailyReportDate,DRTypeRecID,
                        DurationRecID,RegionRecID,RegionName,TerritoryName,RegionTerritoryHQName,EmployeeName,DRType,DRChildApplicable,Duration,CallTypeRecID,
                        Colleague1RecID,HeaderRemark,CallType,Colleague1Name,Colleague2Name,Colleague3Name,DistributorName1,DistributorName2,DistributorName3
                        FROM view_dr_hd 
                        WHERE DRHeaderRecID!=-1 AND Post=1";
if($DateRange!='')
{
    $SelectTrsDataTxt.=" AND DailyReportDate Between '$FromDate' AND '$ToDate' ";
}
if($RegionRecID!=-1)
{
    $SelectTrsDataTxt.=" AND RegionRecID=$RegionRecID";
}
if($TerritoryRecID!=-1)
{
    $SelectTrsDataTxt.=" AND TerritoryRecID=$TerritoryRecID";
}
if($HQRecID!=-1)
{
    $SelectTrsDataTxt.=" AND HQRecID=$HQRecID";
}
if($EmployeeRecID!='' )
{
    $SelectTrsDataTxt.=" AND EmployeeRecID=$EmployeeRecID"; //poh.EmployeeRecID
}
if($DRTypeRecID!=-1)
{
    $SelectTrsDataTxt.=" AND DRTypeRecID=$DRTypeRecID";
}

$SelectTrsDataQry = $pdo->prepare($SelectTrsDataTxt);
//$SelectTrsDataQry->bindValue('DRHeaderRecID',$DRRecID);
$SelectTrsDataQry->execute();
$SelectTrsDataQryDS = $SelectTrsDataQry->fetchAll();
foreach($SelectTrsDataQryDS as $headerdata)
{
    $DRHeaderRecID      = $headerdata['DRHeaderRecID'];
    $TrsDate            = convertdateto($headerdata['TrsDate']);
    $TrsNo              = $headerdata['TrsYrRef'].'/'.$headerdata['TrsNo'];
    $DailyReportDate    = convertdateto($headerdata['DailyReportDate']);
    $Duration           = $headerdata['Duration'];
    $DRType             = $headerdata['DRType'];
    $RegionName         = $headerdata['RegionName'];
    $TerritoryName      = $headerdata['TerritoryName'];
    $RegionTerritoryHQName= $headerdata['RegionTerritoryHQName'];
    $EmployeeName       = $headerdata['EmployeeName'];
    $DRChildApplicable  = $headerdata['DRChildApplicable'];
    $CallType           = $headerdata['CallType'];
    $ColleagueName1      = $headerdata['Colleague1Name'];
    $ColleagueName2      = $headerdata['Colleague2Name'];
    $ColleagueName3      = $headerdata['Colleague3Name'];
    $HeaderRemark       = $headerdata['HeaderRemark'];
    $DistributorName1    = $headerdata['DistributorName1'];
    $DistributorName2    = $headerdata['DistributorName2'];
    $DistributorName3    = $headerdata['DistributorName3'];
    
    $Printrow['srno']     = $i+1;
    $Printrow['trsdate']  = $TrsDate;
    $Printrow['trsno']    = $TrsNo;
    $Printrow['drdate']   = $DailyReportDate;
    $Printrow['region']   = $RegionName;
    $Printrow['territory']= $TerritoryName;
    $Printrow['hq']       = $RegionTerritoryHQName;
    $Printrow['drtype']   = $DRType;
    $Printrow['duration'] = $Duration;
    $Printrow['employee'] = $EmployeeName;
    $Printrow['distributor1'] = $DistributorName1;
    $Printrow['distributor2'] = $DistributorName2;
    $Printrow['distributor3'] = $DistributorName3;
    $Printrow['calltype'] = $CallType;
    $Printrow['colleague1'] = $ColleagueName1;
    $Printrow['colleague2'] = $ColleagueName2;
    $Printrow['colleague3'] = $ColleagueName3;
    $Printrow['headerremark'] = $HeaderRemark;
    
    
    //Child records
    $CheckchildCount = $pdo->prepare("SELECT COUNT(*) AS ChildCount FROM daily_report_child WHERE DRHeaderRecID=:DRHeaderRecID");
    $CheckchildCount->bindValue('DRHeaderRecID',$DRHeaderRecID);
    $CheckchildCount->execute();
    $CheckchildCountDS  = $CheckchildCount->fetch();
    $ChildCount         = $CheckchildCountDS['ChildCount'];
    
    if($DRChildApplicable==1 && $ChildCount>0)
    {
        $j=0;
        $SelectChildDataQry = $pdo->prepare("SELECT DRHeaderRecID,Department,PersonContacted1,
                                                    PersonContacted1PhoneNo,PersonContacted1EmailID,SampleProvided,Remark,
                                                    CustomerSegment,CustomerName,ProductSegment,ProductName
                                                    FROM view_dr_ch 
                                                    WHERE DRHeaderRecID=:DRHeaderRecID");
        $SelectChildDataQry->bindValue('DRHeaderRecID',$DRHeaderRecID);
        $SelectChildDataQry->execute();
        $SelectChildDataQryDS = $SelectChildDataQry->fetchAll();
        foreach($SelectChildDataQryDS as $childdata)
        {
            $PersonContacted1           = $childdata['PersonContacted1'];
            $PersonContacted1PhoneNo    = $childdata['PersonContacted1PhoneNo'];
            $PersonContacted1EmailID    = $childdata['PersonContacted1EmailID'];
            $SampleProvided             = $childdata['SampleProvided'];
            $Remark                     = $childdata['Remark'];
            $CustomerSegment            = $childdata['CustomerSegment'];
            $CustomerName               = $childdata['CustomerName'];
            $ProductSegment             = $childdata['ProductSegment'];
            $ProductName                = $childdata['ProductName'];
            
            $SampleProvidedTxt = 'NO';
            if($SampleProvided==1)
            {
                $SampleProvidedTxt = 'YES';
            }
            
            if($j>0)
            {
                $Printrow['srno']                  = '';
                $Printrow['trsdate']               = '';
                $Printrow['trsno']                 = '';
                $Printrow['drdate']                = '';
                $Printrow['region']                = '';
                $Printrow['territory']             = '';
                $Printrow['hq']                    = '';
                $Printrow['drtype']                = '';
                $Printrow['duration']              = '';
                $Printrow['employee']              = '';
                $Printrow['distributor1']           = '';
                $Printrow['distributor2']           = '';
                $Printrow['distributor3']           = '';
                $Printrow['calltype']              = '';
                $Printrow['colleague1']             = '';
                $Printrow['colleague2']             = '';
                $Printrow['colleague3']             = '';
                $Printrow['headerremark']          = '';
            }
            
            $Printrow['customer']              = $CustomerName;
            $Printrow['productsegment']        = $ProductSegment;
            $Printrow['product']               = $ProductName;
            $Printrow['contactperson1']        = $PersonContacted1;
            $Printrow['contactperson1phone']   = $PersonContacted1PhoneNo;
            $Printrow['contactperson1email']   = $PersonContacted1EmailID;
            $Printrow['sampleprovided']        = $SampleProvidedTxt;
            $Printrow['remark']                = $Remark;   
            
            $writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>true,'wrap_text'=>true));
            $j++;
        }
    }//if child
    else
    {
        $Printrow['customer']              = '';
        $Printrow['productsegment']        = '';
        $Printrow['product']               = '';
        $Printrow['contactperson1']        = '';
        $Printrow['contactperson1phone']   = '';
        $Printrow['contactperson1email']   = '';
        $Printrow['sampleprovided']        = '';
        $Printrow['remark']                = '';  
        
        $writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>true,'wrap_text'=>true));
    }
    	
    $i++;
}



//---------------------------------------------------------------------------------------------------------------------------------------------
//Write to file
$xlsFile = 'DailyReport'.date('Y-m-d His').'.xlsx';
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