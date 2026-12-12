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
$ModalCustomerSegmentRecID		= trim($_POST['ModalCustomerSegmentRecID']);
$TargetTypeRecID		= trim($_POST['TargetTypeRecID']);
$FinYear				= trim($_POST['FinYear']);
$SORecID				= trim($_POST['SORecID']);

$Edit					=trim($_POST['Edit']);
if(isset($_POST['SearchBtn']))
	$searchBtn=$_POST['SearchBtn'];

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


	if($ModalCustomerSegmentRecID!='' && $searchBtn==1)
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
		  
	
		  
		$ChildCount=0;  
		  
		  
	    $SelectChildCountTxt1 = "SELECT Count(*) ChildCount
					FROM target_child 
					WHERE TargetHeaderRecID=:TargetRecID AND CustomerSegmentRecID=:ModalCustomerSegmentRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID ";
		$SelectChildCountQry	= $pdo->prepare($SelectChildCountTxt1);
		$SelectChildCountQry->bindValue('TargetRecID',$TargetRecID);
		$SelectChildCountQry->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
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
				  $InserQrytxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,
				  										TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
														SELECT :TargetRecID,:ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,
														pst.TargetRate,0,:SORecID,pst.RecID
														FROM productsegmenttemp pst 
														WHERE pst.TargetTypeRecID=:TargetTypeRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				 // $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
				  
				  $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,:SORecID,0,0,0,0
														FROM productsegmenttemp pst 
														WHERE  pst.TargetTypeRecID=:TargetTypeRecID 
														GROUP BY pst.ProductSegmentRecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
				//  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
			  }
			  else
			  {
			  		$InserQrytxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
														SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,pst.TargetRate,0,:SORecID,pst.RecID
														FROM productsegment_reagent_temp pst 
														WHERE pst.TargetTypeRecID=:TargetTypeRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				 //$InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
				  
				   $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,:SORecID,0,0,0,0
														FROM productsegment_reagent_temp pst 
														WHERE pst.TargetTypeRecID=:TargetTypeRecID 
														GROUP BY pst.ProductSegmentRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
				 // $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
			  }
			  
			}
			else
			{
				 if($TargetTypeRecID==1)
				 {
					  $InsertIntoTargetChildtxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,
					  								ProductSegmentRecID,TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
													SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,pst.TargetRate,0,:SORecID,pst.RecID
													FROM productsegmenttemp pst 
													WHERE pst.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID )
													AND pst.ProductSegmentRecID NOT IN (SELECT ProductSegmentRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID) ";
					  $InsertIntoTargetChild = $pdo->prepare($InsertIntoTargetChildtxt);  
					 // $InsertIntoTargetChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetChild->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
					  $InsertIntoTargetChild->bindValue('SORecID',$SORecID);
					  $InsertIntoTargetChild->execute();
					  
					   $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,:SORecID,0,0,0,0
														FROM productsegmenttemp pst 
														WHERE pst.TargetTypeRecID=:TargetTypeRecID 
														AND :TargetRecID NOT IN (SELECT TargetHeaderRecID FROM target_child_total WHERE TargetHeaderRecID=:TargetRecID 
																			AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID)
														GROUP BY pst.ProductSegmentRecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
				  //$InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
					  
					  
				}
				else
				{
						$InsertIntoTargetChildtxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,
					  								ProductSegmentRecID,TargetRate,TargetAmount,SORecID,ProdSegTempRecID)
													SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,pst.TargetRate,0,:SORecID,pst.RecID
													FROM productsegment_reagent_temp pst 
													WHERE pst.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID)
													AND pst.ProductSegmentRecID NOT IN (SELECT ProductSegmentRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID) ";
					  $InsertIntoTargetChild = $pdo->prepare($InsertIntoTargetChildtxt);  
					  //$InsertIntoTargetChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetChild->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
					  $InsertIntoTargetChild->bindValue('SORecID',$SORecID);
					  $InsertIntoTargetChild->execute();
					  
					   $InserQrytxt=" INSERT INTO target_child_total(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal)
														SELECT :TargetRecID, :ModalCustomerSegmentRecID,pst.TargetTypeRecID,pst.ProductSegmentRecID,:SORecID,0,0,0,0
														FROM productsegment_reagent_temp pst 
														WHERE pst.TargetTypeRecID=:TargetTypeRecID 
														AND :TargetRecID NOT IN (SELECT TargetHeaderRecID FROM target_child_total WHERE TargetHeaderRecID=:TargetRecID 
																			AND SORecID=:SORecID AND TargetTypeRecID=:TargetTypeRecID)
														GROUP BY pst.ProductSegmentRecID";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
				 // $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('SORecID',$SORecID);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
				}
			}
			
		 $InserQrytxt1=" INSERT INTO target_child_temp(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,
		 								ProductSegmentRecID,Quantity,TargetRate,Month1TargetAmount,Month1Quantity,Month2TargetAmount,Month2Quantity,
										Month3TargetAmount,Month3Quantity,Month4TargetAmount,Month4Quantity,Month5TargetAmount,Month5Quantity,
										Month6TargetAmount,Month6Quantity,Month7TargetAmount,Month7Quantity,Month8TargetAmount,Month8Quantity,
										Month9TargetAmount,Month9Quantity,Month10TargetAmount,Month10Quantity,Month11TargetAmount,Month11Quantity,
										Month12TargetAmount,Month12Quantity,SORecID,ProdSegTempRecID,TargetChildRecID)
										SELECT TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,
										ProductSegmentRecID,Quantity,TargetRate,Month1TargetAmount,Month1Quantity,Month2TargetAmount,Month2Quantity,
										Month3TargetAmount,Month3Quantity,Month4TargetAmount,Month4Quantity,Month5TargetAmount,Month5Quantity,
										Month6TargetAmount,Month6Quantity,Month7TargetAmount,Month7Quantity,Month8TargetAmount,Month8Quantity,
										Month9TargetAmount,Month9Quantity,Month10TargetAmount,Month10Quantity,Month11TargetAmount,Month11Quantity,
										Month12TargetAmount,Month12Quantity,SORecID,ProdSegTempRecID,tc.RecID
										FROM target_child tc 
										LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
										WHERE th.YearRecID=:FinYear AND tc.CustomerSegmentRecID=:ModalCustomerSegmentRecID AND tc.SORecID=:SORecID AND tc.TargetHeaderRecID=:TargetRecID AND 
										tc.TargetTypeRecID=:TargetTypeRecID";
		  $InsertIntoTemp1 = $pdo->prepare($InserQrytxt1);  
		  $InsertIntoTemp1->bindValue('TargetRecID',$TargetRecID);
		  $InsertIntoTemp1->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
		  $InsertIntoTemp1->bindValue('SORecID',$SORecID);
		  $InsertIntoTemp1->bindValue('FinYear',$FinYear);
		  $InsertIntoTemp1->bindValue('TargetTypeRecID',$TargetTypeRecID);
		  $InsertIntoTemp1->execute();
		  
		  
		   $InserQrytxt1=" INSERT INTO target_child_total_temp(TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,
		 								SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal,TargetTotalChildRecID)
										SELECT TargetHeaderRecID,CustomerSegmentRecID,TargetTypeRecID,ProductSegmentRecID,SORecID,MXPTotal,SDTotal,MachineTotal,GrandTotal,tc.RecID
										FROM target_child_total tc 
										LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
										WHERE th.YearRecID=:FinYear AND tc.CustomerSegmentRecID=:ModalCustomerSegmentRecID AND tc.SORecID=:SORecID AND tc.TargetHeaderRecID=:TargetRecID AND 
										tc.TargetTypeRecID=:TargetTypeRecID";
		  $InsertIntoTemp1 = $pdo->prepare($InserQrytxt1);  
		  $InsertIntoTemp1->bindValue('TargetRecID',$TargetRecID);
		  $InsertIntoTemp1->bindValue('ModalCustomerSegmentRecID',$ModalCustomerSegmentRecID);
		  $InsertIntoTemp1->bindValue('SORecID',$SORecID);
		  $InsertIntoTemp1->bindValue('FinYear',$FinYear);
		  $InsertIntoTemp1->bindValue('TargetTypeRecID',$TargetTypeRecID);
		  $InsertIntoTemp1->execute();
		  
			
		
