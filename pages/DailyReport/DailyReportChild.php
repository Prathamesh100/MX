<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 		= '';
$Edit		= $_GET['Edit'];
$DRRecID	= $_GET['DRRecID'];

//**********logged in user***********
$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										WHERE u.RecID=$LoggedInUser");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS	= $SelectDocIndexDetailNew->fetch();

$vDesignationRecID		= $SelectDocIndexDetailNewDS['DesignationRecID'];
$vRegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$vTerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$vHeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$vRegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$vTerritoryRecID		= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$vHeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
$vEmployeeRecID			= $SelectDocIndexDetailNewDS['EmployeeRecID'];
//**********logged in user***********



$SelectTrsDataTxt = "SELECT * FROM view_dr_hd WHERE DRHeaderRecID=:DRHeaderRecID";
$SelectTrsDataQry = $pdo->prepare($SelectTrsDataTxt);
$SelectTrsDataQry->bindValue('DRHeaderRecID',$DRRecID);
$SelectTrsDataQry->execute();
$SelectTrsDataQryDS = $SelectTrsDataQry->fetch();
$TrsNo              = $SelectTrsDataQryDS['TrsYrRef'].'/'.$SelectTrsDataQryDS['TrsNo'];
$DailyReportDate    = convertdateto($SelectTrsDataQryDS['DailyReportDate']);
$Duration           = $SelectTrsDataQryDS['Duration'];
$DRType             = $SelectTrsDataQryDS['DRType'];
$EmployeeRecID      = $SelectTrsDataQryDS['EmployeeRecID'];//Header Created by user
$Post               = $SelectTrsDataQryDS['Post'];
$ChildApplicableHdn = $SelectTrsDataQryDS['DRChildApplicable'];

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

$vHCDesignationRecID	      = $SelectDocIndexDetailNewDS['DesignationRecID'];
$vHCRegionApplicable		  = $SelectDocIndexDetailNewDS['RegionApplicable'];
$vHCTerritoryApplicable	      = $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$vHCHeadquarterApplicable	  = $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$vHCRegionRecID			      = $SelectDocIndexDetailNewDS['RegionRecID'];
$vHCTerritoryRecID		      = $SelectDocIndexDetailNewDS['TerritoryRecID'];
$vHCHeadquarterRecID		  = $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
//*******Header Created by

//ADD New
$CustomerSegment = $Customer = $Department = $ContactPerson1 = $ContactPerson1PhoneNo = $ContactPerson1EmailID = $ContactPerson2 = $ContactPerson2PhoneNo = $ContactPerson2EmailID = $ContactPerson3 = $ContactPerson3PhoneNo = $ContactPerson3EmailID = $ProductSegment = $Product = $Remark = '';
$SampleProvided = $DisplayMoreContPer = 0;
$RetainCustContDetails = 0;

$ErrorModal = ''; 

$CheckChildEntry = $pdo->prepare("SELECT COUNT(*) AS ChildCount FROM daily_report_child WHERE DRHeaderRecID=:DRHeaderRecID");
$CheckChildEntry->bindValue('DRHeaderRecID',$DRRecID);
$CheckChildEntry->execute();
$CheckChildEntryDS = $CheckChildEntry->fetch();
$ChildPresentHdn    = $CheckChildEntryDS['ChildCount'];



include('../../common/navigationbar.php');
?>
<style>


/* Important part */

