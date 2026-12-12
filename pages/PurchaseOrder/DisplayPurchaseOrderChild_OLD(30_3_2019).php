<?php
include '../../common/global.php';
 $requestData			= $_REQUEST; 
$PORecID = $_POST['PORecID'];

$Edit=$_POST['Edit'];
 
 $pdo = Database::connect();
 $SelectPOChildTxt = "SELECT poc.RecID as POCRecID,p.ProductName,pp.ProductCode,ps.PackSize,poc.ListPrice,poc.Quantity,poc.DiscountPercentage,poc.Rate,
														poc.GSTPercentage,poc.RateInclusiveGST,poc.Amount,poc.Remark,DiscountAmount,GSTAmount,pseg.ProductSegment,
														p.RecID as ProductRecID,pp.RecID as PackSizeRecID,ps.UnitSize,u.Abbrevation
													   FROM purchaseorderchild poc
													   LEFT JOIN product p ON p.RecID=poc.ProductRecID
													   
													   LEFT JOIN product_packsize_ch pp ON pp.RecID=poc.ProductPacksizeRecID
													   LEFT JOIN pack_size ps ON ps.RecID=pp.PackSizeRecID
													   LEFT JOIN productsegment pseg ON pseg.RecID=poc.ProductSegmentRecID
													    LEFT JOIN uom u ON u.RecID=ps.UOMRecID
													   WHERE poc.POHeaderRecID=$PORecID ";
 $SelectPOChildQry	= $pdo->prepare($SelectPOChildTxt);
