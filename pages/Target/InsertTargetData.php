<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();
$LoggedInUser=$_SESSION['session_userid_MXRS'];
//$LoggedInUser=3;
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

$TargetRecID		= '';
$ModalCustomerRecID	= '';

/*
$RetailSaleRecID		= 110;
$ModalDistributorRecID	= 39;
$ModalProductSegmentRecID 	=3;
$ModalInvoiceNo 		= '';
$ModalProductText		= '';*/

$searchBtn=1;
// storing  request (ie, get/post) global array to a variable  
$requestData				= $_REQUEST; // mandatory
$TargetRecID			= trim($_POST['TargetRecID']);
$ModalCustomerRecID		= trim($_POST['ModalCustomerRecID']);
$TargetTypeRecID		= trim($_POST['TargetTypeRecID']);
$FinYear				= trim($_POST['FinYear']);
$SORecID				= trim($_POST['SORecID']);

$Edit					=trim($_POST['Edit']);
if(isset($_POST['SearchBtn']))
	$searchBtn=$_POST['SearchBtn'];
/*
$columns = array( 
// datatable column index  => database column name 
	0 => 'InvoiceNo',
	1 => 'ProductSegment',
	2 => 'ProductName',
	3 => 'UnitOfMeasure',
	4 => 'Quantity',
	5 => 'NR',
	6 => 'Amount',
);
*/
/*
//Check if selected distributor RecID present in temp table.

*/
/*
$SelectYearTxt1 = "SELECT YearRecID
					FROM targetheader 
					WHERE RecID=:TargetRecID ";
$SelectYearQry	= $pdo->prepare($SelectYearTxt1);
$SelectYearQry->bindValue('TargetRecID',$TargetRecID);
$SelectYearQry->execute();
$SelectYearQryDS	= $SelectYearQry->fetchAll();
foreach($SelectYearQryDS as $yearrow)
{ 
	$FinYear	      = $yearrow['YearRecID']; 
}
*/
/********************************************Header starts***************************************************************************/
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,RegionRecID,TerritoryRecID,RegionTerritoryHQRecID,e.DesignationRecID
											FROM user u 
											LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
											LEFT JOIN designation d ON d.RecID=e.DesignationRecID
											WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInRegionRecID				= $CheckLoggedInUserDetailsDS['RegionRecID'];
$LogInTerritoryRecID			= $CheckLoggedInUserDetailsDS['TerritoryRecID'];
$LogInRegionTerritoryHQRecID	= $CheckLoggedInUserDetailsDS['RegionTerritoryHQRecID'];

