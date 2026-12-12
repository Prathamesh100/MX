<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

$RetailSaleRecID		= '';
$ModalDistributorRecID	= '';
$ModalProductSegmentRecID 	='';
$ModalInvoiceNo 		= '';
$ModalProductText		= '';

$searchBtn='';
// storing  request (ie, get/post) global array to a variable  
$requestData				= $_REQUEST; // mandatory
$RetailSaleRecID			= trim($_POST['RetailSaleRecID']);
$ModalDistributorRecID		= trim($_POST['ModalDistributorRecID']);
$ModalProductSegmentRecID	= trim($_POST['ModalProductSegmentRecID']);
$ModalInvoiceNo 			= trim($_POST['ModalInvoiceNo']);
$ModalProductText			= trim($_POST['ModalProductText']);
if(isset($_POST['SearchBtn']))
	$searchBtn=$_POST['SearchBtn'];

$columns = array( 
// datatable column index  => database column name 
	0 => 'InvoiceNo',
	1 => 'ProductSegment',
	2 => 'ProductName',
	3 => 'UnitOfMeasure',
	4 => 'Quantity',
	5 => 'NR',
	6 => 'Amount',
);

/*
//Check if selected distributor RecID present in temp table.

*/

$SelectMonthTxt1 = "SELECT FinYearMonthRecID
					FROM retail_sale_header 
					WHERE RecID=:RetailSaleRecID ";
$SelectMonthQry	= $pdo->prepare($SelectMonthTxt1);
$SelectMonthQry->bindValue('RetailSaleRecID',$RetailSaleRecID);
$SelectMonthQry->execute();
$SelectMonthQryDS	= $SelectMonthQry->fetchAll();
foreach($SelectMonthQryDS as $monthrow)
{ 
$FinYearMonth	      = $monthrow['FinYearMonthRecID'];
}
	if($ModalDistributorRecID>0 && $ModalProductSegmentRecID!='' && $searchBtn==1)
	{
		//Insert Record in temp table
		$DeleteExistingQry = $pdo->prepare("DELETE FROM retail_sale_ch_temp WHERE RetailSaleHdRecID=:RetailSaleHdRecID");
		$DeleteExistingQry->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
		$DeleteExistingQry->execute();
        
     $InserQrytxt= "INSERT INTO retail_sale_ch_temp(RetailSaleHdRecID,DistributorRecID,InvoiceNo,ProductPackSizeRecID,
											ProductSegmentRecID,ProductRecID,UserRecID,NR,PackSize,PrimarySaleRecID)
											SELECT :RetailSaleHDRecID,:DistributorRecID,ps.InvoiceNo,ppc.RecID,
											p.ProductSegmentRecID,ppc.ProductRecID,:UserRecID,ps.Rate,psz.PackSize ,ps.RecID
											FROM primarysale ps
											LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
											LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
                                            LEFT JOIN product p ON ppc.ProductRecID=p.RecID
											WHERE ps.RecID NOT IN(SELECT PrimarySaleRecID FROM retail_sale_ch_temp 
																					WHERE DistributorRecID=:DistributorRecID 
																					AND RetailSaleHdRecID=:RetailSaleHDRecID)
											AND  ps.RecID NOT IN(SELECT PrimarySaleRecID FROM retail_sale_ch 
																					WHERE DistributorRecID=:DistributorRecID 
																					AND RetailSaleHdRecID=:RetailSaleHDRecID)
											AND QuantitySold<PackSizeQty AND ppc.Active=1 AND ps.DistributorRecID=:DistributorRecID AND p.ProductSegmentRecID=:SegmentRecID ";
        if($ModalInvoiceNo!='')
        {
        $InserQrytxt.=" AND ps.InvoiceNo=:ModalInvoiceNo";
        }
        
        if($ModalProductText!='' && $ModalProductText!=NULL)
        {
        $InserQrytxt.=" AND p.ProductName LIKE :ProductNameTxt";
        }
		$InsertIntoTemp = $pdo->prepare($InserQrytxt);
        
      
		$InsertIntoTemp->bindValue('DistributorRecID',$ModalDistributorRecID);
		//$InsertIntoTemp->bindValue('InvoiceNo',$ModalInvoiceNo);
		$InsertIntoTemp->bindValue('RetailSaleHDRecID',$RetailSaleRecID);
        $InsertIntoTemp->bindValue('UserRecID',$LoggedInUser);
        $InsertIntoTemp->bindValue('SegmentRecID',$ModalProductSegmentRecID);
        if($ModalInvoiceNo!='')
        {
            $InsertIntoTemp->bindValue('ModalInvoiceNo',$ModalInvoiceNo); 
        }
        if($ModalProductText!='' && $ModalProductText!=NULL)
        {
        $InsertIntoTemp->bindValue('ProductNameTxt',$ModalProductText); 
        }
        
		$InsertIntoTemp->execute();
	}
 
