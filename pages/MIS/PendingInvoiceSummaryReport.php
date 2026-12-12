<?php 
//require '../../common/database.php';
include '../../common/global.php';
include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';


$Region 		= $_GET['Region'];
$Territory 		= $_GET['Territory'];
$Headquarter	= $_GET['Headquarter'];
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


/*
$sqlLx = $pdo->prepare('SELECT e.DesignationRecID FROM employee e
                        LEFT JOIN user u ON u.EmployeeRecID=e.RecID WHERE u.RecID=:LoggedInUser');
	$sqlLx->bindValue('LoggedInUser',$LoggedInUser);
	$sqlLx->execute();
	
	$Result=$sqlLx->fetchAll();
	foreach ($Result as $row)
	{
	$DesignationRecIDFetch=$row['DesignationRecID'];
	}
    */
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

$RegionName      = FetchColumnNameFromID('RegionName','region',$Region);
$TerritoryName   = FetchColumnNameFromID('TerritoryName','region_territory',$Territory);
$HQName          = FetchColumnNameFromID('RegionTerritoryHQName','region_territory_hq',$Headquarter);
$DistributorName          = FetchColumnNameFromID('DistributorName','distributor',$Distributor);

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
$sheet1 = 'Pending_Invoice_Summary_Report';
//---------------------------------------------------------------------------------------------------------------------------------------------

//Filter

