<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$CustSeg        = $_GET['CustSeg'];
$Cust           = $_GET['Cust'];
$ContactPer     = $_GET['ContactPer'];
$createdbyid    = $_GET['createdbyid'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
                                                d.HeadquarterApplicable,r.RecID AS RegionRecID,
                                                t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,e.RecID AS EmployeeRecID
                                                FROM employee e 
                                                LEFT JOIN designation d ON d.RecID= e.DesignationRecID
                                                LEFT JOIN region r ON r.RecID=e.RegionRecID
                                                LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
                                                LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
                                                LEFT JOIN user u ON u.EmployeeRecID=e.RecID
                                                WHERE u.RecID=$createdbyid");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS	= $SelectDocIndexDetailNew->fetch();

$vDesignationRecID		= $SelectDocIndexDetailNewDS['DesignationRecID'];
$vRegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$vTerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$vHeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$vRegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$vTerritoryRecID		= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$vHeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];

$SelectCustQryTxt = "SELECT DISTINCT PhoneNo,EmailID 
                        FROM customer_child cc 
                        LEFT JOIN customer c ON c.RecID=cc.CustomerRecID
                        WHERE c.CustomerSegmentRecID=:CustomerSegmentRecID AND c.Active=1 
                        AND CustomerName=:CustomerName AND ContactPersonName=:ContactPersonName";

if($vRegionRecID>0)$SelectCustQryTxt.=" AND RegionRecID=$vRegionRecID ";
if($vTerritoryRecID>0)$SelectCustQryTxt.=" AND TerritoryRecID=$vTerritoryRecID ";
if($vHeadquarterRecID>0)$SelectCustQryTxt.=" AND RegionTerritoryHQRecID=$vHeadquarterRecID";
$SelectCustQryTxt.=" ORDER BY EmailID";
$SelectCustQry = $pdo->prepare($SelectCustQryTxt);
$SelectCustQry->bindValue('CustomerName',$Cust);
$SelectCustQry->bindValue('CustomerSegmentRecID',$CustSeg);
$SelectCustQry->bindValue('ContactPersonName',$ContactPer);
$SelectCustQry->execute();

$Result=$SelectCustQry->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['CPphoneNo'] 	  = htmlspecialchars(trim($row['PhoneNo']));
    $data['CPEmailID'] 	  = htmlspecialchars(trim($row['EmailID']));
	$arrCus[] 			          = $data;
}				

echo (json_encode($arrCus));
?>