/*	
	
	$UpdateQryTxt="UPDATE retail_sale_ch_temp rsct
						INNER JOIN (
						SELECT ps.RecID,SUM(rsc.Quantity) as RSCQuantity,rsh.Post FROM primarysale ps
						INNER JOIN retail_sale_ch rsc ON rsc.PrimarySaleRecID=ps.RecID
						INNER JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID
						GROUP BY rsc.PrimarySaleRecID
						) X ON X.RecID=rsct.PrimarySaleRecID
						SET rsct.RetailSaleOpenQuantity=X.RSCQuantity
						WHERE X.Post=0 ";
	$UpdateQry = $pdo->prepare($UpdateQryTxt);
 	$UpdateQry->execute();*/
// getting total number records without any search
 if($ModalCustomerSegmentRecID==0)
{
	$TargetRecID = -1;
	$FinYear=-1;
}
/*$data = array();

if($TargetTypeRecID==1)
{
$SelectMonthTxt = "SELECT DISTINCT Alias,ProductSegmentRecID FROM productsegmenttemp WHERE TargetTypeRecID=:TargetTypeRecID ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('TargetTypeRecID',$TargetTypeRecID);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
}
else
{
$SelectMonthTxt = "SELECT DISTINCT Alias,ProductSegmentRecID FROM productsegment_reagent_temp WHERE TargetTypeRecID=:TargetTypeRecID ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('TargetTypeRecID',$TargetTypeRecID);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
}
$totalData 		= count($SelectMonthQryDS);
$totalFiltered  = $totalData; 
//$SelectMonthQryDS['RecID']=0;
//$SelectMonthQryDS['MonthName']='Grand Total';


foreach($SelectMonthQryDS as $mprow)
{
	$ProductSegmentRecID	= $mprow['ProductSegmentRecID'];
	$Alias	= $mprow['Alias'];
	*/
	
	/*if($MonthRecID!=0)
		{*/	
		if($TargetTypeRecID==2)
		{
		/*	$SelectSDAmount = "SELECT tc.Month1Quantity,tc.Month1TargetAmount,tc.Month2Quantity,tc.Month2TargetAmount,tc.Month3Quantity,tc.Month3TargetAmount,tc.Month4Quantity,tc.Month4TargetAmount,
								tc.Month5Quantity,tc.Month5TargetAmount,tc.Month6Quantity,tc.Month6TargetAmount,tc.Month7Quantity,tc.Month7TargetAmount,tc.Month8Quantity,tc.Month8TargetAmount,
								tc.Month9Quantity,tc.Month9TargetAmount,tc.Month10Quantity,tc.Month10TargetAmount,tc.Month11Quantity,tc.Month11TargetAmount,tc.Month12Quantity,tc.Month12TargetAmount
									FROM target_child_temp tc 
									LEFT JOIN productsegment_reagent_temp pst ON tc.ProdSegTempRecID=pst.RecID ";	
			$SelectSDAmount.="		WHERE tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID AND tc.TargetTypeRecID=$TargetTypeRecID 
									AND tc.ProductSegmentRecID=14 "; //
			if($ModalCustomerSegmentRecID!='')
			{
				$SelectSDAmount.=" AND tc.CustomerSegmentRecID=$ModalCustomerSegmentRecID ";
				
			}
			$SelectSDAmountQry	= $pdo->prepare($SelectSDAmount);
			$SelectSDAmountQry->execute();
			$SelectSDAmountQryDS	= $SelectSDAmountQry->fetchAll();
			foreach($SelectSDAmountQryDS as $sdrow)
			{ 
				$SDAmount 			= $sdrow['TargetAmount'];
			}
		*/
		}
		
				
		$SelectRTxt1 = "SELECT tc.RecID as TargetChildRecID,pst.ColumnName,pst.Alias,tc.TargetAmount,tc.TargetTypeRecID,tc.TargetHeaderRecID,tc.CustomerSegmentRecID,tc.ProductSegmentRecID,tc.TargetRate,tc.Quantity,tc.Month1Quantity,tc.Month1TargetAmount,tc.Month2Quantity,tc.Month2TargetAmount,tc.Month3Quantity,tc.Month3TargetAmount,tc.Month4Quantity,tc.Month4TargetAmount,tc.Month5Quantity,tc.Month5TargetAmount,tc.Month6Quantity,tc.Month6TargetAmount,tc.Month7Quantity,tc.Month7TargetAmount,tc.Month8Quantity,tc.Month8TargetAmount,tc.Month9Quantity,tc.Month9TargetAmount,tc.Month10Quantity,tc.Month10TargetAmount,tc.Month11Quantity,tc.Month11TargetAmount,tc.Month12Quantity,tc.Month12TargetAmount FROM target_child_temp tc ";
		if($TargetTypeRecID==1)
		{						
		$SelectRTxt1.="	LEFT JOIN productsegmenttemp pst ON tc.ProdSegTempRecID=pst.RecID ";
		}
		if($TargetTypeRecID==2)
		{
		$SelectRTxt1.="	LEFT JOIN productsegment_reagent_temp pst ON tc.ProdSegTempRecID=pst.RecID ";
		}
		
		$SelectRTxt1.="	WHERE tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID AND tc.TargetTypeRecID=$TargetTypeRecID "; //


		if($ModalCustomerSegmentRecID!='')
		{
			$SelectRTxt1.=" AND tc.CustomerSegmentRecID=$ModalCustomerSegmentRecID ";
			
		}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll(); // when there is no search parameter then total number rows = total number filtered rows.