// $SelectPOChildQry->bindValue('PORecID',$PORecID);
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
$SrNo = 1;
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
	
	$RecID=$row['POCRecID'];
	$ProductName		= $row['ProductName'];
	$ProductCode		= $row['ProductCode'];
	$PackSize			= $row['PackSize'];
	$ListPrice			= $row['ListPrice'];
	$Quantity			= $row['Quantity'];
	$DiscountPercentage	= $row['DiscountPercentage'];
	$Rate				= $row['Rate'];
	$GSTPercentage		= $row['GSTPercentage'];
	$RateInclusiveGST	= $row['RateInclusiveGST'];
	$Amount				= $row['Amount'];
	$Remark				= $row['Remark'];
	$DiscountAmt		= $row['DiscountAmount'];
	$GSTAmt				= $row['GSTAmount'];
	$ProductSegment		= $row['ProductSegment'];
	$PackSizeRecID		= $row['PackSizeRecID'];
	$ProductRecID		= $row['ProductRecID'];
 	// preparing an array
	$nestedData			= array(); 

	$nestedData[]		= $row['ProductSegment'];
	$nestedData[]		= $row['ProductCode'];
	$nestedData[]		= $row['ProductName'].' - '.$X;
	$nestedData[]		= $row['ListPrice'];
	$nestedData[]		= $row['Quantity'];
	$nestedData[]		= $row['DiscountPercentage'];
	$nestedData[]		= $row['Rate'];
	$nestedData[]		= $row['GSTPercentage'];
	$nestedData[]		= $row['RateInclusiveGST'];
	$nestedData[]		= $row['Amount'];
	$nestedData[]		= $row['Remark'];
	
	$ButtonVal 		   = '';
	
	
	
	$ButtonVal.= '
	<button type="button" name="PurchaseOrderDetails['.$RecID.'][editbutton]" id="editbutton'.$SrNo.'"
	 class="btn btn-outline-primary btn-sm" style="vertical-align:middle;" data-toggle="modal" data-target="#myEditModal'.$RecID.'" data-placement="top" title="Edit"';
	if($Edit==2) {
	$ButtonVal.='  disabled="disabled"';
	}
	$ButtonVal.=' ><i class="fa fa-pencil " ></i>
									</button>&nbsp;';
									
	
									
									
		$ButtonVal.='<button type="button" name="PurchaseOrderDetails['.$RecID.'][deletebutton]" 
									id="deletebutton'.$SrNo.'" ';
		if($Edit==2) {
		$ButtonVal.='  disabled="disabled"';
		}
		$ButtonVal.=' style="vertical-align:middle;" class="btn btn-outline-danger btn-sm"  data-toggle="tooltip" data-placement="top" title="Delete"
									  onClick="ConfirmMainChildDelete('.$RecID.');" >
									<i class="fa fa-trash " ></i>
									</button>';
									
	/*********************************MODAL FORM*********************************************/
	$ButtonVal.='<div class="modal fade" id="myEditModal'.$RecID.'" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
				<div class="modal-dialog modal-lg" role="document" >
					<div class="modal-content" style="min-height:720px; width:1300px;top: 10px;right: 100px;">
						<div class="modal-header"  style="padding-top:2px;padding-bottom:2px;">
							<h4 class="modal-title">Purchase Order</h4>
							<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
								<span aria-hidden="true">X</span>
							</button>
						</div>
						
						<div class="modal-body">
						<div class="row">
							<div class="col-md-12"  >
							<div class="alert  alert-danger" id="editerrordiv'.$SrNo.'" style="display:none"></div>
							<div class="alert  alert-success" id="editsuccessdiv'.$SrNo.'" style="display:none"></div>
							</div>
							<br/>
							<div class="col-md-6">
						
							<div align="left" class="form-group" >
							<label class="form-control-label" >Product Segment <font style="color:#FF0000">*</font></label>
							<input type="text" style=" width:100%;" class="form-control" tabindex="12"  name="PurchaseOrderDetails['.$RecID.'][ProductSegmentText]"  id="ProductSegmentText'.$SrNo.'"  value="'.$ProductSegment.'" list="ProductSegmentList"  onChange="return ProductSegmentChange('.$SrNo.');" >
										<datalist id="ProductSegmentList">';
									
										$SelectModalProductSegTxt = "SELECT DISTINCT ProductSegment FROM productsegment ";
				
										$SelectModalProductSegTxt.= " ORDER BY ProductSegment";
										$SelectModalProductSegQry = $pdo->prepare($SelectModalProductSegTxt);

										$SelectModalProductSegQry->execute();
										$SelectModalProductSegQryDS = $SelectModalProductSegQry->fetchAll();
										foreach($SelectModalProductSegQryDS as $mprow)
										{
											//$MPRecID		= $mprow['RecID'];
											$MPProductSegment	= $mprow['ProductSegment'];
										
									$ButtonVal.='	<option value="'.$MPProductSegment.'">';
										}
										
										$ButtonVal.='</datalist>
							</div>
							<br/>
								<div align="left" class="form-group" >
								<label> Product - Packsize </label>
								<input class="form-control" tabindex="14" style=" width:100%;" type="text" name="PurchaseOrderDetails['.$RecID.'][productrecidHdn]" id="productrecidHdn'.$SrNo.'" value="'.$ProductName.'" readonly="readonly">
								
								<input class="form-control" type="hidden" name="PurchaseOrderDetails['.$RecID.'][packsizerecid]" id="packsizerecid'.$SrNo.'" value="'.$PackSizeRecID.'" readonly="readonly">
								
								<input class="form-control" type="hidden" name="PurchaseOrderDetails['.$RecID.'][productrecid]" id="productrecid'.$SrNo.'" value="'.$ProductRecID.'" >
								
								</div>		
								
								<br/>
								<div align="left" class="form-group" >
								<label> Quantity <font style="color:#FF0000">*</font></label>
								<input class="form-control" style=" width:100%;" tabindex="16" type="text" name="PurchaseOrderDetails['.$RecID.'][QuantityTxt]" id="QuantityTxt'.$SrNo.'"  onKeyPress="return onlyNumbers();"  onChange="return OnQuantityEditChange('.$SrNo.');" value="'.$Quantity.'">

								</div>	
								<br/>
								<div align="left" class="form-group" >
								<label> Rate <font style="color:#FF0000">*</font></label>
								<input class="form-control" style=" width:100%;" tabindex="18" type="text" name="PurchaseOrderDetails['.$RecID.'][RateTxt]" id="RateTxt'.$SrNo.'" onChange="return OnRateEditChange('.$SrNo.');"   onKeyPress="return onlyNumbersDecimal();" value="'.$Rate.'">								
								
								
								</div>		
								
								<br/>
								<div align="left" class="form-group" >
								<label> Rate Inclusive Of GST  </label>
								<input type="text" tabindex="20" style=" width:100%;" class="form-control" name="PurchaseOrderDetails['.$RecID.'][rateinclusiveofgstlbl]" id="rateinclusiveofgstlbl'.$SrNo.'" readonly="readonly" value="'.$RateInclusiveGST.'">
							
									
								</div>	
								<br/>
								<div align="left" class="form-group" >
								<label> Remark </label>
								<textarea class="form-control" style=" width:100%;" id="Remark'.$SrNo.'" name="PurchaseOrderDetails['.$RecID.'][Remark]" placeholder="Remark"  rows="3"  >'.$Remark.'</textarea>
								
								</div>				
							</div>
							
							
							
							<div class="col-md-6">
							<div align="left" class="form-group" >
							<label>Product Code <font style="color:#FF0000">*</font></label>
							<input type="text" style=" width:100%;" class="form-control" tabindex="13" name="PurchaseOrderDetails['.$RecID.'][ProductCodeText]"  id="ProductCodeText'.$SrNo.'"  value="'.$ProductCode.'" list="ProductCodeList" onChange="return ProductCodeChange('.$SrNo.');">
										<datalist id="ProductCodeList'.$SrNo.'>';
										
										$SelectProductCodeTxt = "SELECT DISTINCT ppc.ProductCode FROM product_packsize_ch ppc
																 
																  WHERE ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
																							 WHERE POHeaderRecID=:PurchaseOrderRecID) ";
										/*
										LEFT JOIN product p ON p.RecID=ppc.ProductRecID
										LEFT JOIN productsegment ps ON ps.RecID=p.ProductSegmentRecID
										if($ProductSegment!='')
										{
										$SelectProductCodeTxt.=" AND p.ProductSegmentRecID IN (SELECT productsegmentRecID From purchaseorderchild
                                                                                                WHERE POHeaderRecID=:PurchaseOrderRecID) ";
										}*/
										
										$SelectProductCodeTxt.= " ORDER BY ProductCode ";
										$SelectProductCodeQry = $pdo->prepare($SelectProductCodeTxt);
										$SelectProductCodeQry->bindValue('PurchaseOrderRecID',$PORecID);
										/*if($ProductSegment!='')
										{
										$SelectProductCodeQry->bindValue('PurchaseOrderRecID',$PORecID);
										}*/
										
										$SelectProductCodeQry->execute();
										$SelectProductCodeQryDS = $SelectProductCodeQry->fetchAll();
										foreach($SelectProductCodeQryDS as $mprow)
										{
											//$MPRecID		= $mprow['RecID'];
											$ProductCode	= $mprow['ProductCode'];
										
										$ButtonVal.='<option value="'.$ProductCode.'">';
										
										}
									
									$ButtonVal.='</datalist>
							
							
							</div>
							<br/>
							<div align="left" class="form-group" >
							<label>List Price</label>
							<input class="form-control" style=" width:100%;" tabindex="15" type="text" name="PurchaseOrderDetails['.$RecID.'][listpricelbl]" id="listpricelbl'.$SrNo.'" readonly="readonly" value="'.$ListPrice.'">
						
							</div>
							<br/>
								<div align="left" class="form-group" >
								<label> Discount %  </label>
								<input class="form-control" tabindex="17" style=" width:100%;" type="text" name="PurchaseOrderDetails['.$RecID.'][DiscountPer]" id="DiscountPer'.$SrNo.'" onChange="return OnDiscountPercentageEditChange('.$SrNo.');" value="'.$DiscountPercentage.'"   onKeyPress="return onlyNumbersDecimal();">
								<input type="hidden" name="PurchaseOrderDetails['.$RecID.'][DiscountAmt]" id="DiscountAmt'.$SrNo.'" value="'.$DiscountAmt.'" >

								</div>	
								
								<br/>
								<div align="left" class="form-group" >
								<label class="form-control-label" > GST %  </label>
								<input class="form-control" style=" width:100%;" tabindex="19" type="text" name="PurchaseOrderDetails['.$RecID.'][GSTPer]" id="GSTPer'.$SrNo.'" onChange="return OnGSTPerEditChange('.$SrNo.');" value="'.$GSTPercentage.'"  onKeyPress="return onlyNumbersDecimal();" >
								<input type="hidden" name="PurchaseOrderDetails['.$RecID.'][GSTAmt]" id="GSTAmt'.$SrNo.'"  value="'.$GSTAmt.'" >
								
						
								</div>	
								
								<br/>
								<div align="left" class="form-group" >
								<label > Amount  </label>
								<input class="form-control" style=" width:100%;" tabindex="21" type="text" name="PurchaseOrderDetails['.$RecID.'][amountlbl]" id="amountlbl'.$SrNo.'" readonly="readonly" value="'.$Amount.'">
							
								</div>	
							
							</div>
							
							<div class="col-md-12" style="padding-top:15px;" align="center">
							<button type="button" class="btn btn-info btn-sm" name="Add" id="Add" value="Add" ';
							if($Edit==2){
							$ButtonVal.=' disabled="disabled"';
							}
							$ButtonVal.=' onClick="SaveRecord('.$SrNo.','.$RecID.','.$PORecID.')"  >Save
								</button>
							</div>
						
						
						</div>
						</div>
					</div>
				</div>
		</div>';
			
	
	
	/***************************************************************************************/
	
	
	$nestedData[]		= $ButtonVal;
	
	$data[] = $nestedData;	
$SrNo++;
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