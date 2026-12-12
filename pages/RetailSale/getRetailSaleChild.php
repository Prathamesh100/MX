<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory
$RetailSaleRecID		= trim($_POST['RetailSaleRecID']);
$FilDistributorRecID	= trim($_POST['FilDistributorRecID']);
$FilProductSegmentRecID = trim($_POST['FilProductSegmentRecID']);
$FilInvoiceNo	 		= trim($_POST['FilInvoiceNo']);
$FilProductRecID		= trim($_POST['FilProductRecID']);
$Edit					= trim($_POST['Edit']);


$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,DesignationRecID
											FROM user u 
											LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
											WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInEmployeeRecID				= $CheckLoggedInUserDetailsDS['EmployeeRecID'];
$LogInDesignationRecID			= $CheckLoggedInUserDetailsDS['DesignationRecID'];



$columns = array( 
// datatable column index  => database column name
	0 => 'DistributorName', 
	1 => 'InvoiceNo',
	2 => 'ProductSegment',
	3 => 'ProductName',
	4 => 'UnitOfMeasure',
	5 => 'Quantity',
	6 => 'NR',
	7 => 'Amount',
);

// getting total number records without any search
 

					
$SelectRTxt1 = "SELECT rsc.RecID AS rscRecID,DistributorName,rsc.InvoiceNo,ProductSegment,ProductName,UnitOfMeasure,rsc.Quantity,NR,Amount,
					prim.PackSizeQty as PrimarySaleQuantity,prim.QuantitySold,d.RecID as DistributorRecID,ppc.RecID as ProductPSRecID,rsc.PackSize,psz.UnitSize,
					ppc.UnitSaleAllowed,ppc.ListPrice,psz.PackSize as PackSizeMaster,prim.Quantity as PrimaryQuantity,ppc.ProductCode,prim.InvoiceDate,prim.MfgDate,prim.ExpiryDate
					FROM retail_sale_ch rsc
					LEFT JOIN distributor d ON d.RecID=rsc.DistributorRecID
					LEFT JOIN productsegment ps ON ps.RecID=rsc.ProductSegmentRecID
					LEFT JOIN product p ON p.RecID=rsc.ProductRecID
					LEFT JOIN primarysale prim ON prim.ProductPacksizeRecID=rsc.ProductPacksizeRecID AND prim.DistributorRecID=rsc.DistributorRecID 
					AND  prim.InvoiceNo=rsc.InvoiceNo AND prim.RecID=rsc.PrimarySaleRecID
					LEFT JOIN product_packsize_ch ppc ON ppc.RecID=rsc.ProductPacksizeRecID
					LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
					LEFT JOIN uom ON uom.RecID=psz.UOMRecID
					WHERE RetailSaleHDRecID=$RetailSaleRecID ";

$SummQry = "SELECT SUM(Amount) AS TotalAmount
					FROM retail_sale_ch rsc
					LEFT JOIN distributor d ON d.RecID=rsc.DistributorRecID
					LEFT JOIN productsegment ps ON ps.RecID=rsc.ProductSegmentRecID
					LEFT JOIN product p ON p.RecID=rsc.ProductRecID
					LEFT JOIN primarysale prim ON prim.ProductPacksizeRecID=rsc.ProductPacksizeRecID AND prim.DistributorRecID=rsc.DistributorRecID 
					AND  prim.InvoiceNo=rsc.InvoiceNo AND prim.RecID=rsc.PrimarySaleRecID
					LEFT JOIN product_packsize_ch ppc ON ppc.RecID=rsc.ProductPacksizeRecID
					LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
					LEFT JOIN uom ON uom.RecID=psz.UOMRecID
					WHERE RetailSaleHDRecID=$RetailSaleRecID";
					
if($FilDistributorRecID!='')
{
	$SelectRTxt1.=" AND rsc.DistributorRecID=$FilDistributorRecID ";
	$SummQry.=" AND rsc.DistributorRecID=$FilDistributorRecID ";
}