$totalData 		= count($SelectCusQryDS);
$totalFiltered  = $totalData; 

/*=====================================filtered data================================================*/
/*
if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( rsct.InvoiceNo LIKE '%".$requestData['search']['value']."%' OR ps.ProductSegment LIKE '%".$requestData['search']['value']."%' OR p.ProductName LIKE '".$requestData['search']['value']."%' OR psz.PackSize LIKE '".$requestData['search']['value']."%' OR uom.UnitOfMeasure LIKE '%".$requestData['search']['value']."%' OR ppc.ProductCode LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}

$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY InvoiceNo,ProductSegment,ProductName,UnitOfMeasure,rsct.RecID  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}

$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  
*/
/*=========================================filtered data============================================*/
/*echo $SelectRTxt1;
exit;*/

//$data = array();
$i = 1;
$rwcount = 1;

//$Array =array();		
$RowTotal=0;
			
	$JanMonthTotal=$FebMonthTotal=$MarchMonthTotal=$AprilMonthTotal=$MayMonthTotal=$JuneMonthTotal=$JulyMonthTotal=$AugMonthTotal=$SepMonthTotal=$OctMonthTotal=$NovMonthTotal=$DecMonthTotal=0;
	$MonthRowTotal=$MonthOtherTargetAmountRowTotal=$MonthGrandTotal=0;
	
	
	$JanMXP=$FebMXP=$MarchMXP=$AprilMXP=$MayMXP=$JuneMXP=$JulyMXP=$AugMXP=$SepMXP=$OctMXP=$NovMXP=$DecMXP=0;
	$MXPRowTotal=$MXPOtherTargetAmountRowTotal=$MXPGrandTotal=0;
	
	$JanSD=$FebSD=$MarchSD=$AprilSD=$MaySD=$JuneSD=$JulySD=$AugSD=$SepSD=$OctSD=$NovSD=$DecSD=0;
			
			$SDRowTotal=$SDOtherTargetAmountRowTotal=$SDGrandTotal=0;
		
		
	$x			= array(); 
	$mxp			= array(); 