$SelectedDisplayData	= array(
array('Region :',$RegionName),
array('Territory :',$TerritoryName),
array('HQ :',$HQName),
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
array('InvoiceNo','InvoiceDate','Region','Territory','Distributor','ProductCode','ProductName','Category','Mfg. Date','ExpiryDate','Rate','InvoiceQuantity','PendingQuantity','Closing Value','SO Name','RetailSaleTrsNo','QuantitySold'),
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

$SelectTrsDataTxt = "SELECT DISTINCT ps.RecID as PrimarySaleRecID,ps.InvoiceNo,ps.InvoiceDate,d.DistributorCode,d.DistributorName,r.RegionName,tr.TerritoryName,ppc.ProductCode,p.ProductName,Category,MfgDate,ExpiryDate,Rate,ps.PackSizeQty AS PSQuantity,(ps.PackSizeQty-ps.QuantitySold) AS PendingQuantity
							FROM primarysale ps 
							LEFT JOIN fin_year_month m ON m.RecID=ps.MonthRecID 
                            LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
                            LEFT JOIN distributor_ch dch ON d.RecID=dch.DistributorRecID
							LEFT JOIN region r ON r.RecID=dch.RegionRecID
							LEFT JOIN region_territory tr ON tr.RecID=dch.TerritoryRecID AND r.RecID=tr.RegionRecID
							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
							LEFT JOIN product p ON p.RecID=ppc.ProductRecID
							LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID ";
//hq.RegionTerritoryHQName,
//LEFT JOIN region_territory_hq hq ON hq.RecID=dch.HeadquarterRecID AND tr.RecID=hq.RegionTerritoryRecID AND hq.RegionRecID=r.RecID
/*
$SelectTrsDataTxt = "SELECT ps.RecID as PrimarySaleRecID,ps.InvoiceNo,ps.InvoiceDate,d.DistributorName,r.RegionName,tr.TerritoryName,hq.RegionTerritoryHQName,ppc.ProductCode,p.ProductName,Category,Rate,ps.Quantity AS PSQuantity,(ps.Quantity-ps.QuantitySold) AS PendingQuantity
							FROM primarysale ps 
							LEFT JOIN fin_year_month m ON m.RecID=ps.MonthRecID 
                            LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
                            LEFT JOIN retail_sale_ch rsct ON rsct.PrimarySaleRecID=ps.RecID AND rsct.InvoiceNo=ps.InvoiceNo AND rsct.DistributorRecID=ps.DistributorRecID
                            LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsct.RetailSaleHDRecID AND rsh.Post=1
							LEFT JOIN region r ON r.RecID=rsh.RegionRecID
							LEFT JOIN region_territory tr ON tr.RecID=rsh.TerritoryRecID AND r.RecID=tr.RegionRecID
							LEFT JOIN region_territory_hq hq ON hq.RecID=rsh.HeadquarterRecID AND tr.RecID=hq.RegionTerritoryRecID AND hq.RegionRecID=r.RecID
							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
							LEFT JOIN product p ON p.RecID=ppc.ProductRecID
							LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID ";
*/
$SelectTrsDataTxt.=" WHERE (ps.Quantity-ps.QuantitySold)>0 AND ps.InvoiceDate>'2022-01-01' ";
if($Region!='-1')
{
	$SelectTrsDataTxt.=" AND  dch.RegionRecID=:Region";
}
if($Territory!='-1')
{
	$SelectTrsDataTxt.=" AND dch.TerritoryRecID=:Territory";
}
/*
if($Headquarter!='-1')
{
	$SelectTrsDataTxt.=" AND  rsh.HeadquarterRecID=:Headquarter";
}*/
if($Distributor!='')
{
	$SelectTrsDataTxt.=" AND  DistributorRecID=:Distributor";
}
if($InvoiceNo!='')
{
	$SelectTrsDataTxt.=" AND InvoiceNo=:InvoiceNo ";
}

if($ProductSegment!='')
{
	$SelectTrsDataTxt.=" AND ProductSegmentRecID=:ProductSegment ";
}	
if($Product!='')
{
	$SelectTrsDataTxt.=" AND ProductRecID=:Product ";
}	
$SelectTrsDataQry = $pdo->prepare($SelectTrsDataTxt);
if($Region!='-1')
{
	$SelectTrsDataQry->bindValue('Region',$Region);
}
if($Territory!='-1')
{
	$SelectTrsDataQry->bindValue('Territory',$Territory);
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
    $PrimarySaleRecID   = $headerdata['PrimarySaleRecID'];
    $InvoiceNo          = $headerdata['InvoiceNo'];
    $InvoiceDate            = convertdateto($headerdata['InvoiceDate']);
    $DistributorCode           = $headerdata['DistributorCode'];
    $DistributorName           = $headerdata['DistributorName'];
    $RegionName             = $headerdata['RegionName'];
    $TerritoryName         = $headerdata['TerritoryName'];
  //  $RegionTerritoryHQName       = $headerdata['RegionTerritoryHQName'];
    $ProductCode  = $headerdata['ProductCode'];
    $ProductName  = $headerdata['ProductName'];
    $Category  = $headerdata['Category'];
    $MfgDate    = $headerdata['MfgDate'];
    $ExpiryDate    = $headerdata['ExpiryDate'];
    $Rate  = $headerdata['Rate'];
    $PSQuantity = $headerdata['PSQuantity'];
    $PendingQuantity    = $headerdata['PendingQuantity'];
    $ClosingValue =$PendingQuantity*$Rate;
    
    if($MfgDate=='0000-00-00')
    {
        $MfgDate='';
    }
    if($ExpiryDate=='0000-00-00')
    {
        $ExpiryDate='';
    }
    
    //$Printrow['srno']     = $i+1;
    $Printrow['invoiceno']  = $InvoiceNo;
    $Printrow['invoicedate']    = $InvoiceDate;
    $Printrow['region']   = $RegionName;
    $Printrow['territory'] = $TerritoryName;
   // $Printrow['headquarter'] = $RegionTerritoryHQName;
    $Printrow['distributorname']   = $DistributorCode.' - '.$DistributorName;
    $Printrow['productcode'] = $ProductCode;
    $Printrow['productname'] = $ProductName;
    $Printrow['category'] = $Category;
    $Printrow['mfgdate'] = $MfgDate ;
    $Printrow['expirydate'] = $ExpiryDate;
    $Printrow['rate'] = $Rate;
    $Printrow['psquantity'] = $PSQuantity;
     $Printrow['pendingqty'] = $PendingQuantity;
    $Printrow['closingvalue'] = $ClosingValue;
    
    
    //Child records
    $CheckchildCount = $pdo->prepare("SELECT COUNT(*) AS ChildCount FROM retail_sale_ch rsc
                                    LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID
                                    WHERE rsc.PrimarySaleRecID=:PrimarySaleRecID AND rsc.InvoiceNo=:InvoiceNo AND rsh.Post=1 ");
    $CheckchildCount->bindValue('PrimarySaleRecID',$PrimarySaleRecID);
    $CheckchildCount->bindValue('InvoiceNo',$InvoiceNo);
    $CheckchildCount->execute();
    $CheckchildCountDS  = $CheckchildCount->fetch();
    $ChildCount         = $CheckchildCountDS['ChildCount'];
    
    if($ChildCount>0)
    {
        $j=0;
        $SelectChildDataQry = $pdo->prepare("SELECT CONCAT(rsh.TrsYearRef,'/',rsh.TrsNo) as TRSYRNO,rsc.Quantity AS RSQuantity,e.EmployeeName
                                                    FROM retail_sale_ch rsc
                                                    LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID
                                                    LEFT JOIN employee e on rsh.SORecID=e.RecID
                                                    WHERE rsc.PrimarySaleRecID=:PrimarySaleRecID AND InvoiceNo=:InvoiceNo AND rsh.Post=1 ");
        $SelectChildDataQry->bindValue('PrimarySaleRecID',$PrimarySaleRecID);
        $SelectChildDataQry->bindValue('InvoiceNo',$InvoiceNo);
        $SelectChildDataQry->execute();
        $SelectChildDataQryDS = $SelectChildDataQry->fetchAll();
        foreach($SelectChildDataQryDS as $childdata)
        {
            $TRSYRNO           = $childdata['TRSYRNO'];
            $RSQuantity    = $childdata['RSQuantity'];
            $SOName    = $childdata['EmployeeName'];
            
            
            if($j>0)
            {
                $Printrow['invoiceno']                 = '';
                $Printrow['invoicedate']               = '';
                $Printrow['distributorname']           = '';
                $Printrow['region']                    = '';
                $Printrow['territory']                 = '';
                //$Printrow['headquarter']             = '';
                $Printrow['productcode']               = '';
                $Printrow['productname']               = '';
                $Printrow['category']                  = '';
                $Printrow['mfgdate']                   = '' ;
                $Printrow['expirydate']                = '';
                $Printrow['rate']                      = '';
                $Printrow['psquantity']                = '';
                 $Printrow['pendingqty']               = '';
                $Printrow['closingvalue']              = '';
            }
            
            //$Printrow['pendingqty']    ='';
            $Printrow['soname']              = $SOName;
            $Printrow['trsyrno']              = $TRSYRNO;
            $Printrow['rsquantity']        = $RSQuantity;
          
            
            $writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>true,'wrap_text'=>true));
            $j++;
        }
    }//if child
    else
    {
       // $Printrow['pendingqty']    ='';
        $Printrow['soname']    ='';
        $Printrow['trsyrno']              = '';
        $Printrow['rsquantity']        = '';
        
        
        $writer->writeSheetRow($sheet1, $Printrow, $row_options = array('height'=>20,'collapsed'=>false,'wrap_text'=>true));
    }
    	
    $i++;
}



//---------------------------------------------------------------------------------------------------------------------------------------------
//Write to file
$xlsFile = 'PendingInvoiceSummaryReport'.date('Y-m-d His').'.xlsx';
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