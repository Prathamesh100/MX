<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description
--------------------------------------------------------------------------------------------------------------------------------------------*/
$TruncateErrTableQry = "DELETE FROM product_error WHERE UserRecID=$LoggedInUser";
$TET = $pdo->prepare($TruncateErrTableQry);
$TET->execute();

$TruncateErr1TableQry = "DELETE FROM product_tmp WHERE UserRecID=$LoggedInUser";
$TET1 = $pdo->prepare($TruncateErr1TableQry);
$TET1->execute();

$CSVDataArray=file($TMPFilePath);
$Count=0;
$ErrorLogArray=[];
foreach($CSVDataArray as $filearray)
{
	$Count++;
}
$CountRows = $Count-1; 

function InsertError($RowNo,$Error,$LoggedInUser)
{
	$pdo = Database::connect();
	$InsertError = "INSERT INTO product_error(RowNo,Error,UserRecID)
						VALUES(:RowNo,:Error,:UserRecID)";
	$IE = $pdo->prepare($InsertError);
	$IE->bindValue('RowNo',$RowNo);
	$IE->bindValue('Error',$Error);
	$IE->bindValue('UserRecID',$LoggedInUser);
	$IE->execute();
}

function DownloadErrorFile($LoggedInUser)
{
	$pdo = Database::connect();
	$SelectError = "SELECT RowNo AS 'ROW NO.',Error AS 'ERROR'
						FROM product_error WHERE UserRecID=$LoggedInUser";
	$SE = $pdo->prepare($SelectError);
	$SE->execute();
	
	$SelectErrorCount = "SELECT Count(*) AS ErrorCount FROM product_error WHERE UserRecID=$LoggedInUser";
	$SErr = $pdo->prepare($SelectErrorCount);
	$SErr->execute();
	
	$SErrDS	= $SErr->fetch();
	$SErowCount 	= $SErrDS['ErrorCount'];
	$SEcolumnCount 	= 2;
	
	$output='';
	$output.=',';
	$output.="ERROR LOG";
	$output.="\n\n";
	
	// Get The Field Name
	$output .="SR.NO.,";
	for ($i = 0; $i < $SEcolumnCount; $i++)
	{
		$heading = $SE->getColumnMeta($i);
		$output .= '"'.$heading['name'].'",';
	}
	$output .="\n";
	
	// Get Records from the table
	for($j=0; $j<$SErowCount; $j++)
	{
		$output.=($j+1).",";
		$row = $SE->fetch();												   										   
		for ($i = 0; $i < $SEcolumnCount; $i++) 
		{
			if(($i==0) && ($row["$i"]==0))//row no
			{
				$output .=' - ,';
			}
			else
			{
				$output .='"'.$row["$i"].'",';
			}	
		}
		$output .="\n";	
	}
	
	$datetime=date("Y-m-d His");	
	//Generate CSV file											 
	$filename = "Product_Error_Log".$datetime.".csv";
	file_put_contents("../../UPLOADS/Product/ERROR_LOGS/" . $filename,$output);
	$FilePath1='../../UPLOADS/Product/ERROR_LOGS/'.$filename;
	header("Location:$FilePath1");
	unlink($TMPFilePath);
}

$CheckOtherErr = 1;
$EachLine 	= $CSVDataArray[0];
$Arr		= explode(",",$EachLine);
$numcols 	= count($Arr); //Header Row

if($numcols!=8)
{
	$CheckOtherErr 			= 0;
	$RowNo 					= '-';
	$Error 					= 'Invalid No. Of Columns';
	InsertError($RowNo,$Error,$LoggedInUser);
	
	DownloadErrorFile($LoggedInUser);
}


if($CheckOtherErr==1)
{
	foreach($CSVDataArray as $EachLine)//Check this before adding or deleting columns in csv file.
	{ 
		list($ProductName[],$ProductSegment[],$ProductCode[],$PackSize[],$UnitSize[],$UnitOfMeasure[],$ListPrice[],$UnitSaleAllowed[]) = explode(",",$EachLine);
	}

	
	if(strtoupper(trim($ProductName[0]))!=strtoupper('ProductName') || strtoupper(trim($ProductSegment[0]))!=strtoupper('ProductSegment') || strtoupper(trim($ProductCode[0]))!=strtoupper('ProductCode') || strtoupper(trim($PackSize[0]))!=strtoupper('PackSize') || strtoupper(trim($UnitSize[0]))!=strtoupper('UnitSize') || strtoupper(trim($UnitOfMeasure[0]))!=strtoupper('UnitOfMeasure') || strtoupper(trim($ListPrice[0]))!=strtoupper('ListPrice') || strtoupper(trim($UnitSaleAllowed[0]))!=strtoupper('UnitSaleAllowed'))
	{
		$RowNo 					= '1';
		$Error 					= 'Invalid Column Header';
		InsertError($RowNo,$Error,$LoggedInUser);
	}
	
	
	//Less than 2 rows present
	if($CountRows<1)
	{
		$RowNo 					= '0';
		$Error 					= 'No Records Present';
		InsertError($RowNo,$Error,$LoggedInUser);
	}
}

