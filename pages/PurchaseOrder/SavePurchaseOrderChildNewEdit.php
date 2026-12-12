<?php
//Created By Tejasvi 

include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

$data 		= array();
$arrV	 	= array();
$arrData	= array();

$ErrAdd 	= $ErrEdit = '';

$TabIssueErr  = '';
$Tabissueedit = 0;


$Vmode							= $_POST['Vmode'];
$VId							= $_POST['VId'];
$PurchaseOrderRecID				= $_POST['PurchaseOrderRecID'];
$VRecID							= $_POST['VRecID'];

$EndUse     					= trim($_POST['EndUse']);
$ProductSegment					= trim($_POST['ProductSegment']);
$ProductCode					= trim($_POST['ProductCode']);
$Product						= trim($_POST['Product']);
$Packsize						= trim($_POST['Packsize']);
$ListPrice						= trim($_POST['ListPrice']);
$Quantity						= trim($_POST['Quantity']);
$RateType						= trim($_POST['RateType']);
$Rate							= trim($_POST['Rate']);
$RateInclusiveOfGST				= trim($_POST['RateInclusiveOfGST']);
$Remark							= trim($_POST['Remark']);
$DiscountPer					= trim($_POST['DiscountPer']);
$DiscountAmt					= trim($_POST['DiscountAmt']);
$GSTPer							= trim($_POST['GSTPer']);
$GSTAmt							= trim($_POST['GSTAmt']);
$Amount							= trim($_POST['Amount']);
$PriceList						= trim($_POST['PriceList']);


//------------------------------------------------------------------------------------------------------------------------------------------------
	//Select Product Segment RecID
	$SelectProductSegmentRecID = "SELECT RecID FROM productsegment WHERE ProductSegment=:ProductSegmentText";
	$SelectProductSegmentRecIDQry = $pdo->prepare($SelectProductSegmentRecID);
	$SelectProductSegmentRecIDQry->bindValue('ProductSegmentText', $ProductSegment);
	$SelectProductSegmentRecIDQry->execute();
	$SelectProductSegmentRecIDQryDS	= $SelectProductSegmentRecIDQry->fetchAll();
	foreach($SelectProductSegmentRecIDQryDS as $row)
	{
		$ProductSegmentRecID			= $row['RecID'];
	}
	
	/*$SelectProductRecID = "SELECT RecID FROM product WHERE ProductName=:Product";
	$SelectProductRecIDQry = $pdo->prepare($SelectProductRecID);
	$SelectProductRecIDQry->bindValue('Product', $Product);
	$SelectProductRecIDQry->execute();
	$SelectProductRecIDQryDS	= $SelectProductRecIDQry->fetchAll();
	foreach($SelectProductRecIDQryDS as $row)
	{
		$ProductRecID			= $row['RecID'];
	}*/
	
	$SelectPackSizeRecID = "SELECT RecID FROM product_packsize_ch WHERE ProductCode=:ProductCode";
	$SelectPackSizeRecIDQry = $pdo->prepare($SelectPackSizeRecID);
	$SelectPackSizeRecIDQry->bindValue('ProductCode', $ProductCode);
	$SelectPackSizeRecIDQry->execute();
	$SelectPackSizeRecIDQryDS	= $SelectPackSizeRecIDQry->fetchAll();
	foreach($SelectPackSizeRecIDQryDS as $row)
	{
		$PackSizeRecID			= $row['RecID'];
	}
	
	$SelectSegmentCount = "SELECT count(*) as SegmentCount FROM productsegment WHERE ProductSegment=:ProductSegmentText ";
	$SelectSegmentCountQry = $pdo->prepare($SelectSegmentCount);
	$SelectSegmentCountQry->bindValue('ProductSegmentText', $ProductSegment);
	$SelectSegmentCountQry->execute();
	$SelectSegmentCountQryDS	= $SelectSegmentCountQry->fetchAll();
	foreach($SelectSegmentCountQryDS as $row)
	{
		$SegmentCount			= $row['SegmentCount'];
	}
	
	/*******************/
	$SelectPOCompanyID = "SELECT CompanyRecID FROM purchaseorderheader WHERE RecID=:PurchaseOrderRecID";
	$SelectPOCompanyIDQry = $pdo->prepare($SelectPOCompanyID);
	$SelectPOCompanyIDQry->bindValue('PurchaseOrderRecID', $PurchaseOrderRecID);
	$SelectPOCompanyIDQry->execute();
	$SelectPOCompanyIDQryDS	= $SelectPOCompanyIDQry->fetchAll();
	foreach($SelectPOCompanyIDQryDS as $row)
	{
		$HeaderCompanyRecID	= $row['CompanyRecID'];
	}
	
	
	$SelectProductID = "SELECT CompanyRecID FROM product WHERE RecID=:ProductRecID";
	$SelectProductIDQry = $pdo->prepare($SelectProductID);
	$SelectProductIDQry->bindValue('ProductRecID', $Product);
	$SelectProductIDQry->execute();
	$SelectProductIDQryDS	= $SelectProductIDQry->fetchAll();
	foreach($SelectProductIDQryDS as $row)
	{
		$MasterCompanyRecID	= $row['CompanyRecID'];
	}
	/***************************/