// getting total number records without any search
 if($ModalDistributorRecID==0 && $ModalProductSegmentRecID==0 && $ModalProductText=='' && $ModalInvoiceNo=='')
{
	$RetailSaleRecID = -1;
}
$SelectRTxt1 = "SELECT rsct.RecID AS rsctRecID,rsct.InvoiceNo,ProductSegment,ProductName,rsct.PackSize,UnitOfMeasure,rsct.Quantity,NR,Amount,ppc.UnitSaleAllowed,
					prim.PackSizeQty as PrimarySaleQuantity,prim.QuantitySold,psz.UnitSize,psz.PackSize as PackSizeMaster,ppc.ListPrice,rsct.DistributorRecID,
					ppc.RecID as ProductPSRecID,ppc.ProductCode,prim.Quantity as PrimQuantity
					FROM retail_sale_ch_temp rsct
					LEFT JOIN productsegment ps ON ps.RecID=rsct.ProductSegmentRecID
					LEFT JOIN product p ON p.RecID=rsct.ProductRecID
					LEFT JOIN primarysale prim ON prim.ProductPacksizeRecID=rsct.ProductPacksizeRecID AND prim.DistributorRecID=rsct.DistributorRecID AND prim.InvoiceNo=rsct.InvoiceNo AND prim.RecID=rsct.PrimarySaleRecID
					LEFT JOIN product_packsize_ch ppc ON ppc.RecID=rsct.ProductPacksizeRecID
					LEFT JOIN pack_size psz ON psz.RecID=ppc.PacksizeRecID
					LEFT JOIN uom ON uom.RecID=psz.UOMRecID
					LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsct.RetailSaleHdRecID
					WHERE rsct.RetailSaleHdRecID=:HeaderRecID AND rsct.DistributorRecID=:DistributorRecID AND p.ProductSegmentRecID=:SegmentRecID 
					AND prim.MonthRecID<=:FinYearMonth ";

        if($ModalInvoiceNo!='')
        {
        $SelectRTxt1.=" AND rsct.InvoiceNo=:InvoiceNo";
        }
        
        if($ModalProductText!='' && $ModalProductText!=NULL)
        {
        $SelectRTxt1.=" AND p.ProductName LIKE :ProductNameTxt";
        }
	//echo $SelectRTxt1;	
	//exit;	 
