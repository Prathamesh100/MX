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
	
 
		 
		 /////////////////////////////////////////////////////
		  $InserProductSegmenttxt=" INSERT INTO productsegmenttemp(ProductSegment,ProductSegmentRecID,Alias,TargetTypeRecID)
										SELECT ProductSegment,RecID,ProductSegmentAlias,TargetTypeRecID
										FROM productsegment 
										WHERE RecID NOT IN (SELECT ProductSegmentRecID FROM productsegmenttemp) AND TargetTypeRecID=1 ";
		  $InsertIntoProductSegment = $pdo->prepare($InserProductSegmenttxt);  
		  $InsertIntoProductSegment->execute();
		  	  
		  $UpdateQryTxt="UPDATE productsegmenttemp tct
						INNER JOIN (
						SELECT tc.RecID,tc.ProductSegmentAlias,tc.TargetTypeRecID FROM productsegment tc WHERE tc.TargetTypeRecID=1
						) X ON X.RecID=tct.ProductSegmentRecID 
						SET tct.Alias=X.ProductSegmentAlias,tct.TargetTypeRecID=X.TargetTypeRecID  ";
		 $UpdateQry = $pdo->prepare($UpdateQryTxt);
		 $UpdateQry->execute();
		 
		 
		  $InserProductSegment2txt=" INSERT INTO productsegment_reagent_temp(ProductSegment,ProductSegmentRecID,Alias,TargetTypeRecID)
										SELECT ProductSegment,RecID,ProductSegmentAlias,TargetTypeRecID
										FROM productsegment 
										WHERE RecID NOT IN (SELECT ProductSegmentRecID FROM productsegment_reagent_temp) AND TargetTypeRecID=2 ";
		  $InsertIntoProductSegment2 = $pdo->prepare($InserProductSegment2txt);  
		  $InsertIntoProductSegment2->execute();
		 
		 $UpdateQryTxt="UPDATE productsegment_reagent_temp psrt
						INNER JOIN (
						SELECT tc.RecID,tc.ProductSegmentAlias,tc.TargetTypeRecID FROM productsegment tc WHERE tc.TargetTypeRecID=2
						) Y ON Y.RecID=psrt.ProductSegmentRecID 
						SET psrt.Alias=Y.ProductSegmentAlias,psrt.TargetTypeRecID=Y.TargetTypeRecID  ";
		 $UpdateQry = $pdo->prepare($UpdateQryTxt);
		 $UpdateQry->execute();
		////////////////////////////////////////////////////////
		
			$SelectValTxt = "SELECT COUNT(*) AS DuplicateCount
					FROM targetheader
					WHERE YearRecID=:FinYear AND RegionRecID=:LoggedINRegionRecID 
					AND TerritoryRecID=:LoggedINTerritoryRecID AND HQRecID=:LoggedINHeadquarterRecID";
			$SelectValQry = $pdo->prepare($SelectValTxt);
			$SelectValQry->bindValue('FinYear',$FinYear);
			$SelectValQry->bindValue('LoggedINRegionRecID',$LogInRegionRecID);
			$SelectValQry->bindValue('LoggedINTerritoryRecID',$LogInTerritoryRecID);
			$SelectValQry->bindValue('LoggedINHeadquarterRecID',$LogInRegionTerritoryHQRecID);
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
					WHERE YearRecID=:FinYear AND RegionRecID=:LoggedINRegionRecID 
					AND TerritoryRecID=:LoggedINTerritoryRecID AND HQRecID=:LoggedINHeadquarterRecID ";
					$SelectChildCountQry	= $pdo->prepare($SelectChildCountTxt1);
					$SelectChildCountQry->bindValue('FinYear',$FinYear);
					$SelectChildCountQry->bindValue('LoggedINRegionRecID',$LogInRegionRecID);
					$SelectChildCountQry->bindValue('LoggedINTerritoryRecID',$LogInTerritoryRecID);
					$SelectChildCountQry->bindValue('LoggedINHeadquarterRecID',$LogInRegionTerritoryHQRecID);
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
	  	
	  	  $DeleteRecord = $pdo->prepare("DELETE FROM target_child_temp WHERE SORecID=:LoggedInUser ");
		  $DeleteRecord->bindValue('LoggedInUser',$LoggedInUser);
		  $DeleteRecord->execute();
		  
		$ChildCount=0;  
		  
		  
	    $SelectChildCountTxt1 = "SELECT Count(*) ChildCount
					FROM target_child 
					WHERE TargetHeaderRecID=:TargetRecID AND CustomerRecID=:ModalCustomerRecID AND SORecID=:LoggedInUser ";
		$SelectChildCountQry	= $pdo->prepare($SelectChildCountTxt1);
		$SelectChildCountQry->bindValue('TargetRecID',$TargetRecID);
		$SelectChildCountQry->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
		$SelectChildCountQry->bindValue('LoggedInUser',$LoggedInUser);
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
				  $InserQrytxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,ProductSegmentRecID,TargetAmount,SORecID,ProdSegTempRecID)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,0,:LoggedInUser,pst.RecID
														FROM fin_year_month fym,productsegmenttemp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('LoggedInUser',$LoggedInUser);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
			  }
			  else
			  {
			  		$InserQrytxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,ProductSegmentRecID,TargetAmount,SORecID,ProdSegTempRecID)
														SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,0,:LoggedInUser,pst.RecID
														FROM fin_year_month fym,productsegment_reagent_temp pst 
														WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID ";
				  $InsertIntoTemp = $pdo->prepare($InserQrytxt);  
				  $InsertIntoTemp->bindValue('TargetRecID',$TargetRecID);
				  $InsertIntoTemp->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
				  $InsertIntoTemp->bindValue('LoggedInUser',$LoggedInUser);
				  $InsertIntoTemp->bindValue('FinYear',$FinYear);
				  $InsertIntoTemp->bindValue('TargetTypeRecID',$TargetTypeRecID);
				  $InsertIntoTemp->execute();
			  }
			  
			}
			else
			{
				 if($TargetTypeRecID==1)
				 {
					  $InsertIntoTargetChildtxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
					  								ProductSegmentRecID,TargetAmount,SORecID,ProdSegTempRecID)
													SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,0,:LoggedInUser,pst.RecID
													FROM fin_year_month fym,productsegmenttemp pst 
													WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID)
													AND pst.ProductSegmentRecID NOT IN (SELECT ProductSegmentRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID) ";
					  $InsertIntoTargetChild = $pdo->prepare($InsertIntoTargetChildtxt);  
					  $InsertIntoTargetChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetChild->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
					  $InsertIntoTargetChild->bindValue('LoggedInUser',$LoggedInUser);
					  $InsertIntoTargetChild->execute();
				}
				else
				{
						$InsertIntoTargetChildtxt=" INSERT INTO target_child(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
					  								ProductSegmentRecID,TargetAmount,SORecID,ProdSegTempRecID)
													SELECT :TargetRecID, :ModalCustomerRecID,pst.TargetTypeRecID,fym.RecID,pst.ProductSegmentRecID,0,:LoggedInUser,pst.RecID
													FROM fin_year_month fym,productsegment_reagent_temp pst 
													WHERE fym.FinYearRecID=:FinYear AND pst.TargetTypeRecID=:TargetTypeRecID
													AND :TargetRecID IN (SELECT TargetHeaderRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID)
													AND pst.ProductSegmentRecID NOT IN (SELECT ProductSegmentRecID FROM target_child WHERE TargetHeaderRecID=:TargetRecID) ";
					  $InsertIntoTargetChild = $pdo->prepare($InsertIntoTargetChildtxt);  
					  $InsertIntoTargetChild->bindValue('FinYear',$FinYear);
					  $InsertIntoTargetChild->bindValue('TargetTypeRecID',$TargetTypeRecID);
					  $InsertIntoTargetChild->bindValue('TargetRecID',$TargetRecID);
					  $InsertIntoTargetChild->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
					  $InsertIntoTargetChild->bindValue('LoggedInUser',$LoggedInUser);
					  $InsertIntoTargetChild->execute();
				}
			}
			
		 $InserQrytxt1=" INSERT INTO target_child_temp(TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,
		 								ProductSegmentRecID,TargetAmount,SORecID,ProdSegTempRecID,TargetChildRecID)
										SELECT TargetHeaderRecID,CustomerRecID,TargetTypeRecID,MonthRecID,ProductSegmentRecID,TargetAmount,SORecID,ProdSegTempRecID,tc.RecID
										FROM target_child tc 
										LEFT JOIN targetheader th ON th.RecID=tc.TargetHeaderRecID
										WHERE th.YearRecID=:FinYear AND tc.CustomerRecID=:ModalCustomerRecID AND tc.SORecID=:LoggedInUser AND tc.TargetHeaderRecID=:TargetRecID AND 
										tc.TargetTypeRecID=:TargetTypeRecID";
		  $InsertIntoTemp1 = $pdo->prepare($InserQrytxt1);  
		  $InsertIntoTemp1->bindValue('TargetRecID',$TargetRecID);
		  $InsertIntoTemp1->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
		  $InsertIntoTemp1->bindValue('LoggedInUser',$LoggedInUser);
		  $InsertIntoTemp1->bindValue('FinYear',$FinYear);
		  $InsertIntoTemp1->bindValue('TargetTypeRecID',$TargetTypeRecID);
		  $InsertIntoTemp1->execute();
		  
			
		/* $UpdateQryTxt="UPDATE target_child_temp tct
						INNER JOIN (
						SELECT * FROM target_child tc
						) X ON X.CustomerRecID=tct.CustomerRecID
						AND X.MonthRecID=tct.MonthRecID
						AND X.ProductSegmentRecID=tct.ProductSegmentRecID
						SET tct.TargetChildRecID=X.RecID ";
		$UpdateQry = $pdo->prepare($UpdateQryTxt);
		$UpdateQry->execute();
 */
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
 if($ModalCustomerRecID==0)
{
	$TargetRecID = -1;
	$FinYear=-1;
}
$data = array();
$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$FinYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
$totalData 		= count($SelectMonthQryDS);
$totalFiltered  = $totalData; 
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
				
		$SelectRTxt1 = "SELECT tc.RecID as TargetChildRecID,pst.ColumnName,pst.Alias,tc.TargetAmount
								FROM target_child_temp tc ";
		if($TargetTypeRecID==1)
		{						
		$SelectRTxt1.="		LEFT JOIN productsegmenttemp pst ON tc.ProdSegTempRecID=pst.RecID ";
		}
		if($TargetTypeRecID==2)
		{
		$SelectRTxt1.="		LEFT JOIN productsegment_reagent_temp pst ON tc.ProdSegTempRecID=pst.RecID ";
		}
		$SelectRTxt1.="		WHERE tc.MonthRecID=$MonthRecID AND tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$LoggedInUser AND tc.TargetTypeRecID=$TargetTypeRecID "; //


		if($ModalCustomerRecID!='')
		{
			$SelectRTxt1.=" AND tc.CustomerRecID='$ModalCustomerRecID' ";
			
		}