$SelectProductCodeCount = "SELECT count(*) as ProductCodeCount 
                            FROM product_packsize_ch WHERE ProductCode=:ProductCodeText AND Active=1 ";
	$SelectProductCodeCountQry = $pdo->prepare($SelectProductCodeCount);
	$SelectProductCodeCountQry->bindValue('ProductCodeText', $ProductCode);
	$SelectProductCodeCountQry->execute();
	$SelectProductCodeCountQryDS	= $SelectProductCodeCountQry->fetchAll();
	foreach($SelectProductCodeCountQryDS as $row)
	{
		$ProductCodeCount			= $row['ProductCodeCount'];
	}
	
	
$SelectPackSizeCount = "SELECT count(*) as ChildCount FROM purchaseorderchild WHERE ProductPacksizeRecID=:packsizerecid AND POHeaderRecID=:PurchaseOrderRecID AND Rate=:Rate ";
	if($Vmode=='update')
	{
	$SelectPackSizeCount.=" AND RecID !=:key ";
	}
	$SelectPackSizeCountQry = $pdo->prepare($SelectPackSizeCount);
	$SelectPackSizeCountQry->bindValue('packsizerecid', $Packsize);
	$SelectPackSizeCountQry->bindValue('Rate', $Rate);
	$SelectPackSizeCountQry->bindValue('PurchaseOrderRecID', $PurchaseOrderRecID);
	if($Vmode=='update')
	{
	$SelectPackSizeCountQry->bindValue('key', $VRecID);
	}
	$SelectPackSizeCountQry->execute();
	$SelectPackSizeCountQryDS	= $SelectPackSizeCountQry->fetchAll();
	foreach($SelectPackSizeCountQryDS as $row)
	{
		$ChildCount			= $row['ChildCount'];
	}
	
	


