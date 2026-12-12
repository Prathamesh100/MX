<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description
if  multiple records found for same invoice no , distributor, product ,  rate combination , sum the qty and save only 1 record in primary sale .
--------------------------------------------------------------------------------------------------------------------------------------------*/
error_reporting(E_ALL);
ini_set('display_errors', 1);
$TruncateErrTableQry = "TRUNCATE TABLE primary_sale_error";
$TET = $pdo->prepare($TruncateErrTableQry);
$TET->execute();

$TruncateErr1TableQry = "TRUNCATE TABLE primary_sale_temp";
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



function InsertError($RowNo,$ECode,$Error)
{
	$pdo = Database::connect();
	$InsertError = "INSERT INTO primary_sale_error(RowNo,RecID,Error)
					VALUES(:RowNo,:ECode,:Error)";
	$IE = $pdo->prepare($InsertError);
	$IE->bindValue('RowNo',$RowNo);
	$IE->bindValue('ECode',$ECode);
	$IE->bindValue('Error',$Error);
	$IE->execute();
}

function DownloadErrorFile()
{
	$pdo = Database::connect();
	$SelectError = "SELECT RowNo AS 'ROW NO.',RecID AS 'TempRecID',Error AS 'ERROR'
					FROM primary_sale_error";
	$SE = $pdo->prepare($SelectError);
	$SE->execute();
	
	$SelectErrorCount = "SELECT Count(*) AS ErrorCount 
							FROM primary_sale_error";
	$SErr = $pdo->prepare($SelectErrorCount);
	$SErr->execute();
	$SErrDS	= $SErr->fetch();
	$SErowCount 	= $SErrDS['ErrorCount'];
	$SEcolumnCount 	= 3;
	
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
	$filename = "Primary_Sale_Error_Log".$datetime.".csv";
	file_put_contents("../../UPLOADS/PrimarySale/ERROR_LOGS/" . $filename,$output);
	$FilePath1='../../UPLOADS/PrimarySale/ERROR_LOGS/'.$filename;
	header("Location:$FilePath1");
	unlink($TMPFilePath);
}

$CheckOtherErr = 1;

if($CheckOtherErr==1)
{
	foreach($CSVDataArray as $EachLine)//Check this before adding or deleting columns in csv file.
	{ 
	
		list($invoiceno[],$invoicedate[],$distributorcode[],$distributorname[],$productcode[],$mfgdate[],$expirydate[],$quantity[],$rate[],$category[])=explode(",",$EachLine);
	}

	//Invalid Column Header	
	if(strtoupper(trim($invoiceno[0]))!=strtoupper('InvoiceNo') || strtoupper(trim($invoicedate[0]))!=strtoupper('Invoice_Date (DD/MM/YYYY)') || strtoupper(trim($distributorcode[0]))!=strtoupper('Distributor_Code') || strtoupper(trim($distributorname[0]))!=strtoupper('Distributor_Name') || strtoupper(trim($productcode[0]))!=strtoupper('Product_Code') || strtoupper(trim($mfgdate[0]))!=strtoupper('Mfg_Date (DD/MM/YYYY)') || strtoupper(trim($expirydate[0]))!=strtoupper('Expiry_Date (DD/MM/YYYY)') || strtoupper(trim($quantity[0]))!=strtoupper('Quantity') || strtoupper(trim($rate[0]))!=strtoupper('Rate') || strtoupper(trim($category[0]))!=strtoupper('Category'))
	{
		$RowNo 		= '1';
		$ECode		= '-';
		$Error 		= 'Invalid Column Header';
		InsertError($RowNo,$ECode,$Error);
	}
	
	//Less than 2 rows present
	if($CountRows<1)
	{
		$RowNo 		= '0';
		$ECode 		= '-';
		$Error 		= 'No Records Present';
		InsertError($RowNo,$ECode,$Error);
	}
}

//*************************************************************
//Check for errors
$CheckErrors = "SELECT COUNT(*) AS CountErr FROM primary_sale_error";
$CE = $pdo->prepare($CheckErrors);
$CE->execute();
$CEDS		= $CE->fetch();
$CECount 	= $CEDS['CountErr'];

