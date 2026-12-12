<?php 
//require '../../common/database.php';
include '../../common/global.php';
include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';


$CalYear		    = $_GET['CalYear'];
$SingleMonth		= $_GET['SingleMonth'];
$Distributor	= $_GET['Distributor'];
$InvoiceNo		= $_GET['InvoiceNo'];
$ProductSegment	= $_GET['ProductSegment'];
$Product		= $_GET['Product'];

$current_date3  = date('Y-m-d');

$pdo = Database::connect();
$RegionNameFetch = '';
$TerritoryNameFetch = '';
$HQNameFetch = '';
$FinYear	='';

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

$DistributorName          = FetchColumnNameFromID('DistributorName','distributor',$Distributor);

$Year          = FetchColumnNameFromID('FinYear','fin_year',$CalYear);
$Month          = FetchColumnNameFromID('MonthName','fin_year_month',$SingleMonth);

$ProductSegmentNameFetch=$ProductNameFetch='';

if($ProductSegment!='')
{
	$sqlL9 = $pdo->prepare('SELECT RecID,ProductSegment FROM productsegment WHERE RecID=:ProductSegment ');
	$sqlL9->bindValue('ProductSegment',$ProductSegment);
	$sqlL9->execute();
	
	$Result=$sqlL9->fetchAll();
	foreach ($Result as $row)
	{
		$ProductSegmentNameFetch=$row['ProductSegment'];
	}
}

if($Product!='')
{
	$sqlL9 = $pdo->prepare('SELECT RecID,ProductName FROM product WHERE RecID=:Product ');
	$sqlL9->bindValue('Product',$Product);
	$sqlL9->execute();
	
	$Result=$sqlL9->fetchAll();
	foreach ($Result as $row)
	{
		$ProductNameFetch=$row['ProductName'];
	}
}

//-------------------------------------------------------------------------------------------------------------------------------------------
//Define Styles
$styles1 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'center', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);
$styles2 = array( ['font-style'=>'bold'],array(),array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array(),['font-style'=>'bold'],array(),array());
$styles3 = array();
$styles4 = array( 'font'=>'Arial','font-size'=>10,'font-style'=>'bold', 'fill'=>'#d8e4bc', 'halign'=>'right', 'valign'=>'center', 'border'=>'left,right,top,bottom','collapsed'=>false,'wrap_text'=>true);

//---------------------------------------------------------------------------------------------------------------------------------------------

$writer = new XLSXWriter();
$sheet1 = 'PrimarySale_Report';
//---------------------------------------------------------------------------------------------------------------------------------------------

//Filter

$SelectedDisplayData	= array(
array('Year :',$Year),
array('Month :',$Month),
array('Invoice No. :',$InvoiceNo),    
array('Distributor :'.$DistributorName),
array('Product Segment :'.$ProductSegmentNameFetch),
array('Product :'.$ProductNameFetch),
array(),
);
foreach($SelectedDisplayData as $selecteddisplaydatarow)
{
	$writer->writeSheetRow($sheet1, $selecteddisplaydatarow, $styles2);
}
//---------------------------------------------------------------------------------------------------------------------------------------------
//Header Row
//,'Headquarter'
$HeaderRow = array(
array('InvoiceNo','InvoiceDate','Distributor Code','Distributor Name','ProductCode','ProductName','InvoiceQuantity','Rate','Amount','QuantitySold','Category','Mfg. Date','ExpiryDate'),
);
                            
foreach($HeaderRow as $headerrow)
{
	$writer->writeSheetRow($sheet1, $headerrow, $styles1);
}
//---------------------------------------------------------------------------------------------------------------------------------------------
//Header Data
$i=0;
$Printrow 		= array();
$MainArray = array();