if($Vmode=='insert')
{

	
	 if($EndUse=='')
	{
		$ErrAdd = 'Select End Use';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Select End Use";
	
	}
   else if($ProductSegment=='')
	{
		$ErrAdd = 'Enter Product Segment';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Product Segment";
	
	}
	else if($ProductCode=='')
	{
		$ErrAdd = 'Enter Product Code';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Product Code";
	}
	else if($SegmentCount<=0)
	{
		$ErrAdd = 'Invalid Product Segment';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Invalid Product Segment";
	}
	else if($ProductCodeCount<=0)
	{
		$ErrAdd = 'Invalid Product Code';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Invalid Product Code";
	}
	else if($PriceList=='')
	{
		$ErrAdd ='Select Price List';
		$data['PORecID']='';
		$data['status']="Error";
		$data['message']="Select Price List";	
	}
	else if($Quantity=='' || $Quantity<=0)
	{
		$ErrAdd = 'Enter Quantity';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Valid Quantity";
	}   
	else if($RateType=='')
	{
		$ErrAdd = 'Select Rate Type';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Select Rate Type";
	}
    else if($Rate=='')
	{
		$ErrAdd = 'Enter Rate';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Rate";
	}
	else if($ChildCount>0)
	{
		$ErrAdd = 'Product Code with same Rate Already Entered';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Product Code with same Rate Already Entered";
	}
	else if($HeaderCompanyRecID!=$MasterCompanyRecID)
	{
	    $ErrAdd = 'Product Company does not match with PO Header Company';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Product Company does not match with PO Header Company";
	}
    
    $UniquenessCheck	= checkTDuplicate('purchaseorderchild','POHeaderRecID','EndUseRecID','ProductPacksizeRecID',$PurchaseOrderRecID,$EndUseRecID,$PackSizeRecID,'RecID',-1);
			
    if($UniquenessCheck==TRUE )
    {
        $ErrAdd = "Product code is already selected for Particular End Use.";
        $valid=0;
    }
					
	
	if($GSTPer==0 || $GSTPer=='')
	{
		$GSTAmt=0;
	}
	
	
	if($ErrAdd=='')
	{
		try
		{
			$InsertRecord = $pdo->prepare("INSERT INTO purchaseorderchild(POHeaderRecID,ProductSegmentRecID,ProductRecID,ProductPacksizeRecID,ListPrice,Quantity,DiscountPercentage,Rate,GSTPercentage,
																		RateInclusiveGST,Amount,Remark,DiscountAmount,GSTAmount,PriceListRecID,EndUseRecID,RateTypeRecID) VALUES(:PurchaseOrderRecID,:ProductSegmentRecID,:Product,:Packsize,:ListPrice,:Quantity,:DiscountPer,:Rate,:GSTPer,:RateInclusiveOfGST,:Amount,:Remark,:DiscountAmt,:GSTAmt,:PriceList,:EndUseRecID,:RateTypeRecID)");
																			
			$InsertRecord->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
			$InsertRecord->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
			$InsertRecord->bindValue('Product',$Product);
			$InsertRecord->bindValue('Packsize',$PackSizeRecID);
			$InsertRecord->bindValue('ListPrice',$ListPrice);
			$InsertRecord->bindValue('Quantity',$Quantity);
			$InsertRecord->bindValue('DiscountPer',$DiscountPer);
			$InsertRecord->bindValue('Rate',$Rate);
			$InsertRecord->bindValue('GSTPer',$GSTPer);
			$InsertRecord->bindValue('RateInclusiveOfGST',$RateInclusiveOfGST);
			$InsertRecord->bindValue('Amount',$Amount);
			$InsertRecord->bindValue('Remark',$Remark);
			$InsertRecord->bindValue('DiscountAmt',$DiscountAmt);
			$InsertRecord->bindValue('GSTAmt',$GSTAmt);	
			$InsertRecord->bindValue('PriceList',$PriceList);
            $InsertRecord->bindValue('EndUseRecID',$EndUse);
            $InsertRecord->bindValue('RateTypeRecID',$RateType);
			$InsertRecord->execute();
			//$POHeaderID = $InsertRecord->lastInsertId();
			
			
			$data['PORecID']	=$PurchaseOrderRecID;
			$data['status']	= "Success";
			$data['message']="Record Entered Succesfully.";
		}
		catch (Exception $e)
		{
			$data['PORecID']	='';
			$data['status']	= "Error";
			$data['message']= $e->getMessage();
		}
	}
}

//For update 2 conditions

