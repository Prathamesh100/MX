<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$PurchaseOrderRecID	= $_GET['PurchaseOrderRecID'];

$vmode	= $_GET['vmode'];
$PrevPORecID	= $_GET['PrevPORecID'];

$Array1[]='';
$Array2[]='';

$datetime		= date("Y-m-d");

$TrsDate		= date("Y-m-d H:i:s");
$PostedDateTime = date("Y-m-d h:i:s");




if($PurchaseOrderTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
$CreatedByRecID=0;
$InsChCount='';
$EmployeeRecID = $CustomerRecID = $RegionRecID = $TerritoryRecID = $HeadquarterRecID = $DesignationRecID =$DistributorRecID=$OrderReferenceNo=$Remark=$OrderDate=$OrderType='';
$UploadDocPath='';
$CustomerSegmentRecID=0;
$CurrentDate = date('Y-m-d');
$TrsDate=convertdateto($CurrentDate);
$valid=0;
$TrsNo='';
$Post=0;
$InsChCount=0;
$Designation=$CompanyRecID='';
$RegionApplicable = $TerritoryApplicable =  $HeadquarterApplicable =0;
$InstallationDate =date("Y-m-d");
$PreviousUploadDocPath=$NextPgUpPath='';
$CurrentMonth = date("m");
if($CurrentMonth<4)
{
	$X = date("Y");
	$CurrentYear=$X-1;
}
else
{
$CurrentYear=date("Y");
}
$yr1           =  substr($CurrentYear,2,2); 
$yr2           = $yr1+1; 

$YearRef	=$yr1.$yr2;

$sql = $pdo->prepare("SELECT MAX(TrsNo) AS MaxNum FROM purchaseorderheader WHERE  TrsYearRef=:YearRef");
	   $sql->execute(array(':YearRef'=>$YearRef));

       $Maxrow = $sql->fetch(PDO::FETCH_ASSOC);   
if($sql->rowCount() > 0)
	{
		
		$MaxNum=$Maxrow['MaxNum'];
	}
else
	{
		$MaxNum=0;
	}
	
$MaxNum=$MaxNum+1;
$TrsNo=$YearRef."/".$MaxNum;

$SelectPurchaseOrderDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										WHERE u.RecID=$LoggedInUser");
$SelectPurchaseOrderDetailNew->execute();
$SelectPurchaseOrderDetailNewDS		= $SelectPurchaseOrderDetailNew->fetch();
$DesignationRecID		= $SelectPurchaseOrderDetailNewDS['DesignationRecID'];
$Designation			= $SelectPurchaseOrderDetailNewDS['Designation'];
$RegionApplicable		= $SelectPurchaseOrderDetailNewDS['RegionApplicable'];
$TerritoryApplicable	= $SelectPurchaseOrderDetailNewDS['TerritoryApplicable'];
$HeadquarterApplicable	= $SelectPurchaseOrderDetailNewDS['HeadquarterApplicable'];
$TerritoryName			= $SelectPurchaseOrderDetailNewDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectPurchaseOrderDetailNewDS['RegionTerritoryHQName'];
$RegionRecID			= $SelectPurchaseOrderDetailNewDS['RegionRecID'];
$TerritoryRecID			= $SelectPurchaseOrderDetailNewDS['TerritoryRecID'];
$HeadquarterRecID		= $SelectPurchaseOrderDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectPurchaseOrderDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectPurchaseOrderDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectPurchaseOrderDetailNewDS['RegionName'];

if($RegionApplicable==0 && $TerritoryApplicable==0 && $HeadquarterApplicable==0)
{
	$RTH=1;
}
else
{
	$RTH=0;
}

if($PrevPORecID!='')
{
    
    $SelectPurchaseOrderDetail	= $pdo->prepare("SELECT poh.TrsDate,poh.TrsYearRef,poh.TrsNo,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,di.DistributorCode,
 di.DistributorName,c.CustomerName,poh.RegionRecID,poh.TerritoryRecID,poh.HQRecID,poh.DistributorRecID,poh.CustomerRecID,d.RegionApplicable,d.TerritoryApplicable,
            d.HeadquarterApplicable,poh.EmployeeRecID,emp.EmployeeName,
            poh.OrderRefNo,poh.OrderDate,poh.UploadDocPath,poh.Remark,poh.Post,
            poh.CreatedByRecID,poh.OrderType,poh.CompanyRecID
            FROM purchaseorderheader poh 
            LEFT JOIN employee e ON e.RecID=poh.EmployeeRecID
            LEFT JOIN employee emp ON emp.RecID=poh.EmployeeRecID
            LEFT JOIN designation d ON d.RecID=emp.DesignationRecID
            LEFT JOIN distributor di ON di.RecID=poh.DistributorRecID
            LEFT JOIN region r ON r.RecID=poh.RegionRecID
            LEFT JOIN region_territory t ON t.RecID=poh.TerritoryRecID
            LEFT JOIN region_territory_hq hq ON hq.RecID=poh.HQRecID
            LEFT JOIN customer c ON c.RecID=poh.CustomerRecID
            WHERE poh.RecID=:PrevPORecID");
	$SelectPurchaseOrderDetail->bindValue('PrevPORecID',$PrevPORecID);
	$SelectPurchaseOrderDetail->execute();
	$SelectPurchaseOrderDetailDS= $SelectPurchaseOrderDetail->fetch();
	
	
	$VRegionApplicable			= $SelectPurchaseOrderDetailDS['RegionApplicable'];
	$VTerritoryApplicable		= $SelectPurchaseOrderDetailDS['TerritoryApplicable'];
	$VHeadquarterApplicable		= $SelectPurchaseOrderDetailDS['HeadquarterApplicable'];
	$RegionName					= $SelectPurchaseOrderDetailDS['RegionName'];
	$RegionRecID				= $SelectPurchaseOrderDetailDS['RegionRecID'];
	$EmployeeRecID				= $SelectPurchaseOrderDetailDS['EmployeeRecID'];
	$EmployeeName				= $SelectPurchaseOrderDetailDS['EmployeeName'];
    
    $DistributorRecID			= $SelectPurchaseOrderDetailDS['DistributorRecID'];
    $DistributorName= $SelectPurchaseOrderDetailDS['DistributorCode'].' | '.$SelectPurchaseOrderDetailDS['DistributorName'];
    $DDistributorName           = $SelectPurchaseOrderDetailDS['DistributorName'];
    if($vmode==1)
    {
        $CustomerRecID			= $SelectPurchaseOrderDetailDS['CustomerRecID'];
         $CustomerName				= $SelectPurchaseOrderDetailDS['CustomerName'];
    }
	$TerritoryName				= $SelectPurchaseOrderDetailDS['TerritoryName'];
	$TerritoryRecID				= $SelectPurchaseOrderDetailDS['TerritoryRecID'];
	$RegionTerritoryHQName		= $SelectPurchaseOrderDetailDS['RegionTerritoryHQName'];
	$HeadquarterRecID			= $SelectPurchaseOrderDetailDS['HQRecID'];	
	$Post						= $SelectPurchaseOrderDetailDS['Post'];	
    $OrderType					= $SelectPurchaseOrderDetailDS['OrderType'];
	$CreatedByRecID				= $SelectPurchaseOrderDetailDS['CreatedByRecID'];	
	$CompanyRecID				= $SelectPurchaseOrderDetailDS['CompanyRecID'];	
  
    
}

if($Edit !='' )
{
	$SelectPurchaseOrderDetail	= $pdo->prepare("SELECT poh.TrsDate,poh.TrsYearRef,poh.TrsNo,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,di.DistributorCode,
												di.DistributorName,c.CustomerName,poh.RegionRecID,poh.TerritoryRecID,poh.HQRecID,poh.DistributorRecID,
												poh.CustomerRecID,d.RegionApplicable,d.TerritoryApplicable,d.HeadquarterApplicable,poh.EmployeeRecID,emp.EmployeeName,
												poh.OrderRefNo,poh.OrderDate,poh.UploadDocPath,poh.Remark,poh.Post,poh.CreatedByRecID,poh.OrderType,poh.CompanyRecID
												FROM purchaseorderheader poh 
												LEFT JOIN employee e ON e.RecID=poh.EmployeeRecID
												LEFT JOIN employee emp ON emp.RecID=poh.EmployeeRecID
												LEFT JOIN designation d ON d.RecID=emp.DesignationRecID
												LEFT JOIN distributor di ON di.RecID=poh.DistributorRecID
												LEFT JOIN region r ON r.RecID=poh.RegionRecID
												LEFT JOIN region_territory t ON t.RecID=poh.TerritoryRecID
												LEFT JOIN region_territory_hq hq ON hq.RecID=poh.HQRecID
												LEFT JOIN customer c ON c.RecID=poh.CustomerRecID
												WHERE poh.RecID=:PurchaseOrderRecID");
	$SelectPurchaseOrderDetail->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	$SelectPurchaseOrderDetail->execute();
	$SelectPurchaseOrderDetailDS= $SelectPurchaseOrderDetail->fetch();
	$TrsDate					= convertdateto($SelectPurchaseOrderDetailDS['TrsDate']);
	$TrsYearRef					= $SelectPurchaseOrderDetailDS['TrsYearRef'];
	$TrsNox						= $SelectPurchaseOrderDetailDS['TrsNo'];
	
	$TrsNo = $TrsYearRef.'/'.$TrsNox;
	$VRegionApplicable			= $SelectPurchaseOrderDetailDS['RegionApplicable'];
	$VTerritoryApplicable		= $SelectPurchaseOrderDetailDS['TerritoryApplicable'];
	$VHeadquarterApplicable		= $SelectPurchaseOrderDetailDS['HeadquarterApplicable'];
	$RegionName					= $SelectPurchaseOrderDetailDS['RegionName'];
	$RegionRecID				= $SelectPurchaseOrderDetailDS['RegionRecID'];
	$EmployeeRecID				= $SelectPurchaseOrderDetailDS['EmployeeRecID'];
	$EmployeeName				= $SelectPurchaseOrderDetailDS['EmployeeName'];
	$DistributorRecID			= $SelectPurchaseOrderDetailDS['DistributorRecID'];
	$DistributorName			= $SelectPurchaseOrderDetailDS['DistributorCode'].' | '.$SelectPurchaseOrderDetailDS['DistributorName'];
    $DDistributorName           = $SelectPurchaseOrderDetailDS['DistributorName'];
	$CustomerRecID				= $SelectPurchaseOrderDetailDS['CustomerRecID'];
    $CustomerName				= $SelectPurchaseOrderDetailDS['CustomerName'];
	$TerritoryName				= $SelectPurchaseOrderDetailDS['TerritoryName'];
	$TerritoryRecID				= $SelectPurchaseOrderDetailDS['TerritoryRecID'];
	$RegionTerritoryHQName		= $SelectPurchaseOrderDetailDS['RegionTerritoryHQName'];
	$HeadquarterRecID			= $SelectPurchaseOrderDetailDS['HQRecID'];
	$OrderReferenceNo			= $SelectPurchaseOrderDetailDS['OrderRefNo'];
	$OrderDate					= $SelectPurchaseOrderDetailDS['OrderDate'];
	$Remark						= $SelectPurchaseOrderDetailDS['Remark'];	
	$Post						= $SelectPurchaseOrderDetailDS['Post'];	
	$CreatedByRecID				= $SelectPurchaseOrderDetailDS['CreatedByRecID'];	
	$OrderType					= $SelectPurchaseOrderDetailDS['OrderType'];
	$CompanyRecID				= $SelectPurchaseOrderDetailDS['CompanyRecID'];	
    
    $UploadDocPath				= trim($SelectPurchaseOrderDetailDS['UploadDocPath']);	

		$SelectPOChDetail	= $pdo->prepare("SELECT count(*) AS ChCount
										FROM purchaseorderchild poch
										WHERE poch.POHeaderRecID=:PurchaseOrderRecID ");
		$SelectPOChDetail->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
		$SelectPOChDetail->execute();
		$SelectPOChDetailDS	= $SelectPOChDetail->fetch();
		$InsChCount			= $SelectPOChDetailDS['ChCount'];
		
}

if(isset($_POST['Next']))
{
	if($Edit!=2)
	{
	
		$RegionApplicable		=$_POST['RegionApplicable'];
		$TerritoryApplicable	=$_POST['TerritoryApplicable'];
		$HeadquarterApplicable	=$_POST['HeadquarterApplicable'];
		
		if($RegionApplicable!=1)
		{
			$RegionRecID   	= trim($_POST['RegionRecID']);
		}
		if($TerritoryApplicable!=1)
		{
			$TerritoryRecID   	= trim($_POST['TerritoryRecID']);
		}
		if($HeadquarterApplicable!=1)
		{
			$HeadquarterRecID   = trim($_POST['RegionTerritoryHQRecID']);
		}
		
		$EmployeeRecID		= trim($_POST['EmployeeRecID']);
		
		$CustomerRecID	    = trim($_POST['CustomerRecID']);
        
        $SelectCustRecIDDetailTxt = "SELECT RecID FROM customer 
								     WHERE CustomerName=:CustomerRecID  ";
                                        
        if($RegionApplicable!=1)
		{
			$SelectCustRecIDDetailTxt.= "AND RegionRecID=:RegionRecID ";
		}
		if($TerritoryApplicable!=1)
		{
			$SelectCustRecIDDetailTxt.= "AND TerritoryRecID=:TerritoryRecID ";
		}
		if($HeadquarterApplicable!=1)
		{
			$SelectCustRecIDDetailTxt.=" AND RegionTerritoryHQRecID=:HeadquarterRecID ";
		}
        $SelectCustRecIDDetail	= $pdo->prepare($SelectCustRecIDDetailTxt);
		$SelectCustRecIDDetail->bindValue('CustomerRecID',$CustomerRecID);
        if($RegionApplicable!=1)
		{
			$SelectCustRecIDDetail->bindValue('RegionRecID',$RegionRecID);
		}
		if($TerritoryApplicable!=1)
		{
			$SelectCustRecIDDetail->bindValue('TerritoryRecID',$TerritoryRecID);
		}
		if($HeadquarterApplicable!=1)
		{
			$SelectCustRecIDDetail->bindValue('HeadquarterRecID',$HeadquarterRecID);
		}
		$SelectCustRecIDDetail->execute();
		$SelectCustRecIDDetailDS	= $SelectCustRecIDDetail->fetch();
		$CustomerRecID		= $SelectCustRecIDDetailDS['RecID'];
        
        
		$OrderType		    = trim($_POST['OrderType']);
		
		$OrderReferenceNo   = trim($_POST['OrderReferenceNo']);
		$OrderDate		    = trim($_POST['OrderDate']);
		$Remark			    = trim($_POST['Remark']);
		
		$CompanyRecID		= trim($_POST['CompanyRecID']);
        
        
        
        
        $DistributorRecID	    = trim($_POST['DistributorRecID']);
        
        $words = explode(" | ", trim($_POST['DistributorRecID']));
        $ExplodeDistributorCode=$words[0];
        $ExplodeDistributorName=$words[1];
        
        $SelectDRecIDDetailTxt = "SELECT d.RecID FROM distributor d
                                        LEFT JOIN distributor_ch dch ON dch.DistributorRecID=d.RecID
										WHERE d.DistributorName=:ExplodeDistributorName 
                                        AND d.DistributorCode=:ExplodeDistributorCode ";
                                        
        if($RegionApplicable!=1)
		{
			$SelectDRecIDDetailTxt.= "AND dch.RegionRecID=:RegionRecID ";
		}
		if($TerritoryApplicable!=1)
		{
			$SelectDRecIDDetailTxt.= "AND dch.TerritoryRecID=:TerritoryRecID ";
		}
		if($HeadquarterApplicable!=1)
		{
			$SelectDRecIDDetailTxt.=" AND dch.HeadquarterRecID=:HeadquarterRecID ";
		}
        $SelectDRecIDDetail	= $pdo->prepare($SelectDRecIDDetailTxt);
		$SelectDRecIDDetail->bindValue('ExplodeDistributorName',$ExplodeDistributorName);
        $SelectDRecIDDetail->bindValue('ExplodeDistributorCode',$ExplodeDistributorCode);
        if($RegionApplicable!=1)
		{
			$SelectDRecIDDetail->bindValue('RegionRecID',$RegionRecID);
		}
		if($TerritoryApplicable!=1)
		{
			$SelectDRecIDDetail->bindValue('TerritoryRecID',$TerritoryRecID);
		}
		if($HeadquarterApplicable!=1)
		{
			$SelectDRecIDDetail->bindValue('HeadquarterRecID',$HeadquarterRecID);
		}
		$SelectDRecIDDetail->execute();
		$SelectDRecIDDetailDS	= $SelectDRecIDDetail->fetch();
		$DistributorRecID		= $SelectDRecIDDetailDS['RecID'];
        
        $UploadDocPath  		= $_POST['fileuploadTXT'];
	
		if($CompanyRecID=='')
		{
				$Error = "Select Company";
				$valid = 0;		
		}
		else if($RegionRecID=='')
		{
				$Error = "Select Region";
				$valid = 0;		
		}
		else if($TerritoryRecID=='')
		{
			$Error = "Select Territory";
			$valid = 0;
		}
		else if($HeadquarterRecID=='')
		{
			$Error = "Select Headquarter";
			$valid = 0;
		}
		else if($EmployeeRecID=='')
		{
			$Error = "Select SO";
			$valid=0;
		}
		else if($OrderType=='')
		{
			$Error = "Select Order Type";
			$valid = 0;
		}
		else if($CustomerRecID=='')
		{
			$Error = "Select Customer";
			$valid = 0;
		}
		
		else if($OrderReferenceNo=='')
		{
			$Error = "Enter Order Reference No.";
			$valid = 0;
		}
		else if($OrderDate=='')
		{
			$Error = "Enter Order Date";
			$valid = 0;
		}
		else if($OrderType==2 && $DistributorRecID=='')
		{
				$Error = "Select Distributor";
				$valid = 0;
		}
		else
		{
            
    $File_in_TMPH				= 0;
	$target_dirH 				= "../../UPLOADS/PO/";	
	
	$UploadDocPath			    = $_POST['fileuploadTXT'];
	$PreviousUploadDocPath		= $_POST['PreviousUploadDocPath'];
	$NextPgUpPath				= $UploadDocPath;
	
	$current_date=date("Y-m-d");
	$current_time=date("His");
            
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
					$TMPdir="../../UPLOADS/PO";
					$NextPageUpload = "UPLOADS/PO";
					$TMPtarget=basename($_FILES['fileuploadx']['name']);
					$TMPfilenameArray=explode(".",$TMPtarget);
					$TMPname=$TMPfilenameArray[0];
					$TMPextension=$TMPfilenameArray[1];
					$TMPpath=move_uploaded_file($_FILES['fileuploadx']['tmp_name'],$TMPdir."/PO".$current_date."_".$current_time.".".$TMPextension);
					$TMPFilePath=$TMPdir."/PO".$current_date."_".$current_time.".".$TMPextension;
					$NextPgUpPath=$NextPageUpload."/PO".$current_date."_".$current_time.".".$TMPextension;
						
				}
				else
				{
					$Error="File Size Should be Less Than 5 MB!";
					//$UploadDocPath=$PreviousUploadDocPath;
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
		
	//$NextPgUpPath = (!empty($NextPgUpPath)) ? $NextPgUpPath : null;
			if($Edit=='')
			{
                try
                {
                    $PurchaseOrderinsert_query = "INSERT INTO purchaseorderheader(RegionRecID,TerritoryRecID,HQRecID,EmployeeRecID,OrderType,DistributorRecID,CustomerRecID,OrderRefNo,OrderDate,Remark,UploadDocPath,CompanyRecID,CreatedByRecID)
                    VALUES(:RegionRecID,:TerritoryRecID,:HeadquarterRecID,:EmployeeRecID,:OrderType,:DistributorRecID,:CustomerRecID,:OrderReferenceNo,:OrderDate,:Remark,:NextPgUpPath,:CompanyRecID,:LoggedInUser)";
                        $POiq = $pdo->prepare($PurchaseOrderinsert_query);
                        $POiq->bindValue('RegionRecID', $RegionRecID);
                        $POiq->bindValue('TerritoryRecID', $TerritoryRecID);
                        $POiq->bindValue('HeadquarterRecID', $HeadquarterRecID);
                        $POiq->bindValue('EmployeeRecID', $EmployeeRecID);
                        $POiq->bindValue('OrderType', $OrderType);
                        $POiq->bindValue('DistributorRecID', $DistributorRecID);
                        $POiq->bindValue('CustomerRecID', $CustomerRecID);
                        $POiq->bindValue('OrderReferenceNo', $OrderReferenceNo);
                        $POiq->bindValue('OrderDate',$OrderDate);
                        $POiq->bindValue('Remark',$Remark);
                        /*if(trim($NextPgUpPath)!='')
                        {*/
                        $POiq->bindValue('NextPgUpPath',$NextPgUpPath);
                        //}
                        $POiq->bindValue('CompanyRecID',$CompanyRecID);
                        $POiq->bindValue('LoggedInUser',$LoggedInUser);

                        $POiq->execute();

                        $PurchaseOrderRecID = $pdo->lastInsertId();
                }
                catch(Exception $e)
                {
                    echo $e->getMessage();
                    $isValid 			= 0;
                }
			}
			else
			{
			
			
					$PurchaseOrdupdate_query = "UPDATE purchaseorderheader SET RegionRecID=:RegionRecID,TerritoryRecID=:TerritoryRecID,HQRecID=:HeadquarterRecID,
											EmployeeRecID=:EmployeeRecID,OrderType=:OrderType,
											DistributorRecID=:DistributorRecID,CustomerRecID=:CustomerRecID,OrderRefNo=:OrderReferenceNo,OrderDate=:OrderDate,UploadDocPath=:NextPgUpPath,Remark=:Remark,
											CompanyRecID=:CompanyRecID
											WHERE RecID=:PurchaseOrderRecID ";
					$POuq = $pdo->prepare($PurchaseOrdupdate_query);
					$POuq->bindValue('RegionRecID', $RegionRecID);
					$POuq->bindValue('TerritoryRecID', $TerritoryRecID);
					$POuq->bindValue('HeadquarterRecID', $HeadquarterRecID);
					$POuq->bindValue('EmployeeRecID', $EmployeeRecID);
					$POuq->bindValue('OrderType', $OrderType);
					$POuq->bindValue('DistributorRecID', $DistributorRecID);
					$POuq->bindValue('CustomerRecID', $CustomerRecID);
					$POuq->bindValue('OrderReferenceNo', $OrderReferenceNo);
					$POuq->bindValue('OrderDate',$OrderDate);
					/*if($NextPgUpPath!='')
                        {*/
                    $POuq->bindValue('NextPgUpPath',$NextPgUpPath);
                        //}
					$POuq->bindValue('Remark',$Remark);
					$POuq->bindValue('CompanyRecID',$CompanyRecID);
					$POuq->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
					$POuq->execute();
			}
			$Edit='1';
			if(!headers_sent())	
			{
				header("Location:PurchaseOrderChild.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='PurchaseOrderChild.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit';</script>";
			}
		}
	}
	
			if(!headers_sent())	
			{
				header("Location:PurchaseOrderChild.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='PurchaseOrderChild.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit';</script>";
			}
}

if(isset($_POST['fileclear']))
{
    $UpdateFilePath = $pdo->prepare("UPDATE purchaseorderheader SET UploadDocPath='' WHERE RecID=:PurchaseOrderRecID");
$UpdateFilePath->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
$UpdateFilePath->execute();
if(!headers_sent())	
			{
				header("Location:PurchaseOrderNewEdit.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='PurchaseOrderNewEdit.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit';</script>";
			}
}

if(isset($_POST['postBtn']))
{


$UpdatePost = $pdo->prepare("UPDATE purchaseorderheader SET Post=1,PostedByRecID=:LoggedInUser,PostedDateTime=:PostedDateTime WHERE RecID=:PurchaseOrderRecID");
$UpdatePost->bindValue('LoggedInUser',$LoggedInUser);
$UpdatePost->bindValue('PostedDateTime',$PostedDateTime);
$UpdatePost->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
$UpdatePost->execute();

			if(!headers_sent())	
			{
				header("Location:PurchaseOrderView.php");
			}
			else
			{
				echo "<script>window.location.href='PurchaseOrderView.php';</script>";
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
	<li class="breadcrumb-item"><a href="../PurchaseOrder/PurchaseOrderView.php">Purchase Order </a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-file-text"></i><strong class="h5">Purchase Order   </strong>
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
					<?php if($Post==0 && $InsChCount>0) //&& ($RegionApplicable==0 && $TerritoryApplicable==0 && $HeadquarterApplicable==0)
						{ ?>
						<!--<button type="submit"  name="postBtn" id="postBtn" <?php //if($Edit!=2){?>class="btn btn-outline-danger btn-sm" <?php //}else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php //}?> form="PurchaseOrderNewForm" onClick="return ConfirmBoxMsg();"><i class="fa fa-lock">&nbsp;Post</i></button>-->
						<?php }?>
						
					
					
						
					</div>
				</div>
				<div class="card-actions">
					<button onClick="window.location='../PurchaseOrder/PurchaseOrderView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="PurchaseOrderNewForm" method="post" action="" enctype="multipart/form-data" >
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
			<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable;?>">
			<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable;?>">
			<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable;?>">
			
			<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
			<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
			<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $HeadquarterRecID; ?>" />
			
			<input type="hidden" name="Designation" id="Designation" value="<?php echo $Designation;?>">
			<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser;?>">
			<input type="hidden" name="OldCompany" id="OldCompany" value="<?php echo $CompanyRecID; ?>">
			<input type="hidden" name="Edit" id="Edit" value="<?php echo $Edit;?>">			
			<input type="hidden" name="Error" id="Error" value="<?php echo $Error;?>">
                
            <input type="hidden" name="PreviousUploadDocPath" id="PreviousUploadDocPath" value="<?php echo $UploadDocPath;?> ">
	
			
				<div class="row">
					
						<div class="col-md-6">	
							
							<div class="form-group">
							<label class="control-label-sm" for="TrsDate"> Trs  Date :
							</label>
								<input type="text" class="form-control form-control" id="TrsDate" name="TrsDate" value="<?php echo $TrsDate;?>"  readonly="readonly" >
							</div>
							
							<div class="form-group">
							<label class="control-label-sm" for="TrsNo"> Trs  No :
							</label>
								<input type="text" class="form-control form-control" id="TrsNo" name="TrsNo" 
							  value="<?php echo $TrsNo;?>"  readonly="readonly" >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="CompanyRecID">Company Unit <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="CompanyRecID" id="CompanyRecID" required oninvalid="toastr.error('Select Company Unit!','',{'closeButton':'true'});" <?php if($Edit==2 || (($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php
								$SelectCQry = $pdo->prepare("SELECT RecID,CompanyAlias FROM company_unit ORDER BY CompanyAlias");
								$SelectCQry->execute();
								$SelectCQryDS = $SelectCQry->fetchAll();
								foreach($SelectCQryDS as $rrow)
								{
									$CRecID			= $rrow['RecID'];
									$CCompanyAliasName	= $rrow['CompanyAlias'];
								?>
								<option value="<?php echo $CRecID;?>" <?php if($CRecID==$CompanyRecID){?> selected="selected"<?php }?>><?php echo $CCompanyAliasName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="RegionDiv">
							<label class="control-label-sm" for="RegionRecID"> Region <font <?php if($Edit==2) {?>  style="display:none" <?php } else { ?> style="color:#FF0000" <?php } ?> >*</font></label>
							<select class="form-control" name="RegionRecID" id="RegionRecID"  required oninvalid="toastr.error('Select Region!','',{'closeButton':'true'});"
							oninput="RegionChangeView(getValueById('RegionRecID',''),'1','1');populateSalesOfficer();populateDistributor();populateCustomer();" <?php if($RegionApplicable==1) {?> readonly="readonly" <?php }?>  <?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php }?> >
							<option value="">SELECT</option>
							<?php
							$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY  RegionName");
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
							
							
							<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="TerritoryDiv">
							<label class="control-label-sm" for="TerritoryRecID"> Territory <font <?php if($Edit==2) {?>  style="display:none" <?php } else { ?> style="color:#FF0000" <?php } ?>>*</font></label>
							<select class="form-control" name="TerritoryRecID" id="TerritoryRecID" required oninvalid="toastr.error('Select Territory!','',{'closeButton':'true'});" oninput="TerritoryChangeView(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');populateSalesOfficer();populateDistributor();populateCustomer();" 
							<?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php }?> >
							<option value="">SELECT</option>
							<?php
							$SelectTerritoryQry = $pdo->prepare("SELECT * FROM region_territory 
																	WHERE RegionRecID=:RegionRecID
																	ORDER BY TerritoryName");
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
								<input type="text" class="form-control" id="TerritoryText" name="TerritoryText" 
								placeholder="Territory" readonly="readonly" value="<?php echo $TerritoryName;?>"
								 >	
							</div>	
							
							<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="HeadquarterDiv">
							<label class="control-label-sm" for="RegionTerritoryHQRecID"> Headquarter <font <?php if($Edit==2) { ?>  style="display:none" <?php } else { ?> style="color:#FF0000" <?php } ?>>*</font> </label>
							<select class="form-control" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" required oninvalid="toastr.error('Select Headquarter!','',{'closeButton':'true'});" onChange="populateSalesOfficer();populateDistributor();populateCustomer();" 
							<?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1 ) { ?> disabled="disabled" <?php }?> >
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
								<input type="text" class="form-control" id="HeadquarterText" name="HeadquarterText" 
								placeholder="Headquarter" readonly="readonly" value="<?php echo $RegionTerritoryHQName;?>" >
								 
							</div>
							
	
							
							<div class="form-group" id="EmployeeDiv" style="display:none">
								<label class="form-control-label" for="EmployeeRecID">Employee <font <?php if($Edit==2) {?>  style="display:none" <?php } else { ?> style="color:#FF0000" <?php } ?>>*</font></label>
								<select class="form-control form-control" name="EmployeeRecID" id="EmployeeRecID" required oninvalid="toastr.error('Select Employee!','',{'closeButton':'true'});" <?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php }?>  >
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
								 readonly="readonly" value="<?php echo $EmployeeName;?>" 
								 >	
							</div>
							
							<div class="form-group" id="NextBtnDiv" >
							
								<button type="submit" class="btn btn-primary" name="Next" id="Next" value="Next" onClick="return ValidatePurchaseOrder();" 
								 > Next >>
								</button>
								&nbsp;&nbsp;
		
							</div>
							 
						</div>
						
						
					
							
						<div class="col-md-6">
							<div class="form-group"  id="OrderTypeDiv" >
						<label class="form-control-label" for="OrderType">Order Type <font <?php if($Edit==2) {?>  style="display:none" <?php } else { ?> style="color:#FF0000" <?php } ?>>*</font></label>
								<select class="form-control form-control" name="OrderType" id="OrderType" required  oninvalid="toastr.error('Select Order Type!','',{'closeButton':'true'});"<?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php }?> onChange="OnOrderTypeSelect();" >
								<option value="">SELECT</option>
								<?php
								$SelectOrderTypeTxt = "SELECT RecID,OrderType FROM order_type ";
							
								$SelectOrderTypeTxt.=" ORDER BY OrderType ";
												  
								$SelectOrderTypeQry	 =$pdo->prepare($SelectOrderTypeTxt);
								
								
								$SelectOrderTypeQry->execute();
								$SelectOrderTypeQryDS = $SelectOrderTypeQry->fetchAll();
								foreach($SelectOrderTypeQryDS as $crow)
								{
									$ORecID				= $crow['RecID'];
									$OOrderType			= $crow['OrderType'];
								?>

								<option value="<?php echo $ORecID;?>" <?php if($ORecID==$OrderType){?> selected="selected"<?php }?>><?php echo $OOrderType;?></option>
								<?php
								}
								?>
								</select>
							</div>
							<!--
							<div class="form-group"  id="DistributorDiv" <?php /*if($OrderType==1){?> style="display:none;" <?php } */?>>
						<label class="form-control-label" for="DistributorRecID">Distributor <font id="DistributorStar" <?php //if($Edit==2 || $OrderType==1) {?>  style="display:none;color:#FF0000;" <?php //} else { ?> style="color:#FF0000" <?php //} ?>>* </font></label>
								<select class="form-control form-control" name="DistributorRecID" id="DistributorRecID"  oninvalid="toastr.error('Select Distributor!','',{'closeButton':'true'});"<?php //if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1 ) { ?> disabled="disabled" <?php //}?> >
								<option value="">SELECT</option>
								<?php
								/*$SelectDistributorTxt = "SELECT d.RecID,d.DistributorName FROM distributor d
													LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID
													WHERE d.Active=1 ";
								if($RegionRecID>0 && $RegionRecID!='')
								{
									$SelectDistributorTxt.=" AND dc.RegionRecID=:RegionRecID ";
								}
								if($TerritoryRecID>0 && $TerritoryRecID!='')
								{
									$SelectDistributorTxt.=" AND dc.TerritoryRecID=:TerritoryRecID ";
								}
								if($HeadquarterRecID>0 && $HeadquarterRecID!='')
								{
									$SelectDistributorTxt.=" AND dc.HeadquarterRecID=:RegionTerritoryHQRecID ";
								}
								
								$SelectDistributorTxt.=" ORDER BY DistributorName ";
												  
								$SelectDistributorQry	 =$pdo->prepare($SelectDistributorTxt);
								if($RegionRecID>0 && $RegionRecID!='')
								{
									$SelectDistributorQry->bindValue('RegionRecID',$RegionRecID);
								}
								if($TerritoryRecID>0 && $TerritoryRecID!='')
								{
									$SelectDistributorQry->bindValue('TerritoryRecID',$TerritoryRecID);
								}
								if($HeadquarterRecID>0 && $HeadquarterRecID!='')
								{
									$SelectDistributorQry->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
								}
								
								$SelectDistributorQry->execute();
								$SelectDistributorQryDS = $SelectDistributorQry->fetchAll();
								foreach($SelectDistributorQryDS as $crow)
								{
									$DRecID					= $crow['RecID'];
									$DDistributorName			= $crow['DistributorName'];
								*/
                                ?>

								<option value="<?php //echo $DRecID;?>" <?php //if($DRecID==$DistributorRecID){?> selected="selected"<?php //}?>><?php //echo $DDistributorName;?></option>
								<?php
								//}
								?>
								</select>
							</div> -->
                            
                            <div class="form-group"  id="DistributorDiv" >
							<label>Distributor<font style="color:#FF0000">*</font></label>
							<input type="text" class="form-control " tabindex="2" name="DistributorRecID" id="DistributorRecID"  autofocus  value="<?php echo $DistributorName;?>" list="DistributorList"><!--auto1-->
                                    <datalist id="DistributorList">
                                    <?php
                                        
                                            $SelectDistributorTxt = "SELECT d.RecID,d.DistributorCode,d.DistributorName FROM distributor d
													                 LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID
													                 WHERE d.Active=1 ";
                                        if($RegionRecID>0 && $RegionRecID!='')
                                        {
                                            $SelectDistributorTxt.=" AND dc.RegionRecID=:RegionRecID ";
                                        }
                                        if($TerritoryRecID>0 && $TerritoryRecID!='')
                                        {
                                            $SelectDistributorTxt.=" AND dc.TerritoryRecID=:TerritoryRecID ";
                                        }
                                        if($HeadquarterRecID>0 && $HeadquarterRecID!='')
                                        {
                                            $SelectDistributorTxt.=" AND dc.HeadquarterRecID=:RegionTerritoryHQRecID ";
                                        }
								
								        $SelectDistributorTxt.=" ORDER BY DistributorName ";
                                        $SelectDistributorQry = $pdo->prepare($SelectDistributorTxt);
                                        if($RegionRecID>0 && $RegionRecID!='')
                                        {
                                            $SelectDistributorQry->bindValue('RegionRecID',$RegionRecID);
                                        }
                                        if($TerritoryRecID>0 && $TerritoryRecID!='')
                                        {
                                            $SelectDistributorQry->bindValue('TerritoryRecID',$TerritoryRecID);
                                        }
                                        if($HeadquarterRecID>0 && $HeadquarterRecID!='')
                                        {
                                            $SelectDistributorQry->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
                                        }
                                    $SelectDistributorQry->execute();
                                    $SelectDistributorQryDS = $SelectDistributorQry->fetchAll();
                                    foreach($SelectDistributorQryDS as $drow)
                                    {
                                        $DRecID					= $drow['RecID'];
									    $DDistributorName			= $drow['DistributorCode'].' | '.$drow['DistributorName'];
                                    ?>
                                    <option <?php if($DRecID==$DistributorRecID) {?> selected <?php } ?>  value="<?php echo htmlspecialchars($DDistributorName);?>">
                                    <?php
                                    }
                                    ?>
                                    </datalist>
							</div>
							
							<!--<div class="form-group"  id="CustomerDiv"   >
						<label class="form-control-label" for="CustomerRecID">Customer <font <?php //if($Edit==2) {?>  style="display:none" <?php //} else { ?> style="color:#FF0000" <?php //} ?>>*</font></label>
								<select class="form-control form-control" name="CustomerRecID" id="CustomerRecID" oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});"  <?php //if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php //}?>>
								<option value="">SELECT</option>
								<?php
								/*$SelectCustomerTxt = "SELECT * FROM customer 
													WHERE Active=1 ";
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
								*/?>

								<option value="<?php //echo $CRecID;?>" <?php //if($CRecID==$CustomerRecID){?> selected="selected"<?php //}?>><?php //echo $CCustomerName;?></option>
								<?php
								//}
								?>
								</select>
							</div>-->
							
						
						    <div class="form-group"  id="CustomerDiv" >
							<label>Customer <font <?php if($Edit==2) {?>  style="display:none" <?php } else { ?> style="color:#FF0000" <?php } ?>>*</font></label>
							<input type="text" class="form-control " tabindex="2" name="CustomerRecID" id="CustomerRecID"  autofocus  value="<?php echo $CustomerName;?>" list="CustomerList" oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});"  <?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> disabled="disabled" <?php }?>><!--auto1-->
                                    <datalist id="CustomerList">
                                    <?php
                                        
                                            $SelectCustomerTxt = "SELECT * FROM customer 
													                 WHERE Active=1 ";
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
                                        
                                        $SelectCustomerQry = $pdo->prepare($SelectCustomerTxt);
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
                                    <option <?php if($CRecID==$CustomerRecID) {?> selected <?php } ?>  value="<?php echo htmlspecialchars($CCustomerName);?>">
                                    <?php
                                    }
                                    ?>
                                    </datalist>
							</div>
							
							<div class="form-group"  id="OrderReferenceNoDiv">
							<label class="control-label-sm" for="OrderReferenceNo"> Order Reference No <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control form-control" id="OrderReferenceNo" name="OrderReferenceNo" 
								placeholder="Order Reference No" value="<?php echo $OrderReferenceNo;?>" required  
								oninvalid="toastr.error('Enter Order Reference No!','',{'closeButton':'true'});" 
								 <?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> readonly="readonly" <?php }?>>
							</div>
				
							<div class="form-group ">
								<label class="form-control-label" for="OrderDate">Order Date <font style="color:#FF0000">*</font></label>
								<input type="date" class="form-control" id="OrderDate" name="OrderDate" placeholder="Order Date" value="<?php echo $OrderDate;?>"  required  oninvalid="toastr.error('Enter Order Date!','',{'closeButton':'true'});" max="<?php echo $CurrentDate;?>" <?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> readonly="readonly" <?php }?>  >
							</div>
                            
                            <div class="form-group">
								
								<label class="form-control-label" for="fileuploadTXT">Select File <font size="-2" style="color:#FF0000"> File Type: PDF / JPEG/ PNG (File Size should be less than 5 MB) </font></label>
						
							
							<div class="form-group">
							
								<div class="input-groupCustom text-left">
									<div class="input-group" style="border:0px solid #000000; padding-left:0%">
										<span class="input-group-btn" >
											<span class=" btn btn-primary btn-file" >
												Select &hellip; &nbsp; <input type="file" id="fileuploadx" name="fileuploadx" >
											</span>
										</span>
										<input type="text" id="fileuploadTXT" name="fileuploadTXT" class="form-control col-sm-12"  value="<?php echo $UploadDocPath; ?>" 
										readonly style="background:#EEEEEE;width:350px" >&nbsp;
									<?php if($Edit!='' && ($UploadDocPath!='' && $UploadDocPath!=NULL)){ ?>
										<button type="submit"  name="fileclear" id="fileclear" class="btn btn-danger" onclick="clearFile()"><i class="fa fa-trash"></i></button>
										<?php } ?>
										&nbsp;
								<?php if($Edit!='' && ($UploadDocPath!='' && $UploadDocPath!=NULL)){?><a class="btn btn-success" href="<?php echo '../../'.$UploadDocPath; ?>" download="Doc"><i class="fa fa-download"></i></a><?php } ?>
									</div>
								</div>
							</div>
							</div>
							
							<div class="form-group ">
							<label class="form-control-label" for="Remark">Remark</label>
					<textarea class="form-control" id="Remark" name="Remark" placeholder="Remark"  rows="5" oninvalid="toastr.error('Enter Remark!');" <?php if($Edit==2 || ($RTH==1 && ($LoggedInUser!=$CreatedByRecID) && $Edit==1) || $Post==1) { ?> readonly="readonly" <?php }?> ><?php echo $Remark;?></textarea>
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

<script>
$(document).ready(function() {



var RegionApplicable		= document.getElementById('RegionApplicable').value.trim();
var TerritoryApplicable		= document.getElementById('TerritoryApplicable').value.trim();
var HeadquarterApplicable	= document.getElementById('HeadquarterApplicable').value.trim();


	if(RegionApplicable!=1)
	{
		 document.getElementById('RegionDiv').style.display= "block";
		 var RegionRecID				= document.getElementById('RegionRecID').value.trim();
		 document.getElementById('RegionTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('RegionDiv').style.display= "none";
		 var RegionRecID			= document.getElementById('LoggedINRegionRecID').value.trim();
		 document.getElementById('RegionTextDiv').style.display= "block";
	}

	if(TerritoryApplicable!=1)
	{
		 document.getElementById('TerritoryDiv').style.display= "block";
		 var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
		 document.getElementById('TerritoryTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('TerritoryDiv').style.display= "none";
		 var TerritoryRecID		= document.getElementById('LoggedINTerritoryRecID').value.trim();
		 document.getElementById('TerritoryTextDiv').style.display= "block";
	}

	if(HeadquarterApplicable!=1)
	{
		 document.getElementById('HeadquarterDiv').style.display= "block";
		 var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "none";
		 
		 document.getElementById('EmployeeDiv').style.display= "block";
		 var EmployeeRecID	= document.getElementById('EmployeeRecID').value.trim();
		 document.getElementById('EmployeeTextDiv').style.display= "none";
	}
	else
	{
		 
		 document.getElementById('HeadquarterDiv').style.display= "none";
		 var RegionTerritoryHQRecID	= document.getElementById('LoggedINHeadquarterRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "block";
		 
		 document.getElementById('EmployeeDiv').style.display= "none";
		 var EmployeeRecID	= document.getElementById('LoggedInUser').value.trim();
		 document.getElementById('EmployeeTextDiv').style.display= "block";
		 
	}
});
</script>

<script type="text/javascript" src="../../js/custom/PurchaseOrder.js"></script>