//echo $SelectRTxt1;

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll(); // when there is no search parameter then total number rows = total number filtered rows.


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

$nestedData			= array(); 
//$Array =array();		
	
	$nestedData[]		= $MonthName;
		
foreach($SelectCusQryDS as $row)
	{ 
		$TargetChildRecID 			= $row['TargetChildRecID'];
		$TargetAmount	 			= $row['TargetAmount'];
		$Alias			 			= $row['Alias'];
		$ColumnName					= $row['ColumnName'];
		
		${'COL'.$i}= $row['Alias'];		
		$i++;
		
			// preparing an array
		
		$MachineTotal=0;
		$MachineTotal=$MachineTotal+$TargetAmount;	
		foreach($row as $x)
		{
		
		$Column ='<input type="text"  class="form-control input-sm" value="'.$x['TargetAmount'].'" style="width:80px;text-align:right;" onKeyPress="return onlyNumbersDecimal(event);"  onchange="updateInput(value,'.$TargetChildRecID.')"  />';
		
		
		}
		
		
		$Column .='<label name="MainChild['.$TargetChildRecID.'][COL'.$j.']" id="COL'.$j.'" class="form-control-label" style="display:table-inline;" />'.$MachineTotal.'</label>';	
	//	array_push($Array,$TargetChildRecID,"COL".$j);
	$nestedData[]=$Column;	
			
	
	$rwcount++;
	}
			
			if($TargetTypeRecID==1)
			{	
				$TotalColumn='<label name="MainChild['.$TargetChildRecID.'][COL'.$j.']" id="COL'.$j.'" class="form-control-label" style="display:table-inline;" />'.$MachineTotal.'</label>'; //
			}
			
			if($TargetTypeRecID==2)
			{
				$TotalColumn='<label name="MainChild['.$TargetChildRecID.'][COL'.$j.']" id="COL'.$j.'" class="form-control-label" style="display:table-inline;" /></label>'; //'.$MachineTotal.'
			}
			 
			$nestedData[]=$TotalColumn;	
			
			
			
				
		$data[] = $nestedData;	
}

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