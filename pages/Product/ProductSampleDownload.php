<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description

--------------------------------------------------------------------------------------------------------------------------------------------*/
include '../../common/global.php';
include '../../common/globalrights.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($ProductMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$pdo = Database::connect();
$output="";

$output="ProductName,ProductSegment,ProductCode,PackSize,UnitSize,UnitOfMeasure,ListPrice,UnitSaleAllowed";

//Download all products
/*
$SelectProducts = $pdo->prepare("SELECT p.ProductName,pg.ProductGroup,pseg.ProductSegment,ProductCode,ps.PackSize,NR,UnitOfMeasure
													   FROM product_packsize_ch pgpc
													   LEFT JOIN product p ON p.RecID=pgpc.ProductRecID
													   LEFT JOIN product_group pg ON pg.RecID=p.ProductGroupRecID
													   LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
													   LEFT JOIN pack_size ps ON ps.RecID= pgpc.PackSizeRecID
													   LEFT JOIN uom U ON U.RecID=pgpc.UOMRecID
													   ORDER BY p.ProductName");
$SelectProducts->execute();
$num 			= $SelectProducts->rowCount();	
$Columns_total 	= $SelectProducts->columnCount();

$list = array ();
$output .="\n";

	
for($j=0;$j<$num;$j++)
{
	$row = $SelectProducts->fetch(PDO::FETCH_NUM);
	for($i=0;$i<$Columns_total;$i++)
	{
		if($i!=0)
		{
			$output.=',';
		}
		
		if(($i==4) && ($row["$i"]==0))
		{
			$row["$i"] = '';
		}
		else if(($i==5) && ($row["$i"]==0))
		{
			$row["$i"] = '';
		}
		else if(($i==8) && ($row["$i"]==0))
		{
			$row["$i"] = '';
		}
		
		$output.='"'.$row["$i"].'"';
	}

$output.="\r\n";	
}
*/
// Download the file
$filename = "ProductUpload.csv";

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
echo $output;
?>