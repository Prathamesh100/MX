<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$DocumentIndexRecID		= $_GET['DocumentIndexRecID'];

$Array1[]='';
$Array2[]='';

$datetime= date("Y-m-d");

$DocumentDate= date("Y-m-d H:i:s");


if($DocumentIndexTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$InsChCount='';
$DocumentTypeRecID = $DocumentNo = $EmployeeRecID = $CustomerRecID = $CustomerSegment = $value = $RegionRecID = $TerritoryRecID = $RegionTerritoryHQRecID = $DesignationRecID =$UploadDocPath= $SecurityDepositTypeRecID= $BankRecID=$SubTypeRecID=$DocumentName=$Notify=$Foldername=$IQOQPQFilePath='';
$CustomerSegmentRecID=0;
$CurrentDate = date('Y-m-d');
$valid=0;
$PORecID=$InstrumentSrNo=$AMCMonths=$AMCValue=$DocIndexChildRecID=$PO=$Instrument=$InstallationDate=$PerformedDate=$DocumentDesc='';
$IQOQPQApplicable=$Notify=0;
$SecurityDepositApplicable=$NextPgUpPath=$filenameH=$fileuploadTXTx='';
$SecurityDepositType = $SecurityDepositNo=$SecurityDepositAmount=$SecurityDepositDate=$BankName=$BranchName=$Validity=$SecurityDepositCategoryRecID='';	
$Designation='';
$RegionApplicable = $TerritoryApplicable =  $HeadquarterApplicable =$DocIndexProductID=0;
$InstallationDocRecID='';
$InstallationDate =date("Y-m-d");
$InstallationDoc='';

$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										
										WHERE u.RecID=$LoggedInUser");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS		= $SelectDocIndexDetailNew->fetch();
$DesignationRecID		= $SelectDocIndexDetailNewDS['DesignationRecID'];
$Designation			= $SelectDocIndexDetailNewDS['Designation'];
$RegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$TerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$HeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$TerritoryName			= $SelectDocIndexDetailNewDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectDocIndexDetailNewDS['RegionTerritoryHQName'];
$RegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$TerritoryRecID			= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$HeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectDocIndexDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectDocIndexDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectDocIndexDetailNewDS['RegionName'];

if($Edit !='')
{
	$SelectDocIndexDetail	= $pdo->prepare("SELECT DocumentTypeRecID,dt.DocumentType,DocNo,DocDate,d.RegionApplicable,d.TerritoryApplicable,d.HeadquarterApplicable,
										RegionName,dih.RegionRecID,dih.EmployeeRecID,dih.CustomerRecID,TerritoryName,dih.TerritoryRecID,RegionTerritoryHQName,
										dih.HQRecID,cs.CustomerSegment,c.CustomerSegmentRecID,dih.Active,Designation,dih.Value,UploadDocPath,
										ValidityMonths,SecurityDepositAppl,SecurityDepositTypeRecID,SecurityDepositNo,SecurityDepositAmount,SecurityDepositDate,
										BankRecID,BranchName,b.BankName,
										DocName,DocDescription,
										DocumentSubTypeRecID,Notify,InstrumentSrNo,dih.InstallationDate,AMCMonths,AMCValue,IQOQPQAppl,IQOQPQDatePerformed,
										IQOQPQFilePath,dich.RecID AS DocChildRecID,dich.DocIndexRecID,ch.ProductRecID,ch.DocIndexRecID as InstallationDoc,
										ch.RecID as DocIndexProductID,ch.InstallationDocRecID,dih.SecurityDepositCategoryRecID,sdc.SecurityDepositCategory,dich.InstallationDocRecID as IRecID,
										emp.EmployeeName,dih.DocumentSubTypeRecID
										FROM document_index_header dih 
										LEFT JOIN document_index_ch2 dich ON dich.DocIndexRecID= dih.RecID
										LEFT JOIN document_index_ch2 ch ON ch.InstallationDocRecID= dih.RecID
										LEFT JOIN document_type dt ON dt.RecID= dih.DocumentTypeRecID
										LEFT JOIN user u ON u.RecID=dih.UserRecID
										LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
										LEFT JOIN employee emp ON emp.RecID=dih.EmployeeRecID
										LEFT JOIN designation d ON d.RecID=e.DesignationRecID
										LEFT JOIN region r ON r.RecID=dih.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=dih.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=dih.HQRecID
										LEFT JOIN customer c ON c.RecID=dih.CustomerRecID
										LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID
										LEFT JOIN bank b ON b.RecID=dih.BankRecID
										LEFT JOIN security_deposit_category sdc ON sdc.RecID=dih.SecurityDepositCategoryRecID
										WHERE dih.RecID=:DocumentIndexRecID");
	$SelectDocIndexDetail->bindValue('DocumentIndexRecID',$DocumentIndexRecID);
	$SelectDocIndexDetail->execute();
	$SelectDocIndexDetailDS		= $SelectDocIndexDetail->fetch();
	$DocumentTypeRecID			= $SelectDocIndexDetailDS['DocumentTypeRecID'];
	$DocumentType				= $SelectDocIndexDetailDS['DocumentType'];
	$DocumentNo					= $SelectDocIndexDetailDS['DocNo'];
	$DocumentDate				= $SelectDocIndexDetailDS['DocDate'];
	$RegionApplicable			= $SelectDocIndexDetailDS['RegionApplicable'];
	$TerritoryApplicable		= $SelectDocIndexDetailDS['TerritoryApplicable'];
	$HeadquarterApplicable		= $SelectDocIndexDetailDS['HeadquarterApplicable'];
	$RegionName					= $SelectDocIndexDetailDS['RegionName'];
	$RegionRecID				= $SelectDocIndexDetailDS['RegionRecID'];
	$EmployeeRecID				= $SelectDocIndexDetailDS['EmployeeRecID'];
	$EmployeeName				= $SelectDocIndexDetailDS['EmployeeName'];
	$CustomerRecID				= $SelectDocIndexDetailDS['CustomerRecID'];
	$TerritoryName				= $SelectDocIndexDetailDS['TerritoryName'];
	$TerritoryRecID				= $SelectDocIndexDetailDS['TerritoryRecID'];
	$RegionTerritoryHQName		= $SelectDocIndexDetailDS['RegionTerritoryHQName'];
	$HeadquarterRecID			= $SelectDocIndexDetailDS['HQRecID'];
	$CustomerSegment			= $SelectDocIndexDetailDS['CustomerSegment'];
	$CustomerSegmentRecID		= $SelectDocIndexDetailDS['CustomerSegmentRecID'];
	$Active						= $SelectDocIndexDetailDS['Active'];
	$value						= $SelectDocIndexDetailDS['Value'];
	$Designation				= $SelectDocIndexDetailDS['Designation'];
	$UploadDocPath				= $SelectDocIndexDetailDS['UploadDocPath'];
	$Validity					= $SelectDocIndexDetailDS['ValidityMonths'];
	$SecurityDepositApplicable	= $SelectDocIndexDetailDS['SecurityDepositAppl'];
	$SecurityDepositType		= $SelectDocIndexDetailDS['SecurityDepositTypeRecID'];
	$SecurityDepositNo			= $SelectDocIndexDetailDS['SecurityDepositNo'];
	$SecurityDepositAmount		= $SelectDocIndexDetailDS['SecurityDepositAmount'];
	$SecurityDepositDate		= $SelectDocIndexDetailDS['SecurityDepositDate'];
	$BankRecID					= $SelectDocIndexDetailDS['BankRecID'];
	$BranchName					= $SelectDocIndexDetailDS['BranchName'];
	$BankName					= $SelectDocIndexDetailDS['BankName'];
	$DocumentName				= $SelectDocIndexDetailDS['DocName'];
	$DocumentDesc				= $SelectDocIndexDetailDS['DocDescription'];
	$SubTypeRecID				= $SelectDocIndexDetailDS['DocumentSubTypeRecID'];
	$Notify						= $SelectDocIndexDetailDS['Notify'];
	$InstrumentSrNo				= $SelectDocIndexDetailDS['InstrumentSrNo'];
	$InstallationDate			= $SelectDocIndexDetailDS['InstallationDate'];
	$AMCMonths					= $SelectDocIndexDetailDS['AMCMonths'];
	$AMCValue					= $SelectDocIndexDetailDS['AMCValue'];
	
	$IQOQPQApplicable			= $SelectDocIndexDetailDS['IQOQPQAppl'];
	$PerformedDate				= $SelectDocIndexDetailDS['IQOQPQDatePerformed'];
	$IQOQPQFilePath				= $SelectDocIndexDetailDS['IQOQPQFilePath'];
	
	$DocIndexRecID				= $SelectDocIndexDetailDS['DocIndexRecID'];
	$DocIndexChildRecID			= $SelectDocIndexDetailDS['DocChildRecID'];
	
	$PO							= $SelectDocIndexDetailDS['InstallationDoc'];
	$ProductRecID				= $SelectDocIndexDetailDS['ProductRecID'];
	$Instrument					= $SelectDocIndexDetailDS['DocIndexProductID'];
	
	$InstallationDocRecID			= $SelectDocIndexDetailDS['InstallationDocRecID'];
	
	$SecurityDepositCategoryRecID	= $SelectDocIndexDetailDS['SecurityDepositCategoryRecID'];
	$SecurityDepositCategory		= $SelectDocIndexDetailDS['SecurityDepositCategory'];
	
	$IRecID							= $SelectDocIndexDetailDS['IRecID'];
	
	$SubTypeRecID				= $SelectDocIndexDetailDS['DocumentSubTypeRecID'];
	
	
		$SelectDocIndexChDetail	= $pdo->prepare("SELECT count(*) AS ChCount
										FROM document_index_ch2 dich2
										WHERE dich2.DocIndexRecID=:DocumentIndexRecID AND dich2.InstallationDocRecID>0");
		$SelectDocIndexChDetail->bindValue('DocumentIndexRecID',$DocumentIndexRecID);
		$SelectDocIndexChDetail->execute();
		$SelectDocIndexChDetailDS	= $SelectDocIndexChDetail->fetch();
		$InsChCount			= $SelectDocIndexChDetailDS['ChCount'];
		
		
		
		$SelectProductSegmentDetail	= $pdo->prepare("SELECT ProductSegmentRecID AS ProductSegment
										FROM document_index_ch1 dich1
										WHERE dich1.DocIndexRecID=:DocumentIndexRecID ");
		$SelectProductSegmentDetail->bindValue('DocumentIndexRecID',$DocumentIndexRecID);
		$SelectProductSegmentDetail->execute();
		$SelectProductSegmentDetailDS	= $SelectProductSegmentDetail->fetchAll(PDO::FETCH_ASSOC);
		foreach($SelectProductSegmentDetailDS as $row)
 		{  
			$Array2[]			= $row['ProductSegment'];
		}
		$ProductSegment=$Array2;
		
}

if(isset($_POST['save']) || isset($_POST['Next']))
{

 if($Edit!=2)
 {
	if($Edit=='')
	{
	$DocumentTypeRecID		= trim($_POST['DocumentTypeRecID']);
	}
	else
	{
	$DocumentTypeRecID   	= trim($_POST['DocumentTypeRecIDhdn']);
	}
	
	$SelectSubTypeApplTxt = "SELECT * FROM document_type 
							 WHERE RecID=:DocumentTypeRecID 
							 ORDER BY DocumentType";
	$SelectSubTypeAppl = $pdo->prepare($SelectSubTypeApplTxt);
	$SelectSubTypeAppl->bindValue('DocumentTypeRecID',$DocumentTypeRecID);
	$SelectSubTypeAppl->execute();
	$SelectSubTypeApplDS	= $SelectSubTypeAppl->fetchAll(PDO::FETCH_ASSOC);
	foreach($SelectSubTypeApplDS as $sta)
	{
		$SubTypeAppl				= $sta['SubTypeAppl'];
	}
	
	if($SubTypeAppl==1)
	{
		$SubTypeRecID				= trim($_POST['DocSubType']);
	}
	else
	{
		$SubTypeRecID='0';
	}
		
	$DocumentNo 			= trim($_POST['DocumentNo']);
	$DocumentDate			= trim($_POST['DocumentDate']);
	
	$RegionApplicable 		= trim($_POST['RegionApplicable']);
	$TerritoryApplicable 	= trim($_POST['TerritoryApplicable']);
	$HeadquarterApplicable 	= trim($_POST['HeadquarterApplicable']);
	$Designation		 	= trim($_POST['Designation']);
	$UploadDocPath  		= $_POST['fileuploadTXT'];
	$value					= trim($_POST['value']);
	//Rate Contract
	if($DocumentTypeRecID==2)
	{
	
	$Validity					= trim($_POST['Validity']);
	//$EmployeeRecID=$LoggedInUser;
	if(isset($_POST['SecurityDepositApplicable']))
	{
	$SecurityDepositApplicable  = $_POST['SecurityDepositApplicable'];
		
	}
	else
	{
	$SecurityDepositApplicable = 0;
	}
	
		
		if($SecurityDepositApplicable==1)
		{
			$SecurityDepositCategoryRecID= trim($_POST['SecurityDepositCategory']);
			$SecurityDepositType		= trim($_POST['SecurityDepositType']);
			$SecurityDepositNo			= trim($_POST['SecurityDepositNo']);
			$SecurityDepositAmount		= trim($_POST['SecurityDepositAmount']);
			$SecurityDepositDate		= trim($_POST['SecurityDepositDate']);
			$BankName					= trim($_POST['BankName']);
			
			
			$BankCount=0;
			$BankCountTxt ="SELECT COUNT(*) AS BankCount FROM bank
						 WHERE BankName=:BankName ";
			$BankCountQry=$pdo->prepare($BankCountTxt);
			$BankCountQry->bindValue('BankName', $BankName);
			$BankCountQry->execute();
			$BankCountQryDS		= $BankCountQry->fetch();
			$BankCount			= $BankCountQryDS['BankCount'];
			
			if($BankCount>0)
			{
				$SelectBankRecIDTxt = "SELECT RecID FROM bank WHERE BankName=:BankName ";
				$SelectBankRecIDQry=$pdo->prepare($SelectBankRecIDTxt);
				$SelectBankRecIDQry->bindValue('BankName', $BankName);
				$SelectBankRecIDQry->execute();
				$SelectBankRecIDQryDS		= $SelectBankRecIDQry->fetch();
				$BankRecID					= $SelectBankRecIDQryDS['RecID'];
			}
			else
			{
				$InsertBankTxt ="INSERT INTO bank(BankName) VALUES (:BankName)";
				$InsertBankTxtQry=$pdo->prepare($InsertBankTxt);
				$InsertBankTxtQry->bindValue('BankName', $BankName);
				$InsertBankTxtQry->execute();
				$BankRecID = $pdo->lastInsertId();
				
			}
			$BranchName					= trim($_POST['BranchName']);
		}
		else if($SecurityDepositApplicable==2)
		{
			$SecurityDepositCategoryRecID= 0;
			$SecurityDepositType		= '';
			$SecurityDepositNo			= '';
			$SecurityDepositAmount		= '';
			$SecurityDepositDate		= '0000-00-00';
			$BankName					= '';
			$BankRecID					=0;
			$BranchName					='';
		}
	}
	
	//tender
	if($DocumentTypeRecID==3)
	{
		$DocumentName				= trim($_POST['DocumentName']);
		$DocumentDesc				= trim($_POST['DocumentDesc']);
		
		$EmployeeRecID=$LoggedInUser;
	}
	
	//Reference Doc
	if($DocumentTypeRecID==4)
	{
		$DocumentName				= trim($_POST['DocumentName']);
		$DocumentDesc				= trim($_POST['DocumentDesc']);
		$EmployeeRecID=$LoggedInUser;
		if(isset($_POST['Notify']))
		{
		$Notify	= 1;
		}
		else
		{
		$Notify=0;
		}
	}
	
	if($DocumentTypeRecID==5)
	{
		if($Edit=='')
		{
			$PO							= trim($_POST['PO']);
			$Instrument					= trim($_POST['Instrument']);
		}
		else
		{
			$PO							= trim($_POST['PORecIDhdn']);
			$Instrument					= trim($_POST['DocIndexProductIDhdn']);
		}
		
		$InstrumentSrNo				= trim($_POST['InstrumentSrNo']);
		$InstallationDate			= trim($_POST['InstallationDate']);
		$AMCMonths					= trim($_POST['AMCMonths']);
		$AMCValue					= trim($_POST['AMCValue']);
		
		if(isset($_POST['IQOQPQApplicable']))
		{
		$IQOQPQApplicable			= trim($_POST['IQOQPQApplicable']);
		}
		else
		{
		$IQOQPQApplicable=0;
		}
		$PerformedDate				= trim($_POST['PerformedDate']);
		$IQOQPQFilePath				= $_POST['fileuploadTXTx'];
		
	}
	
	
	if($RegionApplicable==0)
	{
		 if($Edit==2 || $InsChCount>0) {
            $RegionRecID==$RegionRecID;
        }
		else
		{
		$RegionRecID 			= trim($_POST['RegionRecID']);
		}
	}
	else
	{
		$RegionTxt 				= trim($_POST['RegionText']);
		
		$SelectRegionRecID	= $pdo->prepare("SELECT RecID
											FROM region
											WHERE RegionName=:RegionTxt");
		$SelectRegionRecID->bindValue('RegionTxt',$RegionTxt);
		$SelectRegionRecID->execute();
		$SelectRegionRecIDDS		= $SelectRegionRecID->fetch();
		$RegionRecID				= $SelectRegionRecIDDS['RecID'];
		
	}
	
	
	if($TerritoryApplicable==0)
	{
        if($Edit==2 || $InsChCount>0) {
            $TerritoryRecID==$TerritoryRecID;
        }
        else
        {
		$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
        }
	}
	else
	{
		$TerritoryTxt 			= trim($_POST['TerritoryText']);
	
		$SelectTerritoryRecID	= $pdo->prepare("SELECT RecID
											FROM region_territory
											WHERE TerritoryName=:TerritoryTxt AND RegionRecID=:RegionRecID");
		$SelectTerritoryRecID->bindValue('TerritoryTxt',$TerritoryTxt);
		$SelectTerritoryRecID->bindValue('RegionRecID',$RegionRecID);
		$SelectTerritoryRecID->execute();
		$SelectTerritoryRecIDDS		= $SelectTerritoryRecID->fetch();
		$TerritoryRecID				= $SelectTerritoryRecIDDS['RecID'];
	}
	
	
	if($HeadquarterApplicable==0)
	{
         if($Edit==2 || $InsChCount>0) {
            $HeadquarterRecID==$HeadquarterRecID;
        }
        else
        {
		$HeadquarterRecID 		= trim($_POST['RegionTerritoryHQRecID']);
		
        }
        $EmployeeRecID 			= trim($_POST['EmployeeRecID']);
	}
	else
	{
		$HeadquarterTxt 		= trim($_POST['HeadquarterText']);
		$EmployeeText	 		= trim($_POST['EmployeeText']);
		
		$SelectHQRecID	= $pdo->prepare("SELECT RecID
											FROM region_territory_hq
											WHERE RegionTerritoryHQName=:HeadquarterTxt AND RegionRecID=:RegionRecID AND RegionTerritoryRecID=:TerritoryRecID");
		$SelectHQRecID->bindValue('HeadquarterTxt',$HeadquarterTxt);
		$SelectHQRecID->bindValue('RegionRecID',$RegionRecID);
		$SelectHQRecID->bindValue('TerritoryRecID',$TerritoryRecID);
		$SelectHQRecID->execute();
		$SelectHQRecIDDS		= $SelectHQRecID->fetch();
		$HeadquarterRecID		= $SelectHQRecIDDS['RecID'];
		
		$SelectEmpRecID	= $pdo->prepare("SELECT RecID
											FROM employee
											WHERE EmployeeName=:EmployeeText");
		$SelectEmpRecID->bindValue('EmployeeText',$EmployeeText);
		$SelectEmpRecID->execute();
		$SelectEmpRecIDDS		= $SelectEmpRecID->fetch();
		$EmployeeRecID			= $SelectEmpRecIDDS['RecID'];
		
	}
	
	if($DocumentTypeRecID==3 || $DocumentTypeRecID==4)
	{
		$EmployeeRecID=$EmployeeRecID;
	}
	
	
	/*if($Designation !='Territory Manager')
	{
		$EmployeeRecID 		= trim($_POST['EmployeeRecID']);
	}*/
	//echo $DocumentTypeRecID;
	//exit;
	if($DocumentTypeRecID==1)
	{
	
		if($InsChCount<=0)
		{
			$CustomerRecID 			= trim($_POST['CustomerRecID']);
		
			$CustomerSegment		= trim($_POST['CustomerSegment']);
		}
	}
	else
	{
		 $CustomerRecID 			= trim($_POST['RCCustomerRecID']);
		
		$CustomerSegment		= trim($_POST['RCCustomerSegment']);
	
	}
	
	
	if($InsChCount<=0)
	{
		if($CustomerSegment!='')
		{
		
			$SelectCSRecID	= $pdo->prepare("SELECT RecID
												FROM customer_segment
												WHERE CustomerSegment=:CustomerSegment");
			$SelectCSRecID->bindValue('CustomerSegment',$CustomerSegment);
			$SelectCSRecID->execute();
			$SelectCSRecIDDS		= $SelectCSRecID->fetch();
			$CustomerSegmentRecID	= $SelectCSRecIDDS['RecID'];
		}
		else
		{
		$CustomerSegmentRecID=0;
		}
	}	
		
	
	if($InsChCount<=0)
	{
		if(isset($_POST['ProductSegment']))
	 	{
	 		$ProductSegment = $_POST['ProductSegment'];
	 	}
	 }
	 
	 if(isset($_POST['RCProductSegment']))
	 {
	 $ProductSegment = $_POST['RCProductSegment'];
	// print_r($ProductSegment);
	 }
	$a=array();
	
	if($DocumentTypeRecID=='')
	{
		$Error = "Select Document Type";
		$valid = 0;
	}
	if($SubTypeAppl==1 && $SubTypeRecID=='')
	{
			$Error = "Select Document Sub Type";
			$valid = 0;		
	}
	else if($DocumentNo=='' && ($DocumentTypeRecID==1))
	{
		$Error = "Enter Document No";
		$valid = 0;
	}
	else if(($DocumentDate=='' || $DocumentDate=='mm/dd/yyyy') && ($DocumentTypeRecID==1 || $DocumentTypeRecID==2))
	{
		$Error = "Select Document Date";
		$valid = 0;
	}
	
	else if(($RegionRecID=='' && ($DocumentTypeRecID==1 || $DocumentTypeRecID==2 || $DocumentTypeRecID==5)))
	{
		$Error = "Select Region ";
		$valid = 0;
	}
	else if(($TerritoryRecID=='' && ($DocumentTypeRecID==1 || $DocumentTypeRecID==2 || $DocumentTypeRecID==5)) )
	{
		$Error = "Select Territory";
		$valid = 0;
	}
	else if($HeadquarterRecID=='' && ($DocumentTypeRecID==1 || $DocumentTypeRecID==2 || $DocumentTypeRecID==5))
	{
		$Error = "Select Headquarter";
		$valid = 0;
	}
	else if($EmployeeRecID=='' && ($DocumentTypeRecID==1 || $DocumentTypeRecID==5 || $DocumentTypeRecID==2))
	{
		$Error = "Select Employee";
		$valid = 0;
	}
	else if($CustomerRecID=='' && ($DocumentTypeRecID<2))
	{
		$Error = "Select Customer";
		$valid = 0;
	}
	
	else if($value=='' && $DocumentTypeRecID==1)
	{
		$Error = "Enter Value";
		$valid = 0;
	}
	else if($DocumentTypeRecID ==2 && $Validity=='')
	{
		$Error = "Enter Validity";
		$valid = 0;
	}
	else if($DocumentTypeRecID==2 && $SecurityDepositApplicable=='')
	{
		$Error = "Select Security Deposit Applicable";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $SecurityDepositCategoryRecID=='')
	{
		$Error = "Select Security Deposit Category";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $SecurityDepositType=='')
	{
		$Error = "Select Security Deposit Type";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $SecurityDepositNo=='')
	{
		$Error = "Enter Security Deposit No";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $SecurityDepositAmount=='')
	{
		$Error = "Enter Security Deposit Amount";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $SecurityDepositDate=='')
	{
		$Error = "Enter Security Deposit Date";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $BankName=='')
	{
		$Error = "Enter Bank Name";
		$valid = 0;
	}
	else if($SecurityDepositApplicable==1 && $BranchName=='')
	{
		$Error = "Enter Branch Name";
		$valid = 0;
	}
	else if($DocumentTypeRecID==3 && $DocumentName=='')
	{
		$Error = "Enter Document Name";
		$valid = 0;
	}
	else if($DocumentTypeRecID==4 && $DocumentName=='')
	{
		$Error = "Enter Document Name";
		
		$valid = 0;
	}
	
	else if($DocumentTypeRecID==5 && $PO=='')
	{
		$Error = "Select PO";
		$valid = 0;
	}
	else if($DocumentTypeRecID==5 && $Instrument=='')
	{
		$Error = "Select Instrument";
		$valid = 0;
	}
	else if($DocumentTypeRecID==5 && $InstrumentSrNo=='')
	{
		$Error = "Enter Instrument Sr No";
		$valid = 0;
	}
	else if($DocumentTypeRecID==5 && $InstallationDate=='')
	{
		$Error = "Enter Installation Date";
		$valid = 0;
	}
	else if($DocumentTypeRecID==5 && $AMCMonths=='')
	{
		$Error = "Enter AMC Months";
		$valid = 0;
	}
	else if($DocumentTypeRecID==5 && $AMCValue=='')
	{
		$Error = "Enter AMC Value";
		$valid = 0;
	}
	else if($DocumentTypeRecID==5 && $IQOQPQApplicable=='')
	{
		$Error = "Select IQOQPQ Applicable";
		$valid = 0;
	}
	else if($IQOQPQApplicable==1 && $PerformedDate=='')
	{
		$Error = "Enter Performed Date";
		$valid = 0;
	}
	else if($IQOQPQFilePath=="" && $IQOQPQApplicable==1)
	{
		
		$Error = "Select IQ / OQ / PQ File";
		$valid = 0;
	}
	else if($UploadDocPath=="" )
	{
		
		$Error = "Select Document File";
		$valid = 0;
	}

	/*else if($_FILES['fileuploadIQOQPQ']['name']!="" && $IQOQPQApplicable==1)
	{
		$VFileSize	= $_FILES['fileuploadIQOQPQ']['size'];
		if($VFileSize>5242880)
		{
			$Error='File Size Should be Less Than 5 MB!';
			$valid = 0;
		}
	}

	else if($_FILES['fileuploadx']['name']!="")
	{
		$VFileSize	= $_FILES['fileuploadx']['size'];
		if($VFileSize>5242880)
		{
			$Error='File Size Should be Less Than 5 MB!';
			$valid = 0;
		}
	}*/
	else
	{
	$current_date=date("Y-m-d");
	$current_time=date("His");
	
	if($IQOQPQApplicable==1)
	{  
		$PreviousIQOQPQFilePath			= $_POST['PreviousIQOQPQFilePath'];
		
		if($_FILES['fileuploadIQOQPQ']['name']!="")
		{	
		//echo $IQOQPQFilePath;	
			$Vtarget=basename($_FILES['fileuploadIQOQPQ']['name']);
			$VfilenameArray=explode(".",$Vtarget);
			$Vextension=$VfilenameArray[1];
			if(($Vextension=='pdf') || ($Vextension=='PDF') || ($Vextension=='jpeg') || ($Vextension=='JPEG') || ($Vextension=='jpg') || ($Vextension=='JPG') || ($Vextension=='png') || ($Vextension=='PNG'))
			{
				$VFileSize	= $_FILES['fileuploadIQOQPQ']['size'];
				
				if($VFileSize<5242880)
				{
					//basic file validations working.Temporarily Save the file in UPLOADS/ folder and later delete.
					$TMPtemp=$_FILES['fileuploadIQOQPQ']['tmp_name'];
					$TMPdir="../../UPLOADS/DocumentIndex/IQOQPQ";
					$NextPageUpload = "UPLOADS/DocumentIndex/IQOQPQ";
					$TMPtarget=basename($_FILES['fileuploadIQOQPQ']['name']);
					$TMPfilenameArray=explode(".",$TMPtarget);
					$TMPname=$TMPfilenameArray[0];
					$TMPextension=$TMPfilenameArray[1];
					$TMPpath=move_uploaded_file($_FILES['fileuploadIQOQPQ']['tmp_name'],$TMPdir."/IQOQPQ".$current_date."_".$current_time.".".$TMPextension);
					$TMPFilePath=$TMPdir."/IQOQPQ".$current_date."_".$current_time.".".$TMPextension;
					$IQOQPQFilePath=$NextPageUpload."/IQOQPQ".$current_date."_".$current_time.".".$TMPextension;
	
					}
				else 
				{
					$Error='File Size Should be Less Than 5 MB!';
					$IQOQPQFilePath=$PreviousIQOQPQFilePath;
					$valid = 0;
				}
			}
			else
			{
				$Error='Selected File Should be pdf,jpeg,png file!';
				$valid = 0;
			}		
		}
		
	}
	
	
						
	
	if($DocumentTypeRecID==1)
	{
	$Foldername="PurchaseOrder";
	}
	
	if($DocumentTypeRecID==2)
	{
	$Foldername="RateContract";
	}
	
	if($DocumentTypeRecID==3)
	{
	$Foldername="Tenders";
	}
	
	if($DocumentTypeRecID==4)
	{
	$Foldername="ReferenceDoc";
	}
	
	if($DocumentTypeRecID==5)
	{
	$Foldername="InstallationDoc";
	}
	
	$File_in_TMPH				= 0;
	$target_dirH 				= "../../UPLOADS/DocumentIndex/".$Foldername."/";	
	
	$UploadDocPath					 = $_POST['fileuploadTXT'];
	$PreviousUploadDocPath			= $_POST['PreviousUploadDocPath'];
	$NextPgUpPath				    = $UploadDocPath;
	
	
		if($_FILES['fileuploadx']['name']!='')
		{		
			$Vtarget=basename($_FILES['fileuploadx']['name']);
			$VfilenameArray=explode(".",$Vtarget);
			$Vextension=$VfilenameArray[1];
			if(($Vextension=='pdf') || ($Vextension=='PDF') || ($Vextension=='jpeg') || ($Vextension=='JPEG') || ($Vextension=='jpg') || ($Vextension=='JPG') || ($Vextension=='png') || ($Vextension=='PNG'))
			{
				$VFileSize	= $_FILES['fileuploadx']['size'];
			
				if($VFileSize<5242880)
				{
					//basic file validations working.Temporarily Save the file in UPLOADS/ folder and later delete.
					$TMPtemp=$_FILES['fileuploadx']['tmp_name'];
					$TMPdir="../../UPLOADS/DocumentIndex/".$Foldername;
					$NextPageUpload = "UPLOADS/DocumentIndex/".$Foldername;
					$TMPtarget=basename($_FILES['fileuploadx']['name']);
					$TMPfilenameArray=explode(".",$TMPtarget);
					$TMPname=$TMPfilenameArray[0];
					$TMPextension=$TMPfilenameArray[1];
					$TMPpath=move_uploaded_file($_FILES['fileuploadx']['tmp_name'],$TMPdir."/DocumentIndex".$current_date."_".$current_time.".".$TMPextension);
					$TMPFilePath=$TMPdir."/DocumentIndex".$current_date."_".$current_time.".".$TMPextension;
					$NextPgUpPath=$NextPageUpload."/DocumentIndex".$current_date."_".$current_time.".".$TMPextension;
					
					
					
				}
				else
				{
					$Error="File Size Should be Less Than 5 MB!";
					$UploadDocPath=$PreviousUploadDocPath;
					$valid = 0;
				}
			}
			else
			{
				$Error="Selected File Should be pdf,jpeg,png file!";
				$valid = 0;
			}		
		}
		else
		{
			 $NextPgUpPath=$PreviousUploadDocPath;
		}
	
	}
	
	if($Error=='')
	{						
			if($DocumentIndexRecID=='')//Insert
			{
				$Active = 1;
			
				//1. header table
				// -----------------------------------------------------------------------------------------------------------------------------
				$DocumentIndexinsert_query = "INSERT INTO document_index_header(DocumentTypeRecID,DocNo,DocDate,RegionRecID,TerritoryRecID,HQRecID,EmployeeRecID,CustomerRecID,CustomerSegmentRecID,
										Value,Active,UploadDocPath,UploadDateTime,UserRecID,ValidityMonths,SecurityDepositAppl,SecurityDepositCategoryRecID,SecurityDepositTypeRecID,
										SecurityDepositNo,SecurityDepositAmount,SecurityDepositDate,BankRecID,BranchName,DocName,DocDescription,
										DocumentSubTypeRecID,Notify,InstrumentSrNo,InstallationDate,AMCMonths,AMCValue,IQOQPQAppl,IQOQPQDatePerformed,
										IQOQPQFilePath,PORecID,POInstrumentRecID)
										VALUES(:DocumentTypeRecID,:DocumentNo,:DocumentDate,:RegionRecID,:TerritoryRecID,:HeadquarterRecID,:EmployeeRecID,:CustomerRecID,:CustomerSegmentRecID,
										:Value,:Active,:NextPgUpPath,:datetime,:LoggedInUser,:Validity,:SecurityDepositApplicable,:SecurityDepositCategoryRecID,:SecurityDepositType,
										:SecurityDepositNo,:SecurityDepositAmount,:SecurityDepositDate,:BankRecID,:BranchName,:DocumentName,:DocumentDesc,
										:SubTypeRecID,:Notify,:InstrumentSrNo,:InstallationDate,:AMCMonths,:AMCValue,:IQOQPQApplicable,:PerformedDate,
										:IQOQPQFilePath,:PO,:Instrument)";
				$DIiq = $pdo->prepare($DocumentIndexinsert_query);
				$DIiq->bindValue('DocumentTypeRecID', $DocumentTypeRecID);
				$DIiq->bindValue('DocumentNo', $DocumentNo);
				$DIiq->bindValue('DocumentDate', $DocumentDate);
				$DIiq->bindValue('RegionRecID', $RegionRecID);
				$DIiq->bindValue('TerritoryRecID', $TerritoryRecID);
				$DIiq->bindValue('HeadquarterRecID', $HeadquarterRecID);
				$DIiq->bindValue('EmployeeRecID', $EmployeeRecID);
				$DIiq->bindValue('CustomerRecID', $CustomerRecID);
				$DIiq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
				$DIiq->bindValue('Value', $value);
				$DIiq->bindValue('Active', $Active);
				$DIiq->bindValue('NextPgUpPath', $NextPgUpPath);
				$DIiq->bindValue('datetime', $datetime);
				$DIiq->bindValue('LoggedInUser', $LoggedInUser);
				$DIiq->bindValue('Validity', $Validity);
				$DIiq->bindValue('SecurityDepositApplicable', $SecurityDepositApplicable);
				$DIiq->bindValue('SecurityDepositCategoryRecID', $SecurityDepositCategoryRecID);
				$DIiq->bindValue('SecurityDepositType', $SecurityDepositType);
				$DIiq->bindValue('SecurityDepositNo', $SecurityDepositNo);
				$DIiq->bindValue('SecurityDepositAmount', $SecurityDepositAmount);
				$DIiq->bindValue('SecurityDepositDate', $SecurityDepositDate);
				$DIiq->bindValue('BankRecID', $BankRecID);
				$DIiq->bindValue('BranchName', $BranchName);
				$DIiq->bindValue('DocumentName', $DocumentName);
				$DIiq->bindValue('DocumentDesc', $DocumentDesc);
				$DIiq->bindValue('SubTypeRecID', $SubTypeRecID);
				$DIiq->bindValue('Notify', $Notify);
				$DIiq->bindValue('InstrumentSrNo', $InstrumentSrNo);
				$DIiq->bindValue('InstallationDate', $InstallationDate);
				$DIiq->bindValue('AMCMonths', $AMCMonths);
				$DIiq->bindValue('AMCValue', $AMCValue);
				$DIiq->bindValue('IQOQPQApplicable', $IQOQPQApplicable);
				$DIiq->bindValue('PerformedDate', $PerformedDate);
				$DIiq->bindValue('IQOQPQFilePath', $IQOQPQFilePath);
				
				$DIiq->bindValue('PO', $PO);
				$DIiq->bindValue('Instrument', $Instrument);
				$DIiq->execute();
				
				$DocumentIndexRecID = $pdo->lastInsertId();
				
				if($DocumentTypeRecID==1)
				{
					if($ProductSegment !='')
					{
					foreach($_POST['ProductSegment'] as $selected) 
	
						 {
						  $ProductSegmentRecID = $selected;
							   if($ProductSegmentRecID!="")
	
							   {
	
								  array_push($a,$selected);
								  
								  
									$insert_child_query="INSERT INTO document_index_ch1 (DocIndexRecID,ProductSegmentRecID) 																																VALUES(:DocumentIndexRecID,:ProductSegmentRecID)";
									
									$icq = $pdo->prepare($insert_child_query);
									$icq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
									$icq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
									$icq->execute();
								}
							}
						}
				}	
				else
				{	
					if($ProductSegment !='')
					{
					
					foreach($_POST['RCProductSegment'] as $selected) 
	
						 {
						  $ProductSegmentRecID = $selected;
							   if($ProductSegmentRecID!="")
	
							   {
	
								  array_push($a,$selected);
								  
								  
									$insert_child_query="INSERT INTO document_index_ch1 (DocIndexRecID,ProductSegmentRecID) 																																VALUES(:DocumentIndexRecID,:ProductSegmentRecID)";
									
									$icq = $pdo->prepare($insert_child_query);
									$icq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
									$icq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
									$icq->execute();
								}
							}
						}
				}	
				
			
				$Error = '';
			}
			else if($DocumentIndexRecID!='')//Update
			{				
				if(isset($_POST['Active']))
				{
					$Active = 1;
				}
				else
				{
					$Active = 0;
				}
		
				//1. header table
				//-----------------------------------------------------------------------------------------------------------------------------
				$DocIndexupdate_query = "UPDATE document_index_header SET DocNo=:DocumentNo,DocDate=:DocumentDate,RegionRecID=:RegionRecID,TerritoryRecID=:TerritoryRecID,
										HQRecID=:HeadquarterRecID,EmployeeRecID=:EmployeeRecID,CustomerRecID=:CustomerRecID,CustomerSegmentRecID=:CustomerSegmentRecID,
										Value=:Value,Active=:Active,UploadDocPath=:NextPgUpPath,UploadDateTime=:datetime,UserRecID=:LoggedInUser,
										ValidityMonths=:Validity,SecurityDepositAppl=:SecurityDepositApplicable,
										SecurityDepositCategoryRecID=:SecurityDepositCategoryRecID,SecurityDepositTypeRecID=:SecurityDepositType,
										SecurityDepositNo=:SecurityDepositNo,
										SecurityDepositAmount=:SecurityDepositAmount,
										SecurityDepositDate=:SecurityDepositDate,BankRecID=:BankRecID,BranchName=:BranchName,
										DocName=:DocumentName,DocDescription=:DocumentDesc,
										DocumentSubTypeRecID=:SubTypeRecID,Notify=:Notify,InstrumentSrNo=:InstrumentSrNo,InstallationDate=:InstallationDate,
										AMCMonths=:AMCMonths,AMCValue=:AMCValue,IQOQPQAppl=:IQOQPQApplicable,IQOQPQDatePerformed=:PerformedDate,
										IQOQPQFilePath=:IQOQPQFilePath,PORecID=:PO,POInstrumentRecID=:Instrument
										WHERE RecID=:DocumentIndexRecID";
				$DIuq = $pdo->prepare($DocIndexupdate_query);
				$DIuq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
			//	$DIuq->bindValue('DocumentTypeRecID', $DocumentTypeRecID);
				$DIuq->bindValue('DocumentNo', $DocumentNo);
				$DIuq->bindValue('DocumentDate', $DocumentDate);
				$DIuq->bindValue('RegionRecID', $RegionRecID);
				$DIuq->bindValue('TerritoryRecID', $TerritoryRecID);
				$DIuq->bindValue('HeadquarterRecID', $HeadquarterRecID);
				$DIuq->bindValue('EmployeeRecID', $EmployeeRecID);
				$DIuq->bindValue('CustomerRecID', $CustomerRecID);
				$DIuq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
				$DIuq->bindValue('Value', $value);
				$DIuq->bindValue('Active', $Active);
				$DIuq->bindValue('NextPgUpPath', $NextPgUpPath);
				$DIuq->bindValue('datetime', $datetime);
				$DIuq->bindValue('LoggedInUser', $LoggedInUser);
				$DIuq->bindValue('Validity', $Validity);
				$DIuq->bindValue('SecurityDepositApplicable', $SecurityDepositApplicable);
				$DIuq->bindValue('SecurityDepositCategoryRecID', $SecurityDepositCategoryRecID);
				$DIuq->bindValue('SecurityDepositType', $SecurityDepositType);
				$DIuq->bindValue('SecurityDepositNo', $SecurityDepositNo);
				$DIuq->bindValue('SecurityDepositAmount', $SecurityDepositAmount);
				$DIuq->bindValue('SecurityDepositDate', $SecurityDepositDate);
				$DIuq->bindValue('BankRecID', $BankRecID);
				$DIuq->bindValue('BranchName', $BranchName);
				$DIuq->bindValue('DocumentName', $DocumentName);
				$DIuq->bindValue('DocumentDesc', $DocumentDesc);
				$DIuq->bindValue('SubTypeRecID', $SubTypeRecID);
				$DIuq->bindValue('Notify', $Notify);
				$DIuq->bindValue('InstrumentSrNo', $InstrumentSrNo);
				$DIuq->bindValue('InstallationDate', $InstallationDate);
				$DIuq->bindValue('AMCMonths', $AMCMonths);
				$DIuq->bindValue('AMCValue', $AMCValue);
				$DIuq->bindValue('IQOQPQApplicable', $IQOQPQApplicable);
				$DIuq->bindValue('PerformedDate', $PerformedDate);
				$DIuq->bindValue('IQOQPQFilePath', $IQOQPQFilePath);
				
				$DIuq->bindValue('PO', $PO);
				$DIuq->bindValue('Instrument', $Instrument);
				$DIuq->execute();
				
				//echo $PreviousUploadDocPath.'_'.$NextPgUpPath;
				//exit;
				
				if($PreviousUploadDocPath != $NextPgUpPath)
				{
				
				 unlink('../../'.$PreviousUploadDocPath);
				 
				}
				
				$ucq = $pdo->prepare("DELETE FROM document_index_ch1 
									WHERE DocIndexRecID=$DocumentIndexRecID");		
				$ucq->execute();
				
				/*$ucq = $pdo->prepare("DELETE FROM document_index_ch2 
									WHERE DocIndexRecID=$DocumentIndexRecID");		
				$ucq->execute();
				*/
							
				if($DocumentTypeRecID==1)
				{
					/* if($InsChCount<=0)
					 {*/				
						if($ProductSegment !='')
						{
						foreach($_POST['ProductSegment'] as $selected) 
		
							 {
							  $ProductSegmentRecID = $selected;
								   if($ProductSegmentRecID!="")
		
								   {
		
									  array_push($a,$selected);
									 
		
										$insert_child_query="INSERT INTO document_index_ch1 (DocIndexRecID,ProductSegmentRecID) 																																VALUES(:DocumentIndexRecID,:ProductSegmentRecID)";
										
										$icq = $pdo->prepare($insert_child_query);
										$icq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
										$icq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
										$icq->execute();
									}
							}
							
							if (!in_array(1, $a)  && $InsChCount==0)
							{
								$ucq = $pdo->prepare("DELETE FROM document_index_ch2 
											WHERE DocIndexRecID=$DocumentIndexRecID");		
								$ucq->execute();
							}
							
						}
					//}		
				}
				else
				{
				
						if($ProductSegment !='')
						{
						foreach($_POST['RCProductSegment'] as $selected) 
		
							 {
							  $ProductSegmentRecID = $selected;
								   if($ProductSegmentRecID!="")
		
								   {
		
									  array_push($a,$selected);
									  
		
										$insert_child_query="INSERT INTO document_index_ch1 (DocIndexRecID,ProductSegmentRecID) 																																VALUES(:DocumentIndexRecID,:ProductSegmentRecID)";
										
										$icq = $pdo->prepare($insert_child_query);
										$icq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
										$icq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
										$icq->execute();
									}
							}
							
							if (!in_array(1, $a))
							{
								$ucq = $pdo->prepare("DELETE FROM document_index_ch2 
											WHERE DocIndexRecID=$DocumentIndexRecID");		
								$ucq->execute();
							}
							
						}
				
				}	
				
				$Error = '';
			}
			
			if($DocumentTypeRecID==5)
			{
			
				$DocIndexchildupdate_query = "UPDATE document_index_ch2 
											SET InstallationDocRecID=:DocumentIndexRecID,InsSrNo=:InstrumentSrNo,InstallationDate=:InstallationDate
											WHERE RecID=:Instrument";
				$dichildq = $pdo->prepare($DocIndexchildupdate_query);
				$dichildq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
				$dichildq->bindValue('InstrumentSrNo', $InstrumentSrNo);
				$dichildq->bindValue('InstallationDate', $InstallationDate);
				$dichildq->bindValue('Instrument', $Instrument);
				$dichildq->execute();
			}	
		
			
			if(isset($_POST['Next']))
			{
			if($Edit=='') {$Edit=1;} 
			
				if(!headers_sent())	
				{
					header("Location:DocumentIndexChild.php?DocumentIndexRecID=$DocumentIndexRecID&Edit=$Edit");
				}
				else
				{
					echo "<script>window.location.href='DocumentIndexChild.php?DocumentIndexRecID=$DocumentIndexRecID&Edit=$Edit';</script>";
				}


			}
			else
			{
				if(!headers_sent())	
				{
					header("Location:DocumentIndexView.php");
				}
				else
				{
					echo "<script>window.location.href='DocumentIndexView.php';</script>";
				}
			}
	}
 }
 else if(isset($_POST['Next']))
 {
 	
 	if(!headers_sent())	
	{
		header("Location:DocumentIndexChild.php?DocumentIndexRecID=$DocumentIndexRecID&Edit=$Edit");
	}
	else
	{
		echo "<script>window.location.href='DocumentIndexChild.php?DocumentIndexRecID=$DocumentIndexRecID&Edit=$Edit';</script>";
	}
 }	
}


include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../DocumentIndex/DocumentIndexView.php">Document Index</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-file-text"></i><strong class="h5">Document Index </strong>
				<div class="card-actions">
					<button onClick="window.location='../DocumentIndex/DocumentIndexView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="DocumentIndexNewForm" method="post" action="" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
			<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable;?>">
			<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable;?>">
			<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable;?>">
			<input type="hidden" name="Designation" id="Designation" value="<?php echo $Designation;?>">
			<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser;?>">
			<input type="hidden" name="SecurityDepositApplicableHidn" id="SecurityDepositApplicableHidn" value="<?php echo $SecurityDepositApplicable;?>">
			<input type="hidden" name="IQOQPQApplicableHidn" id="IQOQPQApplicableHidn" value="<?php echo $IQOQPQApplicable;?>">
			<input type="hidden" name="DocumentTypeRecIDhdn" id="DocumentTypeRecIDhdn" value="<?php echo $DocumentTypeRecID;?>">
			<input type="hidden" name="DocIndexProductIDhdn" id="DocIndexProductIDhdn" value="<?php echo $Instrument;?>">
			
			<input type="hidden" name="PreviousUploadDocPath" id="PreviousUploadDocPath" value="<?php echo $UploadDocPath;?>">
			<input type="hidden" name="PreviousIQOQPQFilePath" id="PreviousIQOQPQFilePath" value="<?php echo $IQOQPQFilePath;?>">
			
			
			<input type="hidden" name="SubTypeRecIDHdn" id="SubTypeRecIDHdn" value="<?php echo $SubTypeRecID;?>">
			
			
			<input type="hidden" name="PORecIDhdn" id="PORecIDhdn" value="<?php echo $PO;?>">
			
			<input type="hidden" name="Edit" id="Edit" value="<?php echo $Edit;?>">
			
			
			<input type="hidden" name="Error" id="Error" value="<?php echo $Error;?>">
			
			
			
			<input type="hidden" name="InstallationDocRecIDhdn" id="InstallationDocRecIDhdn" value="<?php echo $InstallationDocRecID;?>">
			
			<input type="hidden" name="CustomerSegmentRecIDhdn" id="CustomerSegmentRecIDhdn" >
			
			
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
						
						
								<label class="control-label" for="DocumentTypeRecID"> Document Type :<font style="color:#FF0000">*</font></label>
							<select class="form-control form-control" name="DocumentTypeRecID" id="DocumentTypeRecID"  oninput="return OnDocumentTypeSelect();" 
							<?php if($Edit!='') {?>  disabled="disabled" <?php }?> >
							<option value="">SELECT</option>
							<?php
							$SelectDocumentTypeQry = $pdo->prepare("SELECT * FROM document_type ORDER BY  DocumentType");
							$SelectDocumentTypeQry->execute();
							$SelectDocumentTypeQryDS = $SelectDocumentTypeQry->fetchAll();
							foreach($SelectDocumentTypeQryDS as $dtrow)
							{
								$DTRecID			= $dtrow['RecID'];
								$DTDocumentType		= $dtrow['DocumentType'];
							?>
							<option value="<?php echo $DTRecID;?>" <?php if($DTRecID==$DocumentTypeRecID){?> selected="selected"<?php }?>><?php echo $DTDocumentType;?></option>
							<?php
							}
							?>
							</select>
							</div>
							
							<div class="form-group" id="DocSubTypeDiv" style="display:none">
								<label class="form-control-label" for="DocSubType">Document Subtype <font style="color:#FF0000">*</font></label>
								<select class="form-control" name="DocSubType" id="DocSubType"  <?php if($Edit==2) { ?> disabled="disabled" <?php }?>
								 >
								<option value="">SELECT</option>
								<?php
								$SelectDocSubTypeTxt = "SELECT * FROM doc_sub_type ";
								
								if($Edit!='')
								{
								$SelectDocSubTypeTxt.=" WHERE DocumentTypeRecID=$DocumentTypeRecID ";
								} 
								$SelectDocSubTypeTxt.="	ORDER BY SubType ";
								$SelectDocSubTypeQry=$pdo->prepare($SelectDocSubTypeTxt);
								$SelectDocSubTypeQry->execute();
								$SelectDocSubTypeQryDS = $SelectDocSubTypeQry->fetchAll();
								foreach($SelectDocSubTypeQryDS as $rrow)
								{
									$RRecID			= $rrow['RecID'];
									$RSubType		= $rrow['SubType'];
								?>
								<option value="<?php echo $RRecID;?>" <?php if($RRecID==$SubTypeRecID){?> selected="selected"<?php }?>><?php echo $RSubType;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="DocumentNoDiv" style="display:none">
							<label class="control-label-sm" for="DocumentNo"> Document No :
							</label><span style="color:#FF0000;display:none;" id="DocNoStar">*</span>
								<input type="text" class="form-control form-control" id="DocumentNo" name="DocumentNo" 
								placeholder="Document No"  value="<?php echo $DocumentNo;?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?>
								 onKeyPress="return checkAlphaNumericHifunWithoutSpace();">
							</div>
							
							
							<div class="form-group" id="DocumentDateDiv" style="display:none">
							<label class="control-label-sm"  for="DocumentDate" style="width:20%;">Document Date <font style="color:#FF0000;">*</font></label> 
				
								<input type="date" class="form-control" id="DocumentDate" name="DocumentDate" placeholder="Document Date" value="<?php echo $DocumentDate;?>"  tabindex="2" max="<?php echo $CurrentDate;?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?> >
							</div>
							
							
							<div class="form-group" id="DocumentNameDiv" style="display:none">
							<label class="control-label-sm" for="DocumentName"> Document Name :<font style="color:#FF0000;">*</font></label>
								<input type="text" class="form-control form-control" id="DocumentName" name="DocumentName" 
								placeholder="Document Name"  value="<?php echo $DocumentName;?>"<?php if($Edit==2) { ?> readonly="readonly" <?php }?>
								 onKeyPress="return checkAlphaNumeric();">
							</div>
							
							<div class="form-group" id="DocumentDescDiv" style="display:none">
								<label class="form-control-label" for="DocumentDesc">Document Desc.:</label>
								<textarea class="form-control" id="DocumentDesc" name="DocumentDesc" placeholder="Document Description" 
								 onKeyPress="return NoSpecialCharValidation();"  style="height:116px;" 
								 <?php if($Edit==2) { ?> readonly="readonly" <?php }?>><?php echo $DocumentDesc;?></textarea>
							</div>
							
							
							
							
							
							
							<?php //echo $IRecID; ?>
							<div class="form-group" id="RegionDiv" style="display:none">
								<label class="form-control-label" for="RegionRecID">Region <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionRecID" id="RegionRecID"  tabindex="3" oninput="RegionChange(getValueById('RegionRecID',''),'1','1');" <?php if($Edit==2 || $InsChCount>0) { ?> disabled="disabled" <?php }?>>
								<option value="">SELECT</option>
								<?php
								$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY RegionName");
								$SelectRegionQry->execute();
								$SelectRegionQryDS = $SelectRegionQry->fetchAll();
								foreach($SelectRegionQryDS as $rrow)
								{
									$RRecID			= $rrow['RecID'];
									$RRegionName	= $rrow['RegionName'];
								?>
								<option value="<?php echo $RRecID;?>" <?php if($RRecID==$RegionRecID){?> selected="selected"<?php }?>><?php echo $RRegionName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							
							
							<div class="form-group" id="RegionTextDiv"  style="display:none">
							<label class="control-label-sm" for="RegionTextDiv"> Region :</label>
								<input type="text" class="form-control form-control" id="RegionText" name="RegionText" 
								placeholder="Region"  readonly="readonly" value="<?php echo $RegionName;?>"
								 >	
							</div>
							
							<div class="form-group" id="TerritoryDiv"  style="display:none">
								<label class="form-control-label" for="TerritoryRecID">Territory <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="TerritoryRecID" id="TerritoryRecID"
								<?php if($Edit==2 || $InsChCount>0) { ?> disabled="disabled" <?php }?>
								 oninvalid="toastr.error('Select Territory!','',{'closeButton':'true'});" tabindex="4" oninput="TerritoryChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');">
								<option value="">SELECT</option>
								<?php
								$SelectTerritoryQry = $pdo->prepare("SELECT * FROM region_territory WHERE RegionRecID=:RegionRecID ORDER BY TerritoryName");
								$SelectTerritoryQry->bindValue('RegionRecID',$RegionRecID);
								$SelectTerritoryQry->execute();
								$SelectTerritoryQryDS = $SelectTerritoryQry->fetchAll();
								foreach($SelectTerritoryQryDS as $rrow)
								{
									$TRecID			= $rrow['RecID'];
									$TTerritoryName	= $rrow['TerritoryName'];
								?>
								<option value="<?php echo $TRecID;?>" <?php if($TRecID==$TerritoryRecID){?> selected="selected"<?php }?>><?php echo $TTerritoryName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="TerritoryTextDiv"  style="display:none">
							<label class="control-label-sm" for="TerritoryText"> Territory :</label>
								<input type="text" class="form-control form-control" id="TerritoryText" name="TerritoryText" 
								placeholder="Territory" readonly="readonly" value="<?php echo $TerritoryName;?>"
								 >	
							</div>
							
							<div class="form-group" id="HeadquarterDiv"  style="display:none">
								<label class="form-control-label" for="RegionTerritoryHQRecID">Headquarter <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" oninvalid="toastr.error('Select Headquarter!','',{'closeButton':'true'});" tabindex="5" <?php if($Edit==2 || $InsChCount>0) { ?> disabled="disabled" <?php }?> oninput="CustomerChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),getValueById('RegionTerritoryHQRecID','')); EmployeeChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),getValueById('RegionTerritoryHQRecID',''));
POChangeOnRegTerrHQ(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),getValueById('RegionTerritoryHQRecID',''));">
								<option value="">SELECT</option>
								<?php
								$SelectHQQry = $pdo->prepare("SELECT * FROM region_territory_hq 
																WHERE RegionRecID=:RegionRecID AND RegionTerritoryRecID=:RegionTerritoryRecID
																ORDER BY RegionTerritoryHQName");
								$SelectHQQry->bindValue('RegionRecID',$RegionRecID);
								$SelectHQQry->bindValue('RegionTerritoryRecID',$TerritoryRecID);
								$SelectHQQry->execute();
								$SelectHQQryDS = $SelectHQQry->fetchAll();
								foreach($SelectHQQryDS as $rrow)
								{
									$HRecID					= $rrow['RecID'];
									$HRegionTerritoryHQName	= $rrow['RegionTerritoryHQName'];
								?>

								<option value="<?php echo $HRecID;?>" <?php if($HRecID==$HeadquarterRecID){?> selected="selected"<?php }?>><?php echo $HRegionTerritoryHQName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="HeadquarterTextDiv"  style="display:none">
							<label class="control-label-sm" for="HeadquarterTextDiv"> Headquarter :</label>
								<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" 
								placeholder="Headquarter" readonly="readonly" value="<?php echo $RegionTerritoryHQName;?>"
								 >	
							</div>
							
							
							<div class="form-group" id="EmployeeDiv" style="display:none">
								<label class="form-control-label" for="EmployeeRecID">Employee <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="EmployeeRecID" id="EmployeeRecID" oninvalid="toastr.error('Select Employee!','',{'closeButton':'true'});" <?php if($Edit==2) { ?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php
								$SelectEmployeeTxt = "SELECT * FROM employee 	
													  WHERE RecID!=-1 AND Active=1 AND DesignationRecID IN (3,7,8,9) ";
													  
								if($RegionRecID!=0 || $RegionRecID!='')
								{
									$SelectEmployeeTxt.=" AND RegionRecID=:RegionRecID ";
								}
								if($TerritoryRecID!=0 || $TerritoryRecID!='')
								{
									$SelectEmployeeTxt.=" AND TerritoryRecID=:TerritoryRecID ";
								}
								if($HeadquarterRecID!=0 || $HeadquarterRecID!='')
								{
									$SelectEmployeeTxt.=" AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID ";
								}
								
								$SelectEmployeeTxt.=" ORDER BY EmployeeName ";
								$SelectEmployeeQry	 =$pdo->prepare($SelectEmployeeTxt);										
								if($RegionRecID!=0 || $RegionRecID!='')
								{							
									$SelectEmployeeQry->bindValue('RegionRecID',$RegionRecID);
								}
								if($TerritoryRecID!=0 || $TerritoryRecID!='')
								{
									$SelectEmployeeQry->bindValue('TerritoryRecID',$TerritoryRecID);
								}
								if($HeadquarterRecID!=0 || $HeadquarterRecID!='')
								{
									$SelectEmployeeQry->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
								}
								
								$SelectEmployeeQry->execute();
								$SelectEmployeeQryDS = $SelectEmployeeQry->fetchAll();
								foreach($SelectEmployeeQryDS as $erow)
								{
									$ERecID					= $erow['RecID'];
									$EEmployeeName			= $erow['EmployeeName'];
								?>

								<option value="<?php echo $ERecID;?>" <?php if($ERecID==$EmployeeRecID){?> selected="selected"<?php }?> ><?php echo $EEmployeeName;?></option>
								<?php
								}
								?>
								</select>
							</div>
			
	
								<div class="form-group" id="EmployeeTextDiv"  style="display:none">
							<label class="control-label-sm" for="EmployeeText"> Employee :</label>
								<input type="text" class="form-control form-control" id="EmployeeText" name="EmployeeText" 
								placeholder="Headquarter" readonly="readonly" value="<?php echo $EmployeeName;?>"
								 >	
							</div>
							
							
							<?php //echo $RegionRecID."_".$TerritoryRecID."__".$HeadquarterRecID."_".$PO; ?>
							
							<div class="form-group" id="PODiv" style="display:none">
								<label class="form-control-label" for="PO">PO <font style="color:#FF0000">*</font></label>
								<select class="form-control" name="PO" id="PO"<?php if($Edit!='') {?>  disabled="disabled" <?php }?>  
								 oninput="POChange(getValueById('PO'),getValueById('Edit'),getValueById('InstallationDocRecIDhdn'));" >
								<option value="">SELECT</option>
								<?php
								$SelectPOTxt = "SELECT DISTINCT DIch.DocIndexRecID,DocNo 
															FROM document_index_header dih
															 LEFT JOIN document_index_ch2 DIch ON DIch.DocIndexRecID=dih.RecID
															 WHERE dih.DocumentTypeRecID=1 ";
								if($Edit=='')
								{
									$SelectPOTxt .=" AND dih.Active=1 AND InstallationDocRecID=0 ";
								}
								
								if($RegionRecID!=0 && $RegionRecID!='')
								{
									$SelectPOTxt .=" AND RegionRecID=:RegionRecID ";
								}
								if($TerritoryRecID!=0 && $TerritoryRecID!='')
								{
									$SelectPOTxt .=" AND TerritoryRecID=:TerritoryRecID ";
								}
								if($HeadquarterRecID!=0 && $HeadquarterRecID!='')
								{
									$SelectPOTxt .=" AND HQRecID=:RegionTerritoryHQRecID ";
								}
								
								$SelectPOTxt .=" ORDER BY DocNo ";								 
								$SelectPOQry=$pdo->prepare($SelectPOTxt);	
								
								if($RegionRecID!=0 && $RegionRecID!='')
								{							
									$SelectPOQry->bindValue('RegionRecID',$RegionRecID);
								}
								if($TerritoryRecID!=0 && $TerritoryRecID!='')
								{
									$SelectPOQry->bindValue('TerritoryRecID',$TerritoryRecID);
								}
								if($HeadquarterRecID!=0 && $HeadquarterRecID!='')
								{
									$SelectPOQry->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
								}		 
														 
								
								$SelectPOQry->execute();
								$SelectPOQryDS = $SelectPOQry->fetchAll();
								foreach($SelectPOQryDS as $porow)
								{
									$PODocRecID			= $porow['DocIndexRecID'];
									$PODocNo			= $porow['DocNo'];
								//	$InstallationDocRecID			= $porow['InstallationDocRecID'];
								?> 
								<option value="<?php echo $PODocRecID;?>" <?php if($PODocRecID==$PO){?> selected="selected"<?php }?>><?php echo $PODocNo;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							
							<?php //echo $DocIndexProductID; ?>
							
							<div class="form-group" id="InstrumentDiv" style="display:none">
								<label class="form-control-label" for="Instrument">Instrument <font style="color:#FF0000">*</font></label>
								<select class="form-control" name="Instrument" id="Instrument" <?php if($Edit!='') {?>  disabled="disabled" <?php }?>  >
								<option value="">SELECT</option>
								<?php
								$SelectInstrumentQry = $pdo->prepare("SELECT p.ProductName,DIch.RecID,ps.PackSize,U.UnitOfMeasure,U.Abbrevation,
																		ps.UnitSize
																		FROM document_index_ch2 DIch
																	  LEFT JOIN product_packsize_ch ppc ON ppc.RecID=DIch.ProductRecID
																	  LEFT JOIN product p ON p.RecID=ppc.ProductRecID
																	  LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
																	  LEFT JOIN uom U ON U.RecID=ps.UOMRecID
																	  WHERE DIch.DocIndexRecID=:PO 
																	  ORDER BY p.ProductName");
								$SelectInstrumentQry->bindValue('PO',$PO);
								$SelectInstrumentQry->execute();
								$SelectInstrumentQryDS = $SelectInstrumentQry->fetchAll();
								foreach($SelectInstrumentQryDS as $rrow)
								{
									$RRecID			= $rrow['RecID'];
									$RProductName	= $rrow['ProductName'];
									$PackSize		=$rrow['PackSize'];
									$UnitSize		=$rrow['UnitSize'];
									$UnitOfMeasure  =$rrow['Abbrevation'];
													
								?>
								<option value="<?php echo $RRecID;?>" <?php if($RRecID==$Instrument){?> selected="selected"<?php }?>>
								<?php if($PackSize>1 && $UnitSize>1)
													{ 
													echo $RProductName.' '.$UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
													}
													if($PackSize==1 && $UnitSize>1)
													{
													echo $RProductName.' '.$UnitSize.' '.$UnitOfMeasure;
													}
													if($PackSize>1 && $UnitSize==1)
													{
													echo $RProductName.' '.$PackSize.' '.$UnitOfMeasure;
													}
													if($PackSize==1 && $UnitSize==1)
													{
													echo $RProductName.' '.'1 '.$UnitOfMeasure;
													}?>
								
								<?php //echo $RProductName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="InstrumentSrNoDiv" style="display:none">
								<label class="form-control-label" for="InstrumentSrNo">Instrument Sr. No. <font style="color:#FF0000">*</font></label>
							
								  <input type="text" class="form-control" id="InstrumentSrNo" name="InstrumentSrNo" 
								placeholder="Instrument Sr. No." value="<?php echo $InstrumentSrNo;?>" onKeyPress="return checkAlphaNumeric();" 
								<?php if($Edit==2) { ?> readonly="readonly" <?php }?>>
							</div>
							
							<div class="form-group" id="InstallationDateDiv" style="display:none">
							<label class="form-control-label" for="InstallationDate">Installation Date <font style="color:#FF0000;">*</font></label>
								<input type="date" class="form-control" id="InstallationDate" name="InstallationDate" placeholder="Installation Date" value="<?php echo $InstallationDate;?>"  tabindex="2" max="<?php echo $CurrentDate;?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?> >
							</div>
							
							<div class="form-group" id="AMCMonthsDiv" style="display:none">
								<label class="form-control-label" for="AMCMonths">AMC Months <font style="color:#FF0000;">*</font></label>
					
								  <input type="text" class="form-control" id="AMCMonths" name="AMCMonths" 
								placeholder="AMC Months" value="<?php echo $AMCMonths;?>" onKeyPress="return onlyNumbers();" 
								<?php if($Edit==2) { ?> readonly="readonly" <?php }?>>
							</div>
							
							
							<div class="form-group" id="AMCValueDiv" style="display:none">
								<label class="form-control-label" for="AMCValue">AMC Value <font style="color:#FF0000;">*</font></label>
								
								 <input type="text" class="form-control" id="AMCValue" name="AMCValue" 
								placeholder="AMC Value" value="<?php echo $AMCValue;?>" onKeyPress="return onlyNumbers();" 
								<?php if($Edit==2) { ?> readonly="readonly" <?php }?>>
							</div>
							
							
							<div class="form-group"  id="CustomerRCDiv" style="display:none">
						<label class="form-control-label" for="RCCustomerRecID">Customer <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RCCustomerRecID" id="RCCustomerRecID" oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" oninput="CustomerSegmentChange(getValueById('RCCustomerRecID',''));" 
								<?php if($Edit==2) { ?> disabled="disabled" <?php }?>>
								<option value="">SELECT</option>
								<?php
								$SelectCustomerTxt = "SELECT * FROM customer 
													WHERE RecID!=-1 AND Active=1 ";
								if($RegionRecID>0 && $RegionRecID!='')
								{
									$SelectCustomerTxt.=" AND RegionRecID=:RegionRecID ";
								}
								if($TerritoryRecID>0 & $TerritoryRecID!='')
								{
									$SelectCustomerTxt.=" AND TerritoryRecID=:TerritoryRecID ";
								}
								if($HeadquarterRecID>0 && $HeadquarterRecID!='')
								{
									$SelectCustomerTxt.=" AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID ";
								}
								
								$SelectCustomerTxt.=" ORDER BY CustomerName ";
												  
								$SelectCustomerQry	 =$pdo->prepare($SelectCustomerTxt);
								if($RegionRecID>0 && $RegionRecID!='')
								{
									$SelectCustomerQry->bindValue('RegionRecID',$RegionRecID);
								}
								if($TerritoryRecID>0 && $TerritoryRecID!='')
								{
									$SelectCustomerQry->bindValue('TerritoryRecID',$TerritoryRecID);
								}
								if($HeadquarterRecID>0 && $HeadquarterRecID!='')
								{
									$SelectCustomerQry->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
								}
								
								$SelectCustomerQry->execute();
								$SelectCustomerQryDS = $SelectCustomerQry->fetchAll();
								foreach($SelectCustomerQryDS as $crow)
								{
									$CRecID					= $crow['RecID'];
									$CCustomerName			= $crow['CustomerName'];
								?>

								<option value="<?php echo $CRecID;?>" <?php if($CRecID==$CustomerRecID){?> selected="selected"<?php }?>><?php echo $CCustomerName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group"  id="CustomerSegmentRCDiv" style="display:none">
							<label class="control-label-sm" for="RCCustomerSegment"> Customer Segment :</label>
								<input type="text" class="form-control form-control" id="RCCustomerSegment" name="RCCustomerSegment" 
								placeholder="Customer Segment" readonly="readonly"  value="<?php echo $CustomerSegment;?>"
								 >
							</div>

							 <div class="col-md-6" id="LeftDiv">
							 <div class="form-group " id="ProductSegmentRCDiv" style="display:none">
								<label id="ProductSegmentRCLbl" class="form-control-label" for="RCCustomerSegment">Product Segment &nbsp;</label><br/>
							<?php 
							
							$SelectProductSegment="SELECT cspsc.ProductSegmentRecID FROM document_index_ch1 cspsc
													LEFT JOIN document_index_header cs ON cs.RecID= cspsc.DocIndexRecID
							 						WHERE DocIndexRecID  ='$DocumentIndexRecID' "; 
							$SelectProductSegment1Qry	= $pdo->prepare($SelectProductSegment);
							$SelectProductSegment1Qry->execute(); 
							$SelectProductSegment1QryDS	= $SelectProductSegment1Qry->fetchAll(PDO::FETCH_ASSOC);
							
							foreach($SelectProductSegment1QryDS as $row)
							{
							$Array1[] = $row['ProductSegmentRecID'];
							}
							//echo $CustomerSegmentRecID;
							/*$SelectProductSegmentTxt="SELECT RecID,ProductSegment FROM productsegment 
													  WHERE RecID!=-1 "; 
							*/
							$SelectProductSegmentTxt="SELECT cspsch.ProductSegmentRecID,ps.ProductSegment FROM cust_seg_prod_seg_ch cspsch 
													 LEFT JOIN productsegment ps ON ps.RecID=cspsch.ProductSegmentRecID
													  WHERE cspsch.CustomerSegmentRecID='$CustomerSegmentRecID' "; 
							
							$SelectProductSegmentQry	= $pdo->prepare($SelectProductSegmentTxt);
							$SelectProductSegmentQry->execute();
							$SelectProductSegmentQryDS	= $SelectProductSegmentQry->fetchAll();
							
							$i=1;
							foreach($SelectProductSegmentQryDS as $row1)
							{
							$ProductSegmentRecID		= $row1['ProductSegmentRecID'];
							$ProductSegment				= $row1['ProductSegment'];


							?>
							<!--$('#FilProductRecID').append('<option value="">SELECT</option');-->	
							
							<label class="checkbox-inline" >
							<input type="checkbox" class="checkbox-info"  name="RCProductSegment[]"  id="<?php echo "RCProductSegment".$i;?>" 
							value="<?php echo $ProductSegmentRecID;?>"  onChange="return CustomerSegmentValidation();"     
						   <?php foreach($Array1 as $key => $x){ if(($ProductSegmentRecID) ==$x &&( $Edit!='')){?> checked="checked" <?php } }?> 
						   <?php if($Edit==2 || $InsChCount>0) { ?> disabled="disabled" <?php }?> /> 
						   <?php echo $ProductSegment;?>
							</label>
							<br/>
								
							<?php  	$i++;
							}?>
							</div>
							</div>
						</div>
						
						
					
							
						<div class="col-md-6">
							
							
							<div class="form-group"  id="CustomerDiv" style="display:none">
						<label class="form-control-label" for="CustomerRecID">Customer <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="CustomerRecID" id="CustomerRecID" oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" oninput="CustomerSegmentChange(getValueById('CustomerRecID',''));" 
								<?php if($Edit==2 || $InsChCount>0) { ?> disabled="disabled" <?php }?>>
								<option value="">SELECT</option>
								<?php
								$SelectCustomerTxt = "SELECT * FROM customer 
													WHERE Active=1 AND CustomerSegmentRecID>0 ";
								if($RegionRecID>0 && $RegionRecID!='')
								{
									$SelectCustomerTxt.=" AND RegionRecID=:RegionRecID ";
								}
								if($TerritoryRecID>0 && $TerritoryRecID!='')
								{
									$SelectCustomerTxt.=" AND TerritoryRecID=:TerritoryRecID ";
								}
								if($HeadquarterRecID>0 && $HeadquarterRecID!='')
								{
									$SelectCustomerTxt.=" AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID ";
								}
								
								$SelectCustomerTxt.=" ORDER BY CustomerName ";
												  
								$SelectCustomerQry	 =$pdo->prepare($SelectCustomerTxt);
								if($RegionRecID>0 && $RegionRecID!='')
								{
									$SelectCustomerQry->bindValue('RegionRecID',$RegionRecID);
								}
								if($TerritoryRecID>0 && $TerritoryRecID!='')
								{
									$SelectCustomerQry->bindValue('TerritoryRecID',$TerritoryRecID);
								}
								if($HeadquarterRecID>0 && $HeadquarterRecID!='')
								{
									$SelectCustomerQry->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
								}
								
								$SelectCustomerQry->execute();
								$SelectCustomerQryDS = $SelectCustomerQry->fetchAll();
								foreach($SelectCustomerQryDS as $crow)
								{
									$CRecID					= $crow['RecID'];
									$CCustomerName			= $crow['CustomerName'];
								?>

								<option value="<?php echo $CRecID;?>" <?php if($CRecID==$CustomerRecID){?> selected="selected"<?php }?>><?php echo $CCustomerName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group"  id="CustomerSegmentDiv" style="display:none">
							<label class="control-label-sm" for="CustomerSegment"> Customer Segment :</label>
								<input type="text" class="form-control form-control" id="CustomerSegment" name="CustomerSegment" 
								placeholder="Customer Segment" readonly="readonly"  value="<?php echo $CustomerSegment;?>"
								 >
							</div>
							
							<div class="form-group"  id="ValueDiv" style="display:none">
							<label class="control-label-sm" for="value"> Value :<font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control form-control" id="value" name="value"  onKeyPress="return onlyNumbersDecimal();"
								placeholder="value" value="<?php echo $value ?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?>
								 >
							</div>
							
							 <div class="col-md-6" id="RightDiv">
							 <div class="form-group " id="ProductSegmentDiv" style="display:none">
								<label id="ProductSegmentLbl" class="form-control-label" for="ProductSegment">Product Segment <font style="color:#FF0000">*</font>&nbsp;</label><br/>
							<?php 
							/*if($InsChCount<=0)
							{*/
								$SelectProductSegment="SELECT cspsc.ProductSegmentRecID FROM document_index_ch1 cspsc
														LEFT JOIN document_index_header cs ON cs.RecID= cspsc.DocIndexRecID
														WHERE DocIndexRecID  ='$DocumentIndexRecID' "; 
								$SelectProductSegment1Qry	= $pdo->prepare($SelectProductSegment);
								$SelectProductSegment1Qry->execute(); 
								$SelectProductSegment1QryDS	= $SelectProductSegment1Qry->fetchAll(PDO::FETCH_ASSOC);
								
								foreach($SelectProductSegment1QryDS as $row)
								{
									$Array2[] = $row['ProductSegmentRecID'];
								}
							//}
							//echo $CustomerSegmentRecID;
							/*$SelectProductSegmentTxt="SELECT RecID,ProductSegment FROM productsegment 
													  WHERE RecID!=-1 "; 
							*/
							$SelectProductSegmentTxt="SELECT cspsch.ProductSegmentRecID,ps.ProductSegment FROM cust_seg_prod_seg_ch cspsch 
													 LEFT JOIN productsegment ps ON ps.RecID=cspsch.ProductSegmentRecID
													  WHERE cspsch.CustomerSegmentRecID='$CustomerSegmentRecID' ";
							
							$SelectProductSegmentQry	= $pdo->prepare($SelectProductSegmentTxt);
							$SelectProductSegmentQry->execute();
							$SelectProductSegmentQryDS	= $SelectProductSegmentQry->fetchAll();
							
							$i=1;
							foreach($SelectProductSegmentQryDS as $row1)
							{
							$ProductSegmentRecID		= $row1['ProductSegmentRecID'];
							$ProductSegment				= $row1['ProductSegment'];


							?>
							<!--$('#FilProductRecID').append('<option value="">SELECT</option');-->	
							
							<label class="checkbox-inline" >
							<input type="checkbox" class="checkbox-info"  name="ProductSegment[]"  id="<?php echo "ProductSegment".$i;?>" 
							value="<?php echo $ProductSegmentRecID;?>"  onChange="return CustomerSegmentValidation();"    
						   <?php foreach($Array2 as $key => $y){ if(($ProductSegmentRecID) ==$y &&( $Edit!='')){?> checked="checked" <?php } }?> 
						   <?php if($Edit==2) { ?> disabled="disabled" <?php }?> <?php if($InsChCount>0) {?>  onclick="return false;" <?php }?> /> 
						   <?php echo $ProductSegment;?>
							</label>
							<br/>
								
							<?php  	$i++;
							}?>
							</div>
							</div>
							
							<div class="form-group"  id="ValidityDiv" style="display:none">
							<label class="control-label-sm" for="Validity"> Validity in Months :<font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control form-control" id="Validity" name="Validity"  onKeyPress="return onlyNumbers();"
								placeholder="Validity" value="<?php echo $Validity;?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?>
								 >
							</div>
							
							<div class="form-group"  id="IQOQPQApplicableDiv" style="display:none;">
							<label class="form-control-label" for="IQOQPQApplicable" > IQ/OQ/PQ Applicable :<font style="color:#FF0000">*</font>
							</label>
								<div class="radio radio-info" >
								<input type="radio" name="IQOQPQApplicable" id="IQYes" value="1" <?php if($IQOQPQApplicable==1){?> 
								checked="checked"<?php }?> <?php if($Edit==2) { ?> disabled="disabled" <?php }?> />
								<label for="IQYes">Yes</label>
								&nbsp;
								</div>
								<div class="radio radio-info" >
								<input type="radio" name="IQOQPQApplicable" id="IQNO" value="2" <?php if($IQOQPQApplicable==2){?> 
								checked="checked"<?php }?> <?php if($Edit==2) { ?> disabled="disabled" <?php }?> />
								<label for="IQNO">NO</label>
								</div>
							</div>
							
							<div class="form-group" id="PerformedDateDiv" style="display:none">
							<label class="form-control-label" for="PerformedDate">Date Performed <font style="color:#FF0000">*</font></label>
								<input type="date" class="form-control" id="PerformedDate" name="PerformedDate" placeholder="Date Performed" value="<?php echo $PerformedDate;?>"  max="<?php echo $CurrentDate;?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?> >
							</div>
							
							
							<div class="form-group" id="IQOQPQFileDiv" style="display:none">	
							<label class="form-control-label" for="">IQ/ OQ/ PQ File <font style="color:#FF0000">*</font> <font size="-2" style="color:#FF0000"> File Type : PDF/JPEG/PNG</font></label>
							<div class="form-group">
							
								<div class="input-groupCustom text-left">
									<div class="input-group" style="border:0px solid #000000; padding-left:0%">
										<span class="input-group-btn">
											<span class=" btn btn-primary btn-file">
												Select &hellip; &nbsp; <input type="file" id="fileuploadIQOQPQ" name="fileuploadIQOQPQ">
											</span>
										</span>
										<input type="text" id="fileuploadTXTx" name="fileuploadTXTx" class="form-control col-sm-12" placeholder="" value="<?php echo $IQOQPQFilePath; ?>" 
										readonly style="background:#EEEEEE;width:350px" >&nbsp;
										<?php if($Edit!='' && $IQOQPQFilePath!=''){?><a class="btn btn-success" href="<?php echo '../../'.$IQOQPQFilePath?>" download="IQOQPQDoc"><i class="fa fa-download"></i></a><?php } ?>
									</div>
								</div>
							</div>
							</div>
							
							
							<div class="form-group"  id="SecurityDepositApplDiv" style="display:none">
							<label class="form-control-label" for="SecurityDepositApplicable"> Security Deposit Applicable :<font style="color:#FF0000">*</font>
							</label>
								<div class="radio radio-info" >
								<input type="radio" name="SecurityDepositApplicable" id="Yes" value="1" <?php if($SecurityDepositApplicable==1){?> 
								checked="checked"<?php }?>  <?php if($Edit==2) { ?>  disabled="disabled" <?php }?>  />
								<label for="Yes">Yes</label>
								&nbsp;
								</div>
								<div class="radio radio-info" >
								<input type="radio" name="SecurityDepositApplicable" id="NO" value="2" <?php if($SecurityDepositApplicable==2){?> 
								checked="checked"<?php }?> <?php if($Edit==2) { ?>  disabled="disabled" <?php }?>  />
								<label for="NO">NO</label>
								</div>
							</div>
							
							
							<div class="form-group" id="SecurityDepositCategoryDiv"  style="display:none">
								<label class="form-control-label" for="SecurityDepositCategory">Security Deposit Category <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="SecurityDepositCategory" id="SecurityDepositCategory"
								<?php if($Edit==2) { ?> disabled="disabled" <?php }?>   >
								<option value="">SELECT</option>
								<?php
								$SelectSDQry = $pdo->prepare("SELECT * FROM security_deposit_category 
																ORDER BY SecurityDepositCategory");
								$SelectSDQry->execute();
								$SelectSDQryDS = $SelectSDQry->fetchAll();
								foreach($SelectSDQryDS as $sdrow)
								{
									$SDCRecID					= $sdrow['RecID'];
									$SDCSecurityDepositCategory	= $sdrow['SecurityDepositCategory'];
								?>

								<option value="<?php echo $SDCRecID;?>" <?php if($SDCRecID==$SecurityDepositCategoryRecID){?> selected="selected"<?php }?>><?php echo $SDCSecurityDepositCategory;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group" id="SecurityDepositTypeDiv"  style="display:none">
								<label class="form-control-label" for="SecurityDepositType">Security Deposit Type <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="SecurityDepositType" id="SecurityDepositType"
								<?php if($Edit==2) { ?> disabled="disabled" <?php }?>   >
								<option value="">SELECT</option>
								<?php
								$SelectSDQry = $pdo->prepare("SELECT * FROM security_deposit_type 
																ORDER BY SecurityDepositType");
								$SelectSDQry->execute();
								$SelectSDQryDS = $SelectSDQry->fetchAll();
								foreach($SelectSDQryDS as $sdrow)
								{
									$SDRecID					= $sdrow['RecID'];
									$SDSecurityDepositType	= $sdrow['SecurityDepositType'];
								?>

								<option value="<?php echo $SDRecID;?>" <?php if($SDRecID==$SecurityDepositType){?> selected="selected"<?php }?>><?php echo $SDSecurityDepositType;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group"  id="SecurityDepositNoDiv" style="display:none">
							<label class="control-label-sm" for="SecurityDepositNo"> Security Deposit No.:<font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control form-control" id="SecurityDepositNo" name="SecurityDepositNo" 
								placeholder="Security Deposit No" value="<?php echo $SecurityDepositNo;?>"
								 <?php if($Edit==2) { ?> readonly="readonly" <?php }?> >
							</div>
							
							
							<div class="form-group"  id="SecurityDepositAmountDiv" style="display:none">
							<label class="control-label-sm" for="SecurityDepositAmount"> Security Deposit Amount :<font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control form-control" id="SecurityDepositAmount" name="SecurityDepositAmount" 
								  onKeyPress="return onlyNumbers();"
								placeholder="Security Deposit Amount" value="<?php echo $SecurityDepositAmount;?>"
								<?php if($Edit==2) { ?> readonly="readonly" <?php }?> >
							</div>
							
							
							<div class="form-group" id="SecurityDepositDateDiv" style="display:none">
							<label class="form-control-label" for="SecurityDepositDate">Security Deposit Date <font style="color:#FF0000">*</font></label>
								<input type="date" class="form-control" id="SecurityDepositDate" name="SecurityDepositDate" placeholder="Security Deposit Date" value="<?php echo $SecurityDepositDate;?>"   tabindex="2" max="<?php echo $CurrentDate;?>" <?php if($Edit==2) { ?> readonly="readonly" <?php }?> >
							</div>
							
							<div class="form-group" id="BankNameDiv" style="display:none">
							<label class="form-control-label" for="BankName">Bank Name : <font style="color:#FF0000">*</font></label>
							<input type="text" class="form-control input-sm"  name="BankName" id="BankName" list="BankNameList"
									  value="<?php echo $BankName; ?>"  <?php if($Edit==2) { ?> readonly="readonly" <?php }?>   />
										<datalist id="BankNameList">
										<?php 
											$SelectBankT ="SELECT RecID, BankName FROM bank 
																ORDER BY BankName";
											$Bank = $pdo->prepare($SelectBankT);
											$Bank->execute();
											$BankDS = $Bank->fetchAll(PDO::FETCH_ASSOC);
													
											foreach($BankDS as $Brow)
											{
												$CmbBankRecID =$Brow['RecID'];
												$CmbBankName =$Brow['BankName'];
												
											?>
											<option value="<?php echo $CmbBankName;?>"  <?php if($CmbBankRecID  == $BankRecID) {  ?>  selected="selected" 
											<?php } ?> >
											<?php	
														
											}
									 ?>
									</datalist>
								</div>
								
								<div class="form-group" id="BranchNameDiv" style="display:none">
							<label class="form-control-label" for="BranchName">BranchName <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="BranchName" name="BranchName" placeholder="Branch Name" value="<?php echo $BranchName;?>"  <?php if($Edit==2) { ?> readonly="readonly" <?php }?>  >
							</div>
							
							
							<div class="form-group">
								
								<label class="form-control-label" for="Employee">Select File <font style="color:#FF0000">*</font><font size="-2" style="color:#FF0000"> File Type: PDF / JPEG/ PNG</font></label>
						
							
							<div class="form-group">
							
								<div class="input-groupCustom text-left">
									<div class="input-group" style="border:0px solid #000000; padding-left:0%">
										<span class="input-group-btn" >
											<span class=" btn btn-primary btn-file" >
												Select &hellip; &nbsp; <input type="file" id="fileuploadx" name="fileuploadx" >
											</span>
										</span>
										<input type="text" id="fileuploadTXT" name="fileuploadTXT" class="form-control col-sm-12" placeholder="" value="<?php echo $UploadDocPath; ?>" 
										readonly style="background:#EEEEEE;width:350px" >&nbsp;
								<?php if($Edit!='' && $UploadDocPath!=''){?><a class="btn btn-success" href="<?php echo '../../'.$UploadDocPath?>" download="Doc"><i class="fa fa-download"></i></a><?php } ?>
									</div>
								</div>
							</div>
							</div>
							
							<div class="form-group" id="NotifyDiv" style="display:none">
								<label class="form-control-label" for="Notify">Notify </label>
								<div class="form-group checkbox checkbox-info checkbox-square">
									<input type="checkbox" name="Notify" id="Notify" value="<?php echo $Notify; ?>" <?php if($Notify==1){?> checked="checked" <?php }?> <?php if($Edit==2) { ?>  disabled="disabled" <?php }?> /><label class="control-label-sm" for="Notify"></label>
								</div>
							</div>
							
							
							<div class="form-group ">
								
							</div>
							
							<div class="form-group ">
								<?php
							if($Edit!='')
							{
							?>
							<div class="form-group ">
								<label class="form-control-label" for="Active">Active </label>
								<div class="form-group checkbox checkbox-info checkbox-square">
									<input type="checkbox" name="Active" id="Active" value="<?php echo $Active; ?>" <?php if($Active==1){?> checked="checked"<?php }?> <?php if($Edit==2) { ?> disabled="disabled" <?php }?> /><label class="control-label-sm" for="Active"></label>
								</div>
							</div>
							<?php
							}
							?>
							</div>
							
							
							
							
							
							<div>&nbsp;</div>	
							
							<div class="form-group" id="SaveBtnDiv" >
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return ValidateDocIndex();" ><i class="fa fa-check"></i> Save
								</button>
								&nbsp;&nbsp;&nbsp;
		
							</div>
							
							<div class="form-group" id="NextBtnDiv" >
							
								<button type="submit" class="btn btn-primary" name="Next" id="Next" value="Next" onClick="return ValidateDocIndex();" 
								 ><i class="fa fa-check" ></i> Next
								</button>
								&nbsp;&nbsp;&nbsp;
		
							</div>
							
						</div>
						

				</div>
			</div>
			</form>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
<script type="text/javascript" src="../../js/custom/DocumentIndex.js"></script>
<script>

</script>