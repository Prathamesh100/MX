<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

$PurchaseOrderRecID		= $_GET['PurchaseOrderRecID'];

$current_date3         = date('Y-m-d');

$pdo = Database::connect();



$filename='POData_'.$current_date3;



$finalfilename=$filename.'.csv';
// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$finalfilename.'"');

//File Download

$output='PO Date,Customer,Address,P.O. No.,Date,Product,Description,HSN/SAC,Maximum Allowed %,Quantity,Unit1,Rate,Amount,Terms Amount,CGST,SGST,IGST,Amount,Add. Description,UDF';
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



$UploadDataQueryTxt="SELECT poh.TrsDate,poc.RecID,r.RegionName,rt.TerritoryName,rth.RegionTerritoryHQName,d.DistributorName,c.CustomerName,
							p.ProductName,poh.OrderRefNo,poc.Quantity,poc.ListPrice,poc.Amount,poc.DiscountPercentage,ps.PackSize,poc.DiscountAmount,
							poc.GSTPercentage,poc.RateInclusiveGST,poc.Rate,poc.GSTAmount,poc.Remark
							FROM purchaseorderchild poc 
							LEFT JOIN purchaseorderheader poh ON poc.POHeaderRecID=poh.RecID
							LEFT JOIN region r ON r.RecID=poh.RegionRecID
							LEFT JOIN region_territory rt ON rt.RecID=poh.TerritoryRecID 
							LEFT JOIN region_territory_hq rth ON rth.RecID=poh.HQRecID
							LEFT JOIN distributor d ON d.RecID=poh.DistributorRecID
							LEFT JOIN customer c ON c.RecID=poh.CustomerRecID
							LEFT JOIN product p ON p.RecID=poc.ProductRecID 
							LEFT JOIN product_packsize_ch ppc ON ppc.ProductRecID=p.RecID 
							LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID ";

	$UploadDataQueryTxt.=" WHERE  poh.RecID=:PurchaseOrderRecID ";

$UploadDataQueryTxt.=" ORDER BY poh.RecID";
//echo $UploadDataQueryTxt; exit;
$seq = $pdo->prepare($UploadDataQueryTxt);
$seq->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	

$seq->execute();
$list = $seq->fetchAll();
foreach ($list as $rs) {
	// add new row
	$Amount =$rs['Rate']*$rs['Quantity'];
    $output .= $rs['TrsDate'].','.$rs['CustomerName'].',"'.$rs['RegionTerritoryHQName'].'-'.$rs['TerritoryName'].'-'.$rs['RegionName'].'",'.$rs['OrderRefNo'].',,"'.$rs['ProductName'].'",,,,'.$rs['Quantity'].',,'.$rs['Rate'].','.$Amount.',".",,,,,'.$rs['Remark'].','."\n";
}

// export the output
echo $output;
exit;


?>