if($CECount>0)//1st If start
{
	DownloadErrorFile();
}
else

{

	//CSV data is correct. 
	$TruncateErrTableQry = "TRUNCATE TABLE primary_sale_error";
	$TET = $pdo->prepare($TruncateErrTableQry);
	$TET->execute();
	/*echo $filelocation;
	exit;*/
	//Insert data into dummy table for validations
	 $csv_file = $TMPFilePath;
	
	  $CsvFilepath = $filelocation.$NextPgUpPath;
   // exit;
	/*echo $CsvFilepath;
	exit;*/
	/*D:/xampp/htdocs/AG/JuwarekarPayroll/UPLOADS/PAYROLL/PayrollDataCsv_23-02-2018_125935.csv*/
	
	 $UploadDataQueryTxt = "SET @position :=1; 
						   LOAD DATA LOCAL INFILE '$CsvFilepath' INTO TABLE primary_sale_temp		
							   FIELDS TERMINATED BY ',' 
							   OPTIONALLY ENCLOSED BY '\"'
							   LINES TERMINATED BY '\r\n' 							   
							   IGNORE 1 	
							   LINES(InvoiceNo,InvoiceDate,DistributorCode,DistributorName,ProductCode,MfgDate,ExpiryDate,Quantity,Rate,Category)
							   SET RowNo=(@position := @position + 1),Filepath=:FilePath";
					   
	//exit;
		
	$seq = $pdo->prepare($UploadDataQueryTxt);
	$seq->bindValue('FilePath',$NextPgUpPath);
	$seq->execute();
	$seq->closeCursor();
	

	//trim all columns
	$UpdateInvoiceNoInTmp	= $pdo->prepare("UPDATE primary_sale_temp 
												
												SET InvoiceNo=TRIM(InvoiceNo) ,InvoiceDate=TRIM(InvoiceDate),DistributorCode=TRIM(DistributorCode),
													DistributorName=TRIM(DistributorName), ProductCode=TRIM(ProductCode), MfgDate=TRIM(MfgDate), ExpiryDate=TRIM(ExpiryDate), Quantity=TRIM(Quantity),
													Rate=TRIM(Rate),Category=TRIM(Category)");
	$UpdateInvoiceNoInTmp->execute();
	
	//update Region RecID in Temp table
	$UpdateRegionRecIDInTmp	= $pdo->prepare("UPDATE primary_sale_temp dt
												INNER JOIN
												(
													SELECT RegionRecID,DistributorName FROM distributor
												) X ON X.DistributorName=dt.DistributorName
												SET dt.RegionRecID=X.RegionRecID");
	$UpdateRegionRecIDInTmp->execute();
	
	//Update Territory RecID in Tmp table
	$UpdateTerritoryRecIDInTmp	= $pdo->prepare("UPDATE primary_sale_temp dt
												INNER JOIN
												(
													SELECT TerritoryRecID,DistributorName FROM distributor
												) X ON X.DistributorName=dt.DistributorName
												SET dt.TerritoryRecID=X.TerritoryRecID");
	$UpdateTerritoryRecIDInTmp->execute();
	

	
	
	
	//Perform validation on Tmp table data.
	//----------------------------------------------------------------------------------------------------------------------------------------------------------

	
	
	//Invoice No column cannot be empty 
	$BlankInvoiceNo = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Invoice No is blank' 
										FROM primary_sale_temp 
										WHERE InvoiceNo IS NULL OR RTRIM(LTRIM(InvoiceNo))=''");
	$BlankInvoiceNo->execute();
	
	//Duplicate Invoice No
	/*
	$DuplicateInvoiceNo = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Invoice No already Present'
											FROM primary_sale_temp
											WHERE RTRIM(LTRIM(InvoiceNo)) IN (SELECT RTRIM(LTRIM(InvoiceNo)) 
											FROM primarysale)");													
	$DuplicateInvoiceNo->execute();
	*/
	
	
	/*
	$DuplicateInvoiceNo1 = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT MAX(RowNo),RecID,'Record already present for Invoice No'
											FROM primary_sale_temp
											GROUP BY InvoiceNo
											HAVING COUNT(*) > 1");													
						
	$DuplicateInvoiceNo1->execute();
	*/  
	//----------------------------------------------------------------------------------------------------------------------------------------------------------
	
	//2. Invoice Date
	//a) cannot be empty
	$CheckInvoiceDateIfBlank = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
													SELECT RowNo,RecID,'Invoice Date is Blank'
													FROM primary_sale_temp
													WHERE InvoiceDate='' ");
	$CheckInvoiceDateIfBlank->execute();
	
	//b) Numbers and -
	$CheckInvoiceDateInputChar = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
													SELECT RowNo,RecID,'Only numbers and / allowed in Invoice Date'
													FROM primary_sale_temp 
													WHERE InvoiceDate!='' AND InvoiceDate NOT REGEXP '^[0-9/]*$'");
	$CheckInvoiceDateInputChar->execute();
	
	//c) Date less than current date
	$CheckInvoiceDateIfGreaterDnToday = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
															SELECT RowNo,RecID,'Invoice Date greater than current date'
															FROM primary_sale_temp 
															WHERE InvoiceDate!='' AND InvoiceDate>CURDATE()");
	$CheckInvoiceDateIfGreaterDnToday->execute();
	
	//d) valid format yyyy-mm-dd
	$CheckInvoiceDateIfValid = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
															SELECT RowNo,RecID,'Invalid Invoice Date format'
															FROM primary_sale_temp 
															WHERE InvoiceDate!='' AND (InvoiceDate='0000-00-00' 
															OR STR_TO_DATE(InvoiceDate,'%d/%m/%Y') IS NULL)");
	$CheckInvoiceDateIfValid->execute(); 
	
	//-------------------------------------------------------------------------------------------------------------------------------------------------------
	
	
	//Distributor Code column cannot be empty 
	$BlankDistributorCode = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Distributor Code is blank' 
										FROM primary_sale_temp 
										WHERE DistributorCode IS NULL OR RTRIM(LTRIM(DistributorCode))=''");
	$BlankDistributorCode->execute();
	
	//Duplicate Distributor Code
	$DuplicateDistributorCode = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Distributor Code not present/Inactive'
											FROM primary_sale_temp
											WHERE RTRIM(LTRIM(DistributorCode)) NOT IN (SELECT RTRIM(LTRIM(DistributorCode)) 
											FROM distributor WHERE Active=1)");													
						
	$DuplicateDistributorCode->execute();
	
	
	
	/*
	$DuplicateDistributorCode1 = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT MAX(RowNo),RecID,'Record already present for Distributor code'
											FROM primary_sale_temp
											GROUP BY DistributorCode
											HAVING COUNT(*) > 1");													
														
									
	$DuplicateDistributorCode1->execute();
	*/
	//------------------------------------------------------------------------------------------------------------------------------------------------------
	
	//Distributor Name column cannot be empty 
	$BlankDistributorName = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Distributor Name is blank' 
										FROM primary_sale_temp 
										WHERE DistributorName IS NULL OR RTRIM(LTRIM(DistributorName))=''");
	$BlankDistributorName->execute();
	
	//Duplicate Distributor Name
	$DuplicateDistributorName = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Distributor Name not present'
											FROM primary_sale_temp
											WHERE RTRIM(LTRIM(DistributorName)) NOT IN (SELECT RTRIM(LTRIM(DistributorName)) 
											FROM distributor)");													
															
									
	$DuplicateDistributorName->execute();
	
	//check Distributor Name for Distributor Code
	/* $CheckDistributorNameForDistCode = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											 	SELECT '-',RecID, 'Invalid Distributor Name for Distributor Code'
												FROM distributor E
												WHERE RTRIM(LTRIM(E.DistributorName)) NOT IN 
												(SELECT RTRIM(LTRIM(D.DistributorName)) from primary_sale_temp MPT 
												 LEFT JOIN distributor D ON RTRIM(LTRIM(D.DistributorName))= RTRIM(LTRIM(MPT.DistributorName))
												 WHERE RTRIM(LTRIM(E.DistributorCode))=RTRIM(LTRIM(MPT.DistributorCode)) )");									
	$CheckDistributorNameForDistCode->execute();
	*/
	/*
	$DuplicateDistributorName1 = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT MAX(RowNo),RecID,'Record already present for Distributor Name'
											FROM primary_sale_temp
											GROUP BY DistributorName
											HAVING COUNT(*) > 1");													
														
									
	$DuplicateDistributorName1->execute();
	*/
	//---------------------------------------------------------------------------------------------------------------------------------------------------
	
	
	//Product Code column cannot be empty 
	$BlankProductCode = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Product Code is blank' 
										FROM primary_sale_temp 
										WHERE ProductCode IS NULL OR RTRIM(LTRIM(ProductCode))=''");
	$BlankProductCode->execute();
	
	//Duplicate Product Code
	$DuplicateProductCode = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Product Code not present'
										FROM primary_sale_temp
										WHERE (RTRIM(LTRIM(ProductCode)) NOT IN (SELECT RTRIM(LTRIM(ProductCode)) 
										FROM product_packsize_ch) AND RTRIM(LTRIM(ProductCode)) NOT IN (SELECT RTRIM(LTRIM(AliasProductCode)) 
										FROM product_packsize_ch))");																					
	$DuplicateProductCode->execute();
	
	
	$ActiveProductCode = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT RowNo,RecID,'Product Code is not Active'
										FROM primary_sale_temp
										WHERE (TRIM(ProductCode) IN (SELECT TRIM(ProductCode) 
										FROM product_packsize_ch) AND TRIM(ProductCode) IN (SELECT TRIM(AliasProductCode) 
										FROM product_packsize_ch)) AND (TRIM(ProductCode) NOT IN (SELECT TRIM(ProductCode) 
										FROM product_packsize_ch WHERE Active=1) AND TRIM(ProductCode) NOT IN (SELECT TRIM(AliasProductCode) 
										FROM product_packsize_ch WHERE Active=1) )");																					
	$ActiveProductCode->execute();
	
	/*
	$DuplicateProductCode1 = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
										SELECT MAX(RowNo),RecID,'Product Code already present for Invoice No'
											FROM primary_sale_temp
											GROUP BY InvoiceNo,ProductCode
											HAVING COUNT(*) > 1");																				
	$DuplicateProductCode1->execute();
	*/
	
    //----------------------------------------------------------------------------------------------------------------------------------------------------------
	
	// Mfg Date
	//a) cannot be empty
	/*$CheckMfgDateIfBlank = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
													SELECT RowNo,RecID,'Mfg Date is Blank'
													FROM primary_sale_temp
													WHERE MfgDate='' ");
	$CheckMfgDateIfBlank->execute();
	*/
	
	//b) Numbers and -
	$CheckMfgDateInputChar = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
													SELECT RowNo,RecID,'Only numbers and / allowed in Invoice Date'
													FROM primary_sale_temp 
													WHERE MfgDate!='' AND MfgDate NOT REGEXP '^[0-9/]*$'");
	$CheckMfgDateInputChar->execute();
	
	//c) Date less than current date
	/*$CheckMfgDateIfGreaterDnToday = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
															SELECT RowNo,RecID,'Mfg Date greater than current date'
															FROM primary_sale_temp 
															WHERE MfgDate!='' AND MfgDate>CURDATE()");
	$CheckMfgDateIfGreaterDnToday->execute();
	*/
	//d) valid format yyyy-mm-dd
	$CheckMfgDateIfValid = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
															SELECT RowNo,RecID,'Mfg. Date format'
															FROM primary_sale_temp 
															WHERE MfgDate!='' AND (MfgDate='0000-00-00' 
															OR STR_TO_DATE(MfgDate,'%d/%m/%Y') IS NULL)");
	$CheckMfgDateIfValid->execute(); 
    
    
    //----------------------------------------------------------------------------------------------------------------------------------------------------------
	
	// Expiry Date
	//a) cannot be empty
	/*$CheckExpDateIfBlank = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
													SELECT RowNo,RecID,'Expiry Date is Blank'
													FROM primary_sale_temp
													WHERE ExpiryDate='' ");
	$CheckExpDateIfBlank->execute();
	*/
	//b) Numbers and -
	$CheckExpDateInputChar = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
													SELECT RowNo,RecID,'Only numbers and / allowed in Invoice Date'
													FROM primary_sale_temp 
													WHERE ExpiryDate!='' AND ExpiryDate NOT REGEXP '^[0-9/]*$'");
	$CheckExpDateInputChar->execute();
	
	//c) Date less than current date
	/*$CheckMfgDateIfGreaterDnToday = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
															SELECT RowNo,RecID,'Mfg Date greater than current date'
															FROM primary_sale_temp 
															WHERE MfgDate!='' AND MfgDate>CURDATE()");
	$CheckMfgDateIfGreaterDnToday->execute();
	*/
	//d) valid format yyyy-mm-dd
	$CheckExpDateIfValid = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
															SELECT RowNo,RecID,'Expiry Date format'
															FROM primary_sale_temp 
															WHERE ExpiryDate!='' AND (ExpiryDate='0000-00-00' 
															OR STR_TO_DATE(ExpiryDate,'%d/%m/%Y') IS NULL)");
	$CheckExpDateIfValid->execute(); 
	//-------------------------------------------------------------------------------------------------------------------------------------------------
	
	$RateMandatoryCheck = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Enter Rate' 
											FROM primary_sale_temp 
											WHERE Rate='' ");
	$RateMandatoryCheck->execute();
	
	//less then or equal to zero check
	$NotEqualToZeroQuantity = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Quantity cannot be less then or equal to zero' 
											FROM primary_sale_temp 
											WHERE Quantity!='' AND Quantity<=0");
	$NotEqualToZeroQuantity->execute();
	
	$NotEqualToZeroRate = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Rate cannot be less then or equal to zero' 
											FROM primary_sale_temp 
											WHERE Rate!='' AND Rate<=0");
	$NotEqualToZeroRate->execute();
	
	
	
	//Numeric check
	$NotNumericQuantity = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Quantity is not a number' 
											FROM primary_sale_temp 
											WHERE Quantity!='' AND Quantity NOT REGEXP '^[0-9]*[.]?[0-9]+'");
	$NotNumericQuantity->execute();
	
	
	
	
	$NotNumericRate = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Rate is not a number' 
											FROM primary_sale_temp 
											WHERE Rate!='' AND Rate NOT REGEXP '^[0-9]*[.]?[0-9]+' ");
	$NotNumericRate->execute();
	
	
	
	
	$CategoryMandatoryCheck = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Category cannot be empty' 
											FROM primary_sale_temp 
											WHERE Category=''");
	$CategoryMandatoryCheck->execute();
	
	//Text check
	$NotTextCategory = $pdo->prepare("INSERT INTO primary_sale_error(RowNo,TempRecID,Error)
											SELECT RowNo,RecID,'Category is not a Text' 
											FROM primary_sale_temp 
											WHERE Category!='' AND Category NOT REGEXP '^[a-zA-z ]+'");
	$NotTextCategory->execute();
	
	
	
	
	//----------------------------------------------------------------------------------------------------------------------------------------------------------
	
	
	//Check for Errors
	$CheckErrors = "SELECT COUNT(*) AS CountErr FROM primary_sale_error";
	$CE = $pdo->prepare($CheckErrors);
	$CE->execute();
	$CEDS		= $CE->fetch();
	$CECount 	= $CEDS['CountErr'];
	
	if($CECount>0)//2nd If start
	{
		DownloadErrorFile();
	}
	else
	{
	
		$csv_file = $TMPFilePath;
		

		//filelocation stores root path
		$CsvFilepath = $filelocation.$NextPgUpPath;
		//RegionRecID,TerritoryRecID,HQRecID,
		//d.RegionRecID,d.TerritoryRecID,d.HeadquarterRecID
		
		$SelectDate="SELECT InvoiceDate,MfgDate,ExpiryDate FROM primary_sale_temp";
		$SD = $pdo->prepare($SelectDate);
		$SD->execute();
		$SDDS	= $SD->fetch();
		$InvoiceD 	= $SDDS['InvoiceDate'];
        $MfgD 	     = $SDDS['MfgDate'];
        $ExpiryD 	= $SDDS['ExpiryDate'];

		$date = explode('/', $InvoiceD);
		$day 	= $date[0];
		$month = $date[1];
		$year  = $date[2];
		
		$InvDate=$year.'-'.$month.'-'.$day;
        
        $date1 = explode('/', $MfgD);
		$mfgday 	= $date1[0];
		$mfgmonth = $date1[1];
		$mfgyear  = $date1[2];
        
        $MfgDate=$mfgyear.'-'.$mfgmonth.'-'.$mfgday;
        
        $date2 = explode('/', $ExpiryD);
		$expiryday 	= $date2[0];
		$expirymonth = $date2[1];
		$expiryyear  = $date2[2];
        
        $ExpiryDate=$expiryyear.'-'.$expirymonth.'-'.$expiryday;
		
		$UpdateInvoiceDateInTmp	= $pdo->prepare("UPDATE primary_sale_temp 
												
												SET InvoiceDate=STR_TO_DATE(InvoiceDate,'%d/%m/%Y'),MfgDate=STR_TO_DATE(MfgDate,'%d/%m/%Y'), ExpiryDate=STR_TO_DATE(ExpiryDate,'%d/%m/%Y')");
		$UpdateInvoiceDateInTmp->execute();
		
		
		$UpdateRecord	= $pdo->prepare("UPDATE primary_sale_temp dt
												INNER JOIN
												(
													SELECT d.DistributorCode,ps.InvoiceDate,ps.InvoiceNo,ppc.ProductCode,ps.MfgDate,ps.ExpiryDate,ppc.AliasProductCode,ps.Rate 
                                                    FROM primarysale ps
													  LEFT JOIN primary_sale_temp pt ON RTRIM(LTRIM(pt.InvoiceNo))=RTRIM(LTRIM(ps.InvoiceNo))
													  LEFT JOIN distributor d ON RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pt.DistributorCode)) 
													  LEFT JOIN product_packsize_ch ppc ON (RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pt.ProductCode)) OR RTRIM(LTRIM(ppc.AliasProductCode))=RTRIM(LTRIM(pt.ProductCode)))
													  WHERE ps.DistributorRecID=d.RecID
													  AND ps.ProductPackSizeRecID=ppc.RecID
													  GROUP BY ps.InvoiceNo,ps.InvoiceDate,ps.DistributorRecID,ps.ProductPackSizeRecID,ps.Rate
												) X ON X.DistributorCode=dt.DistributorCode
												AND X.InvoiceNo=dt.InvoiceNo 
												AND X.InvoiceDate=dt.InvoiceDate 
												AND (X.ProductCode=dt.ProductCode OR X.AliasProductCode=dt.ProductCode) AND X.Rate=dt.Rate
												SET dt.Record='OLD'");
		$UpdateRecord->execute();
		
		/*update*/
	
		$UpdatePrimarySale	= $pdo->prepare("UPDATE primarysale dt
												INNER JOIN
												(
													SELECT pst.InvoiceNo,pst.InvoiceDate,pst.DistributorCode,pst.ProductCode,pst.Rate,d.RecID as DistributorRecID,
													ppc.RecID as ProductPackSizeRecID,SUM(pst.Quantity) AS SUMQuantity
													FROM primary_sale_temp pst
													LEFT JOIN distributor d ON RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pst.DistributorCode))
													LEFT JOIN product_packsize_ch ppc ON (RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pst.ProductCode)) OR RTRIM(LTRIM(ppc.AliasProductCode))=RTRIM(LTRIM(pst.ProductCode)))
													LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
													WHERE RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pst.DistributorCode)) 
													AND (RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pst.ProductCode)) OR RTRIM(LTRIM(ppc.AliasProductCode))=RTRIM(LTRIM(pst.ProductCode)))
													GROUP BY pst.InvoiceDate,pst.InvoiceNo,pst.DistributorCode,pst.ProductCode,pst.Rate
												) X ON X.InvoiceNo=dt.InvoiceNo 
												AND X.InvoiceDate=dt.InvoiceDate 
												AND X.DistributorRecID=dt.DistributorRecID
												AND X.ProductPackSizeRecID=dt.ProductPackSizeRecID AND X.Rate=dt.Rate
												SET dt.Quantity= dt.Quantity + (X.SUMQuantity)");
		$UpdatePrimarySale->execute();
	
	
		$InsertIntoDistributor = $pdo->prepare("INSERT INTO primarysale(MonthRecID,InvoiceNo,InvoiceDate,DistributorRecID,
																		ProductPackSizeRecID,MfgDate,ExpiryDate,Quantity,Rate,UserRecID,PackSize,Category)
													SELECT $MonthRecID,pst.InvoiceNo,pst.InvoiceDate,d.RecID,ppc.RecID,pst.MfgDate,pst.ExpiryDate,SUM(pst.Quantity),
														pst.Rate,$LoggedInUser,ps.PackSize,pst.Category
														FROM primary_sale_temp pst
														LEFT JOIN distributor d ON RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pst.DistributorCode))
														LEFT JOIN product_packsize_ch ppc ON (RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pst.ProductCode)) OR RTRIM(LTRIM(ppc.AliasProductCode))=RTRIM(LTRIM(pst.ProductCode)))
														LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
														WHERE RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pst.DistributorCode)) 
														AND (RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pst.ProductCode)) OR RTRIM(LTRIM(ppc.AliasProductCode))=RTRIM(LTRIM(pst.ProductCode)))
														AND Record=''
														GROUP BY pst.InvoiceNo,pst.InvoiceDate,pst.DistributorCode,pst.ProductCode,pst.Rate");
		$InsertIntoDistributor->execute();
		
		
		/*
		INSERT INTO primarysale(MonthRecID,InvoiceNo,InvoiceDate,DistributorRecID,
																		ProductPackSizeRecID,Quantity,Rate,UserRecID,PackSize,Category)
													SELECT $MonthRecID,pst.InvoiceNo,pst.InvoiceDate,d.RecID,ppc.RecID,SUM(pst.Quantity),
														pst.Rate,$LoggedInUser,ps.PackSize,pst.Category
														FROM primary_sale_temp pst
														LEFT JOIN distributor d ON RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pst.DistributorCode))
														LEFT JOIN product_packsize_ch ppc ON RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pst.ProductCode))
														LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
														WHERE RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pst.DistributorCode)) 
														AND RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pst.ProductCode)) 
														AND pst.InvoiceNo IN (SELECT ps.InvoiceNo FROM primarysale ps
																				  LEFT JOIN primary_sale_temp pt ON RTRIM(LTRIM(pt.InvoiceNo))=RTRIM(LTRIM(ps.InvoiceNo))
																				  LEFT JOIN distributor d ON RTRIM(LTRIM(d.DistributorCode))=RTRIM(LTRIM(pt.DistributorCode)) 
																				  LEFT JOIN product_packsize_ch ppc ON RTRIM(LTRIM(ppc.ProductCode))=RTRIM(LTRIM(pt.ProductCode))
																				  WHERE ps.DistributorRecID=d.RecID
																				  AND ps.ProductPackSizeRecID=ppc.RecID
																				  GROUP BY ps.InvoiceNo,ps.InvoiceDate,ps.DistributorRecID,ps.ProductPackSizeRecID,ps.Rate)
														GROUP BY pst.InvoiceNo,pst.InvoiceDate,pst.DistributorCode,pst.ProductCode,pst.Rate
		*/
		
		header("Location:PrimarySaleUploadSuccess.php");
		
	}//Else of 2nd If End		
}//Else of 1st If End

?>