//*************************************************************
//Check for errors
$CheckErrors = "SELECT COUNT(*) AS CountErr FROM product_error WHERE UserRecID=$LoggedInUser";
$CE = $pdo->prepare($CheckErrors);
$CE->execute();
$CEDS		= $CE->fetch();
$CECount 	= $CEDS['CountErr'];

if($CECount>0)//1st If start
{
	DownloadErrorFile($LoggedInUser);
}
else //1st else If
{
	//CSV data is correct. 
	$TruncateErrTableQry = "DELETE FROM product_error WHERE UserRecID=$LoggedInUser";
	$TET = $pdo->prepare($TruncateErrTableQry);
	$TET->execute();
	
	//Insert data into dummy table for validations
	$csv_file = $TMPFilePath;
	
	$CsvFilepath = $filelocation.$NextPgUpPath;
	$UploadDataQueryTxt = "SET @position :=1; 
						   LOAD DATA INFILE '$CsvFilepath' INTO TABLE product_tmp		
							   FIELDS TERMINATED BY ',' 
							   OPTIONALLY ENCLOSED BY '\"'
							   LINES TERMINATED BY '\r\n' 							   
							   IGNORE 1 LINES(ProductName,ProductSegment,ProductCode,PackSize,UnitSize,UOM,ListPrice,UnitSaleAllowed)
							   SET RowNo=(@position := @position + 1),CSVFilePath=:FilePath,UserRecID=:UserRecID";
	
			
	$seq = $pdo->prepare($UploadDataQueryTxt);
	$seq->bindValue('FilePath',$NextPgUpPath);
	$seq->bindValue('UserRecID',$LoggedInUser);
	$seq->execute();
	$seq->closeCursor();
	
	//trim all column values
	$UpdateTrimProductName	= $pdo->prepare("UPDATE product_tmp dt
												SET dt.ProductName=LTRIM(RTRIM(dt.ProductName)) WHERE dt.RecID!=-1");
	$UpdateTrimProductName->execute();
	
	$UpdateTrimProductCode	= $pdo->prepare("UPDATE product_tmp dt
												SET dt.ProductCode=LTRIM(RTRIM(dt.ProductCode)) WHERE dt.RecID!=-1");
	$UpdateTrimProductCode->execute();
	
	$UpdateTrimProductSeg	= $pdo->prepare("UPDATE product_tmp dt
												SET dt.ProductSegment=LTRIM(RTRIM(dt.ProductSegment)) WHERE dt.RecID!=-1");
	$UpdateTrimProductSeg->execute();
	
	$UpdateTrimUOM	= $pdo->prepare("UPDATE product_tmp dt
												SET dt.UOM=LTRIM(RTRIM(dt.UOM)) WHERE dt.RecID!=-1");
	$UpdateTrimUOM->execute();
	
	
	
	//Update UOM RecID in Tmp table
	$UpdateUOMRecIDInTmp	= $pdo->prepare("UPDATE product_tmp dt
												INNER JOIN
												(
													SELECT RecID,UnitOfMeasure FROM uom
												) X ON X.UnitOfMeasure=dt.UOM
												SET dt.UOMRecID=X.RecID");
	$UpdateUOMRecIDInTmp->execute();
	
	/*
	$UpdateProductSegRecIDInTmp	= $pdo->prepare("UPDATE product_tmp dt
												INNER JOIN
												(
													SELECT RecID,ProductSegment FROM productsegment
												) X ON X.ProductSegment=dt.ProductSegment
												SET dt.ProductSegmentRecID=X.RecID");
	$UpdateProductSegRecIDInTmp->execute();
	
	
	
	$UpdateProductRecIDInTmp	= $pdo->prepare("UPDATE product_tmp dt
												INNER JOIN
												(
													SELECT RecID,ProductName FROM product
												) X ON X.ProductName=dt.ProductName
												SET dt.ProductRecID=X.RecID");
	$UpdateProductRecIDInTmp->execute();
	*/
	
	
	
	//Check validations
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//1. Product Name
	//a) Cannot be blank
	$CheckProductNameIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Product Name is blank',UserRecID
													FROM product_tmp
													WHERE ProductName='' AND UserRecID=$LoggedInUser ");
	$CheckProductNameIfBlank->execute();
	
	//b) Alpha numeric and Special char
	/*$CheckProductNameInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets, numbers and (-+/*\><:.()) characters allowed in Product Name',UserRecID
													FROM product_tmp
													WHERE ProductName!='' AND UserRecID=$LoggedInUser AND ProductName NOT REGEXP '^[a-zA-Z0-9 --+/*\><:.()]*$'");
	$CheckProductNameInputChar->execute();*/
	
	
	// c) Duplicate Product name
	/*$DuplicateProductName = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT RowNo,'Invalid Product Name',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser AND RTRIM(LTRIM(ProductName)) IN (SELECT ProductName 
											FROM product)");																							
	$DuplicateProductName->execute();*/
	
/*	//d) Duplicate Product Name
	$DuplicateProductName1 = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT MAX(RowNo),'Record already present for Product Name',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser
											GROUP BY ProductName
											HAVING COUNT(*) > 1");																
	$DuplicateProductName1->execute();*/
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//2. Product Group
	//a) Cannot be blank
	/*$CheckProductGroupIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Product Group is blank',UserRecID
													FROM product_tmp
													WHERE ProductGroup='' AND UserRecID=$LoggedInUser");
	$CheckProductGroupIfBlank->execute();
	*/
	//b) Alphabets
	/*$CheckProductGroupInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets allowed in Product Group',UserRecID
													FROM product_tmp
													WHERE ProductGroup!='' AND UserRecID=$LoggedInUser AND ProductGroup NOT REGEXP '^[a-zA-Z ]*$'");
	$CheckProductGroupInputChar->execute();
	*/
	//c) Valid
	/*$CheckProductGroupIfValid = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Product Group',UserRecID
													FROM product_tmp
													WHERE ProductGroup!='' AND UserRecID=$LoggedInUser AND ProductGroup NOT IN(SELECT ProductGroup FROM product_group)");
	$CheckProductGroupIfValid->execute();
*/
//------------------------------------------------------------------------------------------------------------------------------------------------------------------

	//3. Product Segment
	//a) Cannot be blank
	$CheckProductCodeIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Product Segment is blank',UserRecID
													FROM product_tmp
													WHERE ProductSegment='' AND UserRecID=$LoggedInUser");
	$CheckProductCodeIfBlank->execute();
	
	//b) Alpha numeric, special char(
	/*$CheckProductCodeInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets allowed in Product Segment',UserRecID
													FROM product_tmp
													WHERE ProductSegment!='' AND ProductSegment NOT REGEXP '^[a-zA-Z]*$'");
	$CheckProductCodeInputChar->execute();*/
	
	//c) Valid
	$CheckProductSegmentIfValid = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Product Segment',UserRecID
													FROM product_tmp
													WHERE ProductSegment!='' AND UserRecID=$LoggedInUser 
													AND LTRIM(RTRIM(ProductSegment)) NOT IN(SELECT ProductSegment FROM productsegment)");
	$CheckProductSegmentIfValid->execute();
	
//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//4. Product Code
	//a) Cannot be blank
	$CheckProductCodeIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Product Code is blank',UserRecID
													FROM product_tmp
													WHERE ProductCode='' AND UserRecID=$LoggedInUser");
	$CheckProductCodeIfBlank->execute();
	
	//b) Alpha numeric, special char(
	/*$CheckProductCodeInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets, numbers and (+-/\) characters allowed in Product Code',UserRecID
													FROM product_tmp
													WHERE ProductCode!='' AND UserRecID=$LoggedInUser AND ProductCode NOT REGEXP '^[a-zA-Z0-9+--\/]*$'");
	$CheckProductCodeInputChar->execute();
	*/
	
	// c) Duplicate Product Code
	$DuplicateProductCode = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT RowNo,'Invalid Product Code',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser AND (RTRIM(LTRIM(ProductCode)) IN (SELECT ProductCode 
											FROM product_packsize_ch WHERE Active=1) OR RTRIM(LTRIM(ProductCode)) IN (SELECT AliasProductCode 
											FROM product_packsize_ch WHERE Active=1))");														
									
	$DuplicateProductCode->execute();
	
	
	
	
	$DuplicateProductCode1 = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT MAX(RowNo),'Record already present for Product Code',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser
											GROUP BY ProductCode
											HAVING COUNT(*) > 1");																
	$DuplicateProductCode1->execute();
		
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//5. Product PackSize
	//a) Cannot be blank
	$CheckProductPackSizeIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Product PackSize is blank',UserRecID
													FROM product_tmp
													WHERE PackSize='' AND UserRecID=$LoggedInUser");
	$CheckProductPackSizeIfBlank->execute();
	
	//b) Alpha numeric, special char(
	/*$CheckProductPackSizeInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets and numbers allowed in Product Packsize',UserRecID
													FROM product_tmp
													WHERE PackSize!='' AND UserRecID=$LoggedInUser AND PackSize NOT REGEXP '^[a-zA-Z0-9]*$'");
	$CheckProductPackSizeInputChar->execute();*/
	
	
	// c) Duplicate Product PackSize
	$DuplicateProductPS = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT RowNo,'Invalid Product PackSize',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser AND RTRIM(LTRIM(PackSize)) NOT IN (SELECT PackSize 
											FROM pack_size)");														
									
	$DuplicateProductPS->execute();
	
    
    // d) Duplicate Product PackSize
	$DuplicateProductPS = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT RowNo,'Duplicate Product PackSize',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser AND RTRIM(LTRIM(PackSize)) NOT IN (SELECT PackSize 
											FROM pack_size)");														
									
	$DuplicateProductPS->execute();
	

											
/////==================================================
	$CheckUnitSizeIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Unit Size is blank',UserRecID
													FROM product_tmp
													WHERE UnitSize='' AND UserRecID=$LoggedInUser");
	$CheckUnitSizeIfBlank->execute();											
	/*										
	$CheckUnitSizeInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
											SELECT RowNo,'Only numbers allowed in Unit Size',UserRecID
											FROM product_tmp
											WHERE UnitSize!='' AND UnitSize NOT REGEXP '^[0-9.]*$'");
	$CheckUnitSizeInputChar->execute();	
	*/
	$DuplicateUnitSize = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT RowNo,'Invalid Product Unit Size',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser AND RTRIM(LTRIM(UnitSize)) NOT IN (SELECT UnitSize 
											FROM pack_size)");																							
	$DuplicateUnitSize->execute();
//======================================================================================

	$CheckUnitofmeasureIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Unit of Measure is blank',UserRecID
													FROM product_tmp
													WHERE UOM='' AND UserRecID=$LoggedInUser");
	$CheckUnitofmeasureIfBlank->execute();		
	
					
	$CheckUnitOfMeasureInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets allowed in Unit Of Measure',UserRecID
													FROM product_tmp
													WHERE UOM!='' AND UserRecID=$LoggedInUser AND UOM NOT REGEXP '^[a-zA-Z]*$'");
	$CheckUnitOfMeasureInputChar->execute();
	
	$DuplicateUnitOfMeasure = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
										SELECT RowNo,'Invalid Unit Of Measure',UserRecID
											FROM product_tmp
											WHERE UserRecID=$LoggedInUser AND RTRIM(LTRIM(UOM)) NOT IN (SELECT UnitOfMeasure 
											FROM uom)");																							
	$DuplicateUnitOfMeasure->execute();										
											//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//5. NR
	//a) Cannot be blank
	$CheckNRIfBlank = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
											SELECT RowNo,'List Price is blank',UserRecID
											FROM product_tmp
											WHERE ListPrice=''");
	$CheckNRIfBlank->execute();
	
	//b) decimal numbers
	$CheckNRInputChar = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
											SELECT RowNo,'Only numbers allowed in List Price',UserRecID
											FROM product_tmp
											WHERE ListPrice!='' AND ListPrice NOT REGEXP '^[0-9.]*$'");
	$CheckNRInputChar->execute();
	
	//c) valid number
	$CheckNRIfValidNumber = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
												SELECT RowNo,'Invalid List Price',UserRecID
												FROM product_tmp
												WHERE ListPrice!='' AND (LENGTH(ListPrice)-LENGTH(REPLACE(ListPrice,'.','')))>1");
	
	//d) Number greater than zero
	$CheckNRIfGreaterDnZero = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'List Price should be greater than zero',UserRecID
													FROM product_tmp
													WHERE ListPrice!='' AND ListPrice<=0");
	$CheckNRIfGreaterDnZero->execute();
	
	
	//check combination of Packsize,UnitSize and UOMRecID and update PackSizeRecID
	$UpdatePackSizeRecIDInTmp	= $pdo->prepare("UPDATE product_tmp dt
												INNER JOIN
												(
													SELECT RecID,PackSize,UnitSize,UOMRecID FROM pack_size
												) X ON X.PackSize=dt.PackSize
												AND X.UnitSize=dt.UnitSize
												AND X.UOMRecID=dt.UOMRecID
												SET dt.PackSizeRecID=X.RecID");
	$UpdatePackSizeRecIDInTmp->execute();
	
	$CheckSetPackSizeRecID = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Packsize,UnitSize and Unit Of measure Combination',UserRecID
													FROM product_tmp
													WHERE PackSizeRecID=0 ");
	$CheckSetPackSizeRecID->execute();
	
	
	
	
	//product , packsize , product segment uniqueness check
	/*$UpdatePackSizeRecIDInTmp	= $pdo->prepare("UPDATE product_tmp dt
												INNER JOIN
												(
													SELECT ppc.RecID,ppc.ProductRecID,ppc.PacksizeRecID,p.ProductSegmentRecID 
													FROM product_packsize_ch ppc
													LEFT JOIN product p ON p.RecID=ppc.ProductRecID
												) X ON X.ProductRecID=dt.ProductRecID
												AND X.PacksizeRecID=dt.PacksizeRecID
												AND X.ProductSegmentRecID=dt.ProductSegmentRecID
												SET dt.PackSizeUnique=X.RecID");
	$UpdatePackSizeRecIDInTmp->execute();
	
	$CheckSetPackSizecombUnique = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Packsize,Product Name and Product Segment Combination',UserRecID
													FROM product_tmp
													WHERE PackSizeUnique=0 ");
	$CheckSetPackSizecombUnique->execute();
	*/
	
	
	//
	$CheckProductNamePacksizeRecIDUniqueinTmp = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
															SELECT RowNo,'Duplicate Packsize,Product Name Combination',UserRecID
															FROM product_tmp
															WHERE UserRecID=$LoggedInUser
															GROUP BY ProductName,PackSizeRecID  HAVING COUNT(*)>1");
	$CheckProductNamePacksizeRecIDUniqueinTmp->execute();
	
	
	$CheckProductNamePacksizeRecIDUniqueinMainTable = $pdo->prepare("INSERT INTO product_error(RowNo,Error,UserRecID)
																	SELECT '-','Duplicate Packsize,Product Name Combination','-'
																	FROM product_packsize_ch ppc
																	LEFT JOIN product p ON p.RecID=ppc.ProductRecID
																	GROUP BY p.ProductName,ppc.PacksizeRecID  HAVING COUNT(*)>1");
	$CheckProductNamePacksizeRecIDUniqueinMainTable->execute();
		//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	
	//Check if any error exist
	
	$CheckErrors = "SELECT COUNT(*) AS CountErr FROM product_error WHERE UserRecID=$LoggedInUser";
	$CE = $pdo->prepare($CheckErrors);
	$CE->execute();
	$CEDS		= $CE->fetch();
	$CECount 	= $CEDS['CountErr'];
	
	if($CECount>0)//1st If start
	{
		DownloadErrorFile($LoggedInUser);
	}
	else 
	{

        //Insert record in table		
                
        //1. Insert into product 
				$InsertProductMain = $pdo->prepare("INSERT INTO product(ProductName,ProductSegmentRecID)
													SELECT DISTINCT ProductName , ps.RecID  AS PSRecID
                                                    FROM product_tmp 
                                                    LEFT JOIN productsegment ps ON ps.ProductSegment= product_tmp.ProductSegment
                                                    WHERE UserRecID=:LoggedInUser 
                                                    AND ProductName NOT IN (SELECT ProductName FROM product)");
				$InsertProductMain->bindValue('LoggedInUser',$LoggedInUser);
				
				
				$InsertProductMain->execute();
				
				//$ProductRecID = $pdo->lastInsertId();
                
           //1. Insert into product ch table     
		   
		   $Active=1;
                $InsertProductPackSizeMain = $pdo->prepare("INSERT INTO product_packsize_ch(ProductRecID,PackSizeRecID,ProductCode,AliasProductCode,ListPrice,Active,UnitSaleAllowed,UOMRecID) 
													SELECT p.RecID,PackSizeRecID,ProductCode,ProductCode,ListPrice,:Active,UnitSaleAllowed,UOMRecID
                                                    FROM product_tmp et 
                                                    LEFT JOIN product p ON p.ProductName=et.ProductName
                                                    WHERE UserRecID=:LoggedInUser");
                                                   
				$InsertProductPackSizeMain->bindValue('LoggedInUser',$LoggedInUser);
				$InsertProductPackSizeMain->bindValue('Active',$Active);
				$InsertProductPackSizeMain->execute();
                

			header("Location:ProductUploadSuccess.php");
	}
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
}//Else of 1st If End

?>