$data = array();
foreach($SelectCusQryDS as $row)
	{ 
	
	$nestedData			= array(); 
		$TargetChildRecID 			= $row['TargetChildRecID'];
		$TargetAmount	 			= $row['TargetAmount'];
		$Alias			 			= $row['Alias'];
		$ColumnName					= $row['ColumnName'];
		
		$TargetRate					= $row['TargetRate'];
		$Quantity					= $row['Quantity'];
		
		$TargetTypeRecID			= $row['TargetTypeRecID'];
		$TargetHeaderRecID			= $row['TargetHeaderRecID'];
		$CustomerSegmentRecID		= $row['CustomerSegmentRecID'];
	//	$MonthRecID					= $row['MonthRecID'];
		$ProductSegmentRecID		= $row['ProductSegmentRecID'];
		
		$Month1Quantity				= $row['Month1Quantity'];
		$Month1TargetAmount			= $row['Month1TargetAmount'];
		$Month2Quantity				= $row['Month2Quantity'];
		$Month2TargetAmount			= $row['Month2TargetAmount'];
		$Month3Quantity				= $row['Month3Quantity'];
		$Month3TargetAmount			= $row['Month3TargetAmount'];
		$Month4Quantity				= $row['Month4Quantity'];
		$Month4TargetAmount			= $row['Month4TargetAmount'];
		$Month5Quantity				= $row['Month5Quantity'];
		$Month5TargetAmount			= $row['Month5TargetAmount'];
		$Month6Quantity				= $row['Month6Quantity'];
		$Month6TargetAmount			= $row['Month6TargetAmount'];
		$Month7Quantity				= $row['Month7Quantity'];
		$Month7TargetAmount			= $row['Month7TargetAmount'];
		$Month8Quantity				= $row['Month8Quantity'];
		$Month8TargetAmount			= $row['Month8TargetAmount'];
		$Month9Quantity				= $row['Month9Quantity'];
		$Month9TargetAmount			= $row['Month9TargetAmount'];
		$Month10Quantity			= $row['Month10Quantity'];
		$Month10TargetAmount		= $row['Month10TargetAmount'];
		$Month11Quantity			= $row['Month11Quantity'];
		$Month11TargetAmount		= $row['Month11TargetAmount'];
		$Month12Quantity			= $row['Month12Quantity'];
		$Month12TargetAmount		= $row['Month12TargetAmount'];
		
		$SUMTargetAmountOtherCustomerSegment=0;
		$SelectOtherCustomerSegment = "SELECT (tc.Month1TargetAmount+tc.Month2TargetAmount+tc.Month3TargetAmount+tc.Month4TargetAmount+tc.Month5TargetAmount+tc.Month6TargetAmount+tc.Month7TargetAmount+tc.Month8TargetAmount+tc.Month9TargetAmount+tc.Month10TargetAmount+tc.Month11TargetAmount+tc.Month12TargetAmount) as SUMTargetAmountOtherCustomerSegment FROM target_child tc ";		
		$SelectOtherCustomerSegment.="	WHERE tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID AND tc.TargetTypeRecID=$TargetTypeRecID AND tc.ProductSegmentRecID=$ProductSegmentRecID "; //
		if($ModalCustomerSegmentRecID!='')
		{
			$SelectOtherCustomerSegment.=" AND tc.CustomerSegmentRecID!=$ModalCustomerSegmentRecID ";	
		}
		$SelectOtherCustomerSegmentQry	= $pdo->prepare($SelectOtherCustomerSegment);
		$SelectOtherCustomerSegmentQry->execute();
		$SelectOtherCustomerSegmentQryDS	= $SelectOtherCustomerSegmentQry->fetchAll(); 
		foreach($SelectOtherCustomerSegmentQryDS as $row1)
		{
		$SUMTargetAmountOtherCustomerSegment = $row1['SUMTargetAmountOtherCustomerSegment'];
		}

		
		$Month1 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month1Quantity]" id="Month1Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month1 .=' value="'.$Month1Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month1 .=' value="'.$Month1TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month1.=' Readonly="Readonly" ';
			}
			$Month1.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',1)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month1.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month1.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL1'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right; " value="'.$Month1TargetAmount.'" />';
			}
			
			
			$Month2 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month2Quantity]" id="Month2Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month2 .=' value="'.$Month2Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month2 .=' value="'.$Month2TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month2.=' Readonly="Readonly" ';
			}
			$Month2.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',2)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month2.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month2.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL2'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month2TargetAmount.'"/>';
			}
			
			
			
			$Month3 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month3Quantity]" id="Month3Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month3 .=' value="'.$Month3Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month3 .=' value="'.$Month3TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month3.=' Readonly="Readonly" ';
			}
			$Month3.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',3)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month3.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month3.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL3'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month3TargetAmount.'"/>';
			}
			
			
			$Month4 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month4Quantity]" id="Month4Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month4 .=' value="'.$Month4Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month4 .=' value="'.$Month4TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month4.=' Readonly="Readonly" ';
			}
			$Month4.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',4)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month4.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month4.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL4'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month4TargetAmount.'"/>';
			}
			
			$Month5 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month5Quantity]" id="Month5Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month5 .=' value="'.$Month5Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month5 .=' value="'.$Month5TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month5.=' Readonly="Readonly" ';
			}
			$Month5.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',5)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month5.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month5.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL5'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month5TargetAmount.'"/>';
			}
			
			
			
			$Month6 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month6Quantity]" id="Month6Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month6 .=' value="'.$Month6Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month6 .=' value="'.$Month6TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month6.=' Readonly="Readonly" ';
			}
			$Month6.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',6)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month6.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month6.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL6'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month6TargetAmount.'"/>';
			}
			
			
			$Month7 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month7Quantity]" id="Month7Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month7 .=' value="'.$Month7Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month7 .=' value="'.$Month7TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month7.=' Readonly="Readonly" ';
			}
			$Month7.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',7)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month7.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month7.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL7'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month7TargetAmount.'"/>';
			}
			
			
			$Month8 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month8Quantity]" id="Month8Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month8 .=' value="'.$Month8Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month8 .=' value="'.$Month8TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month8.=' Readonly="Readonly" ';
			}
			$Month8.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',8)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month8.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month8.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL8'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month8TargetAmount.'"/>';
			}
			
			
			
			$Month9 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month9Quantity]" id="Month9Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month9 .=' value="'.$Month9Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month9 .=' value="'.$Month9TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month9.=' Readonly="Readonly" ';
			}
			$Month9.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',9)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month9.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month9.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL9'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month9TargetAmount.'"/>';
			}
			
			
			$Month10 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month10Quantity]" id="Month10Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month10 .=' value="'.$Month10Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month10 .=' value="'.$Month10TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month10.=' Readonly="Readonly" ';
			}
			$Month10.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',10)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month10.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month10.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL10'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month10TargetAmount.'"/>';
			}
			
			
			$Month11 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month11Quantity]" id="Month11Quantity" class="form-control input-sm"';
			if($TargetTypeRecID==1)
			{
				$Month11 .=' value="'.$Month11Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month11 .=' value="'.$Month11TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month11.=' Readonly="Readonly" ';
			}
			$Month11.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',11)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month11.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month11.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL11'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month11TargetAmount.'"/>';
			}
			
			
			$Month12 ='<input type="text" name="MainChild['.$TargetChildRecID.'][Month12Quantity]" id="Month12Quantity" class="form-control input-sm" ';
			if($TargetTypeRecID==1)
			{
				$Month12 .=' value="'.$Month12Quantity.'" style="width:35px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
			else
			{
				$Month12 .=' value="'.$Month12TargetAmount.'" style="width:85px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);" ';
			}
		
			if($Edit==2) {
			$Month12.=' Readonly="Readonly" ';
			}
			$Month12.='  onchange="updateInput(value,'.$TargetChildRecID.','.$TargetHeaderRecID.','.$TargetTypeRecID.','.$CustomerSegmentRecID.','.$ProductSegmentRecID.',12)"  />';
		
			if($TargetTypeRecID==1)
			{
				$Month12.='&nbsp;&nbsp; X &nbsp;&nbsp;&nbsp;<input type="text" value='.$TargetRate.' class="form-control input-sm"  style="width:50px;text-align:right;" readonly="readonly" /> &nbsp;&nbsp; = &nbsp;&nbsp;';
				$Month12.='<input type="text" name="MainChild['.$TargetChildRecID.'][LabelCOL'.$i.']" id="LabelCOL12'.$TargetChildRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$Month12TargetAmount.'"/>';
			}
									
		/*if($TargetTypeRecID==1)
		{*/
			$RowTotal					= $Month1TargetAmount+$Month2TargetAmount+$Month3TargetAmount+$Month4TargetAmount+$Month5TargetAmount+$Month6TargetAmount+$Month7TargetAmount+$Month8TargetAmount+$Month9TargetAmount+$Month10TargetAmount+$Month11TargetAmount+$Month12TargetAmount;
		/*}
		else
		{
		//$SDAmount;
		$RowTotal					= $RowTotal+$TargetAmount;
	//	$MXPTotal					=$RowTotal-$SDAmount;
		}*/
	
		//${'COL'.$i}= $row['Alias'];		
		//${$ProductSeg.'Target'}= $row['Alias'];		
		$i++;
		
	//	array_push($Array,$TargetChildRecID,"COL".$j);
		$nestedData[]		= $Alias;
	$nestedData[]=$Month1;	
	$nestedData[]=$Month2;	
	$nestedData[]=$Month3;	
	$nestedData[]=$Month4;
	$nestedData[]=$Month5;
	$nestedData[]=$Month6;
	$nestedData[]=$Month7;
	$nestedData[]=$Month8;
	$nestedData[]=$Month9;
	$nestedData[]=$Month10;
	$nestedData[]=$Month11;
	$nestedData[]=$Month12;
	
	$GrandTotal=$SUMTargetAmountOtherCustomerSegment+$RowTotal;
		//$RowTotalColumn='<input type="text" name="MainChild['.$TargetChildRecID.'][LABEL'.$ProductSegmentRecID.']" id="LABEL'.$ProductSegmentRecID.'" class="form-control input-sm"  readonly="readonly" style="width:80px;text-align:right;" value="'.$RowTotal.'"/>';
	$RowTotalColumn='<label name="MainChild['.$TargetChildRecID.'][LABEL'.$ProductSegmentRecID.']" id="LABEL'.$ProductSegmentRecID.'" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($RowTotal,2).'</label>'; 

	$SUMTargetAmountOtherCustomerSegmentColumn='<label name="MainChild['.$TargetChildRecID.'][OtherCustSegLABEL'.$ProductSegmentRecID.']" id="OtherCustSegLABEL'.$ProductSegmentRecID.'" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($SUMTargetAmountOtherCustomerSegment,2).'</label>';	
	
	$GrandTotalColumn='<label name="MainChild['.$TargetChildRecID.'][GrandTotalLABEL'.$ProductSegmentRecID.']" id="GrandTotalLABEL'.$ProductSegmentRecID.'" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($GrandTotal,2).'</label>';	
	
		
	$nestedData[]=$RowTotalColumn;	
	$nestedData[]=$SUMTargetAmountOtherCustomerSegmentColumn;
	
	
	$nestedData[]=$GrandTotalColumn;	
	
	//$nestedData[]=$Column;	
			
	
	$rwcount++;
	
	if($TargetTypeRecID==2)
	{
		if($ProductSegmentRecID!=14)
		{
			$JanMXP=$JanMXP+$Month1TargetAmount;
			$FebMXP=$FebMXP+$Month2TargetAmount;
			$MarchMXP=$MarchMXP+$Month3TargetAmount;
			$AprilMXP=$AprilMXP+$Month4TargetAmount;
			$MayMXP=$MayMXP+$Month5TargetAmount;
			$JuneMXP=$JuneMXP+$Month6TargetAmount;
			$JulyMXP=$JulyMXP+$Month7TargetAmount;
			$AugMXP=$AugMXP+$Month8TargetAmount;
			$SepMXP=$SepMXP+$Month9TargetAmount;
			$OctMXP=$OctMXP+$Month10TargetAmount;
			$NovMXP=$NovMXP+$Month11TargetAmount;
			$DecMXP=$DecMXP+$Month12TargetAmount;
			
			$MXPRowTotal=$MXPRowTotal+$RowTotal;
	
			$MXPOtherTargetAmountRowTotal=$MXPOtherTargetAmountRowTotal+$SUMTargetAmountOtherCustomerSegment;
			$MXPGrandTotal=$MXPGrandTotal+$GrandTotal;
		}
		else
		{
			$JanSD=$JanSD+$Month1TargetAmount;
			$FebSD=$FebSD+$Month2TargetAmount;
			$MarchSD=$MarchSD+$Month3TargetAmount;
			$AprilSD=$AprilSD+$Month4TargetAmount;
			$MaySD=$MaySD+$Month5TargetAmount;
			$JuneSD=$JuneSD+$Month6TargetAmount;
			$JulySD=$JulySD+$Month7TargetAmount;
			$AugSD=$AugSD+$Month8TargetAmount;
			$SepSD=$SepSD+$Month9TargetAmount;
			$OctSD=$OctSD+$Month10TargetAmount;
			$NovSD=$NovSD+$Month11TargetAmount;
			$DecSD=$DecSD+$Month12TargetAmount;
			
			$SDRowTotal=$SDRowTotal+$RowTotal;
	
			$SDOtherTargetAmountRowTotal=$SDOtherTargetAmountRowTotal+$SUMTargetAmountOtherCustomerSegment;
			$SDGrandTotal=$SDGrandTotal+$GrandTotal;
			
			$mxp[]='<font style="font-weight:Bold">MXP Total</font>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month1MXP">'.number_format($JanMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month2MXP">'.number_format($FebMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month3MXP">'.number_format($MarchMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month4MXP">'.number_format($AprilMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month5MXP">'.number_format($MayMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month6MXP">'.number_format($JuneMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month7MXP">'.number_format($JulyMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month8MXP">'.number_format($AugMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month9MXP">'.number_format($SepMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month10MXP">'.number_format($OctMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month11MXP">'.number_format($NovMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="Month12MXP">'.number_format($DecMXP,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="MonthSubTotalMXP">'.number_format($MXPRowTotal,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="MonthSubTotalAnotherCustSegMXP">'.number_format($MXPOtherTargetAmountRowTotal,2).'</label>';
			$mxp[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;" id="GrandTotalMXP">'.number_format($MXPGrandTotal,2).'</label>';
		
			array_push($data,$mxp);
			$totalData=$totalData+1;
		}
	}
	
	$JanMonthTotal=$JanMonthTotal+$Month1TargetAmount;
	$FebMonthTotal=$FebMonthTotal+$Month2TargetAmount;
	$MarchMonthTotal=$MarchMonthTotal+$Month3TargetAmount;
	$AprilMonthTotal=$AprilMonthTotal+$Month4TargetAmount;
	$MayMonthTotal=$MayMonthTotal+$Month5TargetAmount;
	$JuneMonthTotal=$JuneMonthTotal+$Month6TargetAmount;
	$JulyMonthTotal=$JulyMonthTotal+$Month7TargetAmount;
	$AugMonthTotal=$AugMonthTotal+$Month8TargetAmount;
	$SepMonthTotal=$SepMonthTotal+$Month9TargetAmount;
	$OctMonthTotal=$OctMonthTotal+$Month10TargetAmount;
	$NovMonthTotal=$NovMonthTotal+$Month11TargetAmount;
	$DecMonthTotal=$DecMonthTotal+$Month12TargetAmount;
	
	$MonthRowTotal=$MonthRowTotal+$RowTotal;
	
	$MonthOtherTargetAmountRowTotal=$MonthOtherTargetAmountRowTotal+$SUMTargetAmountOtherCustomerSegment;
	$MonthGrandTotal=$MonthGrandTotal+$GrandTotal;
	
	
	$data[] = $nestedData;	
	
	}
	
	
	$x[]='<font style="font-weight:Bold">Grand Total</font>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($JanMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($FebMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($MarchMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($AprilMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($MayMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($JuneMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($JulyMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($AugMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($SepMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($OctMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($NovMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($DecMonthTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($MonthRowTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($MonthOtherTargetAmountRowTotal,2).'</label>';
	$x[]='<label style="display:block;text-align:right;padding-right:5px;font-weight:Bold;">'.number_format($MonthGrandTotal,2).'</label>';
	
	array_push($data,$x);
	$totalData=$totalData+1;
	//$data[] = $nestedData;	
		/*if($TargetTypeRecID==1)
			{	
		$TotalColumn='<label name="MainChild['.$ProductSegmentRecID.'][LABEL'.$ProductSegmentRecID.']" id="LABEL'.$ProductSegmentRecID.'" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>'; //
			}
			
			if($TargetTypeRecID==2)
			{
				$TotalColumn='<label name="MainChild['.$TargetChildRecID.'][MXPLABEL'.$MonthRecID.']" id="MXPLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$MXPTotal.'</label>'; //'.$MachineTotal.'
				$TotalColumn1='<label name="MainChild['.$TargetChildRecID.'][SDLABEL'.$MonthRecID.']" id="SDLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$SDAmount.'</label>';
				$GrandTotalColumn='<label name="MainChild['.$TargetChildRecID.'][GrandLABEL'.$MonthRecID.']" id="GrandLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>';
			}
		
			//$nestedData[]=$TotalColumn;	
			
			if($TargetTypeRecID==2)
			{
			$nestedData[]=$TotalColumn1;	
			$nestedData[]=$GrandTotalColumn;	
			}
			*/	
	//	$data[] = $nestedData;	
	//}//month less then 12
//}

//$Time  = explode(".",$UpdatedTime); 
//print_r($data);exit;
$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array
		//	"arraya"    		  => $Array
			);

echo json_encode($json_data);  // send data as json format

?>