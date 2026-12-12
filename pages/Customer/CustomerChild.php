<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= $ErrorEdit = $ErrKey = '';
$Edit				= $_GET['Edit'];
$CustomerRecID		= $_GET['CustomerRecID'];


if($CustomerMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$AContactPersonName = $APhoneNo = $AEmailID = '';
$valid=0;

$SelectCustomer	= $pdo->prepare("SELECT CustomerName, CustomerSegment
                                        FROM customer c
                                        LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID
                                        WHERE c.RecID=:CustomerRecID");
$SelectCustomer->bindValue('CustomerRecID',$CustomerRecID);
$SelectCustomer->execute();
$SelectCustomerDS			= $SelectCustomer->fetch();
$CustomerName				= $SelectCustomerDS['CustomerName'];
$CustomerSegment		    = $SelectCustomerDS['CustomerSegment'];


$regexEmail ="/^[-a-z0-9~!$%^&*_=+}{\'?]+(\.[-a-z0-9~!$%^&*_=+}{\'?]+)*@([a-z0-9_][-a-z0-9_]*(\.[-a-z0-9_]+)*\.(aero|arpa|biz|com|coop|edu|gov|in|info|int|mil|museum|name|net|org|pro|travel|mobi|[a-z][a-z])|([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}))(:[0-9]{1,5})?$/i";
  

if(isset($_POST['AddBtn']))
{
	$AContactPersonName     = trim($_POST['ContactPersonName']);
    $APhoneNo               = trim($_POST['PhoneNo']);
    $AEmailID               = trim($_POST['EmailID']);
	
	if($AContactPersonName=='')
	{
		$Error = 'Enter Contact Person Name';
	}
    else if($APhoneNo=='')
	{
		$Error = 'Enter Phone No';
	}
    else if(strlen($APhoneNo)<7)
	{
		$Error = 'Enter valid Phone No';
	}
    else if(($AEmailID!='') && (!preg_match($regexEmail,$AEmailID)))
	{
		$Error = 'Enter valid Email ID';
	}
	else
	{
        //Check uniqueness
		$UniquenessCheck	= checkDouubleDuplicate('customer_child','CustomerRecID','ContactPersonName',$CustomerRecID,$AContactPersonName,'RecID',-1);
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Contact Person Name already present";
			$valid=0;
		}
		else
		{
            $InsertQry = $pdo->prepare("INSERT INTO customer_child(CustomerRecID,ContactPersonName,PhoneNo,EmailID) 
                                            VALUES(:CustomerRecID,:ContactPersonName,:PhoneNo,:EmailID)");
            $InsertQry->bindValue('CustomerRecID',$CustomerRecID);
            $InsertQry->bindValue('ContactPersonName',$AContactPersonName);
            $InsertQry->bindValue('PhoneNo',$APhoneNo);
            $InsertQry->bindValue('EmailID',$AEmailID);
            $InsertQry->execute();
            $ARegionTerritoryHQName = '';

            header("Location:CustomerChild.php?Edit=$Edit&CustomerRecID=$CustomerRecID");
        }
	}
}


if(isset($_POST['Contact']))
{
	$ContactArr = $_POST['Contact'];
	
	if($ContactArr!='')
	{
		foreach($ContactArr as $key=>$obj)
		{
			if(isset($obj['DeleteBtn']))
			{
                $DeleteHQ = $pdo->prepare("DELETE FROM customer_child WHERE RecID=:RecID");
                $DeleteHQ->bindValue('RecID',$key);
                $DeleteHQ->execute();
			}
			else if(isset($obj['SaveBtn'])) 
			{
				$ContactPersonName  = $obj['ContactPersonName'];
                $PhoneNo            = $obj['PhoneNo'];
                $EmailID            = $obj['EmailID'];
	
				if($ContactPersonName=='')
				{
					$ErrorEdit = 'Enter Contact Person Name';
                    $ErrKey = $key;
				}
                else if($PhoneNo=='')
                {
                    $ErrorEdit = 'Enter Phone No';
                    $ErrKey = $key;
                }
                else if(strlen($PhoneNo)<7)
                {
                    $ErrorEdit = 'Enter valid Phone No';
                    $ErrKey = $key;
                }
                else if(($EmailID!='') && (!preg_match($regexEmail,$EmailID)))
                {
                    $ErrorEdit = 'Enter valid Email ID';
                    $ErrKey = $key;
                }
				else
				{
					//Check uniqueness
					$UniquenessCheck= checkDouubleDuplicate('customer_child','CustomerRecID','ContactPersonName',$CustomerRecID,$ContactPersonName,'RecID',$key);
					
					if($UniquenessCheck==TRUE)
					{
						$ErrorEdit = "Contact Person Name already present";
                        $ErrKey = $key;
						$valid=0;
					}
					else
					{
						$UpdateQry = $pdo->prepare("UPDATE customer_child SET ContactPersonName=:ContactPersonName,PhoneNo=:PhoneNo,EmailID=:EmailID
														WHERE RecID=:RecID");
						$UpdateQry->bindValue('RecID',$key);
						$UpdateQry->bindValue('ContactPersonName',$ContactPersonName);
                        $UpdateQry->bindValue('PhoneNo',$PhoneNo);
                        $UpdateQry->bindValue('EmailID',$EmailID);
						$UpdateQry->execute();

						header("Location:CustomerChild.php?Edit=$Edit&CustomerRecID=$CustomerRecID");
					}
				}
			}
		}
	}
}

//Count Total child records
$SelectTotalHQQry = $pdo->prepare("SELECT * FROM customer_child WHERE CustomerRecID=:CustomerRecID");
$SelectTotalHQQry->bindValue('CustomerRecID',$CustomerRecID);
$SelectTotalHQQry->execute();
$TotalHQ = $SelectTotalHQQry->rowCount();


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
					
					</button>
				</div>
			</div>
			
			
			<form id="CustomerNewForm" method="post" action="CustomerChild.php?Edit=<?php echo $Edit;?>&CustomerRecID=<?php echo $CustomerRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
            <?php if($ErrorEdit!=''){?><div class="alert alert-danger"><?php echo $ErrorEdit;?></div><?php }?>
				<div class="row">
					<br/>
			<div class="col-md-12" style="padding-left:2%;">
		
		
<div class="row" >
	<div class="col-sm-3">
		<div class="callout callout-info">
			<small class="text-muted">Customer </small>
			<br>
			<strong class="h5"><?php echo $CustomerName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-2" >
		<div class="callout callout-success">
			<small class="text-muted">Customer Segment</small>
			<br>
			<strong class="h5"><?php echo $CustomerSegment;?></strong>
			<div class="chart-wrapper">
			
			</div>
		</div>

							    
</div>
			<br/><br>
				
				<div>&nbsp;</div>	
				
				<div style="text-align:center; width:100%;padding-top:2%">
				<table align="center" class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" style="width:100%" >
				<thead>
					<tr>
						<th width="5%" id="Viewth" style="text-align:center">Sr.No.</th>
						<th width="25%" id="Viewth" style="text-align:left">Contact Person Name <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></th>
                        <th width="25%" id="Viewth" style="text-align:left">Phone No <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></th>
                        <th width="25%" id="Viewth" style="text-align:left">Email ID</th>
						<th width="15%" id="Viewth" style="text-align:center">Action</th>
					</tr>
				</thead>
				
				<tbody>
					<tr>
						<td id="Viewtd" style="text-align:center">New >></td>
						<td id="Viewtd" style="text-align:center">
						<input type="text" class="form-control form-control-sm" name="ContactPersonName" id="ContactPersonName" value="<?php echo $AContactPersonName;?>" placeholder="Contact Person Name" autocomplete="off" <?php if($Edit==2){?> disabled="disabled" <?php }?> onKeyPress="return onlyAlphabets(event);" onpaste="return false" >
						</td>
                        <td id="Viewtd" style="text-align:center">
						<input type="text" class="form-control form-control-sm" name="PhoneNo" id="PhoneNo" value="<?php echo $APhoneNo;?>" placeholder="Phone No" autocomplete="off" <?php if($Edit==2){?> disabled="disabled" <?php }?> onKeyPress="return onlyNumbers(event);" min="7">
						</td>
                        <td id="Viewtd" style="text-align:center">
						<input type="text" class="form-control form-control-sm" name="EmailID" id="EmailID" value="<?php echo $AEmailID;?>" placeholder="Email ID" autocomplete="off" <?php if($Edit==2){?> disabled="disabled" <?php }?> onKeyPress="return NoSpecialCharValidation(event);">
						</td>
						<td id="Viewtd" style="text-align:center">
						<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-secondary" <?php }else{?>class="btn btn-sm btn-success"<?php }?> name="AddBtn" id="AddBtn" onClick="return CustCCheckValidation('');" title="ADD" <?php if($Edit==2){?> disabled="disabled" <?php }?>><i class="fa fa-plus"></i>&nbsp;ADD</button>
						</td>
					</tr>
					
					<?php
					$i 		= 0;
					$SrNo 	= 1;
					$SelectHeadquarterQry = $pdo->prepare("SELECT * 
																FROM customer_child 
																WHERE CustomerRecID=:CustomerRecID
																ORDER BY ContactPersonName");
					$SelectHeadquarterQry->bindValue('CustomerRecID',$CustomerRecID);
					$SelectHeadquarterQry->execute();
					$SelectHeadquarterQryDS = $SelectHeadquarterQry->fetchAll();
					foreach($SelectHeadquarterQryDS as $row)
					{
					$CustChildRecID		= $row['RecID'];
					$ContactPersonName 	= $row['ContactPersonName'];
					$PhoneNo 	= $row['PhoneNo'];
					$EmailID 	= $row['EmailID'];
					
					?>
					<tr>
						<td id="Viewtd" style="text-align:center"><?php echo $SrNo;?></td>
						<td id="Viewtd" style="text-align:left">
						<label id="<?php echo "ContactPersonNameLabel".$i;?>" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="font-weight:400;display:none"<?php }else{?> style="font-weight:400;"<?php }?>><?php echo $ContactPersonName;?></label>
						<input type="text" class="form-control form-control-sm" name="Contact[<?php echo $CustChildRecID;?>][ContactPersonName]" id="<?php echo 'ContactPersonName'.$i;?>" value="<?php echo $ContactPersonName;?>" placeholder="Contact Person Name" autocomplete="off" onKeyPress="return onlyAlphabets(event);" onpaste="return false" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="text-align:left;display:inline"<?php }else{?> style="text-align:left;display:none"<?php }?>>
						</td>
                        <td id="Viewtd" style="text-align:left">
						<label id="<?php echo "PhoneNoLabel".$i;?>" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="font-weight:400;display:none"<?php }else{?> style="font-weight:400;"<?php }?>><?php echo $PhoneNo;?></label>
						<input type="text" class="form-control form-control-sm" name="Contact[<?php echo $CustChildRecID;?>][PhoneNo]" id="<?php echo 'PhoneNo'.$i;?>" value="<?php echo $PhoneNo;?>" placeholder="Phone No" autocomplete="off" onKeyPress="return onlyNumbers(event);" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="text-align:left;display:inline"<?php }else{?> style="text-align:left;display:none"<?php }?>>
						</td>
                        <td id="Viewtd" style="text-align:left">
						<label id="<?php echo "EmailIDLabel".$i;?>" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="font-weight:400;display:none"<?php }else{?> style="font-weight:400;"<?php }?>><?php echo $EmailID;?></label>
						<input type="text" class="form-control form-control-sm" name="Contact[<?php echo $CustChildRecID;?>][EmailID]" id="<?php echo 'EmailID'.$i;?>" value="<?php echo $EmailID;?>" placeholder="Email ID" autocomplete="off" onKeyPress="return NoSpecialCharValidation(event);" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="text-align:left;display:inline"<?php }else{?> style="text-align:left;display:none"<?php }?>>
						</td>
						<td id="Viewtd" style="text-align:center">
							<!--Edit and Delete-->
							<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-outline-secondary" <?php }else{?> class="btn btn-outline-primary btn-sm" <?php }?> name="Contact[<?php echo $CustChildRecID;?>][EditBtn]" id="<?php echo 'EditBtn'.$i;?>" onClick="EditCustCChild(<?php echo $i;?>);" title="Modify" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="display:none"<?php }else{?> style="display:inline"<?php }?> <?php if($Edit==2){?> disabled="disabled" <?php }?>><i class="fa fa-pencil"></i>
							</button>
							
							<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-outline-secondary" <?php }else{?> class="btn btn-outline-danger btn-sm" <?php }?> name="Contact[<?php echo $CustChildRecID;?>][DeleteBtn]" id="<?php echo 'DeleteBtn'.$i;?>" onClick="return deletechkCustC(<?php echo $i;?>);" title="Delete" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="display:none"<?php }else{?> style="display:inline"<?php }?> <?php if($Edit==2){ ?> disabled="disabled" <?php }?>><i class="fa fa-trash"></i>
							</button>
							
							
							
							<!--Save and Cancel Save-->
							<button type="button" class="btn btn-sm btn-success" name="Contact[<?php echo $CustChildRecID;?>][SaveBtn]" id="<?php echo 'SaveBtn'.$i;?>" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="display:inline"<?php }else{?> style="display:none" <?php }?> title="Save" onClick="return CustCCheckValidation(<?php echo $i;?>);"><i class="fa fa-check"></i>
							</button>
							
							<button type="button" class="btn btn-sm btn-danger" name="Contact[<?php echo $CustChildRecID;?>][NotSaveBtn]" id="<?php echo 'NotSaveBtn'.$i;?>" <?php if($ErrorEdit!='' && $ErrKey==$CustChildRecID){?>style="display:inline"<?php }else{?> style="display:none" <?php }?> title="Cancel" onClick="cancelfunction(<?php echo $i;?>);"><i class="fa fa-remove"></i>
							</button>
						</td>
					</tr>
					<?php
					$i++;
					$SrNo++;
					}
					?>
				</tbody>
				</table>
				
				</div>	
				
						
				<div align="center">			
					<div>&nbsp;</div>	
					
					<div class="form-group">
						<button type="button" class="btn btn-secondary" name="back" id="back" value="back" onClick="location.href='CustomerNew.php?CustomerRecID=<?php echo $CustomerRecID;?>&Edit=<?php echo $Edit;?>'"> Back</button>
						&nbsp;&nbsp;
						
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