$LogInDesignationRecID			= $CheckLoggedInUserDetailsDS['DesignationRecID'];	
	
 
 $CheckSOUserDetails = $pdo->prepare("SELECT *
											FROM employee
											WHERE RecID=:SORecID");
$CheckSOUserDetails->bindValue('SORecID',$SORecID);
$CheckSOUserDetails->execute();
$CheckSOUserDetailsDS 		= $CheckSOUserDetails->fetch();
$SORegionRecID				= $CheckSOUserDetailsDS['RegionRecID'];
$SOTerritoryRecID			= $CheckSOUserDetailsDS['TerritoryRecID'];
$SOHQRecID					= $CheckSOUserDetailsDS['RegionTerritoryHQRecID'];
		 
		 /////////////////////////////////////////////////////
		  $InserProductSegmenttxt=" INSERT INTO productsegmenttemp(ProductSegment,ProductSegmentRecID,TargetRate,Alias,TargetTypeRecID)
										SELECT ProductSegment,RecID,TargetRate,ProductSegmentAlias,TargetTypeRecID
										FROM productsegment 
										WHERE RecID NOT IN (SELECT ProductSegmentRecID FROM productsegmenttemp) AND TargetTypeRecID=1 ORDER BY SerialNo ";
		  $InsertIntoProductSegment = $pdo->prepare($InserProductSegmenttxt);  
		  $InsertIntoProductSegment->execute();
		  	  
		  $UpdateQryTxt="UPDATE productsegmenttemp tct
						INNER JOIN (
						SELECT tc.RecID,tc.ProductSegmentAlias,tc.TargetTypeRecID,tc.TargetRate FROM productsegment tc WHERE tc.TargetTypeRecID=1
						) X ON X.RecID=tct.ProductSegmentRecID 
						SET tct.Alias=X.ProductSegmentAlias,tct.TargetTypeRecID=X.TargetTypeRecID,tct.TargetRate=X.TargetRate  ";
		 $UpdateQry = $pdo->prepare($UpdateQryTxt);
		 $UpdateQry->execute();
		 
		 
		  $InserProductSegment2txt=" INSERT INTO productsegment_reagent_temp(ProductSegment,ProductSegmentRecID,TargetRate,Alias,TargetTypeRecID)
										SELECT ProductSegment,RecID,TargetRate,ProductSegmentAlias,TargetTypeRecID
										FROM productsegment 
										WHERE RecID NOT IN (SELECT ProductSegmentRecID FROM productsegment_reagent_temp) AND TargetTypeRecID=2 ORDER BY SerialNo ";
		  $InsertIntoProductSegment2 = $pdo->prepare($InserProductSegment2txt);  
		  $InsertIntoProductSegment2->execute();
		 
		 $UpdateQryTxt="UPDATE productsegment_reagent_temp psrt
						INNER JOIN (
						SELECT tc.RecID,tc.ProductSegmentAlias,tc.TargetTypeRecID,tc.TargetRate FROM productsegment tc WHERE tc.TargetTypeRecID=2
						) Y ON Y.RecID=psrt.ProductSegmentRecID 
						SET psrt.Alias=Y.ProductSegmentAlias,psrt.TargetTypeRecID=Y.TargetTypeRecID,psrt.TargetRate=Y.TargetRate  ";
		 $UpdateQry = $pdo->prepare($UpdateQryTxt);
		 $UpdateQry->execute();
		////////////////////////////////////////////////////////
		
			$SelectValTxt = "SELECT COUNT(*) AS DuplicateCount
					FROM targetheader
					WHERE YearRecID=:FinYear AND RegionRecID=:SORegionRecID 
					AND TerritoryRecID=:SOTerritoryRecID AND HQRecID=:SOHQRecID";
			$SelectValQry = $pdo->prepare($SelectValTxt);
			$SelectValQry->bindValue('FinYear',$FinYear);
			$SelectValQry->bindValue('SORegionRecID',$SORegionRecID);
			$SelectValQry->bindValue('SOTerritoryRecID',$SOTerritoryRecID);
			$SelectValQry->bindValue('SOHQRecID',$SOHQRecID);
			$SelectValQry->execute();
			$SelectValQryDS = $SelectValQry->fetch();
			$DuplicateCount = $SelectValQryDS['DuplicateCount'];

			//For next month of Max Month in header, Create Header record and route to child screen
			if($DuplicateCount<=0)
			{
				if($LogInDesignationRecID!=5) //check this condition again
				{
					$InsertHeader = $pdo->prepare("INSERT INTO targetheader(YearRecID,RegionRecID,TerritoryRecID,HQRecID)
														VALUES(:FinYearRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID)");
					$InsertHeader->bindValue('FinYearRecID',$FinYear);
					$InsertHeader->bindValue('RegionRecID',$LogInRegionRecID);
					$InsertHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
					$InsertHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
					
					$InsertHeader->execute();
					
					$TargetRecID = $pdo->lastInsertId();
				}
			}
			else
			{
				$SelectChildCountTxt1 = "SELECT RecID
					FROM targetheader 
					WHERE YearRecID=:FinYear AND RegionRecID=:SORegionRecID 
					AND TerritoryRecID=:SOTerritoryRecID AND HQRecID=:SOHQRecID ";
					$SelectChildCountQry	= $pdo->prepare($SelectChildCountTxt1);
					$SelectChildCountQry->bindValue('FinYear',$FinYear);
					$SelectChildCountQry->bindValue('SORegionRecID',$SORegionRecID);
					$SelectChildCountQry->bindValue('SOTerritoryRecID',$SOTerritoryRecID);
					$SelectChildCountQry->bindValue('SOHQRecID',$SOHQRecID);
					$SelectChildCountQry->execute();
					$SelectChildCountQryDS	= $SelectChildCountQry->fetchAll();
					foreach($SelectChildCountQryDS as $childcountrow)
					{ 
						$TargetRecID	      = $childcountrow['RecID']; 
					}
			}
/********************************************************header ends***********************************************************************************************/


	if($ModalCustomerRecID!='' && $searchBtn==1)
	{
		//Insert Record in temp table
		
	  } 
	  	
	  	 /* $DeleteRecord = $pdo->prepare("DELETE FROM target_child_temp WHERE SORecID=:LoggedInUser ");
		  $DeleteRecord->bindValue('LoggedInUser',$LoggedInUser);
		  $DeleteRecord->execute();
		  
		   $DeleteRecord = $pdo->prepare("DELETE FROM target_child_total_temp WHERE SORecID=:LoggedInUser ");
		  $DeleteRecord->bindValue('LoggedInUser',$LoggedInUser);
		  $DeleteRecord->execute();
		  
		  
		   $DeleteRecord = $pdo->prepare("DELETE FROM target_summary_child WHERE SORecID=:LoggedInUser AND TargetTypeRecID=:TargetTypeRecID");
		  $DeleteRecord->bindValue('LoggedInUser',$LoggedInUser);
		   $DeleteRecord->bindValue('TargetTypeRecID',$TargetTypeRecID);
		  $DeleteRecord->execute();
		  */
		  $DeleteRecord = $pdo->prepare("DELETE FROM target_child_temp WHERE SORecID=:SORecID ");
		  $DeleteRecord->bindValue('SORecID',$SORecID);
		  $DeleteRecord->execute();
		  
		   $DeleteRecord = $pdo->prepare("DELETE FROM target_child_total_temp WHERE SORecID=:SORecID ");
		  $DeleteRecord->bindValue('SORecID',$SORecID);
		  $DeleteRecord->execute();
		  
		  $DeleteRecord = $pdo->prepare("DELETE FROM target_summary_child WHERE SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID AND TargetHeaderRecID=:TargetRecID");
		  $DeleteRecord->bindValue('SORecID',$SORecID);
		   $DeleteRecord->bindValue('TargetTypeRecID',$TargetTypeRecID);
		   $DeleteRecord->bindValue('TargetRecID',$TargetRecID);
		  $DeleteRecord->execute();
		  
		$ChildCount=0;  
		  
		  
	    $SelectChildCountTxt1 = "SELECT Count(*) ChildCount
					FROM target_child 
					WHERE TargetHeaderRecID=:TargetRecID AND CustomerRecID=:ModalCustomerRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID ";
		$SelectChildCountQry	= $pdo->prepare($SelectChildCountTxt1);
		$SelectChildCountQry->bindValue('TargetRecID',$TargetRecID);
		$SelectChildCountQry->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
		$SelectChildCountQry->bindValue('SORecID',$SORecID);
		$SelectChildCountQry->bindValue('TargetTypeRecID',$TargetTypeRecID);
		$SelectChildCountQry->execute();
		$SelectChildCountQryDS	= $SelectChildCountQry->fetchAll();
		foreach($SelectChildCountQryDS as $childcountrow)
		{ 
			$ChildCount	      = $childcountrow['ChildCount']; 
		}
			if($ChildCount==0)
			{
			  
		 	 if($TargetTypeRecID==1)
			 {
				  $InserQrytxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,ProductSegmentRecID,
				  										TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
														SELECT :TargetRecID,:ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,
														pst.TargetRate,0,:SORecID,pst.RecID
														FROM fin_year_month fym,productsegmenttemp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
				  
				  $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,:SORecID,0,0,0,0
														FROM fin_year_month fym,productsegmenttemp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID 
														GROUP BY fym.RecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
			  }
			  else
			  {
			  		$InserQrytxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,ProductSegmentRecID,TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,pst.TargetRate,0,:SORecID,pst.RecID
														FROM fin_year_month fym,productsegment_reagent_temp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
				  
				   $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,:SORecID,0,0,0,0
														FROM fin_year_month fym,productsegment_reagent_temp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID 
														GROUP BY fym.RecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
			  }
			  
			}
			else
			{
				 if($TargetTypeRecID==1)
				 {
					  $InsertIntoTargetChildtxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
					  								ProductSegmentRecID,TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
													SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,pst.TargetRate,0,:SORecID,pst.RecID
													FROM fin_year_month fym,productsegmenttemp pst 
													WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID )
													AND pst.ProductSegmentRecID NOT IN (SELECT ProductSegmentRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID) ";
					  $InsertIntoTargetChild = $pdo->prepare($InsertIntoTargetChildtxt);  
					  $InsertIntoTargetChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetChild->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
					  $InsertIntoTargetChild->bindValue('SORecID',$SORecID);
					  $InsertIntoTargetChild->execute();
					  
					   $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,:SORecID,0,0,0,0
														FROM fin_year_month fym,productsegmenttemp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID 
														AND :TargetRecID NOT IN (SELECT TargetHeaderRecID FROM target_child_total WHERE TargetHeaderRecID=:TargetRecID 
																			AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID)
														GROUP BY fym.RecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
					  
					  
				}
				else
				{
						$InsertIntoTargetChildtxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
					  								ProductSegmentRecID,TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
													SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,pst.TargetRate,0,:SORecID,pst.RecID
													FROM fin_year_month fym,productsegment_reagent_temp pst 
													WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID)
													AND pst.ProductSegmentRecID NOT IN (SELECT ProductSegmentRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID) ";
					  $InsertIntoTargetChild = $pdo->prepare($InsertIntoTargetChildtxt);  
					  $InsertIntoTargetChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetChild->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
					  $InsertIntoTargetChild->bindValue('SORecID',$SORecID);
					  $InsertIntoTargetChild->execute();
					  
					   $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,:SORecID,0,0,0,0
														FROM fin_year_month fym,productsegment_reagent_temp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID 
														AND :TargetRecID NOT IN (SELECT TargetHeaderRecID FROM target_child_total WHERE TargetHeaderRecID=:TargetRecID 
																			AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID)
														GROUP BY fym.RecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
				}
			}
			
		 $InserQrytxt1=" INSERT INTO target_child_temp(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
		 								ProductSegmentRecID,Quantity,TargetRate,TargetAmount,SORecID,ProdSegTempRecID,TargetChildRecID)
										SELECT TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
										ProductSegmentRecID,Quantity,TargetRate,TargetAmount,SORecID,ProdSegTempRecID,tc.RecID
										FROM target_child tc 
										LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
										WHERE th.YearRecID=:FinYear AND tc.CustomerRecID=:ModalCustomerRecID AND tc.SORecID=:SORecID AND tc.TargetHeaderRecID=:TargetRecID AND 
										tc.TargetTypeRecID=:TargetTypeRecID";
		  $InsertIntoTemp1 = $pdo->prepare($InserQrytxt1);  
		  $InsertIntoTemp1->bindValue('TargetRecID',$TargetRecID);
		  $InsertIntoTemp1->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
		  $InsertIntoTemp1->bindValue('SORecID',$SORecID);
		  $InsertIntoTemp1->bindValue('FinYear',$FinYear);
		  $InsertIntoTemp1->bindValue('TargetTypeRecID',$TargetTypeRecID);
		  $InsertIntoTemp1->execute();
		  
		  
		   $InserQrytxt1=" INSERT INTO target_child_total_temp(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
		 								SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal,TargetTotalChildRecID)
										SELECT TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal,tc.RecID
										FROM target_child_total tc 
										LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
										WHERE th.YearRecID=:FinYear AND tc.CustomerRecID=:ModalCustomerRecID AND tc.SORecID=:SORecID AND tc.TargetHeaderRecID=:TargetRecID AND 
										tc.TargetTypeRecID=:TargetTypeRecID";
		  $InsertIntoTemp1 = $pdo->prepare($InserQrytxt1);  
		  $InsertIntoTemp1->bindValue('TargetRecID',$TargetRecID);
		  $InsertIntoTemp1->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
		  $InsertIntoTemp1->bindValue('SORecID',$SORecID);
		  $InsertIntoTemp1->bindValue('FinYear',$FinYear);
		  $InsertIntoTemp1->bindValue('TargetTypeRecID',$TargetTypeRecID);
		  $InsertIntoTemp1->execute();
		  
			
		  	$InsertIntoTargetSummaryChildtxt=" INSERT INTO target_summary_child(TargetHeaderRecID,TargetTypeRecID,MonthRecID,
					  								ProductSegmentRecID,TargetAmount,SORecID)
													SELECT :TargetRecID,tc.TargetTypeRecID,tc.MonthRecID,tc.ProductSegmentRecID,SUM(TargetAmount),:SORecID
													FROM target_child tc
													WHERE tc.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child 
																		WHERE TargetHeaderRecID=:TargetRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID )
													AND SORecID NOT IN (SELECT SORecID FROM target_summary_child WHERE TargetTypeRecID=:TargetTypeRecID AND TargetHeaderRecID=:TargetRecID)
													GROUP BY SORecID,tc.MonthRecID,tc.ProductSegmentRecID
													ORDER BY tc.RecID ";
					  $InsertIntoTargetSummaryChild = $pdo->prepare($InsertIntoTargetSummaryChildtxt);  
					  $InsertIntoTargetSummaryChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetSummaryChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetSummaryChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetSummaryChild->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
					  $InsertIntoTargetSummaryChild->bindValue('SORecID',$SORecID);
					  $InsertIntoTargetSummaryChild->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
					  $InsertIntoTargetSummaryChild->execute();
?>