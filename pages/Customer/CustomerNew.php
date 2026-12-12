<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$CustomerRecID		= $_GET['CustomerRecID'];


if($CustomerMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$CustomerName = $RegionRecID = $TerritoryRecID = $RegionTerritoryHQRecID = $Active =$CustomerSegmentRecID=$CustomerSubSegmentRecID= $StateRecID=$DistrictRecID= '';
$valid=0;

$SelectEmpDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										
										WHERE u.RecID=$LoggedInUser");
$SelectEmpDetailNew->execute();
$SelectEmpDetailNewDS		= $SelectEmpDetailNew->fetch();
$DesignationRecID		= $SelectEmpDetailNewDS['DesignationRecID'];
$Designation			= $SelectEmpDetailNewDS['Designation'];
$RegionApplicable		= $SelectEmpDetailNewDS['RegionApplicable'];
$TerritoryApplicable	= $SelectEmpDetailNewDS['TerritoryApplicable'];
$HeadquarterApplicable	= $SelectEmpDetailNewDS['HeadquarterApplicable'];
$TerritoryName			= $SelectEmpDetailNewDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectEmpDetailNewDS['RegionTerritoryHQName'];
$RegionRecID			= $SelectEmpDetailNewDS['RegionRecID'];
$TerritoryRecID			= $SelectEmpDetailNewDS['TerritoryRecID'];
$HeadquarterRecID		= $SelectEmpDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectEmpDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectEmpDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectEmpDetailNewDS['RegionName'];

if($CustomerRecID !='')
{
	$SelectCustomer	= $pdo->prepare("SELECT * FROM customer WHERE RecID=:CustomerRecID");
	$SelectCustomer->bindValue('CustomerRecID',$CustomerRecID);
	$SelectCustomer->execute();
	$SelectCustomerDS			= $SelectCustomer->fetch();
	$CustomerName				= $SelectCustomerDS['CustomerName'];
	$RegionRecID				= $SelectCustomerDS['RegionRecID'];
	$TerritoryRecID				= $SelectCustomerDS['TerritoryRecID'];
	$HeadquarterRecID			= $SelectCustomerDS['RegionTerritoryHQRecID'];
	$Active						= $SelectCustomerDS['Active'];
	$CustomerSegmentRecID		= $SelectCustomerDS['CustomerSegmentRecID'];
	$CustomerSubSegmentRecID	= $SelectCustomerDS['CustomerSubSegmentRecID'];
	$StateRecID					= $SelectCustomerDS['StateRecID'];
	$DistrictRecID				= $SelectCustomerDS['DistrictRecID'];
}

if(isset($_POST['save']))
{	
	$RegionApplicable		=$_POST['RegionApplicable'];
	$TerritoryApplicable	=$_POST['TerritoryApplicable'];
	$HeadquarterApplicable	=$_POST['HeadquarterApplicable'];
	
	$CustomerName 			= trim($_POST['CustomerName']);
	
	if($RegionApplicable!=1)
	{
		$RegionRecID 			= trim($_POST['RegionRecID']);
	}
	else
	{
		$RegionRecID			= $_POST['LoggedINRegionRecID'];
	}
	
	if($TerritoryApplicable!=1)
	{
		$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	}
	else
	{
		$TerritoryRecID				= $_POST['LoggedINTerritoryRecID'];
	}
	
	if($HeadquarterApplicable!=1)
	{
		$RegionTerritoryHQRecID = trim($_POST['RegionTerritoryHQRecID']);
	}
	else
	{
		$RegionTerritoryHQRecID		= $_POST['LoggedINHeadquarterRecID'];
	}
	
	$StateRecID				= trim($_POST['StateRecID']);
	$DistrictRecID			= trim($_POST['DistrictRecID']);
	
	$CustomerSegmentRecID	= trim($_POST['CustomerSegmentRecID']);
	$CustomerSubSegmentRecID= trim($_POST['CustomerSubSegmentRecID']);
	
	if($CustomerRecID!='')
	{
		if(isset($_POST['Active']))
		{
			$Active = 1;
		}
		else
		{
			$Active = 0;
		}
	}

	if($CustomerName=='')
	{
		$Error = "Enter Name";
		$valid=0;
	}
	else if($RegionRecID=='')
	{
		$Error = "Select Region";
		$valid=0;
	}
	else if($TerritoryRecID=='')
	{
		$Error = "Select Territory";
		$valid=0;
	}
	else if($StateRecID=='')
	{
		$Error = "Select State";
		$valid=0;
	}
	else if($DistrictRecID=='')
	{
		$Error = "Select District";
		$valid=0;
	}
	else if($RegionTerritoryHQRecID=='')
	{
		$Error = "Select Headquarter";
		$valid=0;
	}
	else if($CustomerSegmentRecID=='')
	{
		$Error = "Select Customer Segment";
		$valid=0;
	}
	
	else
	{
		//Check  uniqueness
		if($CustomerRecID=='')
		{
			$UniquenessCheckRecID = -1;
		}
		else
		{
			$UniquenessCheckRecID = $CustomerRecID;
		}	
		
		$UniquenessCheck = $pdo->prepare("SELECT COUNT(*) AS CountRow FROM customer WHERE CustomerName=:CustomerName AND RegionRecID=:RegionRecID 
												AND TerritoryRecID=:TerritoryRecID AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID
												AND RecID!=:RecID");	
		$UniquenessCheck->bindValue('CustomerName',$CustomerName);
		$UniquenessCheck->bindValue('RegionRecID',$RegionRecID);
		$UniquenessCheck->bindValue('TerritoryRecID',$TerritoryRecID);
		$UniquenessCheck->bindValue('RegionTerritoryHQRecID',$RegionTerritoryHQRecID);
		$UniquenessCheck->bindValue('RecID',$UniquenessCheckRecID);
		$UniquenessCheck->execute();
		$UniquenessCheckDS 	= $UniquenessCheck->fetch();
		$CountRow 			= $UniquenessCheckDS['CountRow'];
		
		if($CountRow>0)
		{
			$Error = "Name already present in selected Headquarter";
			$valid=0;
		}
		else
		{
			if($CustomerRecID=='')//Insert
			{
				$Active = 1;
				
				$insert_query="INSERT INTO customer(CustomerName,RegionRecID,TerritoryRecID,RegionTerritoryHQRecID,CustomerSegmentRecID,CustomerSubSegmentRecID,StateRecID,DistrictRecID,Active) 
									VALUES(:CustomerName,:RegionRecID,:TerritoryRecID,:RegionTerritoryHQRecID,:CustomerSegmentRecID,:CustomerSubSegmentRecID,:StateRecID,:DistrictRecID,:Active)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('CustomerName', $CustomerName);
				$iq->bindValue('RegionRecID', $RegionRecID);
				$iq->bindValue('TerritoryRecID', $TerritoryRecID);
				$iq->bindValue('RegionTerritoryHQRecID', $RegionTerritoryHQRecID);
				$iq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
				$iq->bindValue('CustomerSubSegmentRecID', $CustomerSubSegmentRecID);
				$iq->bindValue('StateRecID', $StateRecID);
				$iq->bindValue('DistrictRecID', $DistrictRecID);
				$iq->bindValue('Active', $Active);
				$iq->execute();
				
				$CustomerRecID = $pdo->lastInsertId();
				$Error = '';
			}
			else if($CustomerRecID!='')//Update
			{
				$update_query="UPDATE customer set CustomerName=:CustomerName,RegionRecID=:RegionRecID,
									TerritoryRecID=:TerritoryRecID,RegionTerritoryHQRecID=:RegionTerritoryHQRecID,CustomerSegmentRecID=:CustomerSegmentRecID,
									CustomerSubSegmentRecID=:CustomerSubSegmentRecID,Active=:Active ,StateRecID=:StateRecID,DistrictRecID=:DistrictRecID
									WHERE RecID=:CustomerRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('CustomerRecID', $CustomerRecID);	
				$uq->bindValue('CustomerName', $CustomerName);
				$uq->bindValue('RegionRecID', $RegionRecID);
				$uq->bindValue('TerritoryRecID', $TerritoryRecID);
				$uq->bindValue('RegionTerritoryHQRecID', $RegionTerritoryHQRecID);
				$uq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
				$uq->bindValue('CustomerSubSegmentRecID', $CustomerSubSegmentRecID);
				$uq->bindValue('Active', $Active);
				$uq->bindValue('StateRecID', $StateRecID);
				$uq->bindValue('DistrictRecID', $DistrictRecID);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
            {
                header("Location:CustomerChild.php?Edit=$Edit&CustomerRecID=$CustomerRecID");
            }
            else
            {
                echo "<script>window.location.href='CustomerChild.php?Edit=$Edit&CustomerRecID=$CustomerRecID';</script>";
            }		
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
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../Customer/CustomerView.php">Customer</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-user"></i><strong class="h5"> Customer </strong>
				<div class="card-actions">
					<button onClick="window.location='../Customer/CustomerView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="CustomerNewForm" method="post" action="CustomerNew.php?Edit=<?php echo $Edit;?>&CustomerRecID=<?php echo $CustomerRecID; ?>" enctype="multipart/form-data">
			
			<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
			<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
			<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
			
			<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
			<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
			<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $HeadquarterRecID; ?>" />
									
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							<div class="form-group ">
								<label class="form-control-label" for="CustomerName">Name <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="CustomerName" name="CustomerName" placeholder="Name" value="<?php echo $CustomerName;?>"   required  oninvalid="toastr.error('Enter Name!','',{'closeButton':'true'});" onKeyPress="return checkAlphaSpecialCharComma();" > <!--onKeyPress="return checkAlphaSpecialChar();"-->
							</div>
							
							<div class="form-group" id="RegionDiv">
								<label class="form-control-label" for="RegionRecID">Region <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionRecID" id="RegionRecID" required oninvalid="toastr.error('Select Region!','',{'closeButton':'true'});">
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
							
							<div class="form-group" id="RegionTextDiv" style="display:none;" >
							<label class="control-label-sm" for="RegionTextDiv"> Region :</label>
								<input type="text" class="form-control form-control" id="RegionText" name="RegionText" 
								placeholder="Region"  readonly="readonly" value="<?php echo $RegionName;?>"
								 >	
							</div>
													
							<div class="form-group" id="TerritoryDiv">
								<label class="form-control-label" for="TerritoryName">Territory <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="TerritoryRecID" id="TerritoryRecID" required oninvalid="toastr.error('Select Territory!','',{'closeButton':'true'});">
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
								<input type="text" class="form-control form-control" id="TerritoryText" name="TerritoryText"
								placeholder="Territory" readonly="readonly" value="<?php echo $TerritoryName;?>"
								 >	
							</div>
													
							<div class="form-group" id="HeadquarterDiv">
								<label class="form-control-label" for="RegionTerritoryHQRecID">Headquarter <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" required oninvalid="toastr.error('Select Headquarter!','',{'closeButton':'true'});">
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
								placeholder="Headquarter" readonly="readonly" value="<?php echo $RegionTerritoryHQName;?>" >	
							</div>
							
							
							<div class="form-group" id="StateDiv">
								<label class="form-control-label" for="StateRecID">State <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="StateRecID" id="StateRecID" required oninvalid="toastr.error('Select State!','',{'closeButton':'true'});">
								<option value="">SELECT</option>
								<?php
								$SelectStateQry = $pdo->prepare("SELECT * FROM state ORDER BY StateName");
								$SelectStateQry->execute();
								$SelectStateQryDS = $SelectStateQry->fetchAll();
								foreach($SelectStateQryDS as $rrow)
								{
									$SRecID			= $rrow['RecID'];
									$SStateName	= $rrow['StateName'];
								?>
								<option value="<?php echo $SRecID;?>" <?php if($SRecID==$StateRecID){?> selected="selected"<?php }?>><?php echo $SStateName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group" id="DistrictDiv">
								<label class="form-control-label" for="DistrictName">District <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="DistrictRecID" id="DistrictRecID" required oninvalid="toastr.error('Select District!','',{'closeButton':'true'});">
								<option value="">SELECT</option>
								<?php
								$SelectDistrictQry = $pdo->prepare("SELECT * FROM district 
																		WHERE StateRecID=:StateRecID
																		ORDER BY DistrictName");
								$SelectDistrictQry->bindValue('StateRecID',$StateRecID);
								$SelectDistrictQry->execute();
								$SelectDistrictQryDS = $SelectDistrictQry->fetchAll();
								foreach($SelectDistrictQryDS as $rrow)
								{
									$DRecID			= $rrow['RecID'];
									$DDistrictName	= $rrow['DistrictName'];
								?>
								<option value="<?php echo $DRecID;?>" <?php if($DRecID==$DistrictRecID){?> selected="selected"<?php }?>><?php echo $DDistrictName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group ">
								<label class="form-control-label" for="CustomerSegmentRecID">Customer Segment<font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="CustomerSegmentRecID" id="CustomerSegmentRecID" required oninvalid="toastr.error('Select Customer Segment!','',{'closeButton':'true'});">
								<option value="">SELECT</option>
								<?php
								$SelectCSQry = $pdo->prepare("SELECT * FROM customer_segment 
																WHERE RecID!=-1
																ORDER BY CustomerSegment");

								$SelectCSQry->execute();
								$SelectCSQryDS = $SelectCSQry->fetchAll();
								foreach($SelectCSQryDS as $csrow)
								{
									$CSRecID			= $csrow['RecID'];
									$CSCustomerSegment	= $csrow['CustomerSegment'];
								?>
								<option value="<?php echo $CSRecID;?>" <?php if($CSRecID==$CustomerSegmentRecID){?> selected="selected"<?php }?>><?php echo $CSCustomerSegment;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group ">
								<label class="form-control-label" for="CustomerSubSegmentRecID">Customer Sub Segment</label>
								<select class="form-control form-control" name="CustomerSubSegmentRecID" id="CustomerSubSegmentRecID" >
								<option value="">SELECT</option>
								<?php
								$SelectCSTxt = "SELECT * FROM customer_sub_segment 
																WHERE RecID!=-1 ";
								if($Edit!='')
								{
									$SelectCSTxt.=" AND CustomerSegmentRecID=:CustomerSegmentRecID ";
								}
								$SelectCSTxt.=" ORDER BY CustomerSubSegmentName";
								$SelectCSQry=$pdo->prepare($SelectCSTxt);
								if($Edit!='')
								{
									$SelectCSQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
								}
								$SelectCSQry->execute();
								$SelectCSQryDS = $SelectCSQry->fetchAll();
								foreach($SelectCSQryDS as $csrow)
								{
									$CSSRecID			= $csrow['RecID'];
									$CSCustomerSubSegment	= $csrow['CustomerSubSegmentName'];
								?>
								<option value="<?php echo $CSSRecID;?>" <?php if($CSSRecID==$CustomerSubSegmentRecID){?> selected="selected"<?php }?>><?php echo $CSCustomerSubSegment;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<?php
							if($CustomerRecID!='')
							{
							?>
							<div class="form-group ">
								<label class="form-control-label" for="ActiveC">Active </label>
								<div class="form-group checkbox checkbox-info checkbox-square">
									<input type="checkbox" name="Active" id="Active" value="<?php echo $Active;?>" <?php if($Active==1){?> checked="checked"<?php }?> /><label class="control-label-sm" for="Active"></label>
								</div>
							</div>
							<?php
							}
							?>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> > Next >>
								</button>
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

<script type="text/javascript" src="../../js/custom/Customer.js"></script>
