<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$Edit			= $_GET['Edit'];
$UserRoleRecID	= $_GET['UserRoleRecID'];

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($UserRoleMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$pdo = Database::connect();

$Error = '';
$UserRole	= '';			


$CompanyM = $ProductM = $RegionM = $TerritoryM = $CustomerM = $EmployeeM = $UserRoleM = $DistributorM =$PrimarySaleT = $RetailSaleT = $CustomerSegmentM=$ProductSegmentM = $PackSizeM= $DocumentTypeM=$DocumentIndexT= $UOMM= $RetailSaleR= $PurchaseOrderT= $EditPostedPO=$TargetT=$PriceListT=$StateM=$AnnualTargetR=$BusinessReportR=$DailyReportT=$DailyReportR=0;

$MasterSelectAll = $TransactionSelectAll = $AdminSelectAll=$ReportSelectAll=$OtherSelectAll=0;

if($Edit==1 || $Edit==2)//Edit mode
{
	//Select User Role Details
	$SelectUserRole	= $pdo->prepare("SELECT UserRole,CompanyM, ProductM, RegionM, TerritoryM, CustomerM, EmployeeM, UserRoleM,DistributorM, 
											RetailSaleT,DocumentIndexT,PrimarySaleT,PackSizeM,ProductSegmentM,CustomerSegmentM,UOMM,PurchaseOrderT,
											DocumentTypeM,RetailSaleR,EditPostedPO,TargetT,PriceListT,StateM,AnnualTargetR,BusinessReportR,
                                            DailyReportT,PendingInvoiceR,DailyReportR
											FROM user_role urc
											
											WHERE urc.RecID=:UserRoleRecID");
	$SelectUserRole->bindValue('UserRoleRecID',$UserRoleRecID);
	$SelectUserRole->execute();
	$SelectUserRoleDS			= $SelectUserRole->fetch();
	
	$UserRole							= $SelectUserRoleDS['UserRole'];
	$CompanyM 							= $SelectUserRoleDS['CompanyM'];
	$ProductM							= $SelectUserRoleDS['ProductM'];
	$RegionM							= $SelectUserRoleDS['RegionM'];
	$TerritoryM							= $SelectUserRoleDS['TerritoryM'];
	$CustomerM							= $SelectUserRoleDS['CustomerM'];
	$EmployeeM							= $SelectUserRoleDS['EmployeeM'];
	$UserRoleM							= $SelectUserRoleDS['UserRoleM'];
	$DistributorM						= $SelectUserRoleDS['DistributorM'];
	

	$DocumentIndexT		  				= $SelectUserRoleDS['DocumentIndexT'];
	$RetailSaleT						= $SelectUserRoleDS['RetailSaleT'];
	$PrimarySaleT						= $SelectUserRoleDS['PrimarySaleT'];
	$PackSizeM							= $SelectUserRoleDS['PackSizeM'];
	$ProductSegmentM					= $SelectUserRoleDS['ProductSegmentM'];
	$CustomerSegmentM					= $SelectUserRoleDS['CustomerSegmentM'];
	$DocumentTypeM						= $SelectUserRoleDS['DocumentTypeM'];
	
	$UOMM								= $SelectUserRoleDS['UOMM'];
	$RetailSaleR						= $SelectUserRoleDS['RetailSaleR'];
	$PurchaseOrderT						= $SelectUserRoleDS['PurchaseOrderT'];
	$EditPostedPO						= $SelectUserRoleDS['EditPostedPO'];
	$TargetT							= $SelectUserRoleDS['TargetT'];
	$PriceListT							= $SelectUserRoleDS['PriceListT'];
	$StateM								= $SelectUserRoleDS['StateM'];
	$AnnualTargetR						= $SelectUserRoleDS['AnnualTargetR'];
    $BusinessReportR                    = $SelectUserRoleDS['BusinessReportR'];
    $DailyReportT                       = $SelectUserRoleDS['DailyReportT'];
    $PendingInvoiceR                    = $SelectUserRoleDS['PendingInvoiceR'];
    $DailyReportR                       = $SelectUserRoleDS['DailyReportR'];
}


if(isset($_POST['save']))
{
$CompanyM = $ProductM = $RegionM = $TerritoryM = $CustomerM = $EmployeeM = $UserRoleM = $DistributorM =$PrimarySaleT = $RetailSaleT = $CustomerSegmentM=$ProductSegmentM = $PackSizeM= $DocumentTypeM=$DocumentIndexT= $UOMM=$RetailSaleR=$PurchaseOrderT=$EditPostedPO=$TargetT=$PriceListT= $StateM=$AnnualTargetR=$BusinessReportR= $DailyReportT = $PendingInvoiceR= $DailyReportR=0;
	
	$UserRole	= trim($_POST['UserRole']);
	
	if(isset($_POST['CompanyM']))
	{
		$CompanyM = 1;	
	}
	if(isset($_POST['UserRoleM']))
	{
		$UserRoleM = 1;		
	}
	if(isset($_POST['ProductM']))
	{
		$ProductM = 1;	
	}
	if(isset($_POST['EmployeeM']))
	{
		$EmployeeM = 1;
	}
	if(isset($_POST['CustomerM']))
	{
		$CustomerM = 1;
	}
	if(isset($_POST['RegionM']))
	{
		$RegionM = 1;
	}
	if(isset($_POST['TerritoryM']))
	{
		$TerritoryM = 1;
	}
	if(isset($_POST['DistributorM']))
	{
		$DistributorM = 1;
	}
	if(isset($_POST['PackSizeM']))
	{
		$PackSizeM = 1;
	}
	if(isset($_POST['ProductSegmentM']))
	{
		$ProductSegmentM = 1;
	}
	if(isset($_POST['CustomerSegmentM']))
	{
		$CustomerSegmentM = 1;
	}
	if(isset($_POST['DocumentTypeM']))
	{
		$DocumentTypeM = 1;
	}
	if(isset($_POST['UOMM']))
	{
		$UOMM = 1;
	}
	if(isset($_POST['DocumentIndexT']))
	{
		$DocumentIndexT = 1;
	}
	if(isset($_POST['PrimarySaleT']))
	{
		$PrimarySaleT = 1;
	}
	if(isset($_POST['RetailSaleT']))
	{
		$RetailSaleT = 1;
	}
	if(isset($_POST['RetailSaleR']))
	{
		$RetailSaleR = 1;
	}
	if(isset($_POST['PurchaseOrderT']))
	{
		$PurchaseOrderT = 1;
	}
	if(isset($_POST['EditPostedPO']))
	{
		$EditPostedPO = 1;
	}
	
	if(isset($_POST['TargetT']))
	{
		$TargetT = 1;
	}
	if(isset($_POST['PriceListT']))
	{
		$PriceListT = 1;
	}
	if(isset($_POST['StateM']))
	{
		$StateM = 1;
	}
	if(isset($_POST['AnnualTargetR']))
	{
		$AnnualTargetR = 1;
	}
    if(isset($_POST['BusinessReportR']))
	{
		$BusinessReportR = 1;
	}
    if(isset($_POST['DailyReportT']))
	{
		$DailyReportT = 1;
	}
    if(isset($_POST['PendingInvoiceR']))
	{
		$PendingInvoiceR = 1;
	}
    if(isset($_POST['DailyReportR']))
	{
		$DailyReportR = 1;
	}
    
	
	

	//Check if atleast 1 right assigned	
	if($CompanyM == 0 &&  $UserRoleM == 0 && $ProductM == 0 && $EmployeeM == 0 && $CustomerM == 0 && $RegionM == 0 && $TerritoryM == 0 && $DistributorM == 0 && $DocumentIndexT == 0 && $PrimarySaleT == 0 && $RetailSaleT == 0 && $PackSizeM==0 && $ProductSegmentM==0 && $CustomerSegmentM==0 && $DocumentTypeM==0 && $UOMM==0 && $RetailSaleR==0 && $PurchaseOrderT==0 && $EditPostedPO==0 && $TargetT==0 && $PriceListT==0 && $StateM==0 && $AnnualTargetR==0 && $BusinessReportR==0 && $DailyReportT==0 && $PendingInvoiceR==0 && $DailyReportR==0)
	{
		$RightsAssigned	= 0;
	}
	else
	{
		$RightsAssigned = 1;
	}
	
				
	if($UserRole=='')
	{
		$Error = 'Enter User Role';
	}
	else if($RightsAssigned==0)
	{
		$Error = 'Select atleast one permission';
	}
	else
	{
		if($Edit!=1)//New
		{
			$UniquenessCheck	= checkDuplicate('user_role','UserRole',$UserRole,'RecID',0);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('user_role','UserRole',$UserRole,'RecID',$UserRoleRecID);
		}
		
		if($UniquenessCheck==TRUE)
		{
			$Error = 'User Role already present';
		}
		else
		{
			if($Edit!=1)//New
			{
				//Insert Record in header
				$HInsertRecord	= $pdo->prepare("INSERT INTO user_role(UserRole,CompanyM,UserRoleM,RegionM,TerritoryM,PackSizeM,ProductSegmentM,
																		CustomerSegmentM,DocumentTypeM,DistributorM,EmployeeM,CustomerM,ProductM,
																		DocumentIndexT,PrimarySaleT,RetailSaleT,UOMM,RetailSaleR,PurchaseOrderT,EditPostedPO,TargetT,PriceListT,StateM,AnnualTargetR,BusinessReportR,DailyReportT,PendingInvoiceR,DailyReportR) 
																		VALUES(:UserRole,:CompanyM,:UserRoleM,:RegionM,:TerritoryM,:PackSizeM,:ProductSegmentM,
																		:CustomerSegmentM,:DocumentTypeM,:DistributorM,:EmployeeM,:CustomerM,:ProductM,
																		:DocumentIndexT,:PrimarySaleT,:RetailSaleT,:UOMM,:RetailSaleR,:PurchaseOrderT,:EditPostedPO,:TargetT,:PriceListT,:StateM,:AnnualTargetR,:BusinessReportR,:DailyReportT,:PendingInvoiceR,:DailyReportR)");
				$HInsertRecord->bindValue('UserRole',$UserRole);
				$HInsertRecord->bindValue('CompanyM',$CompanyM);
				$HInsertRecord->bindValue('UserRoleM',$UserRoleM);
				$HInsertRecord->bindValue('RegionM',$RegionM);
				$HInsertRecord->bindValue('TerritoryM',$TerritoryM);
				$HInsertRecord->bindValue('PackSizeM',$PackSizeM);
				$HInsertRecord->bindValue('ProductSegmentM',$ProductSegmentM);
				$HInsertRecord->bindValue('CustomerSegmentM',$CustomerSegmentM);
				$HInsertRecord->bindValue('DocumentTypeM',$DocumentTypeM);
				$HInsertRecord->bindValue('DistributorM',$DistributorM);
				$HInsertRecord->bindValue('EmployeeM',$EmployeeM);
				$HInsertRecord->bindValue('CustomerM',$CustomerM);
				$HInsertRecord->bindValue('ProductM',$ProductM);
				$HInsertRecord->bindValue('DocumentIndexT',$DocumentIndexT);
				$HInsertRecord->bindValue('PrimarySaleT',$PrimarySaleT);
				$HInsertRecord->bindValue('RetailSaleT',$RetailSaleT);
				$HInsertRecord->bindValue('UOMM',$UOMM);
				$HInsertRecord->bindValue('RetailSaleR',$RetailSaleR);
				$HInsertRecord->bindValue('PurchaseOrderT',$PurchaseOrderT);
				$HInsertRecord->bindValue('EditPostedPO',$EditPostedPO);
				$HInsertRecord->bindValue('TargetT',$TargetT);
				$HInsertRecord->bindValue('PriceListT',$PriceListT);
				$HInsertRecord->bindValue('StateM',$StateM);
				$HInsertRecord->bindValue('AnnualTargetR',$AnnualTargetR);
                $HInsertRecord->bindValue('BusinessReportR',$BusinessReportR);
                $HInsertRecord->bindValue('DailyReportT',$DailyReportT);
                $HInsertRecord->bindValue('PendingInvoiceR',$PendingInvoiceR);
                $HInsertRecord->bindValue('DailyReportR',$DailyReportR);
				$HInsertRecord->execute();
				$UserRoleRecID = $pdo->lastInsertId();
				
				//Insert Record in child
				
			}
			else
			{
			
			
				//Update Record in header
				$HUpdateRecord	= $pdo->prepare("UPDATE user_role SET UserRole=:UserRole,
																	  CompanyM=:CompanyM,
																	  UserRoleM=:UserRoleM,
																	  RegionM=:RegionM,
																	  TerritoryM=:TerritoryM,
																	  PackSizeM=:PackSizeM,
																	  ProductSegmentM=:ProductSegmentM,
																	  CustomerSegmentM=:CustomerSegmentM,
																	  DocumentTypeM=:DocumentTypeM,
																	  DistributorM=:DistributorM,
																	  EmployeeM=:EmployeeM,
																	  CustomerM=:CustomerM,
																	  ProductM=:ProductM,
																	  DocumentIndexT=:DocumentIndexT,
																	  PrimarySaleT=:PrimarySaleT,
																	  RetailSaleT=:RetailSaleT,
																	  UOMM=:UOMM,
																	  RetailSaleR=:RetailSaleR,
																	  PurchaseOrderT=:PurchaseOrderT,
																	  EditPostedPO=:EditPostedPO,
																	  TargetT=:TargetT,
																	  PriceListT=:PriceListT,
																	  StateM=:StateM,
																	  AnnualTargetR=:AnnualTargetR,
                                                                      BusinessReportR=:BusinessReportR,
                                                                      DailyReportT=:DailyReportT,
                                                                      PendingInvoiceR=:PendingInvoiceR,
                                                                      DailyReportR=:DailyReportR
												 WHERE RecID=:UserRoleRecID");
				$HUpdateRecord->bindValue('UserRoleRecID',$UserRoleRecID);
				$HUpdateRecord->bindValue('UserRole',$UserRole);
				$HUpdateRecord->bindValue('CompanyM',$CompanyM);
				$HUpdateRecord->bindValue('UserRoleM',$UserRoleM);
				$HUpdateRecord->bindValue('RegionM',$RegionM);
				$HUpdateRecord->bindValue('TerritoryM',$TerritoryM);
				$HUpdateRecord->bindValue('PackSizeM',$PackSizeM);
				$HUpdateRecord->bindValue('ProductSegmentM',$ProductSegmentM);
				$HUpdateRecord->bindValue('CustomerSegmentM',$CustomerSegmentM);
				$HUpdateRecord->bindValue('DocumentTypeM',$DocumentTypeM);
				$HUpdateRecord->bindValue('DistributorM',$DistributorM);
				$HUpdateRecord->bindValue('EmployeeM',$EmployeeM);
				$HUpdateRecord->bindValue('CustomerM',$CustomerM);
				$HUpdateRecord->bindValue('ProductM',$ProductM);
				$HUpdateRecord->bindValue('DocumentIndexT',$DocumentIndexT);
				$HUpdateRecord->bindValue('PrimarySaleT',$PrimarySaleT);
				$HUpdateRecord->bindValue('UOMM',$UOMM);
				$HUpdateRecord->bindValue('RetailSaleR',$RetailSaleR);
				$HUpdateRecord->bindValue('RetailSaleT',$RetailSaleT);
				$HUpdateRecord->bindValue('PurchaseOrderT',$PurchaseOrderT);
				$HUpdateRecord->bindValue('EditPostedPO',$EditPostedPO);
				$HUpdateRecord->bindValue('TargetT',$TargetT);
				$HUpdateRecord->bindValue('PriceListT',$PriceListT);
				$HUpdateRecord->bindValue('StateM',$StateM);
				$HUpdateRecord->bindValue('AnnualTargetR',$AnnualTargetR);
                $HUpdateRecord->bindValue('BusinessReportR',$BusinessReportR);
                $HUpdateRecord->bindValue('DailyReportT',$DailyReportT);
                $HUpdateRecord->bindValue('PendingInvoiceR',$PendingInvoiceR);
                $HUpdateRecord->bindValue('DailyReportR',$DailyReportR);
				$HUpdateRecord->execute();
				
				
				
			}
			
			header("Location:UserRoleView.php");
		}
	}	
}



include('../../common/navigationbar.php');


if($CompanyM==1 && $UserRoleM==1)
{
	$AdminSelectAll = 1;
}

if($ProductM==1 && $RegionM==1 && $TerritoryM==1 && $DistributorM==1 && $EmployeeM==1 && $CustomerM==1 && $PackSizeM==1 && $ProductSegmentM==1
	&& $CustomerSegmentM==1 && $DocumentTypeM==1 && $UOMM==1 && $StateM==1)
{
	$MasterSelectAll = 1;
}

if($RetailSaleT==1 && $DocumentIndexT==1 && $PrimarySaleT==1 && $PurchaseOrderT==1 && $TargetT==1 && $PriceListT==1 && $DailyReportT==1)
{
	$TransactionSelectAll = 1;
}

if($RetailSaleR==1 && $AnnualTargetR==1 && $BusinessReportR==1 && $PendingInvoiceR==1 && $DailyReportR==1)
{
	$ReportSelectAll = 1;
}

if($EditPostedPO==1)
{
$OtherSelectAll=1;
}



?>
<style>
.readonlyCell
{
	background-color:#F8F8F9;
}
</style>

<body style="min-width:500px; min-height:800px">
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Admin</li>
	<li class="breadcrumb-item"><a href="../UserRole/UserRoleView.php">User Role</a></li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>       


<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card" style="min-height:610px;">
			<div class="card-header">
				<i class="icon-people text-success"></i><strong class="h5">User Role </strong>
				<div class="card-actions">
					<button onClick="window.location='../UserRole/UserRoleView.php'">
						<span class="text-muted"><i class="fa fa-close"></i></span>
						</a>
					</button>
				</div>
			</div>
			<div class="card-block">
				<div class="row">
					<div class="col-md-9">
					<!--Form Starts-->
					<form id="UserRoleNewForm" method="post" action="" enctype="multipart/form-data">
					<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
					
					<div class="form-group">
						<label class="form-control-label" for="UserRole">User Role <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
						<input type="text" class="form-control col-md-8" id="UserRole" name="UserRole" placeholder="User Role" maxlength="250" onKeyPress="return onlyAlphabetDot(event);" required oninput="this.setCustomValidity('')"  oninvalid="toastr.error('Enter User Role!');" value="<?php echo $UserRole;?>" <?php if($Edit==2){?> readonly=""<?php }else{?> autofocus <?php }?>>
					</div>
					
					<div class="card">	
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
									<a class="nav-link" data-toggle="tab" href="#report" role="tab" aria-controls="messages">Reports</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#other" role="tab" aria-controls="messages">Other</a>
								</li>
							</ul>
					
							<div class="tab-content">
								<div class="tab-pane active" id="masters" role="tabpanel">
									<table class="table table-bordered table-responsive" cellpadding="0px" cellspacing="0px">
									<thead>
									
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle"> 
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="MasterSelectAll" name="MasterSelectAll" <?php if($MasterSelectAll==1){?>
										 checked="checked"<?php }?>
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="MasterSelectAll">Select All</label>
										</div>		</th>
										
									</tr>
									</thead>
									
									<tbody>
									
									<tr>
										<td>Region</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="RegionM" name="RegionM" class="MasterEntry" <?php if($RegionM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="RegionM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Territory</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="TerritoryM" name="TerritoryM" class="MasterEntry" <?php if($TerritoryM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="TerritoryM"></label>
										</div>							
										</td>
										
									</tr>
									
									
									<tr>
										<td>Pack Size</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PackSizeM" name="PackSizeM" class="MasterEntry" <?php if($PackSizeM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="PackSizeM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Product Segment</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="ProductSegmentM" name="ProductSegmentM" class="MasterEntry" <?php if($ProductSegmentM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>   />
											<label for="ProductSegmentM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Customer Segment</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="CustomerSegmentM" name="CustomerSegmentM" class="MasterEntry" <?php if($CustomerSegmentM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>   />
											<label for="CustomerSegmentM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Document Type</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="DocumentTypeM" name="DocumentTypeM" class="MasterEntry" <?php if($DocumentTypeM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>   />
											<label for="DocumentTypeM"></label>
										</div>							
										</td>
										
									</tr>
									
									
									
									
									<tr>
										<td>Product</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="ProductM"  name="ProductM" class="MasterEntry" <?php if($ProductM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="ProductM"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Employee</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="EmployeeM" name="EmployeeM" class="MasterEntry" <?php if($EmployeeM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled"  <?php }?>  />
											<label for="EmployeeM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>Customer</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="CustomerM" name="CustomerM" class="MasterEntry" <?php if($CustomerM==1){?> 
											checked="checked"<?php }?>  <?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="CustomerM"></label>
										</div>							
										</td>
										
									</tr>
									
									
									
									<tr>
										<td>Distributor</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="DistributorM" name="DistributorM" class="MasterEntry" <?php if($DistributorM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>   />
											<label for="DistributorM"></label>
										</div>							
										</td>
										
									</tr>
									
									
									<tr>
										<td>Unit Of Measure</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="UOMM" name="UOMM" class="MasterEntry" <?php if($UOMM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>   />
											<label for="UOMM"></label>
										</div>							
										</td>
										
									</tr>
									
									<tr>
										<td>State</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="StateM" name="StateM" class="MasterEntry" <?php if($StateM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>   />
											<label for="StateM"></label>
										</div>							
										</td>
										
									</tr>
									
									                                         
									</tbody>
									</table>
								</div>
								
								<!--------------------------------------------Masters End--------------------------------------------------------->
								
								<div class="tab-pane" id="transactions" role="tabpanel">
									<table class="table table-bordered table-responsive">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="TransactionSelectAll" name="TransactionSelectAll" <?php if($TransactionSelectAll==1){?>
										 checked="checked"<?php }?>
											<?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="TransactionSelectAll">Select All</label>
										</div>	
										</th>
										
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Document Index</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="DocumentIndexT"  name="DocumentIndexT" class="TransactionEntry"
										 <?php if($DocumentIndexT==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="DocumentIndexT"></label>
										</div>							
										</td>
										
									
									</tr>
									
									
									<tr>
										<td>Primary Sale</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PrimarySaleT"  name="PrimarySaleT" class="TransactionEntry" 
											<?php if($PrimarySaleT==1){?> checked="checked"<?php }?> 
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="PrimarySaleT"></label>
										</div>		
										</td>
										
									</tr> 
									
									
									<tr>
										<td>Retail Sale</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="RetailSaleT"  name="RetailSaleT" class="TransactionEntry" 
											<?php if($RetailSaleT==1){?> checked="checked"<?php }?> 
											<?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="RetailSaleT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Purchase Order</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PurchaseOrderT"  name="PurchaseOrderT" class="TransactionEntry" 
											<?php if($PurchaseOrderT==1){?> checked="checked"<?php }?> 
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="PurchaseOrderT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Target </td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="TargetT"  name="TargetT" class="TransactionEntry" 
											<?php if($TargetT==1){?> checked="checked"<?php }?> 
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="TargetT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Price List </td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="PriceListT"  name="PriceListT" class="TransactionEntry" 
											<?php if($PriceListT==1){?> checked="checked"<?php }?> 
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="PriceListT"></label>
										</div>		
										</td>
										
									</tr> 
									
									<tr>
										<td>Daily Report </td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="DailyReportT"  name="DailyReportT" class="TransactionEntry" 
											<?php if($DailyReportT==1){?> checked="checked"<?php }?> 
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="DailyReportT"></label>
										</div>		
										</td>
										
									</tr>
									
									
									
									
								
									                                         
									</tbody>
									</table>
								</div>
								
								
							
							
								
								<div class="tab-pane" id="admin" role="tabpanel">
									<table class="table table-bordered table-responsive">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="AdminSelectAll" name="AdminSelectAll" <?php if($AdminSelectAll==1){?>
										 checked="checked"<?php }?>
											<?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="AdminSelectAll"> Select All</label>
										</div>
										</th>
			
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Company</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="CompanyM"  name="CompanyM" class="AdminEntry" <?php if($CompanyM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="CompanyM"></label>
										</div>							
										</td>
										
										
									</tr>
									
									
									<tr>
										<td>User Role</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
											<input type="checkbox" id="UserRoleM"  name="UserRoleM" class="AdminEntry" <?php if($UserRoleM==1){?> 
											checked="checked"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?> />
											<label for="UserRoleM"></label>
										</div>		
										</td>
										
									</tr>
									                                         
									</tbody>
									</table>
								</div>
								
								<!-------------Reports-------------------->
								<div class="tab-pane" id="report" role="tabpanel">
									<table class="table table-bordered table-responsive">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="ReportSelectAll" name="ReportSelectAll" <?php if($ReportSelectAll==1){?>
										 checked="checked"<?php }?>
											<?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="ReportSelectAll">Select All</label>
										</div>	
										</th>
										
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Retail Sale Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="RetailSaleR"  name="RetailSaleR" class="ReportEntry"
										 <?php if($RetailSaleR==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="RetailSaleR"></label>
										</div>							
										</td>
										
									
									</tr>
									<tr>
										<td>Annual Target Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="AnnualTargetR"  name="AnnualTargetR" class="ReportEntry"
										 <?php if($AnnualTargetR==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="AnnualTargetR"></label>
										</div>							
										</td>
										
									
									</tr>
                                        
                                        
                                        <tr>
										<td>Business Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="BusinessReportR"  name="BusinessReportR" class="ReportEntry"
										 <?php if($BusinessReportR==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="BusinessReportR"></label>
										</div>							
										</td>
										
									
									</tr>
                                        
                                        <tr>
										<td>Daily Report</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="DailyReportR"  name="DailyReportR" class="ReportEntry"
										 <?php if($DailyReportR==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="DailyReportR"></label>
										</div>							
										</td>
										
									
									</tr>
                                        
                                        <tr>
										<td>Pending Invoice</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="PendingInvoiceR"  name="PendingInvoiceR" class="ReportEntry"
										 <?php if($PendingInvoiceR==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="PendingInvoiceR"></label>
										</div>							
										</td>
										
									
									</tr>
									
									                     
									</tbody>
									</table>
								</div>
								<!------------------------------------------------------>
								
								
								
								<div class="tab-pane" id="other" role="tabpanel">
									<table class="table table-bordered table-responsive">
									<thead>
									<tr>
										<th width="25%" style="text-align:left; vertical-align:middle">Module</th>
										<th width="10%" style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-info checkbox-square" style="padding:0%; margin:0%">
										<input type="checkbox" id="OtherSelectAll" name="OtherSelectAll" <?php if($OtherSelectAll==1){?>
										 checked="checked"<?php }?>
											<?php if($Edit==2){?> disabled="disabled" <?php }?>  />
											<label for="OtherSelectAll">Select All</label>
										</div>	
										</th>
										
									</tr>
									</thead>
									
									<tbody>
									<tr>
										<td>Edit Posted PO</td>
										<td style="text-align:center; vertical-align:middle">
										<div class="form-group checkbox checkbox-success checkbox-circle" style="padding:0%; margin:0%">
										<input type="checkbox" id="EditPostedPO"  name="EditPostedPO" class="OtherEntry"
										 <?php if($EditPostedPO==1){?> checked="checked"<?php }?> 
										 <?php if($Edit==2){?> disabled="disabled" <?php }?>    />
										<label for="EditPostedPO"></label>
										</div>							
										</td>
										
									
									</tr>
									
									                     
									</tbody>
									</table>
								</div>
								<!----------------------------------------------------------------------------------->
							</div>
						</div>
					</div>
					
					
					<div class="form-group">
						<button type="submit" class="btn btn-primary" name="save" id="save" value="save" onClick="return CheckUserRoleValidation();" <?php if($Edit==2){?> disabled="disabled"<?php }?> ><i class="fa fa-check"></i> Save</button>
					</div>
					</form>
					<!--Form End-->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$('#MasterSelectAll,#TransactionSelectAll,#AdminSelectAll,#ReportSelectAll,#OtherSelectAll').on('click',function(){
	var SelectAllID	= $(this).attr('id');
	
	if(SelectAllID=='MasterSelectAll')
	{
		if(this.checked){
			
			$('#ProductM').prop('checked',true);
			$('#EmployeeM').prop('checked',true);
			$('#CustomerM').prop('checked',true);
			$('#RegionM').prop('checked',true);
			$('#TerritoryM').prop('checked',true);
			$('#DistributorM').prop('checked',true);
			$('#PackSizeM').prop('checked',true);
			$('#ProductSegmentM').prop('checked',true);
			$('#CustomerSegmentM').prop('checked',true);
			$('#DocumentTypeM').prop('checked',true);
			$('#UOMM').prop('checked',true);
			$('#StateM').prop('checked',true);
			
		}else{
			$('#ProductM').prop('checked',false);
			$('#EmployeeM').prop('checked',false);
			$('#CustomerM').prop('checked',false);
			$('#RegionM').prop('checked',false);
			$('#TerritoryM').prop('checked',false);
			$('#DistributorM').prop('checked',false);
			$('#PackSizeM').prop('checked',false);
			$('#ProductSegmentM').prop('checked',false);
			$('#CustomerSegmentM').prop('checked',false);
			$('#DocumentTypeM').prop('checked',false);
			$('#UOMM').prop('checked',false);
			$('#StateM').prop('checked',false);
		}
	}
	else if(SelectAllID=='TransactionSelectAll')
	{
		if(this.checked){
			
			$('#DocumentIndexT').prop('checked',true);
			$('#PrimarySaleT').prop('checked',true);
			$('#RetailSaleT').prop('checked',true);
			$('#PurchaseOrderT').prop('checked',true);
			$('#TargetT').prop('checked',true);
			$('#PriceListT').prop('checked',true);
            $('#DailyReportT').prop('checked',true);

		}else{
			$('#DocumentIndexT').prop('checked',false);
			$('#PrimarySaleT').prop('checked',false);
			$('#RetailSaleT').prop('checked',false);
			$('#PurchaseOrderT').prop('checked',false);
			$('#TargetT').prop('checked',false);
			$('#PriceListT').prop('checked',false);
            $('#DailyReportT').prop('checked',false);
		}
	}
	else if(SelectAllID=='AdminSelectAll')
	{
		if(this.checked){
			
			$('#CompanyM').prop('checked',true);
			$('#UserRoleM').prop('checked',true);
			
		}else{
			$('#CompanyM').prop('checked',false);
			$('#UserRoleM').prop('checked',false);
		
		}
	}
	else if(SelectAllID=='ReportSelectAll')
	{
		if(this.checked){
			
			$('#RetailSaleR').prop('checked',true);	
			$('#AnnualTargetR').prop('checked',true);	
            $('#BusinessReportR').prop('checked',true);	
            $('#PendingInvoiceR').prop('checked',true);
            $('#DailyReportR').prop('checked',true);
		}
		else
		{
			$('#RetailSaleR').prop('checked',false);
			$('#AnnualTargetR').prop('checked',false);
            $('#BusinessReportR').prop('checked',false);
            $('#PendingInvoiceR').prop('checked',false);
            $('#DailyReportR').prop('checked',false);
		}
	}
	else if(SelectAllID=='OtherSelectAll')
	{
		if(this.checked){
			
			$('#EditPostedPO').prop('checked',true);	
		}
		else
		{
			$('#EditPostedPO').prop('checked',false);
		}
	}

});


$('.MasterEntry,.TransactionEntry,.AdminEntry,.ReportEntry,.OtherEntry').on('click',function(){
	var EntryClass	= $(this).attr('class');
	
	if(EntryClass=='MasterEntry')
	{
		if($('.MasterEntry:checked').length == $('.MasterEntry').length){
            $('#MasterSelectAll').prop('checked',true);
        }else if($('.MasterEntry:checked').length == 0){
			$('#MasterSelectAll').prop('checked',false);
        }else if($('.MasterEntry:checked').length >0){
			$('#MasterSelectAll').prop('checked',false);
		}
	}
	else if(EntryClass=='TransactionEntry')
	{
		if($('.TransactionEntry:checked').length == $('.TransactionEntry').length){
            $('#TransactionSelectAll').prop('checked',true);
        }else if($('.TransactionEntry:checked').length == 0){
			$('#TransactionSelectAll').prop('checked',false);
        }else if($('.TransactionEntry:checked').length >0){
			$('#TransactionSelectAll').prop('checked',false);
		}
	}
	else if(EntryClass=='AdminEntry')
	{
		if($('.AdminEntry:checked').length == $('.AdminEntry').length){
            $('#AdminSelectAll').prop('checked',true);
        }else if($('.AdminEntry:checked').length == 0){
			$('#AdminSelectAll').prop('checked',false);
        }else if($('.AdminEntry:checked').length >0){
			$('#AdminSelectAll').prop('checked',false);
		}
	}
	else if(EntryClass=='ReportEntry')
	{
		if($('.ReportEntry:checked').length == $('.ReportEntry').length){
            $('#ReportSelectAll').prop('checked',true);
        }else if($('.ReportEntry:checked').length == 0){
			$('#ReportSelectAll').prop('checked',false);
        }else if($('.ReportEntry:checked').length >0){
			$('#ReportSelectAll').prop('checked',false);
		}
	}
	else if(EntryClass=='OtherEntry')
	{
		if($('.OtherEntry:checked').length == $('.OtherEntry').length){
            $('#OtherSelectAll').prop('checked',true);
        }else if($('.OtherEntry:checked').length == 0){
			$('#OtherSelectAll').prop('checked',false);
        }else if($('.OtherEntry:checked').length >0){
			$('#OtherSelectAll').prop('checked',false);
		}
	}
});




</script>
<?php 
include('../../common/footer.php');
?>
<script type="text/javascript" src="../../js/custom/UserRole.js"></script>