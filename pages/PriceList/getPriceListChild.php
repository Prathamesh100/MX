<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData		= $_REQUEST; // mandatory
$PriceList			= $_POST['PriceList'];
$Edit				= $_POST['Edit'];
$ProductSegmentRecID= $_POST['ProductSegmentRecID'];


// getting total number records without any search

$SelectRTxt1 = 'SELECT plc.RecID,p.ProductName,ppc.ProductCode,
				CASE WHEN ps.PackSize>1 AND ps.UnitSize>1 THEN CONCAT(ps.UnitSize," X ",ps.PackSize, " ",u.Abbrevation) 
				WHEN ps.PackSize=1 AND ps.UnitSize>1 THEN CONCAT(ps.UnitSize," ",u.Abbrevation) 
				WHEN ps.PackSize>1 AND ps.UnitSize=1 THEN CONCAT(ps.PackSize," ",u.Abbrevation) 
				ELSE CONCAT("1 ",u.Abbrevation) END AS PackSize,
				plc.OldListPrice,plc.NewListPrice 
				FROM price_list_child plc 
				LEFT JOIN product_packsize_ch ppc ON ppc.RecID=plc.ProductPackSizeRecID
				LEFT JOIN product p ON p.RecID=plc.ProductRecID
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN uom u ON u.RecID=ps.UOMRecID
				WHERE plc.PriceListHeaderRecID='.$PriceList.'';
					
if($ProductSegmentRecID!='')
{
$SelectRTxt1.=' AND p.ProductSegmentRecID='.$ProductSegmentRecID.'';
}

	//$SelectRTxt1.=" LIMIT (21,10) ";
$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  (  ProductName LIKE '%".$requestData['search']['value']."%' OR ProductCode LIKE '%".$requestData['search']['value']."%' OR PackSize LIKE '%".$requestData['search']['value']."%' OR NewListPrice LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY ProductName  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
$i = 1;
foreach($SelectCusQryDS as $row)
 {  
 	$fetchedRecID		= $row['RecID'];
	$vNewListPrice		= $row['NewListPrice'];
	 $nestedData			      = array(); 


	$nestedData[]		= $i;
	$nestedData[]		= htmlspecialchars($row['ProductName']);
	$nestedData[]		= $row['ProductCode'];
	$nestedData[]		= $row['PackSize'];
	$nestedData[]		= $row['OldListPrice'];
	//$nestedData[]		= $vNewListPrice;
	
	$Column ='<input type="text" name="MainChild['.$fetchedRecID.'][NewListPrice]" id="NewListPrice'.$i.'" class="form-control input-sm" value="'.$vNewListPrice.'" style="width:80px;text-align:right;" onKeyPress="checkboxcheck('.$i.');onlyNumbersDecimal(event);"  onchange="updateInput(value,'.$fetchedRecID.')"';
	if($Edit==2)
	{
	$Column.=' disabled="disabled"';
	}
	$Column.='  />';
	
	$nestedData[]		= $Column;
	
	$Checkbox='<input type="checkbox" name="MainChild['.$fetchedRecID.'][check]" id="check'.$i.'" ';
	 if($Edit==2)
	{
	$Checkbox.=' disabled="disabled"';
	}
	$Checkbox.='  />';
	
	$nestedData[]		= $Checkbox;
	
	$data[] = $nestedData;	
$i++;
}

//$Time  = explode(".",$UpdatedTime); 

$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array
			);

echo json_encode($json_data);  // send data as json format

?>