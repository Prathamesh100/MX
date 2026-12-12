<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 		= '';
$Edit		= $_GET['Edit'];
$CompRecID	= $_GET['CompRecID'];


if($CompanyMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$CompanyCode = $CompanyName = $CompanyAddress = $CompanyPhoneNo = $CompanyEmailID = $ContactPerson = '';
$valid=0;


if($Edit !='')
{
	$SelectCompany	= $pdo->prepare("SELECT * FROM company WHERE RecID=:CompRecID");
	$SelectCompany->bindValue('CompRecID',$CompRecID);
	$SelectCompany->execute();
	$SelectCompanyDS		= $SelectCompany->fetch();
	$CompanyCode			= $SelectCompanyDS['CompanyCode'];
	$CompanyName			= $SelectCompanyDS['CompanyName'];
	$CompanyAddress 		= $SelectCompanyDS['CompanyAddress'];
	$CompanyPhoneNo	 		= $SelectCompanyDS['CompanyPhoneNo'];
	$CompanyEmailID	 		= $SelectCompanyDS['CompanyEmailID'];
	$ContactPerson			= $SelectCompanyDS['ContactPerson'];

}

if(isset($_POST['save']))
{
	/*$CompanyCode 			= trim($_POST['CompanyCode']);
	$CompanyName 			= trim($_POST['CompanyName']);*/
	$CompanyAddress 		= trim($_POST['CompanyAddress']);
	$CompanyPhoneNo			= trim($_POST['CompanyPhoneNo']);
	$CompanyEmailID			= trim($_POST['CompanyEmailID']);
	$ContactPerson			= trim($_POST['ContactPerson']);

	
	
	$regexEmail ="/^[-a-z0-9~!$%^&*_=+}{\'?]+(\.[-a-z0-9~!$%^&*_=+}{\'?]+)*@([a-z0-9_][-a-z0-9_]*(\.[-a-z0-9_]+)*\.(aero|arpa|biz|com|coop|edu|gov|in|info|int|mil|museum|name|net|org|pro|travel|mobi|[a-z][a-z])|([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}))(:[0-9]{1,5})?$/i";

	
	/*if($CompanyCode=='')
	{
		$Error = "Enter Code";
		$valid=0;
	}
	else if($CompanyName=='')
	{
		$Error = "Enter Name";
		$valid=0;
	}*/
	if($CompanyAddress=='')
	{
		$Error = "Enter Address";
		$valid=0;
	}
	/*else if(($CompanyPhoneNo=='') || (strlen($CompanyPhoneNo)!=10))
	{
		$Error = "Enter valid Phone No.";
		$valid=0;
	}
	else if($CompanyEmailID=='' || (!preg_match($regexEmail,$CompanyEmailID)))
	{
		$Error = "Enter valid Email ID";
		$valid=0;
	}*/
	else if($ContactPerson=='')
	{
		$Error = "Enter Contact Person";
		$valid=0;
	}
	else
	{
		
			
				$update_query="UPDATE company set CompanyCode=:CompanyCode,CompanyName=:CompanyName,
									CompanyAddress=:CompanyAddress,CompanyPhoneNo=:CompanyPhoneNo,CompanyEmailID=:CompanyEmailID,
									ContactPerson=:ContactPerson
									WHERE RecID=:CompRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('CompRecID', $CompRecID);
				$uq->bindValue('CompanyCode', $CompanyCode);
				$uq->bindValue('CompanyName', $CompanyName);	
				$uq->bindValue('CompanyAddress', $CompanyAddress);
				$uq->bindValue('CompanyPhoneNo', $CompanyPhoneNo);
				$uq->bindValue('CompanyEmailID', $CompanyEmailID);
				$uq->bindValue('ContactPerson', $ContactPerson);
				$uq->execute();
				$Error = '';
			
			if(!headers_sent())	
			{
				header("Location:../Common/home.php");
			}
			else
			{
				echo "<script>window.location.href='../Common/home.php';</script>";
			}		
	}		
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">

function validateCompany()
{
var CompanyAddress	= document.getElementById('CompanyNewForm').CompanyAddress.value;

var CompanyPhoneNo	= document.getElementById('CompanyNewForm').CompanyPhoneNo.value;

var CompanyEmailID	= document.getElementById('CompanyNewForm').CompanyEmailID.value;

var ContactPerson	= document.getElementById('CompanyNewForm').ContactPerson.value;


if(CompanyEmailID.indexOf(',') > -1)
{
var EmailIDarr = CompanyEmailID.split(",");
var EmailID1 =EmailIDarr[0];
var EmailID2 =EmailIDarr[1];
var EmailID3 =EmailIDarr[2];
var EmailID4 =EmailIDarr[3];
}
else
{
var EmailID1 = CompanyEmailID;
var EmailID2 = '';
var EmailID3 = '';
var EmailID4 = '';
var EmailIDarr=1;
}



if(CompanyPhoneNo.indexOf(',') > -1)
{

var PhoneNoarr = CompanyPhoneNo.split(",");

var PhoneNo1 =PhoneNoarr[0];
var PhoneNo2 =PhoneNoarr[1];
var PhoneNo3 =PhoneNoarr[2];
var PhoneNo4 =PhoneNoarr[3];
}
else
{
var PhoneNo1 = CompanyPhoneNo;
var PhoneNo2 = '';
var PhoneNo3 = '';
var PhoneNo4 = '';
var PhoneNoarr =1;
}

var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
	
var filter1= /^\d{10}$/;

			if(CompanyAddress !="")

				{
				if(PhoneNo1 !="")
					{
					if((PhoneNo1!='') && (PhoneNo1.match(filter1)))
						{
						if(PhoneNoarr.length>=2)
						{
						if(PhoneNo2!='')
							{
								if(PhoneNo2.match(filter1))
								{
									if(PhoneNoarr.length>=3)
									{
										if(PhoneNo3!='')
										{
											if(PhoneNo3.match(filter1))
											{
											
												if(PhoneNoarr.length==4)
												{
													if(PhoneNo4!='')
													{
														if(PhoneNo4.match(filter1))
														{

														if(EmailID1 !="")
															{
															if((EmailID1!='') && (filter.test(EmailID1)))
																{
																if(EmailIDarr.length>=2)
															 	{
																if(EmailID2!='')
																	{
																		if(filter.test(EmailID2))
																		{
																			if(EmailIDarr.length>=3)
																			{
																				if(EmailID3!='')
																				{
																					if(filter.test(EmailID3))
																					{
																					
																						if(EmailIDarr.length==4)
																						{
																							if(EmailID4!='')
																							{
																								if(filter.test(EmailID4))
																								{
											
																							//return validateEmail();
											
																								return true;
																								}
																								else
																								 {
																								 toastr.error(" Please Enter Valid Email Id 4!");
																								 document.getElementById("CompanyNewForm").CompanyEmailID.focus();
																								 return false;
																								 }
																			
																							}
																							else
																							{
																							toastr.error('Please Enter Office EmailID 4');
														
																							document.getElementById('CompanyNewForm').CompanyEmailID.focus();
																		
																							return false;
																							
																							}
																						}
											
																					}
																					else
																					 {
																					 toastr.error(" Please Enter Valid Email Id 3!");
																					 document.getElementById("CompanyNewForm").CompanyEmailID.focus();
																					 return false;
																					 }
														   
																				}
																				else
																				{
																				toastr.error('Please Enter Office EmailID 3');
											
																				document.getElementById('CompanyNewForm').CompanyEmailID.focus();
															
																				return false;
																				
																				}
																			}
																		}
																		else
																		 {
																		 toastr.error(" Please Enter Valid Email Id 2!");
																		 document.getElementById("CompanyNewForm").CompanyEmailID.focus();
																		 return false;
																		 }
											   
																	}
																	else
																	{
																	toastr.error('Please Enter Office EmailID 2');
											
																	document.getElementById('CompanyNewForm').CompanyEmailID.focus();
												
																	return false;
																	}
																}
																}
																else
																 {
																 toastr.error(" Please Enter Valid Email Id 1!");
																 document.getElementById("CompanyNewForm").CompanyEmailID.focus();
																 return false;
																 }
											
															}
											
															else
											
															{
											
															toastr.error('Please Enter Office EmailID');
											
															document.getElementById('CompanyNewForm').CompanyEmailID.focus();
											
															return false;
											
															
											
															}
											
														}	
														else
														 {
														 toastr.error(" Please Enter Valid Phone No 4!");
														 document.getElementById("CompanyNewForm").CompanyPhoneNo.focus();
														 return false;
														 }
							   
													}
													else
													{
													toastr.error('Please Enter Phone No 4');
				
													document.getElementById('CompanyNewForm').CompanyPhoneNo.focus();
								
													return false;
													
													}
												}
	
											}
											else
											 {
											 toastr.error(" Please Enter Valid Phone No 3!");
											 document.getElementById("CompanyNewForm").CompanyPhoneNo.focus();
											 return false;
											 }
				   
										}
										else
										{
										toastr.error('Please Enter Phone No 3');
	
										document.getElementById('CompanyNewForm').CompanyPhoneNo.focus();
					
										return false;
										
										}
									}
								}
								else
								 {
								 toastr.error(" Please Enter Valid Phone No 2!");
								 document.getElementById("CompanyNewForm").CompanyPhoneNo.focus();
								 return false;
								 }
	   
							}
							else
							{
							toastr.error('Please Enter Phone No 2');

							document.getElementById('CompanyNewForm').CompanyPhoneNo.focus();
		
							return false;
							}
						  }
						}
						else
						 {
						 toastr.error(" Please Enter Valid Phone No 1!");
						 document.getElementById("CompanyNewForm").CompanyPhoneNo.focus();
						 return false;
						 }

					}

					else

					{

					toastr.error('Please Enter Company Phone No');

					document.getElementById('CompanyNewForm').CompanyPhoneNo.focus();

					return false;

					}

				}	
				
			else

			{

			toastr.error('Please Enter Company Address');

			document.getElementById('CompanyNewForm').OfficeAddress.focus();

			return false;

			}

		}

</script>
<!--<style>
div.show-image {
    position: relative;
    float:left;
  
}
div.show-image:hover img{
    opacity:0.6;
}
div.show-image:hover button {
    display: block;
}
div.show-image button {
    position:absolute;
    display:none;
}

div.show-image button.delete {
    top:0;
    left:75%;
	background-color: Transparent;
}
</style>-->
<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Admin</li>
	<li class="breadcrumb-item"><a href="../Company/CompanyNew.php?CompRecID=1&Edit=1">Company</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-industry text-warning"></i><strong class="h5"> Company </strong>
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="CompanyNewForm" method="post" action="CompanyNew.php?Edit=<?php echo $Edit;?>&CompRecID=<?php echo $CompRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
								<label class="form-control-label" for="CompanyCode">Code </label>
								<input type="text" class="form-control" id="CompanyCode" name="CompanyCode" placeholder="Code" 
								value="<?php echo $CompanyCode;?>"   readonly="readonly" >
							</div>
							
							<div class="form-group">
								<label class="form-control-label" for="CompanyName">Name </label>
								<input type="text" class="form-control" id="CompanyName" name="CompanyName" placeholder="Name" 
								value="<?php echo $CompanyName;?>"  readonly="readonly" >
							</div>
							
							
							
						<div class="form-group">
								<label class="form-control-label" for="CompanyAddress">Address <?php if($Edit!=2){ ?><font style="color:#FF0000">*</font><?php }?></label>
								<textarea class="form-control" id="CompanyAddress" name="CompanyAddress" placeholder="Address"  required onKeyPress="return NoSpecialCharValidation();" oninvalid="toastr.error('Enter Address!');" <?php if($Edit==2){?> readonly="readonly"<?php }?> style="height:116px;"><?php echo $CompanyAddress;?></textarea>
							</div>
							
							
							
							
							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" onClick="return validateCompany();"><i class="fa fa-check" 
								 ></i> Save
								</button>
							</div>

						</div>
						
						
						
						<div class="col-md-6">
							
							<div class="form-group">
								<label class="form-control-label" for="CompanyPhoneNo">Phone No. <?php if($Edit!=2){ ?><font style="color:#FF0000">* </font>
								<font size="-2" style="color:#FF0000">max 4 phone numbers</font><?php }?></label>
								<input type="text" class="form-control" id="CompanyPhoneNo" name="CompanyPhoneNo" placeholder="Phone No." value="<?php echo $CompanyPhoneNo;?>" onKeyPress="return onlyNumbersandComma();" min="0" required  oninvalid="toastr.error('Enter Phone No.!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled" <?php }?> autocomplete="off"  >
							</div>
							
							<div class="form-group">
								<label class="form-control-label" for="CompanyEmailID">Email ID <?php if($Edit!=2){ ?><font style="color:#FF0000">*</font><font size="-2" style="color:#FF0000"> max 4 email ids</font><?php }?></label>
								<input type="text" class="form-control" id="CompanyEmailID" name="CompanyEmailID" placeholder="Email ID" value="<?php echo $CompanyEmailID;?>"  required  oninvalid="toastr.error('Enter Email ID!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled" <?php }?> autocomplete="off"  >
							</div>
							
							<div class="form-group">
								<label class="form-control-label" for="ContactPerson">Contact Person <?php if($Edit!=2){ ?><font style="color:#FF0000">*</font><?php }?></label>
								<input type="text" class="form-control" id="ContactPerson" name="ContactPerson" placeholder="Contact Person" value="<?php echo $ContactPerson;?>"  onKeyPress="return onlyAlphabets();" required  oninvalid="toastr.error('Enter Contact Person!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled" <?php }?> autocomplete="off"  >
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