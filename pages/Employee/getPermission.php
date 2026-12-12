<?php

/*******************************************************************************************************
 SrNo.	Date			Name		Description
 1.		05/08/2017		Prathamesh	Created File
 ******************************************************************************************************/

include '../../common/global.php';
$ID = $_GET['textval'];

$pdo = Database::connect();

$sql = $pdo->prepare("SELECT URC.RecID as urRecID,UserRole,CompanyM, ProductM, RegionM, TerritoryM, CustomerM, EmployeeM, UserRoleM, DistributorM, 
							RetailSaleT, DocumentIndexT, PrimarySaleT,PackSizeM,ProductSegmentM,CustomerSegmentM,UOMM,PurchaseOrderT,EditPostedPO,
							DocumentTypeM,PriceListT,TargetT,StateM,RetailSaleR,AnnualTargetR,BusinessReportR
							FROM user_role URC
							WHERE URC.RecID=:ID ");
$sql->execute(array(':ID'=>$ID));
$Result = $sql->fetchAll();

$html = '';

foreach($Result as $row)
{
	$fetchedRecID 						= $row['urRecID'];
	$URUserRole							= $row['UserRole'];	
	$CompanyM				 			= $row['CompanyM'];
	$UserRoleM				 			= $row['UserRoleM'];
	 
	$ProductM				 			= $row['ProductM'];  
	$RegionM			 				= $row['RegionM'];  
	$TerritoryM							= $row['TerritoryM'];   
	$EmployeeM				 			= $row['EmployeeM'];  
	$CustomerM				 			= $row['CustomerM'];  
	$DistributorM				 		= $row['DistributorM'];  
	$PackSizeM							= $row['PackSizeM'];
	$ProductSegmentM					= $row['ProductSegmentM'];
	$CustomerSegmentM					= $row['CustomerSegmentM'];
	$DocumentTypeM						= $row['DocumentTypeM'];
	
	$DocumentIndexT				 		= $row['DocumentIndexT'];  
	$PrimarySaleT				 		= $row['PrimarySaleT']; 
	$RetailSaleT						= $row['RetailSaleT'];
	$PurchaseOrderT						= $row['PurchaseOrderT'];
	$EditPostedPO						= $row['EditPostedPO'];
	
	$PriceListT							= $row['PriceListT'];
	$TargetT							= $row['TargetT'];
	
	$StateM								= $row['StateM'];
	$RetailSaleR						= $row['RetailSaleR'];
	$AnnualTargetR						= $row['AnnualTargetR'];
    $BusinessReportR					= $row['BusinessReportR'];
	
	$UOMM								= $row['UOMM'];
	
	
	$AdminSelectAll = $MasterSelectAll = $TransactionSelectAll = $ReportSelectAll= $OtherSelectAll= 0;
	
	if($CompanyM==1 && $UserRoleM==1)
	{
		$AdminSelectAll = 1;
	}
	
	if($PackSizeM==1 && $ProductM==1 && $RegionM==1 && $TerritoryM==1 && $DistributorM==1 && $EmployeeM==1 && $CustomerM==1 && $ProductSegmentM==1 && 
	  $CustomerSegmentM==1 && $DocumentTypeM==1 && $UOMM==1 && $StateM)
	{
		$MasterSelectAll = 1;
	}
	
	if($DocumentIndexT==1 && $PrimarySaleT==1 && $RetailSaleT==1 && $PurchaseOrderT==1 && $PriceListT==1 && $TargetT==1)
	{
		$TransactionSelectAll = 1;
	}
	
	if($RetailSaleR==1 && $AnnualTargetR==1 && $BusinessReportR==1)
	{
		$ReportSelectAll = 1;
	}
	
	if($EditPostedPO==1)
	{
		$OtherSelectAll = 1;
	}
	
	
	$html.='<div class="card">	
						<div class="card-block">
							<ul class="nav nav-tabs" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" data-toggle="tab" href="#masters" role="tab" aria-controls="home">Masters</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#transactions" role="tab" aria-controls="profile">Transactions</a>
								</li>
								
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#admin" role="tab" aria-controls="messages">Admin</a>
								</li>
								
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#report" role="tab" aria-controls="messages">Report</a>
								</li>
								
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#other" role="tab" aria-controls="messages">Other</a>
								</li>
							</ul>
					
							<div class="tab-content">
								<div class="tab-pane active" id="masters" role="tabpanel">
									<table class="table table-bordered table-responsive" cellpadding="0px" cellspacing="0px" style="margin-bottom:0%">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle"> 
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="MasterSelectAll" name="MasterSelectAll"';  if($MasterSelectAll==1){
										 $html.='checked="checked"'; }
											$html.=' disabled="disabled" />
											<label for="MasterSelectAll"></label>
										</div>		</th>
										
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td >PackSize</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="PackSizeM" name="PackSizeM" class="MasterEntry"';if($PackSizeM==1){ $html.='checked="checked"';  } 
										$html.='disabled="disabled" />
											<label for="PackSizeM"></label>
										</div>							
										</td>

									</tr>
									
									
									<tr>
										<td>Product</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="ProductM"  name="ProductM" class="MasterEntry" '; if($ProductM==1){
											$html.='checked="checked"'; } $html.='disabled="disabled"  />
											<label for="ProductM"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Employee</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="EmployeeM" name="EmployeeM" class="MasterEntry"'; if($EmployeeM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"  />
											<label for="EmployeeM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Customer</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="CustomerM" name="CustomerM" class="MasterEntry"';  if($CustomerM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"  />
											<label for="CustomerM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Region</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="RegionM" name="RegionM" class="MasterEntry"'; if($RegionM==1){
											$html.='checked="checked"'; } $html.='disabled="disabled"   />
											<label for="RegionM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Territory</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="TerritoryM" name="TerritoryM" class="MasterEntry"';  if($TerritoryM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"   />
											<label for="TerritoryM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Distributor</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="DistributorM" name="DistributorM" class="MasterEntry"'; if($DistributorM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"   />
											<label for="DistributorM"></label>
										</div>							
										</td>
										
									</tr>
									
									
									<tr>
										<td>Unit Of Measure</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="UOMM" name="UOMM" class="MasterEntry"'; if($UOMM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"   />
											<label for="UOMM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>State</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="StateM" name="StateM" class="MasterEntry"'; if($StateM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"   />
											<label for="StateM"></label>
										</div>							
										</td>
										
									</tr>
									                                         
									</tbody>
									</table>
								</div>
								
								<!--------------------------------------------Masters End--------------------------------------------------------->
								
								<div class="tab-pane" id="transactions" role="tabpanel">
									<table class="table table-bordered table-responsive" style="margin-bottom:0%">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="TransactionSelectAll" name="TransactionSelectAll"'; if($TransactionSelectAll==1){
										 $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="TransactionSelectAll"></label>
										</div>	
										</th>
										
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Document Index</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="DocumentIndexT"  name="DocumentIndexT" class="TransactionEntry"';
										if($DocumentIndexT==1){ $html.='checked="checked"'; }
										  $html.='disabled="disabled"   />
										<label for="DocumentIndexT"></label>
										</div>							
										</td>
									
									
									</tr>
									
									
									<tr>
										<td>Primary Sale</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PrimarySaleT"  name="PrimarySaleT" class="TransactionEntry"'; 
											if($PrimarySaleT==1){ $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="PrimarySaleT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Retail Sale</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="RetailSaleT"  name="RetailSaleT" class="TransactionEntry"'; 
											if($RetailSaleT==1){ $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="RetailSaleT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Purchase Order</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PurchaseOrderT"  name="PurchaseOrderT" class="TransactionEntry"'; 
											if($PurchaseOrderT==1){ $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="PurchaseOrderT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Target</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="TargetT"  name="TargetT" class="TransactionEntry"'; 
											if($TargetT==1){ $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="TargetT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Price List</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PriceListT"  name="PriceListT" class="TransactionEntry"'; 
											if($PriceListT==1){ $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="PriceListT"></label>
										</div>		
										</td>
										
									</tr> 
									
									
									
									
								
									                                         
									</tbody>
									</table>
								</div>
								
								
							
							
								
								<div class="tab-pane" id="admin" role="tabpanel">
									<table class="table table-bordered table-responsive" style="margin-bottom:0%">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="AdminSelectAll" name="AdminSelectAll"';  if($AdminSelectAll==1){
										 $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="AdminSelectAll"></label>
										</div>
										</th>
			
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Company</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="CompanyM"  name="CompanyM" class="AdminEntry"'; if($CompanyM==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"  />
											<label for="CompanyM"></label>
										</div>							
										</td>
										
										
									</tr>
									
									
									<tr>
										<td>User Role</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="UserRoleM"  name="UserRoleM" class="AdminEntry"'; if($UserRoleM==1){ 
											$html.='checked="checked"'; }  $html.='disabled="disabled"  />
											<label for="UserRoleM"></label>
										</div>		
										</td>
										
									</tr>
									                                         
									</tbody>
									</table>
								</div>
								
								
								
								<div class="tab-pane" id="report" role="tabpanel">
									<table class="table table-bordered table-responsive" cellpadding="0px" cellspacing="0px" style="margin-bottom:0%">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle"> 
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="ReportSelectAll" name="ReportSelectAll"';  if($ReportSelectAll==1){
										 $html.='checked="checked"'; }
											$html.=' disabled="disabled" />
											<label for="ReportSelectAll"></label>
										</div>		</th>
										
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td >Retail Sale Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="RetailSaleR" name="RetailSaleR" class="ReportEntry"';if($RetailSaleR==1){ $html.='checked="checked"';  } 
										$html.='disabled="disabled" />
											<label for="RetailSaleR"></label>
										</div>							
										</td>

									</tr>
									
									<tr>
										<td >Annual Target Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="AnnualTargetR" name="AnnualTargetR" class="ReportEntry"';if($AnnualTargetR==1){ $html.='checked="checked"';  } 
										$html.='disabled="disabled" />
											<label for="AnnualTargetR"></label>
										</div>							
										</td>

									</tr>
                                    
                                    <tr>
										<td >Business Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="BusinessReportR" name="BusinessReportR" class="ReportEntry"';if($BusinessReportR==1){ $html.='checked="checked"';  } 
										$html.='disabled="disabled" />
											<label for="BusinessReportR"></label>
										</div>							
										</td>

									</tr>
									
									</tbody>
									</table>
									</div>
								
								
								<div class="tab-pane" id="other" role="tabpanel">
									<table class="table table-bordered table-responsive" style="margin-bottom:0%">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="OtherSelectAll" name="OtherSelectAll"';  if($OtherSelectAll==1){
										 $html.='checked="checked"'; }
											 $html.='disabled="disabled"  />
											<label for="OtherSelectAll"></label>
										</div>
										</th>
			
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Edit Posted PO</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="EditPostedPO"  name="EditPostedPO" class="OtherEntry"'; if($EditPostedPO==1){
											$html.='checked="checked"'; }  $html.='disabled="disabled"  />
											<label for="EditPostedPO"></label>
										</div>							
										</td>
										
										
									</tr>
									
									
									                                         
									</tbody>
									</table>
								</div>
								
							</div>
						</div>
					</div>';
}

echo json_encode($html);
?>                                                                                                                                                                               