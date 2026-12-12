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


//------------------------------------------------------------------------------------------------------------------------------


	
if($Vmode=='SameCustomer')
{
	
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
	    $ErrAdd = 'Product Company does not match with PO Header Company';
		$data['PORecID']	='';
		$data['status'] = "Error";
        $data['message']= "Product Company does not match with PO Header Company";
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