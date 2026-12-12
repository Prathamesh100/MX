<?php

include '../../common/global.php';

$data 	= array();
$arrItem = array();
$arrData=array();
/**********************************fetch data*********************************************/
$TableRecID         =$_POST['RecID']; // get mode
$TableName          =$_POST['TableName']; // get RSRecID
//$NRval              =$_POST['NRval']; // get NR
$Qtyval             =$_POST['Qtyval']; // get Qty
$PackSize           =$_POST['Packsizeval'];
$field              =$_POST['Field'];
$SaveCh             =$_POST['SaveCH'];// if save button is clicked.


/****************************************************************************************************************/

$pdo 	= Database::connect();
$data= array();
$arrItem=array();

/*if($NRval=='')
$NRval=0;
*/
if($TableName==2)
	$TableName='retail_sale_ch';
else if($TableName==1)
	$TableName='retail_sale_ch_temp';

if($field==1)
	$field='NR';
else if($field==2)
	$field='Qty';
else if($field==3)
    $field='packsize';


$validRecord=0;
$SuccessfullUpdate=0; 
$CalculateAmt=0;


if($TableName=='retail_sale_ch' && $Qtyval<=0)
{
	$data['status']="Error";
	$data['message']="Qty should be greater than zero";
}
/*else if($TableName=='retail_sale_ch' && $NRval<=0)
{
	$data['status']="Error";
	$data['message']="NR should be greater than zero";
}*/
else if($TableName=='retail_sale_ch' && $PackSize<=0)
{
	$data['status']="Error";
	$data['message']="Packsize should be greater than zero";
}
else
{

     $selectOrgAmount=$pdo->prepare("SELECT ps.PackSize,p.Rate 
            FROM product_packsize_ch psc
            LEFT JOIN pack_size ps ON psc.PacksizeRecID =ps.RecID
			LEFT JOIN primarysale p ON p.ProductPacksizeRecID=psc.RecID
            LEFT JOIN $TableName rsc ON psc.RecID=rsc.ProductPacksizeRecID
            WHERE rsc.RecID=:retailsalechildid");
            $selectOrgAmount->bindValue('retailsalechildid',$TableRecID);
            $selectOrgAmount->execute();
            $selectOrgAmountDS=$selectOrgAmount->fetchAll();
            $orgPackSize=$selectOrgAmountDS[0]['PackSize'];
            $OrgListPrice=$selectOrgAmountDS[0]['Rate'];
    if($SaveCh==2)
    {
        $PackSize=$orgPackSize;
    }
    
    if($PackSize>$orgPackSize)
	{
	$data['status']="Error";
	$data['message']="Packsize should be greater than Original Packsize Defined in product master";
	}
    else
	{
  //fetch posted Qtysold and ps packsizeqty
        $checkPSQty=$pdo->prepare("SELECT ps.PackSizeQty, ps.QuantitySold,ps.InvoiceNo,ps.ProductPacksizeRecID,	tmp.RetailSaleHdRecID,ps.RecID as PrimarySaleRecID
                    FROM $TableName tmp
                    LEFT JOIN primarysale ps ON tmp.PrimarySaleRecID=ps.RecID
                    WHERE tmp.RecID=:RStmpRecID");
        $checkPSQty->bindValue('RStmpRecID',$TableRecID);
        $checkPSQty->execute();
        $checkPSQtyDS=$checkPSQty->fetchAll(PDO::FETCH_ASSOC);

        $psPackSizeQty          = $checkPSQtyDS[0]['PackSizeQty'];
        $psQuantitySold         = $checkPSQtyDS[0]['QuantitySold'];
        $psInvoiceNo            = $checkPSQtyDS[0]['InvoiceNo'];
        $psProductPacksizeRecID = $checkPSQtyDS[0]['ProductPacksizeRecID'];
        $psRetailSaleHdRecID    = $checkPSQtyDS[0]['RetailSaleHdRecID'];
		$PrimarySaleRecID	    = $checkPSQtyDS[0]['PrimarySaleRecID'];
 /******add this in above qry******/  
// 
 //
 /******add this in above qry******/  
    
    //non posted qty child
    $checknonpostedQtyQry="SELECT SUM(ch.Quantity*ch.PackSize) AS NonpostedQty
                    FROM retail_sale_ch ch
                    LEFT JOIN retail_sale_header h ON ch.RetailSaleHDRecID=h.RecID
					LEFT JOIN primarysale ps ON ps.RecID=ch.PrimarySaleRecID	
                    WHERE h.Post=0  AND ch.InvoiceNo=:invoiceno AND ch.ProductPacksizeRecID=:ppRecID AND ps.RecID=:PrimarySaleRecID ";
		/****add this in abv qry**/
		//		
	// 
	//	
    if($TableName=='retail_sale_ch')
    {
         $checknonpostedQtyQry.=" AND ch.RecID!=:childRecID";
    }
        $checknonPSQty=$pdo->prepare($checknonpostedQtyQry);//AND h.RecID!=:headerRecID
       // $checknonPSQty->bindValue('headerRecID',$psRetailSaleHdRecID);
        $checknonPSQty->bindValue('invoiceno',$psInvoiceNo);
        $checknonPSQty->bindValue('ppRecID',$psProductPacksizeRecID);
		$checknonPSQty->bindValue('PrimarySaleRecID',$PrimarySaleRecID);
	
     if($TableName=='retail_sale_ch')
    {
        $checknonPSQty->bindValue('childRecID',$TableRecID);
     }
        $checknonPSQty->execute();
        $checknonPSQtyDS=$checknonPSQty->fetchAll(PDO::FETCH_ASSOC);
        $psnonpostedQty=$checknonPSQtyDS[0]['NonpostedQty'];
	
	
	//non posted qty temp
	$psnonpostedQtyTemp=0;
	 if($TableName=='retail_sale_ch_temp')
	 {
	 $checknonpostedQtyTempQry="SELECT SUM(Quantity*PackSize) AS NonpostedQtyTemp
                    FROM retail_sale_ch_temp ch
                    LEFT JOIN retail_sale_header h ON ch.RetailSaleHdRecID=h.RecID
                    WHERE h.Post=0  AND ch.InvoiceNo=:invoiceno AND ch.ProductPacksizeRecID=:ppRecID AND ch.RecID!=:TableRecID";
	 $checknonPSQtyTemp=$pdo->prepare($checknonpostedQtyTempQry);
	 $checknonPSQtyTemp->bindValue('invoiceno',$psInvoiceNo);
     $checknonPSQtyTemp->bindValue('ppRecID',$psProductPacksizeRecID);
	 $checknonPSQtyTemp->bindValue('TableRecID',$TableRecID);
	 $checknonPSQtyTemp->execute();
     $checknonPSQtyTempDS=$checknonPSQtyTemp->fetchAll(PDO::FETCH_ASSOC);
     $psnonpostedQtyTemp=$checknonPSQtyTempDS[0]['NonpostedQtyTemp'];
     
	 
	 }
	
	
	
    $totalQty=$psQuantitySold +$psnonpostedQty+$psnonpostedQtyTemp;
    $currentQty=$Qtyval*$PackSize;
    
    if(($totalQty+$currentQty)>$psPackSizeQty)
    {
       $data['status']="Error";
	   $data['message']="Packsize should not be greater than Qty*packsize uploaded in primary sale."; 
	   $validRecord=0;
    }
    else
    {
    
//**********
	/*//1. check if NR is greater than MRP first. if yes throw error. else continue
	$CheckMRP        = $pdo->prepare("SELECT count(p.RecID) as COUNT
											FROM ".$TableName." rsct
											LEFT JOIN product_packsize_ch p ON rsct.ProductPacksizeRecID=p.RecID
											WHERE rsct.RecID=$TableRecID and p.ListPrice < $NRval ");
	
	
	$CheckMRP->execute();
	$CheckMRPArr	= $CheckMRP->fetchAll(PDO::FETCH_ASSOC);
	foreach($CheckMRPArr as $sst)
	{
		$MRPCount			= $sst['COUNT'];
	}	
	
	if($MRPCount>0)
	{
		$data['status']="Error";
		$data['message']="NR cannot be greater than List Price of the Product";
	}
	else
	{
		$validRecord=1;      
	}
	*/
	
	$validRecord=1;    
    }
	//2. If NR is less than or equal to MRP in master then save record in child/temp table.
	if($validRecord==1)
	{
		if($TableName=='retail_sale_ch_temp')
		{
			try
			{
				$UpdateTmp = "UPDATE retail_sale_ch_temp SET UpdatedInChild=0, Quantity=:Quantity ,PackSize=:PackSize, IsValid=1
				WHERE RecID=:RecID ";           
				$UpdateTmpQ = $pdo->prepare($UpdateTmp);
				$UpdateTmpQ->bindValue('RecID',$TableRecID);
				$UpdateTmpQ->bindValue('Quantity',$Qtyval);
				//$UpdateTmpQ->bindValue('NR',$NRval);
                $UpdateTmpQ->bindValue('PackSize',$PackSize);
				$UpdateTmpQ->execute();
				$SuccessfullUpdate=1;
			}//try block ends here
			catch(Exception $e)
			{
				$data['status']="Error";
				$data['message']="Something went wrong! ";
				$SuccessfullUpdate=0;
			}
		}//if temp table
		else if($TableName=='retail_sale_ch')//if child table
		{
			if($SaveCh==1)
			{
				try
				{
					$UpdateRecord = $pdo->prepare("UPDATE retail_sale_ch SET Quantity=:Quantity,PackSize=:PackSize,LastEditedByUserRecID=:LastEditedByUserRecID
					WHERE RecID=:RecID");
					$UpdateRecord->bindValue('RecID',$TableRecID);
					$UpdateRecord->bindValue('Quantity',$Qtyval);
					//$UpdateRecord->bindValue('NR',$NRval);
                    $UpdateRecord->bindValue('PackSize',$PackSize);
					$UpdateRecord->bindValue('LastEditedByUserRecID',$LoggedInUser);
					$UpdateRecord->execute();
				
				
					/* $UpdateTmpRecord = $pdo->prepare("UPDATE retail_sale_ch_temp SET Quantity=:Quantity,NR=:NR
					WHERE RetailSaleChildRecID=:RecID");
					$UpdateTmpRecord->bindValue('RecID',$TableRecID);
					$UpdateTmpRecord->bindValue('Quantity',$Qtyval);
					$UpdateTmpRecord->bindValue('NR',$NRval);
					
					$UpdateTmpRecord->execute();*/
					$SuccessfullUpdate=1;
				}
				catch(Exception $e)
				{
					$data['status']="Error";
					$data['message']="Something went wrong!";
					$SuccessfullUpdate=0;
				}
			}
			else
			{
				$SuccessfullUpdate=0;
				$CalculateAmt=1;
			}
		}
	
		if($SuccessfullUpdate==1)//if data updated successfully
		{
			try
			{
				$SelectAmountTxt = "SELECT PackSize,Amount,NR FROM ".$TableName." WHERE RecID=:tmprecid ";
				$SelectAmount = $pdo->prepare($SelectAmountTxt);
				$SelectAmount->bindValue('tmprecid',$TableRecID);
				
				$SelectAmount->execute();
				$SelectAmountArr	= $SelectAmount->fetchAll(PDO::FETCH_ASSOC);
				foreach($SelectAmountArr as $amt)
				{
					/* $data				= $amt['Amount'];
					$arrCus = $data;*/
					$data['status']="Success";
					$data['message']="Record Updated Successfully.";
					$data['amount']=$amt['Amount'];
                    $data['NR']=$amt['NR'];
                    $data['packsize']=$amt['PackSize'];
					$SuccessfullUpdate=1;
				}	
			}
			catch(Exception $e)
			{
				$data['status']="Error";
				$data['message']="Something went wrong! ";
				$SuccessfullUpdate=0;
			}
		}
		if($CalculateAmt==1)
		{
            
           
            
            if($Qtyval==1)
            {
                $NewNR=round(($OrgListPrice/$orgPackSize)*$PackSize,2);
                $NewPacksize=$PackSize;
            }
            else if($Qtyval>1)
            {
                $NewNR=$OrgListPrice;
                $NewPacksize=$orgPackSize;
            }
                
            
			$data['status']="Success";
			$data['message']="Record Updated Successfully.";
            $data['NR']=$NewNR;
            $data['packsize']=$NewPacksize;
            $data['amount']=round($NewNR * $Qtyval ,2);
		
		}
	}
    else if ($validRecord==0)
    {
        if($TableName=='retail_sale_ch_temp')
		{
			try
			{
				$UpdateTmp = "UPDATE retail_sale_ch_temp SET IsValid=0
				WHERE RecID=:RecID ";           
				$UpdateTmpQ = $pdo->prepare($UpdateTmp);
				$UpdateTmpQ->bindValue('RecID',$TableRecID);
				$UpdateTmpQ->execute();
				$SuccessfullUpdate=1;
			}//try block ends here
			catch(Exception $e)
			{
				$data['status']="Error";
				$data['message']="Something went wrong! ";
				$SuccessfullUpdate=0;
			}
		}//if temp table
        
    }
//***********
	}

}


$arrItem[] = $data;
echo (json_encode($arrItem));



?>