$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}
if($ModalProductText!='' && $ModalProductText!=NULL)
{
$SelectCusQry->bindValue('ProductNameTxt',$ModalProductText); 
}
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( rsct.InvoiceNo LIKE '%".$requestData['search']['value']."%' OR ps.ProductSegment LIKE '%".$requestData['search']['value']."%' OR p.ProductName LIKE '".$requestData['search']['value']."%' OR psz.PackSize LIKE '".$requestData['search']['value']."%' OR uom.UnitOfMeasure LIKE '%".$requestData['search']['value']."%' OR ppc.ProductCode LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}
if($ModalProductText!='' && $ModalProductText!=NULL)
{
$SelectCusQry->bindValue('ProductNameTxt',$ModalProductText); 
}
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY InvoiceNo,ProductSegment,ProductName,UnitOfMeasure,rsct.RecID  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}
if($ModalProductText!='' && $ModalProductText!=NULL)
{
$SelectCusQry->bindValue('ProductNameTxt',$ModalProductText); 
}
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
$i = 0;
foreach($SelectCusQryDS as $row)
{ 

    $rsctRecID 			      = $row['rsctRecID'];
 	// preparing an array
    $nestedData			      = array(); 

	$UnitSaleAllowed	      = $row['UnitSaleAllowed'];
	
	$PackSizeM		          = $row['PackSizeMaster'];
	$ListPriceM		          = $row['ListPrice'];
	$PackSizeT		          = $row['PackSize'];
	$ModalAmountT	          = $row['Amount'];
    $NRT			          = $row['NR'];
	$InvoiceNoT		          =$row['InvoiceNo'];
	$DistributorRecIDT        =$row['DistributorRecID'];
	$ProductPSRecIDM          =$row['ProductPSRecID'];
    
	$ModalPrimarySaleQuantity = $row['PrimarySaleQuantity'];
	$ModalQuantitySold		  =$row['QuantitySold'];

	$AvailableQty=$ModalPrimarySaleQuantity-$ModalQuantitySold;
	
	$nestedData[]		      = $InvoiceNoT;
	$nestedData[]		      = $row['ProductSegment'];
	$nestedData[]		      = $row['ProductCode'];
    if($UnitSaleAllowed==1)
        $prodName=$row['ProductName'].' #';
    else
        $prodName=$row['ProductName'];
        
	$nestedData[]		      = $prodName;
	$nestedData[]		      = $row['PrimQuantity'];
	$nestedData[]		      = $AvailableQty;
	
	$ModalQuantityT		      = $row['Quantity'];
	$ModalNRT			      = $row['NR'];
	$ModalAmountT		      = $row['Amount'];
    
    
    if($ModalQuantityT==0)
	{
		$ModalQuantityT = '';
	}
    else
	{
		$ModalQuantityArr = explode('.',$ModalQuantityT);
		if($ModalQuantityArr[1]==0)
		{
			$ModalQuantityT = $ModalQuantityArr[0];
		}
	}
    
    if($ModalNRT==0)
	{
		$ModalNRT = '';
	}
	
	
	if($ModalAmountT==0)
	{
		$ModalAmountT = '';
	}
    
    
    $ModalPlusBtnVisibility = '';
	if($ModalNRT<=0 || $ModalNRT=='')
	{
		$ModalPlusBtnVisibility = 'style="visibility:hidden"';
	}
    
    $tablename=1; // 1 for temp table
    $FieldNameNr=1;
    $FieldNameQty=2;
    $FieldNamePS=3;
    $SaveChBtn2=2;
    $SaveChBtn=0;
    	
	$QuantityField 		= '<input type="text" class="form-control form-control-sm" name="ModalChild['.$rsctRecID.'][ModalQuantity]" id="ModalQuantity'.$i.'" value="'.$ModalQuantityT.'" style="width:70px; text-align:right" onkeypress="return onlyNumbers(event);" onchange="CalModalAmt('.$i.','.$tablename.'); SaveQtyPacksize('.$rsctRecID.','.$i.','.$tablename.','.$FieldNameQty.','.$SaveChBtn.');"/>';
    $QuantityField.='<input type="hidden" name="ModalChild['.$rsctRecID.'][ModalUnitsaleAllowed]" id="ModalUnitSaleAllowed'.$i.'" value="'.$UnitSaleAllowed.'">';
	
	$nestedData[]		= $QuantityField;
    
    	
	$PackSizeColumn='<input type="text" name="ModalChild['.$rsctRecID.'][ModalPackSizeVal]" id="ModalPackSizeVal'.$i.'" class="form-control form-control-sm" value="'.$PackSizeT.'" style="display:none;width:70px;text-align:right" onKeyPress="return onlyNumbersDecimal(event);" onchange="SaveQtyPacksize('.$rsctRecID.','.$i.','.$tablename.','.$FieldNamePS.','.$SaveChBtn.');">';
	
	$PackSizeColumn	.='<label name="ModalChild['.$rsctRecID.'][ModalPackSizelblVal]" id="ModalPackSizelblVal'.$i.'" class="form-control-label" 
	style="display:table-inline;" />'.$PackSizeT.'</label>';
	
	
	$nestedData[]		= $PackSizeColumn;
    
    $nestedData[]		= $row['UnitSize'];
	
	
	$nestedData[]		= $row['UnitOfMeasure'];
    
    $NRField 			= '<input type="text" class="form-control form-control-sm" name="ModalChild['.$rsctRecID.'][ModalNR]" id="ModalNR'.$i.'" value="'.$ModalNRT.'" style="width:70px; text-align:right" onkeypress="return onlyNumbersDecimal(event);" readonly="" />';
	
	$AmountField 		= '<input type="text" class="form-control form-control-sm" name="ModalChild['.$rsctRecID.'][ModalAmount]" id="ModalAmount'.$i.'" value="'.$ModalAmountT.'" readonly="" style="width:70px; text-align:right">';
	
	
	$nestedData[]		= $NRField;
	$nestedData[]		= $AmountField;
	
	$ButtonVal 		   = '';
	
	$ButtonVal.= '
	<input type="hidden" name="ModalChild['.$rsctRecID.'][startrow]" id="startrow'.$i.'" value="'.$requestData['start'].'">
	<input type="hidden" name="ModalChild['.$rsctRecID.'][totalrow]" id="totalrow'.$i.'" value="'.$requestData['length'].'">';
	
	$ButtonVal.= '
	<button type="button" class="btn btn-outline-success btn-sm" title="Add Products" name="ModalChild['.$rsctRecID.'][modalplusbtn]" id="modalplusbtn'.$i.'" '.$ModalPlusBtnVisibility.' onClick="PlusModalRowValue('.$rsctRecID.','.$i.')">
		<i class="fa fa-plus"></i>
	</button>
	&nbsp;
	<button type="button" class="btn btn-outline-danger btn-sm modalresetbtn" title="Reset Qty,Packsize" name="ModalChild['.$rsctRecID.'][modalresetbtn]" id="modalresetbtn'.$i.'" onClick="SaveQtyPacksize('.$rsctRecID.','.$i.','.$tablename.','.$FieldNamePS.','.$SaveChBtn2.');">
		<i class="fa fa-close"></i>
	</button>';
	
	
	$nestedData[]		= $ButtonVal;
	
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