<?php
//Created By Tejasvi 

include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

$data 		= array();
$arrV	 	= array();
$arrData	= array();

$ErrAdd 	= $ErrEdit = '';
$ErrorP = '';

$TabIssueErr  = '';
$Tabissueedit = 0;


$Vmode					= $_POST['Vmode'];
$VId					= $_POST['VId'];
$DRRecID				= $_POST['DRRecID'];
$childRecID				= $_POST['childRecID'];

$SelectTrsDataTxt = "SELECT * FROM view_dr_hd WHERE DRHeaderRecID=:DRHeaderRecID";
$SelectTrsDataQry = $pdo->prepare($SelectTrsDataTxt);
$SelectTrsDataQry->bindValue('DRHeaderRecID',$DRRecID);
$SelectTrsDataQry->execute();
$SelectTrsDataQryDS = $SelectTrsDataQry->fetch();
$TrsNo              = $SelectTrsDataQryDS['TrsYrRef'].'/'.$SelectTrsDataQryDS['TrsNo'];
$EmployeeRecID      = $SelectTrsDataQryDS['EmployeeRecID'];//Header Created by user

//*******Header Created by
$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
                                                d.HeadquarterApplicable,r.RecID AS RegionRecID,
                                                t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,e.RecID AS EmployeeRecID
                                                FROM employee e 
                                                LEFT JOIN designation d ON d.RecID= e.DesignationRecID
                                                LEFT JOIN region r ON r.RecID=e.RegionRecID
                                                LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
                                                LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
                                                LEFT JOIN user u ON u.EmployeeRecID=e.RecID
                                                WHERE u.RecID=$EmployeeRecID");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS	= $SelectDocIndexDetailNew->fetch();

$vHCDesignationRecID	= $SelectDocIndexDetailNewDS['DesignationRecID'];
$vHCRegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$vHCTerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$vHCHeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$vHCRegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$vHCTerritoryRecID		= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$vHCHeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
//*******Header Created by


$CustomerSegment        = $_POST['CustomerSegment'];
$Customer               = trim($_POST['Customer']);
$Department             = trim($_POST['Department']);
$ContactPerson1         = htmlspecialchars(trim($_POST['ContactPerson1']));
$ContactPerson1PhoneNo  = trim($_POST['ContactPerson1PhoneNo']);
$ContactPerson1EmailID  = trim($_POST['ContactPerson1EmailID']);
$ContactPerson2         = htmlspecialchars(trim($_POST['ContactPerson2']));
$ContactPerson2PhoneNo  = trim($_POST['ContactPerson2PhoneNo']);
$ContactPerson2EmailID  = trim($_POST['ContactPerson2EmailID']);
$ContactPerson3         = htmlspecialchars(trim($_POST['ContactPerson3']));
$ContactPerson3PhoneNo  = trim($_POST['ContactPerson3PhoneNo']);
$ContactPerson3EmailID  = trim($_POST['ContactPerson3EmailID']);
$ProductSegment         = $_POST['ProductSegment'];
$Product                = trim($_POST['Product']);
$Remark                 = htmlspecialchars(trim($_POST['Remark']));
$SampleProvided         = $_POST['SampleProvided'];


$regexEmail ="/^[-a-z0-9~!$%^&*_=+}{\'?]+(\.[-a-z0-9~!$%^&*_=+}{\'?]+)*@([a-z0-9_][-a-z0-9_]*(\.[-a-z0-9_]+)*\.(aero|arpa|biz|com|coop|edu|gov|in|info|int|mil|museum|name|net|org|pro|travel|mobi|[a-z][a-z])|([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}))(:[0-9]{1,5})?$/i";
    
$PhoneNo1Length 		= strlen($ContactPerson1PhoneNo);
$PhoneNo2Length 		= strlen($ContactPerson2PhoneNo);
$PhoneNo3Length 		= strlen($ContactPerson3PhoneNo);
$ZeroString 			= '';
$ZeroString1 			= str_pad($ZeroString,$PhoneNo1Length,'0',STR_PAD_LEFT);
$ZeroString2 			= str_pad($ZeroString,$PhoneNo2Length,'0',STR_PAD_LEFT);
$ZeroString3 			= str_pad($ZeroString,$PhoneNo3Length,'0',STR_PAD_LEFT);