if($Vmode=='update')
{
    if($EndUse=='')
	{
		$ErrEdit = 'Select End use';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Select End use";
	
	}
	 else if($ProductSegment=='')
	{
		$ErrEdit = 'Enter Product Segment';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Product Segment";
	
	}
	else if($ProductCode=='')
	{
		$ErrEdit = 'Enter Product Code';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Product Code";
	}
	else if($SegmentCount<=0)
	{
		$ErrEdit = 'Invalid Product Segment';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Invalid Product Segment";
	}
	else if($ProductCodeCount<=0)
	{
		$ErrEdit = 'Invalid Product Code';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Invalid Product Code";
	}
	else if($PriceList=='')
	{
		$ErrEdit = 'Select Price List';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Select Price List";
	}
	else if($Quantity=='' || $Quantity<=0)
	{
		$ErrEdit = 'Enter Quantity';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Valid Quantity";
	}   
    else if($RateType=='')
	{
		$ErrAdd = 'Select Rate Type';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Select Rate Type";
	}
	else if($Rate=='')
	{
		$ErrEdit = 'Enter Rate';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Enter Rate";
	}
	else if($ChildCount>0)
	{
		$ErrEdit = 'Product Code with same Rate Already Entered';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Product Code with same Rate Already Entered";
	}
	else if($HeaderCompanyRecID!=$MasterCompanyRecID)
	{
	    $ErrEdit = 'Product Company does not match with PO Header Company';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Product Company does not match with PO Header Company";
	}
    
     $UniquenessCheck	= checkTDuplicate('purchaseorderchild','POHeaderRecID','EndUseRecID','ProductPacksizeRecID',$PurchaseOrderRecID,$EndUseRecID,$PackSizeRecID,'RecID',$VRecID);
			
    if($UniquenessCheck==TRUE )
    {
        $ErrEdit = "Product code is already selected for Particular End Use.";
        $valid=0;
    }
	
	if($GSTPer==0 || $GSTPer=='')
	{
		$GSTAmt=0;
	}
	
	if($ErrEdit=='')
	{
		try
		{
			$UpdateRecord = $pdo->prepare("UPDATE purchaseorderchild SET ProductSegmentRecID=:ProductSegment,ProductRecID=:Product,ProductPacksizeRecID=:Packsize,ListPrice=:ListPrice,
													Quantity=:Quantity,DiscountPercentage=:DiscountPer,Rate=:Rate,GSTPercentage=:GSTPer,
													RateInclusiveGST=:RateInclusiveOfGST,Amount=:Amount,Remark=:Remark,GSTAmount=:GSTAmt,DiscountAmount=:DiscountAmt,
													PriceListRecID=:PriceList,EndUseRecID=:EndUse,RateTypeRecID=:RateType
													 WHERE RecID=:key ");
		 															
			$UpdateRecord->bindValue('key',$VRecID);
			$UpdateRecord->bindValue('ProductSegment',$ProductSegmentRecID);   
			$UpdateRecord->bindValue('Product',$Product);
			$UpdateRecord->bindValue('Packsize',$PackSizeRecID);
			$UpdateRecord->bindValue('ListPrice',$ListPrice);
			$UpdateRecord->bindValue('Quantity',$Quantity);
			$UpdateRecord->bindValue('DiscountPer',$DiscountPer);
			$UpdateRecord->bindValue('Rate',$Rate);
			$UpdateRecord->bindValue('GSTPer',$GSTPer);
			$UpdateRecord->bindValue('RateInclusiveOfGST',$RateInclusiveOfGST);
			$UpdateRecord->bindValue('Amount',$Amount);
			$UpdateRecord->bindValue('Remark',$Remark);
			$UpdateRecord->bindValue('DiscountAmt',$DiscountAmt);
			$UpdateRecord->bindValue('GSTAmt',$GSTAmt);	
			$UpdateRecord->bindValue('PriceList',$PriceList);
            $UpdateRecord->bindValue('EndUse',$EndUse);
            $UpdateRecord->bindValue('RateType',$RateType);
			$UpdateRecord->execute();
		
		
			
			$data['status']	= "Success";
			$data['message']= "Record updated successfully.";
		}
		catch (Exception $e)
		{
			$data['status']	= "Error";
			$data['message']= $e->getMessage();
		}
	}
}


$arrData[] = $data;   
echo (json_encode($arrData));

$pdo 	= Database::disconnect();
?>