if($FilProductSegmentRecID!='')
{
	$SelectRTxt1.=" AND rsc.ProductSegmentRecID=$FilProductSegmentRecID ";
	$SummQry.=" AND rsc.ProductSegmentRecID=$FilProductSegmentRecID ";
}

if($FilInvoiceNo!='')
{
	$SelectRTxt1.=" AND rsc.InvoiceNo LIKE '$FilInvoiceNo%' ";
	$SummQry.=" AND rsc.InvoiceNo LIKE '$FilInvoiceNo%' ";
}

if($FilProductRecID!='')
{
	$SelectRTxt1.=" AND rsc.ProductRecID=$FilProductRecID";
	$SummQry.=" AND rsc.ProductRecID=$FilProductRecID";
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();



$totalData 		= count($SelectCusQryDS);
$totalFiltered  = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$FilterText=" AND  ( d.DistributorName LIKE '%".$requestData['search']['value']."%' OR rsc.InvoiceNo LIKE '%".$requestData['search']['value']."%' OR ps.ProductSegment LIKE '%".$requestData['search']['value']."%' OR ppc.ProductCode LIKE '%".$requestData['search']['value']."%' OR prim.Quantity LIKE '".$requestData['search']['value']."%' OR p.ProductName LIKE '".$requestData['search']['value']."%' OR uom.UnitOfMeasure LIKE '%".$requestData['search']['value']."%')";  
	
	$SelectRTxt1.=$FilterText;
	$SummQry.=$FilterText;
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$SummQryVa	= $pdo->prepare($SummQry);
$SummQryVa->execute();
$SummQryVaDS		= $SummQryVa->fetch();
$FilterAmountSum 	= $SummQryVaDS['TotalAmount'];

$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY prim.InvoiceDate,DistributorName,InvoiceNo,ProductSegment,ProductName,rsc.RecID  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$Filteredcount = count($SelectCusQryDS);

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
$i = 0;
$rwcount = 1;
$PerPageFilterAmountSum = 0;
$MfgDateTxt=$ExpiryDateTxt='0000-00-00';
foreach($SelectCusQryDS as $row)
{ 
 	$rscRecID 					= $row['rscRecID'];
	
	$PrimarySaleQuantity		= $row['PrimarySaleQuantity'];
	$QuantitySold				=$row['QuantitySold'];
	$InvoiceNo					=$row['InvoiceNo'];
	$UnitSaleAllowed			=$row['UnitSaleAllowed'];
	$ListPrice					=$row['ListPrice'];
	
	$DistributorRecID   		=$row['DistributorRecID'];
	$ProductPSRecID     		=$row['ProductPSRecID'];
	
	$XPrimarySaleQuantity = $row['PrimarySaleQuantity'];
	$XQuantitySold		  =$row['QuantitySold'];
	$AvailableQty=$XPrimarySaleQuantity-$XQuantitySold;
	
	$MfgDateTxt		  =$row['MfgDate'];
	$ExpiryDateTxt		  =$row['ExpiryDate'];
	
	if($MfgDateTxt=='0000-00-00' || $MfgDateTxt==NULL || $MfgDateTxt=='')
	{
	    $MfgDate='';
	}
	else
	{
	    $MfgDate=convertdateto($row['MfgDate']);  
	}
	
	
	if($ExpiryDateTxt=='0000-00-00' || $ExpiryDateTxt==NULL || $ExpiryDateTxt=='')
	{
	    $ExpiryDate='';
	}
	else
	{
	    $ExpiryDate=convertdateto($row['ExpiryDate']);  
	}
     	// preparing an array
	$nestedData			= array(); 
	
	$nestedData[]		= $row['DistributorName'];
	/*if($row['InvoiceDate']=='')
	{
	    $nestedData[] ='';    
	}
	else
	{*/
    $nestedData[]		= convertdateto($row['InvoiceDate']);
	//}
	$nestedData[]		= $row['InvoiceNo'];
	$nestedData[]		= $row['ProductSegment'];
	$nestedData[]		= $row['ProductCode'];

    if($UnitSaleAllowed==1)
        $prodName=$row['ProductName'].' #';
    else
        $prodName=$row['ProductName'];
	$nestedData[]		= $prodName;
    $nestedData[]             = $MfgDate;
	$nestedData[]             = $ExpiryDate;
	$nestedData[]		= $row['PrimaryQuantity'];
    $nestedData[]		= $AvailableQty;
    $MainQtyVal			= $row['Quantity'];
	$MainNRVal			= $row['NR'];
	$MainAmountVal		= $row['Amount'];
	
	$PerPageFilterAmountSum = ($PerPageFilterAmountSum+$MainAmountVal);
	
	if($MainQtyVal==0)
	{
		$MainQtyVal = '';
	}
	
	if($MainNRVal==0)
	{
		$MainNRVal = '';
	}
	
	if($MainAmountVal==0)
	{
		$MainAmountVal = '';
	}
	
    $PackSize			= $row['PackSize'];
	$PackSizeMaster			= $row['PackSizeMaster'];
    
    $tablename=2; // 1 for temp table
    $FieldNameNr=1;
    $FieldNameQty=2;
    $FieldNamePS=3;
    $SaveChBtn=0;
    $SaveChBtn1=1;
    $QuantityColumn = '
	<span id="MainQuantityLbl'.$i.'" style="width:50px;">'.$MainQtyVal.'</span>
	<input type="text" name="MainChild['.$rscRecID.'][MainQuantityVal]" id="MainQuantityVal'.$i.'" class="form-control input-sm" value="'.$MainQtyVal.'" style="display:none;width:30px;text-align:right" onKeyPress="return onlyNumbers(event);" onchange="CalModalAmt('.$i.','.$tablename.'); SaveQtyPacksize('.$rscRecID.','.$i.','.$tablename.','.$FieldNameQty.','.$SaveChBtn.'); " />'; 
    
     $QuantityColumn.='<input type="hidden" name="MainChild['.$rscRecID.'][MainUnitsaleAllowed]" id="MainUnitSaleAllowed'.$i.'" value="'.$UnitSaleAllowed.'">';
	//,'.$PrimarySaleQuantity.','.$QuantitySold.','.$RSQuantity.'
	
	$nestedData[]		= $QuantityColumn;
    
    $PackSizeColumn	='<span name="MainChild['.$rscRecID.'][MainPackSizelblVal]" id="MainPackSizelblVal'.$i.'" class="form-control-label" 
	style="display:table-inline;width:50px;text-align:right;" />'.$PackSize.'</span>';
	
	$PackSizeColumn.='<input type="text" name="MainChild['.$rscRecID.'][MainPackSizeVal]" id="MainPackSizeVal'.$i.'" class="form-control input-sm" value="'.$PackSize.'" style="display:none;width:60px;text-align:right" onKeyPress="return onlyNumbersDecimal(event);" onchange="SaveQtyPacksize('.$rscRecID.','.$i.','.$tablename.','.$FieldNamePS.','.$SaveChBtn.');"  />';
	$nestedData[]		= $PackSizeColumn;
    
    $nestedData[]		= $row['UnitSize'];
	$nestedData[]		= $row['UnitOfMeasure'];
    
    $NRColumn = '
	<span id="MainNRLbl'.$i.'" width="width:70px;">'.$MainNRVal.'</span>
	<input type="text" name="MainChild['.$rscRecID.'][MainNRVal]" id="MainNRVal'.$i.'" class="form-control input-sm" value="'.$MainNRVal.'" style="display:none;width:60px;text-align:right" onKeyPress="return onlyNumbersDecimal(event);"  readonly=""  />'; //,'.$PrimarySaleQuantity.','.$QuantitySold.','.$RSQuantity.'
	
	$nestedData[]		= $NRColumn;
	
	
	$AmountColumn = '
	<span id="MainAmountLbl'.$i.'" style="widows:70px;">'.$MainAmountVal.'</span>
	<input type="text" name="MainChild['.$rscRecID.'][MainAmountVal]" id="MainAmountVal'.$i.'" class="form-control input-sm" value="'.$MainAmountVal.'" style="display:none;width:60px;text-align:right" onKeyPress="return onlyNumbersDecimal(event);" readonly=""  />';
	
	$nestedData[]		= $AmountColumn;
    
	$ButtonVal = '';
	
	$ButtonVal.= '<button type="button" ';
	if($Edit!=2 /*&& $LogInDesignationRecID==3*/)
	{ 
		$ButtonVal.= 'class="btn btn-outline-primary btn-sm" '; 
	}
	else
	{
		$ButtonVal.= 'class="btn btn-outline-secondary btn-sm" disabled="disabled" '; 
	}
	$ButtonVal.= 'name="MainChild['.$rscRecID.'][maineditbtn]" id="maineditbtn'.$i.'" title="Modify" onClick="MainChildEditBtnClick('.$i.');">
		<i class="fa fa-pencil"></i></button>
	
	<button type="button" class="btn btn-success btn-sm" name="MainChild['.$rscRecID.'][mainsavebtn]" id="mainsavebtn'.$i.'" title="Save" style="display:none" onClick="SaveQtyPacksize('.$rscRecID.','.$i.','.$tablename.','.$FieldNameQty.','.$SaveChBtn1.')">
		<i class="fa fa-check"></i></button>
		
	&nbsp;
	
	<button type="button" ';
	if($Edit!=2 /*&& $LogInDesignationRecID==3*/)
	{ 
		$ButtonVal.= 'class="btn btn-outline-danger btn-sm" ';
	}
	else
	{
		$ButtonVal.= 'class="btn btn-outline-secondary btn-sm" disabled="disabled" '; 
	}
	$ButtonVal.= 'name="MainChild['.$rscRecID.'][maindelbtn]" id="maindelbtn'.$i.'" title="Delete" onClick="ConfirmMainChildDelete('.$rscRecID.');">
		<i class="fa fa-trash"></i></button>
	
	<button type="button" class="btn btn-danger btn-sm" name="MainChild['.$rscRecID.'][mainsavingcancelbtn]" id="mainsavingcancelbtn'.$i.'" title="Delete" style="display:none" onClick="MainChildCancelFunc('.$i.');">
		<i class="fa fa-close"></i></button>
	';
    
    $ButtonVal.='<input type="checkbox" ';
    if($Edit!=2 /*&& $LogInDesignationRecID==3*/)
	{ 
		$ButtonVal.= 'class="btn btn-outline-danger btn-sm" ';
	}
	else
	{
		$ButtonVal.= 'class="btn btn-outline-secondary btn-sm" disabled="disabled" '; 
	}
    $ButtonVal.=' name="MainChild['.$rscRecID.'][Active]" id="Active'.$rscRecID.'" onClick="return RScheck('.$rscRecID.');" /><label class="control-label-sm" for="Active'.$rscRecID.'"></label>';
	
	
	$nestedData[]		= $ButtonVal;
	
	$data[] = $nestedData;
	
	$i++;
	
	if($rwcount==$Filteredcount)
	{
		$nestedData	= array(); 
		
		$PerPageFilterAmountSumTxt = substr(number_format($PerPageFilterAmountSum, 3, '.', ''), 0, -1);
		$PerPageTotalFilterAmountSumTxt = '<font style="font-weight:bold">'.$PerPageFilterAmountSumTxt.'</font>';
		
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
        $nestedData[]		= '';
        $nestedData[]		= '';
        $nestedData[]		= '';
		$nestedData[]		= '<font style="font-weight:bold">Total</font>';
		$nestedData[]		= $PerPageTotalFilterAmountSumTxt;
		$nestedData[]		= '';
		
		$data[] 			= $nestedData;
		
		//Sum of Filtered records
		$nestedData	= array(); 
		
		$FilterAmountSumTxt = substr(number_format($FilterAmountSum, 3, '.', ''), 0, -1);
		$TotalFilterAmountSumTxt = '<font style="font-weight:bold">'.$FilterAmountSumTxt.'</font>';
		
		$nestedData[]		= '';
        $nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '';
		$nestedData[]		= '<font style="font-weight:bold">Grand Total</font>';
		$nestedData[]		= $TotalFilterAmountSumTxt;
		$nestedData[]		= '';
		
		$data[] 			= $nestedData;
	}	


$rwcount++;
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