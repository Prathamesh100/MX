<?php
include '../../common/global.php';
 $requestData			= $_REQUEST; 
$PORecID = $_POST['PORecID'];


 
 $pdo = Database::connect();
 $SelectPOChildTxt = "SELECT poc.RecID,eu.EndUse,p.ProductName,pp.ProductCode,ps.PackSize,poc.ListPrice,
                    poc.Quantity,poc.DiscountPercentage,poc.Rate,poc.GSTPercentage,poc.RateInclusiveGST,
                    poc.Amount,poc.Remark,DiscountAmount,GSTAmount,pseg.ProductSegment,ps.UnitSize,u.Abbrevation,
                    rt.RateType
                   FROM purchaseorderchild poc
                   LEFT JOIN product p ON p.RecID=poc.ProductRecID
                   LEFT JOIN product_packsize_ch pp ON pp.RecID=poc.ProductPacksizeRecID
                   LEFT JOIN pack_size ps ON ps.RecID=pp.PackSizeRecID
                   LEFT JOIN productsegment pseg ON pseg.RecID=poc.ProductSegmentRecID
                   LEFT JOIN uom u ON u.RecID=ps.UOMRecID
                   LEFT JOIN end_use eu ON eu.RecID=poc.EndUseRecID
                   LEFT JOIN rate_type rt ON rt.RecID=poc.RateTypeRecID
                   WHERE poc.POHeaderRecID=$PORecID";
 $SelectPOChildQry	= $pdo->prepare($SelectPOChildTxt);
 //$SelectPOChildQry->bindValue('PORecID',$PORecID);
 $SelectPOChildQry->execute();
 $Result=$SelectPOChildQry->fetchAll();
$totalData 		= count($Result);
$totalFiltered = $totalData;



if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectPOChildTxt.=" AND ( pseg.ProductSegment LIKE '%".$requestData['search']['value']."%' OR pp.ProductCode LIKE '".$requestData['search']['value']."%' OR p.ProductName LIKE '".$requestData['search']['value']."%')";  
}



$SelectPOChildQry	= $pdo->prepare($SelectPOChildTxt);
$SelectPOChildQry->execute();
$Result	= $SelectPOChildQry->fetchAll();
$totalFiltered 	= count($Result); // total number of filtered records


$SelectPOChildTxt.=" ORDER BY poc.RecID DESC LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectPOChildQry	= $pdo->prepare($SelectPOChildTxt);
$SelectPOChildQry->execute();
$Result	= $SelectPOChildQry->fetchAll();

$data = array();
foreach($Result as $row)
  {
	
	$PackSize= $row['PackSize'];
	$UnitSize= $row['UnitSize'];
	$UnitOfMeasure= $row['Abbrevation'];
	if($PackSize>1 && $UnitSize>1)
	{ 
	$X= $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
	}
	if($PackSize==1 && $UnitSize>1)
	{
	$X= $UnitSize.' '.$UnitOfMeasure;
	}
	if($PackSize>1 && $UnitSize==1)
	{
	$X= $PackSize.' '.$UnitOfMeasure;
	}
	if($PackSize==1 && $UnitSize==1)
	{
	$X= '1 '.$UnitOfMeasure;
	}

 	// preparing an array
	$nestedData			= array(); 

	$nestedData[]		= $row['EndUse'];
    $nestedData[]		= $row['ProductSegment'];
	$nestedData[]		= $row['ProductCode'];
	$nestedData[]		= $row['ProductName'].' - '.$X;
	$nestedData[]		= $row['ListPrice'];
	$nestedData[]		= $row['Quantity'];
	$nestedData[]		= $row['DiscountPercentage'];
	$nestedData[]		= $row['RateType'];
    $nestedData[]		= $row['Rate'];
	$nestedData[]		= $row['GSTPercentage'];
	$nestedData[]		= $row['RateInclusiveGST'];
	$nestedData[]		= $row['Amount'];
	$nestedData[]		= $row['Remark'];

	$data[] = $nestedData;	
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