if($CustomerSegment!='' && $Customer!='')
{
//Check customer
$CheckCustomerValidTxt = "SELECT COUNT(*) AS CustCount,RecID FROM customer 
                            WHERE CustomerSegmentRecID=$CustomerSegment AND Active=1 AND TRIM(CustomerName)=:CustomerName ";
    
if($vHCRegionRecID>0)$CheckCustomerValidTxt.=" AND RegionRecID=$vHCRegionRecID";
if($vHCTerritoryRecID>0)$CheckCustomerValidTxt.=" AND TerritoryRecID=$vHCTerritoryRecID ";
if($vHCHeadquarterRecID>0)$CheckCustomerValidTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID ";
$CheckCustomerValid = $pdo->prepare($CheckCustomerValidTxt);
$CheckCustomerValid->bindValue('CustomerName',$Customer);
$CheckCustomerValid->execute();
$CheckCustomerValidDS = $CheckCustomerValid->fetch();
$CustomerRecID = $CheckCustomerValidDS['RecID'];
$CustCount = $CheckCustomerValidDS['CustCount'];
}

$ProductRecID = 0;
if($ProductSegment!='' && $Product!='')
{
//Check Product
$CheckProductValid = $pdo->prepare("SELECT COUNT(*) AS ProdtCount,RecID FROM product 
                                        WHERE ProductSegmentRecID=$ProductSegment
                                        AND TRIM(ProductName)=:ProductName");
$CheckProductValid->bindValue('ProductName',$Product);
$CheckProductValid->execute();
$CheckProductValidDS = $CheckProductValid->fetch();
$ProductRecID = $CheckProductValidDS['RecID'];
$ProdtCount = $CheckProductValidDS['ProdtCount'];
}

if($CustomerSegment=='')
{
    $ErrorModal     = 'Select Customer Segment';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($Customer=='')
{
    $ErrorModal = 'Select Customer';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($CustCount==0)
{
    $ErrorModal = 'Invalid Customer';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($Department=='')
{
    $ErrorModal = 'Enter Department'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($ContactPerson1=='')
{
    $ErrorModal = 'Enter Contact Person 1'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson1PhoneNo=='') || (!is_numeric($ContactPerson1PhoneNo)) || (strlen($ContactPerson1PhoneNo)<7) || (strlen($ContactPerson1PhoneNo)>15) || ($ContactPerson1PhoneNo==$ZeroString1))
{
    $ErrorModal = 'Enter valid Contact Person 1 Phone No'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson1EmailID!='') && (!preg_match($regexEmail,$ContactPerson1EmailID)))
{
    $ErrorModal = 'Enter valid Contact Person 1 Email ID'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal; 
}
else if($ContactPerson2!='' && ($ContactPerson2PhoneNo==''))//|| $ContactPerson2EmailID==''
{
    $ErrorModal = 'Enter Contact Person 2 Phone No';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson2PhoneNo!='' || $ContactPerson2EmailID!='') && ($ContactPerson2==''))
{
    $ErrorModal = 'Enter Contact Person 2';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson2PhoneNo!='') && ((!is_numeric($ContactPerson2PhoneNo)) || (strlen($ContactPerson2PhoneNo)<7) || (strlen($ContactPerson2PhoneNo)>15) || ($ContactPerson2PhoneNo==$ZeroString2)))
{
    $ErrorModal = 'Enter valid Contact Person 2 Phone No';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson2EmailID!='') && (!preg_match($regexEmail,$ContactPerson2EmailID)))
{
    $ErrorModal = 'Enter valid Contact Person 2 Email ID'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($ContactPerson3!='' && ($ContactPerson3PhoneNo==''))//|| $ContactPerson3EmailID==''
{
    $ErrorModal = 'Enter Contact Person 3 Phone No';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson3PhoneNo!='' || $ContactPerson3EmailID!='') && ($ContactPerson3==''))
{
    $ErrorModal = 'Enter Contact Person 3';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson3PhoneNo!='') && ((!is_numeric($ContactPerson3PhoneNo)) || (strlen($ContactPerson3PhoneNo)<7) || (strlen($ContactPerson3PhoneNo)>15) || ($ContactPerson3PhoneNo==$ZeroString3)))
{
    $ErrorModal = 'Enter valid Contact Person 3 Phone No';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson3EmailID!='') && (!preg_match($regexEmail,$ContactPerson3EmailID)))
{
    $ErrorModal = 'Enter valid Contact Person 3 Email ID'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($ContactPerson2!='' && ($ContactPerson1==$ContactPerson2))
{
    $ErrorModal = 'Contact Person 1 and  Contact Person 2 cannot be same'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($ContactPerson3!='' && ($ContactPerson1==$ContactPerson3))
{
    $ErrorModal = 'Contact Person 1 and  Contact Person 3 cannot be same'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if(($ContactPerson2!='' && $ContactPerson3!='') && ($ContactPerson2==$ContactPerson3))
{
    $ErrorModal = 'Contact Person 2 and  Contact Person 3 cannot be same'; 
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($ProductSegment=='')
{
    $ErrorModal = 'Select Product Segment';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else if($Product!='' && $ProdtCount==0)
{
    $ErrorModal = 'Invalid Product';
    $data['status'] = "Error";
    $data['message']= $ErrorModal;
}
else
{
    //Check if Contact Person Name exists in Customer child if not insert
    function Customerchildinsert($CustomerRecID,$ContactPersonName,$PhoneNo,$EmailID)
    {
        $pdo = Database::connect();
        
        $Qry = $pdo->prepare("SELECT COUNT(*) AS CCCount FROM customer_child WHERE CustomerRecID=:CustomerRecID AND ContactPersonName=:ContactPersonName");
        $Qry->bindValue('CustomerRecID',$CustomerRecID);
        $Qry->bindValue('ContactPersonName',$ContactPersonName);
        $Qry->execute();
        $QryDS      = $Qry->fetch();
        $CCCount    = $QryDS['CCCount'];

        if($CCCount==0 && $ContactPersonName!='')
        {
            $insertcc = $pdo->prepare("INSERT INTO customer_child(CustomerRecID,ContactPersonName,PhoneNo,EmailID) 
                                            VALUES(:CustomerRecID,:ContactPersonName,:PhoneNo,:EmailID)");
            $insertcc->bindValue('CustomerRecID',$CustomerRecID);
            $insertcc->bindValue('ContactPersonName',$ContactPersonName);
            $insertcc->bindValue('PhoneNo',$PhoneNo);
            $insertcc->bindValue('EmailID',$EmailID);
            $insertcc->execute();
        }
    }
    
    Customerchildinsert($CustomerRecID,$ContactPerson1,$ContactPerson1PhoneNo,$ContactPerson1EmailID);
    Customerchildinsert($CustomerRecID,$ContactPerson2,$ContactPerson2PhoneNo,$ContactPerson2EmailID);
    Customerchildinsert($CustomerRecID,$ContactPerson3,$ContactPerson3PhoneNo,$ContactPerson3EmailID);
    
    if($Vmode=='insert')
    {
        try
        {
            $AddProductsQry = $pdo->prepare("INSERT INTO daily_report_child(DRHeaderRecID,CustomerRecID,ProductSegmentRecID,ProductRecID,Department,PersonContacted1,
                                                PersonContacted1PhoneNo,PersonContacted1EmailID,PersonContacted2,PersonContacted2PhoneNo,PersonContacted2EmailID,
                                                PersonContacted3,PersonContacted3PhoneNo,PersonContacted3EmailID,SampleProvided,Remark) 
                                                VALUES(:DRHeaderRecID,:CustomerRecID,:ProductSegmentRecID,:ProductRecID,:Department,:PersonContacted1,
                                                :PersonContacted1PhoneNo,:PersonContacted1EmailID,:PersonContacted2,:PersonContacted2PhoneNo,:PersonContacted2EmailID,
                                                :PersonContacted3,:PersonContacted3PhoneNo,:PersonContacted3EmailID,:SampleProvided,:Remark)");
            $AddProductsQry->bindValue('DRHeaderRecID',$DRRecID);
            $AddProductsQry->bindValue('CustomerRecID',$CustomerRecID);
            $AddProductsQry->bindValue('ProductSegmentRecID',$ProductSegment);
            $AddProductsQry->bindValue('ProductRecID',$ProductRecID);
            $AddProductsQry->bindValue('Department',$Department);
            $AddProductsQry->bindValue('PersonContacted1',$ContactPerson1);
            $AddProductsQry->bindValue('PersonContacted1PhoneNo',$ContactPerson1PhoneNo);
            $AddProductsQry->bindValue('PersonContacted1EmailID',$ContactPerson1EmailID);
            $AddProductsQry->bindValue('PersonContacted2',$ContactPerson2);
            $AddProductsQry->bindValue('PersonContacted2PhoneNo',$ContactPerson2PhoneNo);
            $AddProductsQry->bindValue('PersonContacted2EmailID',$ContactPerson2EmailID);
            $AddProductsQry->bindValue('PersonContacted3',$ContactPerson3);
            $AddProductsQry->bindValue('PersonContacted3PhoneNo',$ContactPerson3PhoneNo);
            $AddProductsQry->bindValue('PersonContacted3EmailID',$ContactPerson3EmailID);
            $AddProductsQry->bindValue('SampleProvided',$SampleProvided);
            $AddProductsQry->bindValue('Remark',$Remark);
            $AddProductsQry->execute();
            
            $data['status']	= "Success";
			$data['message']= "Record Entered Succesfully.";
        }
        catch (Exception $e)
		{
			$data['status']	= "Error";
			$data['message']= $e->getMessage();
		}
    }
    else if($Vmode=='update')
    {
        try
        {
            $UpdateProductQry = $pdo->prepare("UPDATE daily_report_child SET CustomerRecID=:CustomerRecID,ProductSegmentRecID=:ProductSegmentRecID,
                                                    ProductRecID=:ProductRecID,Department=:Department,
                                                    PersonContacted1=:PersonContacted1,PersonContacted1PhoneNo=:PersonContacted1PhoneNo,
                                                    PersonContacted1EmailID=:PersonContacted1EmailID,PersonContacted2=:PersonContacted2,
                                                    PersonContacted2PhoneNo=:PersonContacted2PhoneNo,PersonContacted2EmailID=:PersonContacted2EmailID,
                                                    PersonContacted3=:PersonContacted3,PersonContacted3PhoneNo=:PersonContacted3PhoneNo,
                                                    PersonContacted3EmailID=:PersonContacted3EmailID,SampleProvided=:SampleProvided,Remark=:Remark
                                                    WHERE RecID=:RecID");
            $UpdateProductQry->bindValue('RecID',$childRecID);
            $UpdateProductQry->bindValue('CustomerRecID',$CustomerRecID);
            $UpdateProductQry->bindValue('ProductSegmentRecID',$ProductSegment);
            $UpdateProductQry->bindValue('ProductRecID',$ProductRecID);
            $UpdateProductQry->bindValue('Department',$Department);
            $UpdateProductQry->bindValue('PersonContacted1',$ContactPerson1);
            $UpdateProductQry->bindValue('PersonContacted1PhoneNo',$ContactPerson1PhoneNo);
            $UpdateProductQry->bindValue('PersonContacted1EmailID',$ContactPerson1EmailID);
            $UpdateProductQry->bindValue('PersonContacted2',$ContactPerson2);
            $UpdateProductQry->bindValue('PersonContacted2PhoneNo',$ContactPerson2PhoneNo);
            $UpdateProductQry->bindValue('PersonContacted2EmailID',$ContactPerson2EmailID);
            $UpdateProductQry->bindValue('PersonContacted3',$ContactPerson3);
            $UpdateProductQry->bindValue('PersonContacted3PhoneNo',$ContactPerson3PhoneNo);
            $UpdateProductQry->bindValue('PersonContacted3EmailID',$ContactPerson3EmailID);
            $UpdateProductQry->bindValue('SampleProvided',$SampleProvided);
            $UpdateProductQry->bindValue('Remark',$Remark);
            $UpdateProductQry->execute();
            
            $data['status']	= "Success";
			$data['message']= "Record Updated Succesfully.";
        }
        catch (Exception $e)
		{
			$data['status']	= "Error";
			$data['message']= $e->getMessage();
		}
    }
}
//------------------------------------------------------------------------------------------------------------------------------------------------

	


$arrData[] = $data;   
echo (json_encode($arrData));

$pdo 	= Database::disconnect();
?>