$SelectTrsDataTxt = "SELECT fym.MonthName,ps.MonthRecID,ps.RecID AS PSRecID,InvoiceNo,InvoiceDate,d.DistributorCode,d.DistributorName,ppch.ProductCode,ppch.AliasProductCode,
						ps.Quantity,ps.Rate,ps.TotalAmount,ps.UserRecID,ps.QuantitySold,fy.FinYear,ps.Category,p.ProductName,ps.DistributorRecID,(ps.Quantity-ps.QuantitySold) AS PendingQty,ps.MfgDate,ps.ExpiryDate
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
	$SelectTrsDataTxt.=" AND  ps.MonthRecID=:MonthRecID";
}
if($Distributor!='')
{
	$SelectTrsDataTxt.=" AND ps.DistributorRecID=:Distributor";
}
if($InvoiceNo!='')
{
	$SelectTrsDataTxt.=" AND ps.InvoiceNo=:InvoiceNo ";
}

if($ProductSegment!='')
{
	$SelectTrsDataTxt.=" AND ps.ProductSegmentRecID=:ProductSegment ";
}	
if($Product!='')
{
	$SelectTrsDataTxt.=" AND ps.ProductRecID=:Product ";
}	
$SelectTrsDataQry = $pdo->prepare($SelectTrsDataTxt);
if($SingleMonth!='-1')
{
	$SelectTrsDataQry->bindValue('MonthRecID',$SingleMonth);
}
if($Distributor!='')
{
	$SelectTrsDataQry->bindValue('Distributor',$Distributor);
}
if($InvoiceNo!='')
{
    $SelectTrsDataQry->bindValue('InvoiceNo',$InvoiceNo);
}
if($ProductSegment!='')
{
    $SelectTrsDataQry->bindValue('ProductSegment',$ProductSegment);
}
if($Product!='')
{
    $SelectTrsDataQry->bindValue('Product',$Product);
}

//$SelectTrsDataQry->bindValue('DRHeaderRecID',$DRRecID);
$SelectTrsDataQry->execute();
$SelectTrsDataQryDS = $SelectTrsDataQry->fetchAll();
foreach($SelectTrsDataQryDS as $headerdata)
{
 
   // $PrimarySaleRecID   = $headerdata['PrimarySaleRecID'];
   // $Year               = $headerdata['Year'];
    //$MonthName          = $headerdata['MonthName'];
    $InvoiceNo          = $headerdata['InvoiceNo'];
    $InvoiceDate        = convertdateto($headerdata['InvoiceDate']);
    $DistributorCode    = $headerdata['DistributorCode'];
    $DistributorName    = $headerdata['DistributorName'];
    $ProductCode        = $headerdata['ProductCode'];
    $ProductName        = $headerdata['ProductName'];
    $Category           = $headerdata['Category'];

    $MfgDate            = $headerdata['MfgDate'];
    $ExpiryDate         = $headerdata['ExpiryDate'];
    $Rate               = $headerdata['Rate'];
    $PSQuantity         = $headerdata['Quantity'];
    $QuantitySold       = $headerdata['QuantitySold'];
    $TotalAmount        = $headerdata['TotalAmount'];
    //$ClosingValue =$PendingQuantity*$Rate;
    
    if($MfgDate=='0000-00-00')
    {
        $MfgDate='';
    }
    if($ExpiryDate=='0000-00-00')
    {
        $ExpiryDate='';
    }
   
        
    //$Printrow['srno']     = $i+1;
    //$Printrow['year']           = $Year;
    //$Printrow['MonthName']      = $MonthName;
    $Printrow['InvoiceNo']          = $InvoiceNo;
    $Printrow['InvoiceDate']        = $InvoiceDate;
    $Printrow['distributorcode']    = $DistributorCode;
    $Printrow['distributorname']    = $DistributorName;
    $Printrow['productcode']        = $ProductCode;
    $Printrow['productname']        = $ProductName;
    $Printrow['psquantity']         = $PSQuantity;
    $Printrow['rate']               = $Rate;
    $Printrow['amount']             = $TotalAmount;
    $Printrow['quantitysold']       = $QuantitySold;
    $Printrow['category']           = $Category;
    $Printrow['mfgdate']            = $MfgDate;
    $Printrow['expirydate']         = $ExpiryDate;
    
    
     
   // $Printrow['closingvalue'] = $ClosingValue;
    
     $writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));
 $i++;   
   
}



//---------------------------------------------------------------------------------------------------------------------------------------------
//Write to file
$xlsFile = 'PrimarysaleReport'.date('Y-m-d His').'.xlsx';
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