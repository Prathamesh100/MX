<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(90000);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

$CalYear		= $_GET['CalYear'];
$Region 		= $_GET['Region'];
$Territory 		= $_GET['Territory'];
$Headquarter	= $_GET['Headquarter'];
$MonthFrom		= $_GET['MonthFrom'];
$MonthTo		= $_GET['MonthTo'];
$Distributor	= $_GET['Distributor'];
$InvoiceNo		= $_GET['InvoiceNo'];
$ProductSegment	= $_GET['ProductSegment'];
$Product		= $_GET['Product'];
//$LoggedInUser	= $_GET['LoggedInUser'];
/*
echo 'Region '.$Region;
echo 'Territory '.$Territory;
echo 'HQ '.$Headquarter;
echo 'From Month '.$MonthFrom;
echo 'TO Month '.$MonthTo;
echo 'Distributor '.$Distributor;
echo 'Invoice NO '.$InvoiceNo;
echo 'PS '.$ProductSegment;
echo 'P '.$Product;
exit;
*/
//$current_date3         = "$date-$month-$year";

$pdo = Database::connect();
$RegionNameFetch = '';
$TerritoryNameFetch = '';
$HQNameFetch = '';
$FinYear	='';



$sqlLx = $pdo->prepare('SELECT e.DesignationRecID FROM employee e
                        LEFT JOIN user u ON u.EmployeeRecID=e.RecID WHERE u.RecID=:LoggedInUser');
	$sqlLx->bindValue('LoggedInUser',$LoggedInUser);
	$sqlLx->execute();
	
	$Result=$sqlLx->fetchAll();
	foreach ($Result as $row)
	{
	$DesignationRecIDFetch=$row['DesignationRecID'];
	}
	

$sqlL3 = $pdo->prepare('SELECT RecID,FinYear FROM fin_year WHERE RecID=:FinYear');
	$sqlL3->bindValue('FinYear',$CalYear);
	$sqlL3->execute();
	
	$Result=$sqlL3->fetchAll();
	foreach ($Result as $row)
	{
	$FinYear=$row['FinYear'];
	}

if($MonthFrom!='-1')
{
	$sqlL6 = $pdo->prepare('SELECT RecID,MonthName FROM fin_year_month WHERE FinYearRecID=:CalYear AND RecID=:Month');
	$sqlL6->bindValue('CalYear',$CalYear);
	$sqlL6->bindValue('Month',$MonthFrom);
	$sqlL6->execute();
	
	$Result=$sqlL6->fetchAll();
	foreach ($Result as $row)
	{
	$MonthFromNameFetch=$row['MonthName'];
	}
}

if($MonthTo!='-1')
{
	$sqlL6 = $pdo->prepare('SELECT RecID,MonthName FROM fin_year_month WHERE FinYearRecID=:CalYear AND RecID=:Month');
	$sqlL6->bindValue('CalYear',$CalYear);
	$sqlL6->bindValue('Month',$MonthTo);
	$sqlL6->execute();
	
	$Result=$sqlL6->fetchAll();
	foreach ($Result as $row)
	{
	$MonthToNameFetch=$row['MonthName'];
	}
}


if($Region!='-1')
{
	$sqlL7 = $pdo->prepare('SELECT RecID,RegionName FROM region WHERE RecID=:Region');
	$sqlL7->bindValue('Region',$Region);
	$sqlL7->execute();
	
	$Result=$sqlL7->fetchAll();
	foreach ($Result as $row)
	{
	$RegionNameFetch=$row['RegionName'];
	}
}

if($Territory!='-1')
{
	$sqlL4 = $pdo->prepare('SELECT RecID,TerritoryName FROM region_territory WHERE RecID=:Territory AND RegionRecID=:Region');
	$sqlL4->bindValue('Territory',$Territory);
	$sqlL4->bindValue('Region',$Region);
	$sqlL4->execute();
	
	$Result=$sqlL4->fetchAll();
	foreach ($Result as $row)
	{
	$TerritoryNameFetch=$row['TerritoryName'];
	}
}

if($Headquarter!='-1')
{
	$sqlL5 = $pdo->prepare('SELECT RecID,RegionTerritoryHQName FROM region_territory_hq 
							WHERE RecID=:Headquarter AND RegionRecID=:Region AND RegionTerritoryRecID=:Territory');
	$sqlL5->bindValue('Headquarter',$Headquarter);
	$sqlL5->bindValue('Territory',$Territory);
	$sqlL5->bindValue('Region',$Region);
	$sqlL5->execute();
	
	$Result=$sqlL5->fetchAll();
	foreach ($Result as $row)
	{
	$HQNameFetch=$row['RegionTerritoryHQName'];
	}
}

if($Distributor!='')
{
	$sqlL6 = $pdo->prepare('SELECT RecID,DistributorName FROM distributor WHERE RecID =:Distributor ');
	$sqlL6->bindValue('Distributor',$Distributor);
	$sqlL6->execute();
	
	$Result=$sqlL6->fetchAll();
	foreach ($Result as $row)
	{
	$DistributorNameFetch=$row['DistributorName'];
	}
}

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


$filename='RetailSale_'.$FinYear;

if($Region!='-1')
{
$filename.='_'.$RegionNameFetch;
}

if($Territory!='-1')
{
$filename.='_'.$TerritoryNameFetch;
}
if($Headquarter!='-1')
{
$filename.='_'.$HQNameFetch;
}

$finalfilename=$filename.'.csv';
// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$finalfilename.'"');

//File Download

$output='Mon,Region,Territory,TM,Headquarter,SO,DistributorCode,Distributor,InvoiceDate,InvoiceNo,ProductSegment,ProductCode,Product,Quantity,PackSize,UnitSize,UOM,Rate,Amount';
$output.="\n";
/*
$UploadDataQueryTxt="SELECT CONCAT(cy.FinYear,' - ',SUBSTR(m.MonthName,1,3)) AS Mon,r.RegionName AS Region, 
							tr.TerritoryName AS Territory,ifnull(tm.EmployeeName,'') AS TM,hq.RegionTerritoryHQName AS Headquarter,hm.EmployeeName AS SO,
							d.DistributorCode AS DistributorCode ,d.DistributorName AS DistributorName,rsc.InvoiceNo,
							ps.ProductSegment,ppc.ProductCode,p.ProductName AS Product,rsc.Quantity AS Qty,rsc.PackSize,psz.UnitSize,UnitOfMeasure,NR,Amount
							FROM retail_sale_ch rsc 
							LEFT JOIN retail_sale_header rsh ON rsc.RetailSaleHdRecID=rsh.RecID 
							LEFT JOIN fin_year_month m ON rsh.FinYearMonthRecID=m.RecID
							LEFT JOIN fin_year cy ON m.FinYearRecID=cy.RecID
							LEFT JOIN region r ON rsh.RegionRecID=r.RecID
							LEFT JOIN employee rm ON r.RecID=rm.RegionRecID AND rm.DesignationRecID=1 AND rm.Active=1
							LEFT JOIN region_territory tr ON rsh.TerritoryRecID=tr.RecID
							LEFT JOIN employee tm ON tr.RecID=tm.TerritoryRecID AND tm.DesignationRecID=2 AND tm.Active=1
							LEFT JOIN region_territory_hq hq ON rsh.HeadquarterRecID=hq.RecID
							LEFT JOIN employee hm ON hq.RecID=hm.RegionTerritoryHQRecID  AND hm.Active=1 AND hm.DesignationRecID IN (3,7,8,9)
							LEFT JOIN product p ON rsc.ProductRecID=p.RecID
							LEFT JOIN productsegment ps ON ps.RecID=rsc.ProductSegmentRecID
							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=rsc.ProductPacksizeRecID
							LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
							LEFT JOIN uom ON uom.RecID=psz.UOMRecID ";
							*///Old working 



$UploadDataQueryTxt="SELECT CONCAT(cy.FinYear,' - ',SUBSTR(m.MonthName,1,3)) AS Mon,r.RegionName AS Region, 
							tr.TerritoryName AS Territory,ifnull(tm.EmployeeName,'') AS TM,hq.RegionTerritoryHQName AS Headquarter,hm.EmployeeName AS SO,
							d.DistributorCode AS DistributorCode ,d.DistributorName AS DistributorName,prim.InvoiceDate,rsc.InvoiceNo,
							ps.ProductSegment,ppc.ProductCode,p.ProductName AS Product,rsc.Quantity AS Qty,rsc.PackSize,psz.UnitSize,UnitOfMeasure,NR,Amount
							FROM retail_sale_ch rsc 
							LEFT JOIN retail_sale_header rsh ON rsc.RetailSaleHdRecID=rsh.RecID 
							LEFT JOIN fin_year_month m ON m.RecID=rsh.FinYearMonthRecID
							LEFT JOIN fin_year cy ON cy.RecID=m.FinYearRecID
							LEFT JOIN region r ON r.RecID=rsh.RegionRecID
							LEFT JOIN region_territory tr ON tr.RecID=rsh.TerritoryRecID
							LEFT JOIN region_territory_hq hq ON hq.RecID=rsh.HeadquarterRecID
							LEFT JOIN employee rm ON (rm.RegionRecID=rsh.RegionRecID AND rm.DesignationRecID=1 AND rm.Active=1)
							LEFT JOIN employee tm ON (tm.TerritoryRecID=rsh.TerritoryRecID AND tm.DesignationRecID=2 AND tm.Active=1)
							LEFT JOIN employee hm ON (hm.RegionTerritoryHQRecID=rsh.HeadquarterRecID AND hm.Active=1 AND hm.DesignationRecID IN (3,7,8,9) AND hm.RecID=rsh.SORecID)
							LEFT JOIN product p ON p.RecID=rsc.ProductRecID
							LEFT JOIN productsegment ps ON ps.RecID=rsc.ProductSegmentRecID
							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=rsc.ProductPacksizeRecID
							LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
							LEFT JOIN primarysale prim ON prim.RecID=rsc.PrimarySaleRecID		
							LEFT JOIN uom ON uom.RecID=psz.UOMRecID ";
	//$UploadDataQueryTxt.=" LEFT JOIN user eu ON eu.EmployeeRecID= rswc.EmployeeRecID ";

	$UploadDataQueryTxt.=" LEFT JOIN distributor d ON d.RecID=rsc.DistributorRecID
			WHERE m.FinYearRecID=:CalYear AND rsc.Quantity>0 AND rsc.NR>0 ";
			
if($DesignationRecIDFetch==3 || $DesignationRecIDFetch==7 || $DesignationRecIDFetch==8 || $DesignationRecIDFetch==9)
{
   	$UploadDataQueryTxt.=" AND  rsh.AddedByUserRecID=:LoggedInUser"; 
}
if($Region!='-1')
{
	$UploadDataQueryTxt.=" AND  rsh.RegionRecID=:Region";
}
if($Territory!='-1')
{
	$UploadDataQueryTxt.=" AND  rsh.TerritoryRecID=:Territory";
}

if($Headquarter!='-1')
{
	$UploadDataQueryTxt.=" AND  rsh.HeadquarterRecID=:Headquarter";
}

if($MonthFrom!='-1' && $MonthTo!='-1')
{
	$UploadDataQueryTxt.=" AND  rsh.FinYearMonthRecID BETWEEN :MonthFrom AND :MonthTo";
}

if($Distributor!='')
{
	$UploadDataQueryTxt.=" AND  rsc.DistributorRecID=:Distributor";
}
if($InvoiceNo!='')
{
	$UploadDataQueryTxt.=" AND rsc.InvoiceNo=:InvoiceNo ";
}

if($ProductSegment!='')
{
	$UploadDataQueryTxt.=" AND rsc.ProductSegmentRecID=:ProductSegment ";
}	
if($Product!='')
{
	$UploadDataQueryTxt.=" AND rsc.ProductRecID=:Product ";
}	







$UploadDataQueryTxt.=" ORDER BY m.RecID,r.RegionName,tr.TerritoryName,hq.RegionTerritoryHQName,d.DistributorName,ps.ProductSegment,p.ProductName,rsc.InvoiceNo ";
//echo $UploadDataQueryTxt; exit;
$seq = $pdo->prepare($UploadDataQueryTxt);
$seq->bindValue('CalYear',$CalYear);
if($DesignationRecIDFetch==3 || $DesignationRecIDFetch==7 || $DesignationRecIDFetch==8 || $DesignationRecIDFetch==9)
{
    $seq->bindValue('LoggedInUser',$LoggedInUser);
}
if($Region!='-1')
{
	$seq->bindValue('Region',$Region);
}	
if($Territory!='-1')
{
	$seq->bindValue('Territory',$Territory);
}

if($Headquarter!='-1')
{
	$seq->bindValue('Headquarter',$Headquarter);
}

if($MonthFrom!='-1' && $MonthTo!='-1')
{
	$seq->bindValue('MonthFrom',$MonthFrom);
	$seq->bindValue('MonthTo',$MonthTo);
}

if($Distributor!='')
{
	$seq->bindValue('Distributor',$Distributor);
}

if($InvoiceNo!='')
{
	$seq->bindValue('InvoiceNo',$InvoiceNo);
}

if($ProductSegment!='')
{
	$seq->bindValue('ProductSegment',$ProductSegment);
}	
if($Product!='')
{
	$seq->bindValue('Product',$Product);
}	
$seq->execute();
$list = $seq->fetchAll();
foreach ($list as $rs) {
	// add new row
	$Product =$rs['Product'];
    $output .= $rs['Mon'].','.$rs['Region'].','.$rs['Territory'].','.$rs['TM'].','.$rs['Headquarter'].','.$rs['SO'].','.$rs['DistributorCode'].','.$rs['DistributorName'].',"'.$rs['InvoiceDate'].'","'.$rs['InvoiceNo'].'",'.$rs['ProductSegment'].','.$rs['ProductCode'].',"'.$rs['Product'].'",'.$rs['Qty'].','.$rs['PackSize'].','.$rs['UnitSize'].','.$rs['UnitOfMeasure'].','.$rs['NR'].','.$rs['Amount']."\n";
}

// export the output
echo $output;
exit;


?>