.modal-dialog {
   position: absolute;
   top: -20px;
   right: 50px;
   bottom: 0;
   left: 0px;
   z-index: 10040;
   overflow-y: initial !important;
}
.modal-body{
    height: 110px;
    overflow-y: auto;
    
}
</style>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../DailyReport/DailyReportView.php">Daily Call Report </a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-calendar-check-o"></i><strong class="h5"> Daily Call Report</strong>
                <div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
	                   <?php /* if($Post==0)
                        {
                        ?>
					   <button type="button"  name="postBtn" id="postBtn" <?php if($Edit==1){?> class="btn btn-outline-danger btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php } ?>  onClick="DRConfirmPostBoxMsg(<?php echo $DRRecID; ?>);" form="formView"><i class="fa fa-lock">&nbsp;Post</i></button>
					   <?php
                          }
                    */    ?>
                        
                        <?php if($Post==0 && $ChildPresentHdn>0)
                        {
                        ?>
					   <button type="button"  name="postBtn" id="postBtn"  class="btn btn-outline-danger btn-sm"  onClick="DRConfirmPostBoxMsg(<?php echo $DRRecID; ?>);" form="formView"><i class="fa fa-lock">&nbsp;Post</i></button>
					   <?php
                        }
                        ?>
						
					</div>
				</div>
				<div class="card-actions">
					<button onClick="window.location='../DailyReport/DailyReportView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</button>
				</div>
			</div>
			
			
			<!--<form id="DailyReportChildForm" name="DailyReportChildForm" method="post" action="DailyReportChild.php?Edit=<?php echo $Edit;?>&DRRecID=<?php echo $DRRecID; ?>" enctype="multipart/form-data">-->
			<div class="card-block">
				<div class="row">
				<br/>
			         <div class="col-md-12" style="padding-left:2%;">
                        <div class="row" >
                            
                            <div class="col-sm-2" >
                                <div class="callout callout-success">
                                    <small class="text-muted">Trs No</small>
                                    <br>
                                    <strong class="h5"><?php echo $TrsNo;?></strong>
                                    <div class="chart-wrapper">

                                    </div>
                                </div>						    
                            </div>

                            <div class="col-sm-2">
                                <div class="callout callout-warning">
                                    <small class="text-muted">DR Date</small>
                                    <br>
                                    <strong class="h5"><?php echo $DailyReportDate;?></strong>
                                    <div class="chart-wrapper">
                                        <canvas id="sparkline-chart-1" width="100" height="30"></canvas>
                                    </div>
                                </div>
                           </div>


                            <div class="col-sm-2">
                                <div class="callout callout-default">
                                    <small class="text-muted">Duration</small>
                                    <br>
                                    <strong class="h5"><?php echo $Duration;?></strong>
                                    <div class="chart-wrapper">
                                        <canvas id="sparkline-chart-1" width="100" height="30"></canvas>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-sm-2">
                                <div class="callout callout-info">
                                    <small class="text-muted">DR Type</small>
                                    <br>
                                    <strong class="h5"><?php echo $DRType;?></strong>
                                    <div class="chart-wrapper">
                                        <canvas id="sparkline-chart-1" width="100" height="30"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                         
                         <div class="alert  alert-danger" id="errordiv" style="display:none"></div>
		                 <div class="alert  alert-success" id="successdiv" style="display:none"></div>
	
                        
                        <div class="col-sm-12 " style="padding-right:15px; padding-top:3px;"> 
                           <button type="button" style="float:right" <?php if($Edit!=2){?>class="btn btn-success btn-sm  " <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> name="AddnewBtn" id="AddnewBtn" data-toggle="modal" data-target="#largeModal" onClick="openModal();"><i class="fa fa-plus"></i>&nbsp; Add New</button>
                        </div>
                        
                         <!-- Code removed for Manager entry change
                            if($vDesignationRecID==3 || $vDesignationRecID==7 || $vDesignationRecID==8 || $vDesignationRecID==9)
                        -->
                         
                         
	<br/>
	       <form class="form-horizontal" role="form" id="formView" action="DailyReportChild.php?Edit=<?php echo $Edit;?>&DRRecID=<?php echo $DRRecID;?>" method="post">
               <input type="hidden" name="ChildApplicableHdn" id="ChildApplicableHdn" value="<?php echo $ChildApplicableHdn; ?>">
               <input type="hidden" name="ChildPresentHdn" id="ChildPresentHdn" value="<?php echo $ChildPresentHdn; ?>">
               <input type="hidden" name="HidEmployee" id="HidEmployee" value="<?php echo $EmployeeRecID; ?>">
               
               
		<div class="modal fade" id="largeModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
				<div class="modal-dialog modal-lg" role="document" >
					<div class="modal-content" style="min-height:760px; min-width:1100px;top: 0px;right: 100px;">
						<div class="modal-header">
							<h4 class="modal-title">Products Marketed</h4>
							<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
								<span aria-hidden="true">X</span>
							</button>
						</div>
                        
						<!-------------------------------------Add Modal Body------------------------------>
                        <div class="modal-body">
                            <div class="alert  alert-danger" id="adderrordiv" style="display:none"></div>
                            <div class="alert  alert-success" id="addsuccessdiv" style="display:none"></div>
                            
                            <input type="hidden" name="DisplayMoreContPer" id="DisplayMoreContPer" value="<?php echo $DisplayMoreContPer; ?>">
                            
                            <div class="row">
                                <div class="col-md-2" style="padding-right:0%;margin:0%;">
                                  <legend style="padding:0%;margin-bottom:0%;color:#14aecd"><h5> Customer Details</h5></legend>
                                </div>
                                <div class="col-md-10" style="padding-left:0%;">
                                  <hr>
                                </div>
                            </div>
                            
                            
                            <div class="row">
                                <div class="col-sm-4">
                                    <div>
                                        <label> Customer Segment <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                        <select class="form-control"  name="CustomerSegment" id="CustomerSegment" required onchange="OnCustomerSegmentChange('',this.value,<?php echo $EmployeeRecID; ?>);" oninvalid="toastr.error('Select Customer Segment!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?>  >
                                        <option value="">SELECT</option> 
                                        <?php 
                                        $SelectCustSegTxt = "SELECT * FROM customer_segment 
                                                                  WHERE RecID IN (SELECT CustomerSegmentRecID FROM customer ";
                                        if($vHCRegionRecID>0)$SelectCustSegTxt.=" WHERE RegionRecID=$vHCRegionRecID";
                                        if($vHCTerritoryRecID>0)$SelectCustSegTxt.=" AND TerritoryRecID=$vHCTerritoryRecID";
                                        if($vHCHeadquarterRecID>0)$SelectCustSegTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID";
                                        $SelectCustSegTxt.=" ) ORDER BY CustomerSegment";
                                        $SelectCustSegQry = $pdo->prepare($SelectCustSegTxt);
                                        $SelectCustSegQry->execute();
                                        $SelectCustSegQryDS = $SelectCustSegQry->fetchAll();
                                        foreach($SelectCustSegQryDS as $rowcs)
                                        {
                                            $CSRecID           = $rowcs['RecID'];
                                            $CSCustomerSegment = $rowcs['CustomerSegment'];
                                        ?>
                                        <option value="<?php echo $CSRecID; ?>" <?php if($CSRecID==$CustomerSegment){?> selected="selected"<?php }?>><?php echo $CSCustomerSegment; ?></option>
                                        <?php
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Customer <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                        <?php /*?><select class="form-control" name="Customer" id="Customer" required oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?> ><?php if($CCustomerName==$Customer){?> selected="selected"<?php }?>
                                        <option value="">SELECT</option><?php */?>
                                            
                                        <input type="text" class="form-control " name="Customer" id="Customer" autocomplete="off" value="<?php echo $Customer;?>" list="CustomerList" required oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> oninput="OnCustomerChange('',this.value,<?php echo $EmployeeRecID; ?>)">
                                        <datalist id="CustomerList">
                                        <?php 
                                        /*$SelectCustQry = $pdo->prepare("SELECT * FROM customer WHERE CustomerSegmentRecID=:CustomerSegmentRecID AND Active=1 ORDER BY CustomerName");
                                        $SelectCustQry->bindValue('CustomerSegmentRecID',$CustomerSegment);
                                        $SelectCustQry->execute();
                                        $SelectCustQryDS = $SelectCustQry->fetchAll();
                                        foreach($SelectCustQryDS as $rowc)
                                        {
                                            $CRecID        = $rowc['RecID'];
                                            $CCustomerName = $rowc['CustomerName'];
                                        ?>
                                        <option value="<?php echo $CCustomerName; ?>" >
                                        <?php
                                        }*/
                                        ?>
                                        </datalist>
                                       <!--</select>-->
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Department <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                        <input type="text" class="form-control" name="Department" id="Department" value="<?php echo $Department; ?>" required oninvalid="toastr.error('Enter Department!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> onKeyPress="return NoSpecialCharValidation();" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            
                            <div class="row">
                                <div class="col-md-2" style="padding-right:0%;">
                                  <legend style="padding:0%;margin-bottom:0%;color:#14aecd"><h5> Contact Details  </h5></legend>
                                </div>
                                <div class="col-md-10" style="padding-left:0%;">
                                  <hr>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-4">
                                    <div>
                                        <label> Contact Person 1 <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                        <input type="text" class="form-control" name="ContactPerson1" id="ContactPerson1" value="<?php echo $ContactPerson1; ?>" required oninvalid="toastr.error('Enter Contact Person 1!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> placeholder="Contact Person 1" onkeypress="return onlyAlphabetDot();" autocomplete="off" list="ContactPerson1List" oninput="PopulateContactPersonData('','ContactPerson1','ContactPerson1PhoneNo','ContactPerson1EmailID',<?php echo $EmployeeRecID; ?>)">
                                        <datalist id="ContactPerson1List"></datalist>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Phone No <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                        <input type="text" class="form-control" name="ContactPerson1PhoneNo" id="ContactPerson1PhoneNo" value="<?php echo $ContactPerson1PhoneNo; ?>" required oninvalid="toastr.error('Enter Phone No!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> placeholder="Phone No" onKeyPress="return onlyNumbers();" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div>
                                        <label> Email ID <?php if($Edit!=2){?><font style="color:#FF0000"></font><?php }?></label>
                                        <input type="text" class="form-control" name="ContactPerson1EmailID" id="ContactPerson1EmailID" value="<?php echo $ContactPerson1EmailID; ?>"  oninvalid="toastr.error('Enter Email ID!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> placeholder="Email ID" autocomplete="off">
                                    </div>
                                </div>
                                
                                <div class="col-sm-1">
                                    <div style="margin-top:45%">
                                        <button type="button" name="ShowContactPerson" id="ShowContactPerson" class=" btn btn-outline-primary btn-sm" onclick="ShowHideContPersonFunc('',1,'manual')"><i class="fa fa-chevron-down  "></i></button>
                                        <button type="button" name="HideContactPerson" id="HideContactPerson" class=" btn btn-outline-primary btn-sm" onclick="ShowHideContPersonFunc('',0,'manual')"><i class="fa fa-chevron-up"></i></button>
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            
                            <div class="row MoreContactPerson" style="display:none">
                                <div class="col-sm-4">
                                    <div>
                                        <label> Contact Person 2</label>
                                        <input type="text" class="form-control" name="ContactPerson2" id="ContactPerson2" value="<?php echo $ContactPerson2; ?>" placeholder="Contact Person 2" onKeyPress="return onlyAlphabetDot();" autocomplete="off" list="ContactPerson2List" oninput="PopulateContactPersonData('','ContactPerson2','ContactPerson2PhoneNo','ContactPerson2EmailID',<?php echo $EmployeeRecID; ?>)">
                                        <datalist id="ContactPerson2List"></datalist>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Phone No</label>
                                        <input type="text" class="form-control" name="ContactPerson2PhoneNo" id="ContactPerson2PhoneNo" value="<?php echo $ContactPerson2PhoneNo; ?>" placeholder="Phone No" onKeyPress="return onlyNumbers();" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Email ID </label>
                                        <input type="text" class="form-control" name="ContactPerson2EmailID" id="ContactPerson2EmailID" value="<?php echo $ContactPerson2EmailID; ?>" placeholder="Email ID" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            
                            <div class="row MoreContactPerson" style="display:none">
                                <div class="col-sm-4">
                                    <div>
                                        <label> Contact Person 3</label>
                                        <input type="text" class="form-control" name="ContactPerson3" id="ContactPerson3" value="<?php echo $ContactPerson3; ?>" placeholder="Contact Person 3" onKeyPress="return onlyAlphabetDot();" autocomplete="off" list="ContactPerson3List" oninput="PopulateContactPersonData('','ContactPerson3','ContactPerson3PhoneNo','ContactPerson3EmailID',<?php echo $EmployeeRecID; ?>)">
                                        <datalist id="ContactPerson3List"></datalist>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Phone No</label>
                                        <input type="text" class="form-control" name="ContactPerson3PhoneNo" id="ContactPerson3PhoneNo" value="<?php echo $ContactPerson3PhoneNo; ?>" placeholder="Phone No" onKeyPress="return onlyNumbers();" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Email ID </label>
                                        <input type="text" class="form-control" name="ContactPerson3EmailID" id="ContactPerson3EmailID" value="<?php echo $ContactPerson3EmailID; ?>" placeholder="Email ID" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            <div class="row">
                                <div class="form-group checkbox checkbox-info checkbox-square">
                                    <input type="checkbox" name="RetainCustContDetails" id="RetainCustContDetails" value="<?php echo $RetainCustContDetails;?>" <?php if($RetainCustContDetails==1){?> checked="checked"<?php }?> /><label class="control-label-sm" for="RetainCustContDetails">Retain Customer and Contact Details</label>
                                </div>
                            </div>
                            
                            <!--<div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4"></div>
                                
                                <div class="col-sm-1" style="margin-right:-4%;margin-bottom:-4%">
                                    <div>
                                        <div class="form-group checkbox checkbox-info checkbox-square">
                                            <input type="checkbox" name="RetainCustContDetails" id="RetainCustContDetails" value="<?php echo $RetainCustContDetails;?>" <?php if($RetainCustContDetails==1){?> checked="checked"<?php }?> /><label class="control-label-sm" for="RetainCustContDetails"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">Retain Customer and Contact Details </div>
                            </div>-->
                            
                            <div class="row">
                                <div class="col-md-2" style="padding-right:0%;">
                                  <legend style="padding:0%;margin-bottom:0%;color:#14aecd"><h5> Product Details  </h5></legend>
                                </div>
                                <div class="col-md-10" style="padding-left:0%;">
                                  <hr>
                                </div>
                            </div>
                            
                          
                            
                            <div class="row">
                                <div class="col-sm-4">
                                    <div>
                                        <label> Product Segment <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                        <select class="form-control" name="ProductSegment" id="ProductSegment" required oninvalid="toastr.error('Select Product Segment!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?> onchange="OnProductSegmentChange('',this.value);" >
                                        <option value="">SELECT</option>
                                        <?php 
                                        $SelectProdSegQry = $pdo->prepare("SELECT * FROM productsegment ORDER BY ProductSegment");
                                        $SelectProdSegQry->execute();
                                        $SelectProdSegQryDS = $SelectProdSegQry->fetchAll();
                                        foreach($SelectProdSegQryDS as $rowps)
                                        {
                                            $PSRecID            = $rowps['RecID'];
                                            $PSProductSegment   = $rowps['ProductSegment'];
                                        ?>
                                        <option value="<?php echo $PSRecID; ?>" <?php if($PSRecID==$ProductSegment){?> selected="selected"<?php }?>><?php echo $PSProductSegment; ?></option>
                                        <?php
                                        }
                                        ?>   
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div>
                                        <label> Product</label>
                                        <?php /*?><select class="form-control" name="Product" id="Product" >
                                        <option value="">SELECT</option><?php */?>
                                            
                                        <input type="text" class="form-control " name="Product" id="Product" autocomplete="off" value="<?php echo $Product;?>" list="ProductList" required oninvalid="toastr.error('Select Product!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?>>
                                        <datalist id="ProductList">
                                        <?php 
                                        /*$SelectProdQry = $pdo->prepare("SELECT * FROM product WHERE ProductSegmentRecID=:ProductSegmentRecID ORDER BY ProductName");
                                        $SelectProdQry->bindValue('ProductSegmentRecID',$ProductSegment);
                                        $SelectProdQry->execute();
                                        $SelectProdQryDS = $SelectProdQry->fetchAll();
                                        foreach($SelectProdQryDS as $rowp)
                                        {
                                            $PRecID         = $rowp['RecID'];
                                            $PProductName   = $rowp['ProductName'];
                                        ?>
                                        <option value="<?php echo $PRecID; ?>" <?php if($PRecID==$Product){?> selected="selected"<?php }?>><?php echo $PProductName; ?></option>
                                        <?php
                                        }*/
                                        ?>     
                                        <!--</select>-->
                                        </datalist>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group ">
                                        <label class="form-control-label" for="SampleProvidedC">Sample Provided </label>
                                        <div class="form-group checkbox checkbox-info checkbox-square">
                                            <input type="checkbox" name="SampleProvided" id="SampleProvided" <?php if($SampleProvided==1){?> checked="checked"<?php }?>/>
                                            <label class="control-label-sm" for="SampleProvided"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            
                            <div class="row">
                                <div class="col-sm-4">
                                    <div>
                                        <label> Remark </label>
                                        <textarea class="form-control" name="Remark" id="Remark" placeholder="Remark" onKeyPress="return NoSpecialCharValidation();" required oninvalid="toastr.error('Enter Remark!','',{'closeButton':'true'});" autocomplete="off"><?php echo $Remark; ?></textarea>
                                    </div>
                                </div>

                                <div class="col-sm-4">  
                                </div>

                                <div class="col-sm-4">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12" style="padding-top:2px;" align="center">
                                    <button type="button" class="btn btn-info btn-sm" name="Addbtn" id="Addbtn" value="Add" onclick="ModalSaveRecord('','',<?php echo $DRRecID; ?>)">Save</button>
                                </div>
                            </div>
                            
                            
                            
		                    
                        </div>
                        <!-------------------------------------Add Modal Body------------------------------>
						
					</div>
				</div>
		</div>
            </form>                
                         
			<br/>	
			
			
			
			
        <div class="col-md-12">
            <div class="form-group" >

                <table class="table table-striped table-bordered table-hover datatable" id="DRChilddatatable" cellpadding="0" cellspacing="0" style="display: block;overflow-x:auto;" >
                <thead>
                <tr>
                    <th width="5%" style="vertical-align:top">Sr No </th>
                    <th width="20%"  style="vertical-align:top">Customer - Department</th>
                    <th width="10%" style="vertical-align:top">Product Segment</th>
                    <th width="25%" style="vertical-align:top">Product</th>
                    <th width="10%"  style="vertical-align:top">Contact Person</th>
                    <th width="5%"  style="vertical-align:top;text-align:center ">Sample Provided</th>
                    <th width="10%" style="vertical-align:top">Remark</th>
                    <th width="6%"> </th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i=0;
                $SelectChildQry = $pdo->prepare("SELECT * FROM view_dr_ch WHERE DRHeaderRecID=:DRHeaderRecID ORDER BY CustomerName,ProductSegment,ProductName");
                $SelectChildQry->bindValue('DRHeaderRecID',$DRRecID);
                $SelectChildQry->execute();
                $SelectChildQryDS = $SelectChildQry->fetchAll();
                $Countchildrows = count($SelectChildQryDS);
                if($Countchildrows<=0)
                {
                ?>
                <tr>
                    <td colspan="8" id="Viewtd" style="text-align:left">No records found</td>
                </tr>
                <?php
                }
                else
                {
                    foreach($SelectChildQryDS as $childrow)
                    {
                        $DRChildRecID            = $childrow['DRChildRecID'];
                        $CustomerSegmentRecID    = $childrow['CustomerSegmentRecID'];
                        $CustomerSegment         = $childrow['CustomerSegment'];
                        $CustomerRecID           = $childrow['CustomerRecID'];
                        $CustomerName            = trim($childrow['CustomerName']);
                        $Customer                = $CustomerName;
                        $ProductSegmentRecID     = $childrow['ProductSegmentRecID'];
                        $ProductSegment          = $childrow['ProductSegment'];
                        $ProductRecID            = $childrow['ProductRecID'];
                        $ProductName             = trim($childrow['ProductName']);
                        $Department              = trim($childrow['Department']);
                        $PersonContacted1        = $childrow['PersonContacted1'];
                        $SampleProvided          = $childrow['SampleProvided'];
                        $Remark                  = trim($childrow['Remark']);


                        $ContactPerson1          = $childrow['PersonContacted1'];
                        $ContactPerson1PhoneNo   = $childrow['PersonContacted1PhoneNo'];
                        $ContactPerson1EmailID   = $childrow['PersonContacted1EmailID'];
                        $ContactPerson2          = $childrow['PersonContacted2'];
                        $ContactPerson2PhoneNo   = $childrow['PersonContacted2PhoneNo'];
                        $ContactPerson2EmailID   = $childrow['PersonContacted2EmailID'];
                        $ContactPerson3          = $childrow['PersonContacted3'];
                        $ContactPerson3PhoneNo   = $childrow['PersonContacted3PhoneNo'];
                        $ContactPerson3EmailID   = $childrow['PersonContacted3EmailID'];

                        $SampleProvidedTxt = 'No';
                        if($SampleProvided==1)
                        {
                            $SampleProvidedTxt = 'Yes';
                        }
                        
                        $DisplayMoreContPerE = 0;
                        if($ContactPerson2!='' || $ContactPerson3!='')
                        {
                           $DisplayMoreContPerE = 1; 
                        }
                        
                    
     
                    ?>
                    <tr>
                        <td id="Viewtd" style="text-align:center"><?php echo $i+1; ?></td>
                        <td id="Viewtd" style="text-align:left"><?php echo $CustomerName; ?> - <?php echo $Department; ?></td>
                        <td id="Viewtd" style="text-align:left"><?php echo $ProductSegment; ?></td>
                        <td id="Viewtd" style="text-align:left"><?php echo $ProductName; ?></td>
                        <td id="Viewtd" style="text-align:left"><?php echo $PersonContacted1; ?></td>
                        <td id="Viewtd" style="text-align:center"><?php echo $SampleProvidedTxt; ?></td>
                        <td id="Viewtd" style="text-align:left"><?php echo $Remark; ?></td>
                        <td id="Viewtd" style="vertical-align:middle">	

                            <?php if($Edit!=2){?>
                            <button type="button" name="DRChild[<?php echo $DRChildRecID;?>][editbutton]" id="<?php echo "editbutton".$i;?>"  value="Edit" class="btn btn-outline-primary btn-sm"   data-toggle="modal" data-target="<?php echo '#myEditModal'.$DRChildRecID;?>" data-placement="top" title="Edit" <?php if($Edit==2){?> disabled="disabled"<?php }?> >
                            <i class="fa fa-pencil " ></i>
                            </button>&nbsp;
                            <?php }
                            if($Edit==2)
                            {?>
                            <button type="button" name="DRChild[<?php echo $DRChildRecID;?>][viewbutton]" id="<?php echo "viewbutton".$i;?>"  value="View" class="btn btn-outline-warning btn-sm"   data-toggle="modal" data-target="<?php echo '#myEditModal'.$DRChildRecID;?>" data-placement="top" title="View" >
                            <i class="fa fa-eye " ></i>
                            </button> 
                            <?php }
                            ?>

                            <button type="button"  name="DRChild[<?php echo $DRChildRecID;?>][deletebutton]"  id="<?php echo "deletebutton".$i;?>"  value="Delete" style="display:inline;" onClick="DeleteConfirmBoxMsg(<?php echo $i;?>,<?php echo $DRChildRecID;?>,<?php echo $DRRecID;?>);" title="Delete" data-toggle="tooltip" <?php if($Edit==2){?>class="btn btn-outline-default btn-sm" disabled <?php }else{?> class="btn btn-outline-danger btn-sm" <?php } ?> >
                            <i class="fa fa-trash " ></i>
                            </button>

                            <!--***************************Edit Modal Start***************************-->
                            <form class="form-horizontal" role="form" id="formView" action="DailyReportChild.php?Edit=<?php echo $Edit;?>&DRRecID=<?php echo $DRRecID;?>" method="post">
                            <div class="modal fade myEditModalClass" id="<?php echo 'myEditModal'.$DRChildRecID?>" data-myattr="<?php echo $i; ?>" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
                                    <div class="modal-dialog modal-lg" role="document" >
                                        <div class="modal-content" style="min-height:760px; width:1100px;top: 0px;right: 100px;">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Products Marketed</h4>
                                                <button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="DRModalCloseFunct();" >
                                                    <span aria-hidden="true">X</span>
                                                </button>
                                            </div>

                            <!-------------------------------------Edit Modal Body------------------------------>
                            <div class="modal-body">
                                <div class="alert  alert-danger" id="<?php echo "editerrordiv".$i;?>" style="display:none"></div>
                                <div class="alert  alert-success" id="<?php echo "editsuccessdiv".$i;?>" style="display:none"></div>
                                <input type="hidden" name="DRChild[<?php echo $DisplayMoreContPer;?>][DisplayMoreContPer]" id="<?php echo "DisplayMoreContPer".$i;?>" value="<?php echo $DisplayMoreContPerE;?>">
                                
                                <div class="row">
                                    <div class="col-md-2" style="padding-right:0%;margin:0%;">
                                      <legend style="padding:0%;margin-bottom:0%;color:#14aecd"><h5> Customer Details</h5></legend>
                                    </div>
                                    <div class="col-md-10" style="padding-left:0%;">
                                      <hr>
                                    </div>
                                </div>
                                

                                <div class="row">
                                    <div class="col-sm-4">
                                        <div>
                                            <label> Customer Segment <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                            <select class="form-control"  name="DRChild[<?php echo $DRChildRecID;?>][CustomerSegment]" id="<?php echo "CustomerSegment".$i;?>" required onchange="OnCustomerSegmentChange(<?php echo $i;?>,this.value,<?php echo $EmployeeRecID; ?>);" oninvalid="toastr.error('Select Customer Segment!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?>  >
                                            <option value="">SELECT</option>
                                            <?php 
                                            $SelectCustSegTxt = "SELECT * FROM customer_segment 
                                                                    WHERE RecID IN (SELECT CustomerSegmentRecID FROM customer "; 
                                            if($vHCRegionRecID)$SelectCustSegTxt.=" WHERE RegionRecID=$vHCRegionRecID";
                                            if($vHCTerritoryRecID)$SelectCustSegTxt.=" AND TerritoryRecID=$vHCTerritoryRecID";
                                            if($vHCHeadquarterRecID)$SelectCustSegTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID";
                                            $SelectCustSegTxt.=" ) ORDER BY CustomerSegment";
                                            $SelectCustSegQry = $pdo->prepare($SelectCustSegTxt);
                                            $SelectCustSegQry->execute();
                                            $SelectCustSegQryDS = $SelectCustSegQry->fetchAll();
                                            foreach($SelectCustSegQryDS as $rowcs)
                                            {
                                                $CSRecID           = $rowcs['RecID'];
                                                $CSCustomerSegment = $rowcs['CustomerSegment'];
                                            ?>
                                            <option value="<?php echo $CSRecID; ?>" <?php if($CSRecID==$CustomerSegmentRecID){?> selected="selected"<?php }?>><?php echo $CSCustomerSegment; ?></option>
                                            <?php
                                            }
                                            ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Customer <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                            <?php /*?><select class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][Customer]" id="<?php echo "Customer".$i;?>" required oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?> ><?php if($CRecID==$CustomerRecID){?> selected="selected"<?php }?>
                                            <option value="">SELECT</option><?php */?>
                                                
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][Customer]" id="<?php echo "Customer".$i;?>" autocomplete="off" value="<?php echo $Customer;?>" list="<?php echo "CustomerList".$i;?>" required oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> oninput="OnCustomerChange(<?php echo $i; ?>,this.value,<?php echo $EmployeeRecID; ?>)">
                                            <datalist id="<?php echo "CustomerList".$i;?>">
                                            <?php 
                                            $SelectCustTxt = "SELECT DISTINCT CustomerName FROM customer 
                                                                    WHERE CustomerSegmentRecID=:CustomerSegmentRecID 
                                                                    AND Active=1 ";
                                            if($vHCRegionRecID)$SelectCustTxt.=" AND RegionRecID=$vHCRegionRecID";
                                            if($vHCTerritoryRecID)$SelectCustTxt.=" AND TerritoryRecID=$vHCTerritoryRecID";
                                            if($vHCHeadquarterRecID)$SelectCustTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID";
                                            $SelectCustTxt.=" ORDER BY CustomerName";
                                            $SelectCustQry = $pdo->prepare($SelectCustTxt);
                                            $SelectCustQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
                                            $SelectCustQry->execute();
                                            $SelectCustQryDS = $SelectCustQry->fetchAll();
                                            foreach($SelectCustQryDS as $rowc)
                                            {
                                                //$CRecID        = $rowc['RecID'];
                                                $CCustomerName = trim($rowc['CustomerName']);
                                            ?>
                                            <option value="<?php echo $CCustomerName; ?>" >
                                            <?php
                                            }
                                            ?>
                                            </datalist>
                                            <!--</select>-->
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Department <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][Department]" id="<?php echo "Department".$i;?>" value="<?php echo $Department; ?>" required oninvalid="toastr.error('Enter Department!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> onKeyPress="return NoSpecialCharValidation();" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-md-2" style="padding-right:0%;margin:0%;">
                                      <legend style="padding:0%;margin-bottom:0%;color:#14aecd"><h5> Contact Details</h5></legend>
                                    </div>
                                    <div class="col-md-10" style="padding-left:0%;">
                                      <hr>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4">
                                        <div>
                                            <label> Contact Person 1 <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson1]" id="<?php echo "ContactPerson1".$i;?>" value="<?php echo $ContactPerson1; ?>" required oninvalid="toastr.error('Enter Contact Person 1!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> placeholder="Contact Person 1" onkeypress="return onlyAlphabetDot();" autocomplete="off" list="<?php echo 'ContactPerson1List'.$i;?>" oninput="PopulateContactPersonData(<?php echo $i; ?>,'ContactPerson1','ContactPerson1PhoneNo','ContactPerson1EmailID',<?php echo $EmployeeRecID; ?>)">
                                            <datalist id="<?php echo 'ContactPerson1List'.$i;?>">
                                            <?php 
                                            $SelectConterTxt = "SELECT DISTINCT ContactPersonName 
                                                                    FROM customer_child cc 
                                                                    LEFT JOIN customer c ON c.RecID=cc.CustomerRecID
                                                                    WHERE c.CustomerSegmentRecID=:CustomerSegmentRecID AND c.Active=1 
                                                                    AND CustomerName=:CustomerName";
                                            if($vHCRegionRecID)$SelectConterTxt.=" AND RegionRecID=$vHCRegionRecID";
                                            if($vHCTerritoryRecID)$SelectConterTxt.=" AND TerritoryRecID=$vHCTerritoryRecID";
                                            if($vHCHeadquarterRecID)$SelectConterTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID";
                                            $SelectConterTxt.=" ORDER BY ContactPersonName";
                                            $SelectContPerQry = $pdo->prepare($SelectConterTxt);
                                            $SelectContPerQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
                                            $SelectContPerQry->bindValue('CustomerName',$Customer);
                                            $SelectContPerQry->execute();
                                            $SelectContPerQryDS = $SelectContPerQry->fetchAll();
                                            foreach($SelectContPerQryDS as $rowc)
                                            {
                                                $CContactPersonName1 = trim($rowc['ContactPersonName']);
                                            ?>
                                            <option value="<?php echo $CContactPersonName1; ?>" >
                                            <?php
                                            }
                                            ?>
                                            </datalist>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Phone No <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson1PhoneNo]" id="<?php echo "ContactPerson1PhoneNo".$i;?>" value="<?php echo $ContactPerson1PhoneNo; ?>" required oninvalid="toastr.error('Enter Phone No!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> placeholder="Phone No" onKeyPress="return onlyNumbers();" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div>
                                            <label> Email ID <?php if($Edit!=2){?><font style="color:#FF0000"></font><?php }?></label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson1EmailID]" id="<?php echo "ContactPerson1EmailID".$i;?>" value="<?php echo $ContactPerson1EmailID; ?>" oninvalid="toastr.error('Enter Email ID!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?> placeholder="Email ID" autocomplete="off">
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-1">
                                        <div style="margin-top:45%">
                                            <button type="button" name="DRChild[<?php echo $DRChildRecID;?>][ShowContactPerson]" id="<?php echo 'ShowContactPerson'.$i;?>" class=" btn btn-outline-primary btn-sm" onclick="ShowHideContPersonFunc(<?php echo $i; ?>,1,'manual')" <?php if($Edit==2){?> disabled="disabled"<?php }?>><i class="fa fa-chevron-down" ></i></button>
                                            <button type="button" name="DRChild[<?php echo $DRChildRecID;?>][HideContactPerson]" id="<?php echo 'HideContactPerson'.$i;?>" class=" btn btn-outline-primary btn-sm" onclick="ShowHideContPersonFunc(<?php echo $i; ?>,0,'manual')" <?php if($Edit==2){?> disabled="disabled"<?php }?>><i class="fa fa-chevron-up"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row MoreContactPerson" style="display:none">
                                    <div class="col-sm-4">
                                        <div>
                                            <label> Contact Person 2</label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson2]" id="<?php echo "ContactPerson2".$i;?>" value="<?php echo $ContactPerson2; ?>" placeholder="Contact Person 2" onKeyPress="return onlyAlphabetDot();" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?> list="<?php echo 'ContactPerson2List'.$i;?>" oninput="PopulateContactPersonData(<?php echo $i; ?>,'ContactPerson2','ContactPerson2PhoneNo','ContactPerson2EmailID',<?php echo $EmployeeRecID; ?>)">
                                            <datalist id="<?php echo 'ContactPerson2List'.$i;?>">
                                            <?php 
                                            $SelectConterTxt = "SELECT DISTINCT ContactPersonName 
                                                                    FROM customer_child cc 
                                                                    LEFT JOIN customer c ON c.RecID=cc.CustomerRecID
                                                                    WHERE c.CustomerSegmentRecID=:CustomerSegmentRecID AND c.Active=1 
                                                                    AND CustomerName=:CustomerName";
                                            if($vHCRegionRecID)$SelectConterTxt.=" AND RegionRecID=$vHCRegionRecID";
                                            if($vHCTerritoryRecID)$SelectConterTxt.=" AND TerritoryRecID=$vHCTerritoryRecID";
                                            if($vHCHeadquarterRecID)$SelectConterTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID";
                                            $SelectConterTxt.=" ORDER BY ContactPersonName";
                                            $SelectContPerQry = $pdo->prepare($SelectConterTxt);
                                            $SelectContPerQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
                                            $SelectContPerQry->bindValue('CustomerName',$Customer);
                                            $SelectContPerQry->execute();
                                            $SelectContPerQryDS = $SelectContPerQry->fetchAll();
                                            foreach($SelectContPerQryDS as $rowc)
                                            {
                                                $CContactPersonName2 = trim($rowc['ContactPersonName']);
                                            ?>
                                            <option value="<?php echo $CContactPersonName2; ?>" >
                                            <?php
                                            }
                                            ?>
                                            </datalist>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Phone No</label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson2PhoneNo]" id="<?php echo "ContactPerson2PhoneNo".$i;?>" value="<?php echo $ContactPerson2PhoneNo; ?>" placeholder="Phone No" onKeyPress="return onlyNumbers();" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?>>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Email ID </label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson2EmailID]" id="<?php echo "ContactPerson2EmailID".$i;?>" value="<?php echo $ContactPerson2EmailID; ?>" placeholder="Email ID" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?>>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row MoreContactPerson" style="display:none">
                                    <div class="col-sm-4">
                                        <div>
                                            <label> Contact Person 3</label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson3]" id="<?php echo "ContactPerson3".$i;?>" value="<?php echo $ContactPerson3; ?>" placeholder="Contact Person 3" onKeyPress="return onlyAlphabetDot();" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?> list="<?php echo "ContactPerson3List".$i;?>" oninput="PopulateContactPersonData(<?php echo $i; ?>,'ContactPerson3','ContactPerson3PhoneNo','ContactPerson3EmailID',<?php echo $EmployeeRecID; ?>)">
                                            <datalist id="<?php echo "ContactPerson3List".$i;?>">
                                            <?php 
                                            $SelectConterTxt = "SELECT DISTINCT ContactPersonName 
                                                                    FROM customer_child cc 
                                                                    LEFT JOIN customer c ON c.RecID=cc.CustomerRecID
                                                                    WHERE c.CustomerSegmentRecID=:CustomerSegmentRecID AND c.Active=1 
                                                                    AND CustomerName=:CustomerName";
                                            if($vHCRegionRecID)$SelectConterTxt.=" AND RegionRecID=$vHCRegionRecID";
                                            if($vHCTerritoryRecID)$SelectConterTxt.=" AND TerritoryRecID=$vHCTerritoryRecID";
                                            if($vHCHeadquarterRecID)$SelectConterTxt.=" AND RegionTerritoryHQRecID=$vHCHeadquarterRecID";
                                            $SelectConterTxt.=" ORDER BY ContactPersonName";
                                            $SelectContPerQry = $pdo->prepare($SelectConterTxt);
                                            $SelectContPerQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
                                            $SelectContPerQry->bindValue('CustomerName',$Customer);
                                            $SelectContPerQry->execute();
                                            $SelectContPerQryDS = $SelectContPerQry->fetchAll();
                                            foreach($SelectContPerQryDS as $rowc)
                                            {
                                                $CContactPersonName3 = trim($rowc['ContactPersonName']);
                                            ?>
                                            <option value="<?php echo $CContactPersonName3; ?>" >
                                            <?php
                                            }
                                            ?>
                                            </datalist>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Phone No</label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson3PhoneNo]" id="<?php echo "ContactPerson3PhoneNo".$i;?>" value="<?php echo $ContactPerson3PhoneNo; ?>" placeholder="Phone No" onKeyPress="return onlyNumbers();" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?>>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Email ID </label>
                                            <input type="text" class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ContactPerson3EmailID]" id="<?php echo "ContactPerson3EmailID".$i;?>" value="<?php echo $ContactPerson3EmailID; ?>" placeholder="Email ID" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?>>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-md-2" style="padding-right:0%;margin:0%;">
                                      <legend style="padding:0%;margin-bottom:0%;color:#14aecd"><h5> Product Details</h5></legend>
                                    </div>
                                    <div class="col-md-10" style="padding-left:0%;">
                                      <hr>
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-sm-4">
                                        <div>
                                            <label> Product Segment <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
                                            <select class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][ProductSegment]" id="<?php echo "ProductSegment".$i;?>" required oninvalid="toastr.error('Select Product Segment!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?> onchange="OnProductSegmentChange(<?php echo $i;?>,this.value);" >
                                            <option value="">SELECT</option>
                                            <?php 
                                            $SelectProdSegQry = $pdo->prepare("SELECT * FROM productsegment ORDER BY ProductSegment");
                                            $SelectProdSegQry->execute();
                                            $SelectProdSegQryDS = $SelectProdSegQry->fetchAll();
                                            foreach($SelectProdSegQryDS as $rowps)
                                            {
                                                $PSRecID            = $rowps['RecID'];
                                                $PSProductSegment   = $rowps['ProductSegment'];
                                            ?>
                                            <option value="<?php echo $PSRecID; ?>" <?php if($PSRecID==$ProductSegmentRecID){?> selected="selected"<?php }?>><?php echo $PSProductSegment; ?></option>
                                            <?php
                                            }
                                            ?>   
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div>
                                            <label> Product</label>
                                            <?php /*?><select class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][Product]" id="<?php echo "Product".$i;?>" <?php if($Edit==2){?> disabled="disabled"<?php }?>><?php if($PRecID==$ProductRecID){?> selected="selected"<?php }?>
                                            <option value="">SELECT</option><?php */?>
                                                
                                            <input type="text" class="form-control " name="DRChild[<?php echo $DRChildRecID;?>][Product]" id="<?php echo "Product".$i;?>" autocomplete="off" value="<?php echo $ProductName;?>" list="<?php echo "ProductList".$i;?>" required oninvalid="toastr.error('Select Product!','',{'closeButton':'true'});" <?php if($Edit==2){?> readonly="readonly"<?php }?>>
                                            <datalist id="<?php echo "ProductList".$i;?>">
                                            <?php 
                                            $SelectProdQry = $pdo->prepare("SELECT * FROM product WHERE ProductSegmentRecID=:ProductSegmentRecID ORDER BY ProductName");
                                            $SelectProdQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
                                            $SelectProdQry->execute();
                                            $SelectProdQryDS = $SelectProdQry->fetchAll();
                                            foreach($SelectProdQryDS as $rowp)
                                            {
                                                $PRecID         = $rowp['RecID'];
                                                $PProductName   = $rowp['ProductName'];
                                            ?>
                                            <option value="<?php echo $PProductName; ?>" >
                                            <?php
                                            }
                                            ?>     
                                            <!--</select>-->
                                            </datalist>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group ">
                                            <label class="form-control-label" for="SampleProvidedC">Sample Provided </label>
                                            <div class="form-group checkbox checkbox-info checkbox-square">
                                                <input type="checkbox" name="DRChild[<?php echo $DRChildRecID;?>][SampleProvided]" id="<?php echo "SampleProvided".$i;?>" <?php if($SampleProvided==1){?> checked="checked"<?php }?> value="<?php echo $SampleProvided;?>" <?php if($Edit==2){?> disabled="disabled"<?php }?>/>
                                                <label class="control-label-sm" for="<?php echo "SampleProvided".$i;?>"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-sm-4">
                                        <div>
                                            <label> Remark </label>
                                            <textarea class="form-control" name="DRChild[<?php echo $DRChildRecID;?>][Remark]" id="<?php echo "Remark".$i;?>" placeholder="Remark" onKeyPress="return NoSpecialCharValidation();" required oninvalid="toastr.error('Enter Remark!','',{'closeButton':'true'});" autocomplete="off" <?php if($Edit==2){?> readonly="readonly"<?php }?> ><?php echo $Remark; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">  
                                    </div>

                                    <div class="col-sm-4">
                                    </div>
                                </div>
                                <?php
                                if($Edit!=2)
                                {
                                ?>
                                <div class="row">
                                    <div class="col-md-12" style="padding-top:15px;" align="center">

                                        <input type="button"  name="DRChild[<?php echo $DRChildRecID;?>][updatebtn]" id="<?php echo "updatebtn".$i;?>" value="Save" class="btn btn-primary btn-sm" onClick="ModalSaveRecord(<?php echo $i;?>,<?php echo $DRChildRecID;?>,<?php echo $DRRecID;?>);" />
                                    </div>

                                </div>
                                <?php 
                                }
                                else
                                {
                                ?>
                                <div class="row">
                                    <div class="col-md-12" style="padding-top:15px;" align="center">

                                        <input type="button"  name="DRChild[<?php echo $DRChildRecID;?>][okbtn]" id="<?php echo "okbtn".$i;?>" value="OK" class="btn btn-primary btn-sm" onClick="DRModalCloseFunct()" />
                                    </div>

                                </div>
                                <?php
                                }
                                ?>
                            
                                
                            </div>
                            <!-------------------------------------Edit Modal Body------------------------------>

                        </div>
                    </div>
                  </div>
                </form> 
                <!--*******************************Edit Modal End******************************-->
                        </td>
                    </tr>
                <?php 
                
                    //onClick="PopulateTextFields
                $i++;
                }//foreach close
                }//else close
                ?>
                </tbody>
                </table>
                </div>
        </div>
							

                    <div>&nbsp;</div>	

                    <div class="form-group" align="center">

                    <button type="button" class="btn btn-secondary" name="Back" id="Back" onClick="location.href='DailyReportNewEdit.php?DRRecID=<?php echo $DRRecID ?>&Edit=<?php echo $Edit?>'"> Back</button>
                        &nbsp;
                    </div>

                </div>
						
	
						
				</div>
			</div>
			<!--</form>-->
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
<script>
    

    
$(function(){
 $('.datatable').dataTable({
     scrollY:        "362px",
     scrollX:        true,
     scrollCollapse: true,
     destroy:true,
     processing: true,
     "order": false,
    "sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
    renderer: 'bootstrap',
	"select": {style: 'single'},
     columns: [
                    {class: "Viewtd resultstdcenter" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
                    {class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdcenter" ,"orderable": false}
					
				  ],
     paging: true,
		"language": { "emptyTable":  "No data available in table" },
		responsive: false;
  });
});
    
    

</script>
<script type="text/javascript" src="../../js/custom/DailyReport.js"></script>