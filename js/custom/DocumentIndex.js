// JavaScript Document


/******************************************************Document Index Validation*************************************************************************/
function ValidateDocIndex()
{
	var DocumentTypeRecID = document.getElementsByName("DocumentTypeRecID");
	
	
	if($('#DocumentTypeRecID').val()==1)
	{
		var DocumentNo = document.getElementById("DocumentNo");
		var DocumentDate = document.getElementById("DocumentDate");
		var RegionRecID = document.getElementById("RegionRecID");
		var TerritoryRecID = document.getElementById("TerritoryRecID");
		var RegionTerritoryHQRecID = document.getElementById("RegionTerritoryHQRecID");
		var EmployeeRecID = document.getElementById("EmployeeRecID");
		var CustomerRecID = document.getElementById("CustomerRecID");
		var value = document.getElementById("value");
		
		//alert(EmployeeRecID.value);
		var elements = document.getElementsByName("ProductSegment[]");
		//alert(RegionTerritoryHQRecID.value);
		var fileuploadTXT = document.getElementById("fileuploadTXT");
		
		var SubTypeAppl=document.getElementById("DocSubTypeDiv");

		if($('#DocSubTypeDiv').is(":visible"))
		{
			var DocSubType=document.getElementById("DocSubType").value;
		}
		else
		{
			var DocSubType='0';	
		}
		
		//alert(DocSubType);
		var checked=false;
		if(DocSubType!='')
		{
			if(DocumentNo.value!='')
			{
				if(DocumentDate.value!='')
				{
					if(RegionRecID.value!='')
					{
						if(TerritoryRecID.value!='')
						{
							if(RegionTerritoryHQRecID.value!='')
							{
								if(EmployeeRecID.value!='')
								{
									
									if(CustomerRecID.value!='')
									{
										for(var i=0; i < elements.length; i++)
										{
											if(elements[i].checked)
											{
													checked = true;
													var x=elements[i].value;			
											}
										}
										
										if(checked) 
										{
											if(value.value!='')
											{
												if(fileuploadTXT.value!='')
												{
													return true;
												}
												else
												{
												toastr.error("Select Document File!");
												document.getElementById('fileuploadTXT').focus();
												return false;		
												}
											}
											else
											{
										
											toastr.error("Enter Value");
											document.getElementById('value').focus();
											return false;
										
											}
										}
										else
										{
											toastr.error("Select Atleast one Product Segment");
											return false;
										}
									}
									else
									{
										toastr.error("Select Customer !");
										document.getElementById('CustomerRecID').focus();
										return false;	
									}
								}
								
								else
								{
									toastr.error("Select Employee !");
									document.getElementById('EmployeeRecID').focus();
									return false;
								}
							}
							else
							{
								toastr.error("Select Headquarter !");
								document.getElementById('RegionTerritoryHQRecID').focus();
								return false;
							}
						}
						else
						{
							toastr.error("Select Territory !");
							document.getElementById('TerritoryRecID').focus();
							return false;
						}
					}
					else
					{
						toastr.error("Select Region !");
						document.getElementById('RegionRecID').focus();
						return false;
					}
				}
				else
				{
					toastr.error("Enter Document Date !");
					document.getElementById('DocumentDate').focus();
					return false;
				}
			}
			else
			{
				toastr.error("Enter Document No. !");
				document.getElementById('DocumentNo').focus();
				return false;
			}
		}
		else
		{
			toastr.error("Select Document Sub Type !");
			document.getElementById('DocSubType').focus();
			return false;
		}
		
	}
	else if($('#DocumentTypeRecID').val()==2)
	{
		var Securitychecked=false;
		var checked=false;
		var DocumentDate = document.getElementById("DocumentDate");
		var RegionRecID = document.getElementById("RegionRecID");
		var TerritoryRecID = document.getElementById("TerritoryRecID");
		var RegionTerritoryHQRecID = document.getElementById("RegionTerritoryHQRecID");
		var CustomerRecID = document.getElementById("RCCustomerRecID");	
		var EmployeeRecID = document.getElementById("EmployeeRecID");
		
		var elements = document.getElementsByName("RCProductSegment[]");
		
		var Validity = document.getElementById("Validity");	
		
		var SecurityDepositApplicable = document.getElementsByName("SecurityDepositApplicable");	
		var SecurityDepositCategory	  = document.getElementById("SecurityDepositCategory");	
		var SecurityDepositType 	  = document.getElementById("SecurityDepositType");	
		var SecurityDepositNo		  = document.getElementById("SecurityDepositNo");	
		var SecurityDepositAmount	  = document.getElementById("SecurityDepositAmount");	
		var SecurityDepositDate		  = document.getElementById("SecurityDepositDate");	
		var BankName				  = document.getElementById("BankName");	
		var BranchName				  = document.getElementById("BranchName");	
		
		var fileuploadTXT 			  = document.getElementById('fileuploadTXT');
		
		if($('#DocSubTypeDiv').is(":visible"))
		{
			var DocSubType=document.getElementById("DocSubType").value;
		}
		else
		{
			var DocSubType='0';	
		}
		
		//alert(DocSubType);
		if(DocSubType!='')
		{
			if(DocumentDate.value!='')
			{
			if(RegionRecID.value!='')
			{
				if(TerritoryRecID.value!='')
				{
					if(RegionTerritoryHQRecID.value!='')
					{
						if(EmployeeRecID.value!='')
						{
							if(CustomerRecID.value!='')
							{
								for(var i=0; i < elements.length; i++)
								{
									if(elements[i].checked)
									{
											checked = true;
											var x=elements[i].value;			
									}
								}
								
							/*	if (checked) 
								{*/
									if (Validity.value!='' && Validity.value>0) 
									{
										for (i = 0; i < SecurityDepositApplicable.length; i++) 
										{
											if (SecurityDepositApplicable[i].checked)
											{
												Securitychecked = true;
												var x=SecurityDepositApplicable[i].value;
											}
										}
											
											if(Securitychecked==false)
											{
												toastr.error("Select Security Deposit Applicable!");
												return false;	
											}
								
										
										if (x==1) 
										{
											if(SecurityDepositCategory.value!='')
											{
											if(SecurityDepositType.value!='')
											{
												if(SecurityDepositNo.value!='')
												{
													if(SecurityDepositAmount.value!='' && SecurityDepositAmount.value>0)
													{
														if(SecurityDepositDate.value!='')
														{
															if(BankName.value!='')
															{
																if(BranchName.value!='')
																{
																
																	if(fileuploadTXT.value!='')
																	{
																		return true;
																	}
																	else
																	{
																	toastr.error("Select Document File!");
																	document.getElementById('fileuploadTXT').focus();
																	return false;		
																	}
																}
																else
																{
																	toastr.error("Enter Branch Name!");
																	document.getElementById('BranchName').focus();
																	return false;	
																}
															}
															else
															{
																toastr.error("Enter Bank Name!");
																document.getElementById('BankName').focus();
																return false;
															}
														}
														else
														{
															toastr.error("Enter Security Deposit Date!");
															document.getElementById('SecurityDepositDate').focus();
															return false;
														}
													}
													else
													{
														toastr.error("Enter Security Deposit Amount!");
														document.getElementById('SecurityDepositAmount').focus();
														return false;
													}
												}
												else
												{
													toastr.error("Enter Security Deposit No!");
													document.getElementById('SecurityDepositNo').focus();
													return false;
												}
											}
											else
											{
												toastr.error("Select Security Deposit Type!");
												document.getElementById('SecurityDepositType').focus();
												return false;
											}
											
											
										}
										else
											{
												toastr.error("Select Security Deposit Category!");
												document.getElementById('SecurityDepositCategory').focus();
												return false;
											}
											
											
										}
										else if(x==2)
										{
											if(fileuploadTXT.value!='')
											{
											return true;	
											}
											else
											{
											toastr.error("Select Document File!");
											document.getElementById('fileuploadTXT').focus();
											return false;	
											}
										}
									}
									else
									{
										toastr.error("Enter Validity in Months!");
										document.getElementById('Validity').focus();
										return false;	
									}
								/*}
								else
								{
									toastr.error("Select Atleast one Product Segment");
									return false;
								}*/
							}
							else
							{
								toastr.error("Select Customer !");
								document.getElementById('CustomerRecID').focus();
								return false;	
							}
						}
						else
						{
							toastr.error("Select Employee !");
							document.getElementById('EmployeeRecID').focus();
							return false;
						}
					}
					else
					{
						toastr.error("Select Headquarter !");
						document.getElementById('RegionTerritoryHQRecID').focus();
						return false;
					}
				}
				else
				{
					toastr.error("Select Territory !");
					document.getElementById('TerritoryRecID').focus();
					return false;
				}
			}
			else
			{
				toastr.error("Select Region !");
				document.getElementById('RegionRecID').focus();
				return false;
			}							
		}
		else
			{
				toastr.error("Select Document Date !");
				document.getElementById('DocumentDate').focus();
				return false;
			}	
		}
		else
		{
			toastr.error("Select Document Sub Type !");
			document.getElementById('DocSubType').focus();
			return false;
		}
	}
	
	
	else if($('#DocumentTypeRecID').val()==3)
	{
		var DocumentName = document.getElementById("DocumentName");	
		var DocSubType   = document.getElementById("DocSubType");
		
		var fileuploadTXT 			  = document.getElementById('fileuploadTXT');
		
		if($('#DocSubTypeDiv').is(":visible"))
		{
			var DocSubType=document.getElementById("DocSubType").value;
		}
		else
		{
			var DocSubType='0';	
		}
		
		//alert(DocSubType);
	
		if(DocSubType!='')
		{ 
			if(DocumentName.value!='')
			{
				if(fileuploadTXT.value!='')
				{
					return true;
				}
				else
				{
					toastr.error("Select Document File!");
					document.getElementById('fileuploadTXT').focus();
					return false;	
				}
			}
			else
			{
				toastr.error("Select Document Name!");
				document.getElementById('DocumentName').focus();
				return false;	
			}
		}
		else
		{
			
			toastr.error("Select Document Sub Type!");
			document.getElementById('DocSubType').focus();
			return false;	
		}
	}
	
	
	else if($('#DocumentTypeRecID').val()==4)
	{
		var DocumentName = document.getElementById("DocumentName");	
		
		var fileuploadTXT 			  = document.getElementById('fileuploadTXT');
		
		if($('#DocSubTypeDiv').is(":visible"))
		{
			var DocSubType=document.getElementById("DocSubType").value;
		}
		else
		{
			var DocSubType='0';	
		}
		
		//alert(DocSubType);
	
		if(DocSubType!='')
		{ 
			if(DocumentName.value!='')
			{ 
				if(fileuploadTXT.value!='')
				{
					return true;
				}
				else
				{
					toastr.error("Select Document File!");
					document.getElementById('fileuploadTXT').focus();
					return false;	
				}
			}
			else
			{
				toastr.error("Enter Document Name!");
				document.getElementById('DocumentName').focus();
				return false;	
			}
		}
		else
		{
			toastr.error("Select Document Sub Type!");
			document.getElementById('DocSubType').focus();
			return false;	
		}
	}
	else if($('#DocumentTypeRecID').val()==5)
	{
		var RegionRecID = document.getElementById("RegionRecID");
		var TerritoryRecID = document.getElementById("TerritoryRecID");
		var RegionTerritoryHQRecID = document.getElementById("RegionTerritoryHQRecID");
		var EmployeeRecID = document.getElementById("EmployeeRecID");
		
		var PO 					= document.getElementById("PO");	
		var Instrument 			= document.getElementById("Instrument");	
		var InstrumentSrNo 		= document.getElementById("InstrumentSrNo");	
		var InstallationDate 	= document.getElementById("InstallationDate");	
		var AMCMonths 			= document.getElementById("AMCMonths");	
		var AMCValue 			= document.getElementById("AMCValue");	
		var IQOQPQApplicable 	= document.getElementsByName("IQOQPQApplicable");	
		var PerformedDate 		= document.getElementById("PerformedDate");	
		var fileuploadTXTx 		= document.getElementById("fileuploadTXTx");
		var fileuploadTXT 		= document.getElementById("fileuploadTXT");
		
		var IQOQPQchecked=false;
		
		var DocSubTypeAppl=0;
		//alert($('#DocSubTypeDiv').is(":visible"));
		if($('#DocSubTypeDiv').is(":visible"))
		{
			var DocSubType=document.getElementById("DocSubType").value;
			DocSubTypeAppl=1;
		}
		else
		{
			var DocSubType='0';
			DocSubTypeAppl=0;
		}
		
	
		//alert(DocSubType);
		if(RegionRecID.value!='')
		{
			if(TerritoryRecID.value!='')
			{
				if(RegionTerritoryHQRecID.value!='')
				{
					if(EmployeeRecID.value!='')
					{
						if((DocSubType!=''))
						{ 
							if(PO.value!='')
							{
								if(Instrument.value!='')
								{
									if(InstrumentSrNo.value!='')
									{
										if(InstallationDate.value!='')
										{
											if(AMCMonths.value!='')
											{
												if(AMCValue.value!='')
												{
													for (i = 0; i < IQOQPQApplicable.length; i++) 
													{
														if (IQOQPQApplicable[i].checked)
														{
															IQOQPQchecked = true;
															var y=IQOQPQApplicable[i].value;
														}
													}
														
														if(IQOQPQchecked==false)
														{
															toastr.error("Select IQ/OQ/PQ Applicable!");
															return false;	
														}
											
													
													if (y==1) 
													{
														if(PerformedDate.value!='')
														{
															if(fileuploadTXTx.value!='')
															{
																if(fileuploadTXT.value!='')
																{
																	return true;
																}
																else
																{
																	toastr.error("Select Document File!");
																	document.getElementById('fileuploadTxt').focus();
																	return false;	
																}
															}
															else
															{
																toastr.error("Select IQ/ OQ/PQ File!");
																document.getElementById('fileuploadTXTx').focus();
																return false;
															}
														}
														else
														{
															toastr.error("Enter Performed Date!");
															document.getElementById('PerformedDate').focus();
															return false;	
														}
													}
													else if(y==2)
													{
														if(fileuploadTXT.value!='')
														{
														return true;	
														}
														else
														{
														toastr.error("Select Document File!");
														document.getElementById('fileuploadTXT').focus();
														return false;	
														}
													}
												}
												else
												{
													toastr.error("Enter AMC Value!");
													document.getElementById('AMCValue').focus();
													return false;	
												}
											}
											else
											{
												toastr.error("Enter AMC Months!");
												document.getElementById('AMCMonths').focus();
												return false;
											}
										}
										else
										{
											toastr.error("Enter Installation Date!");
											document.getElementById('InstallationDate').focus();
											return false;
										}
									}
									else
									{
										toastr.error("Enter Instrument Sr No!");
										document.getElementById('InstrumentSrNo').focus();
										return false;
									}
								}
								else
								{
									toastr.error("Select Instrument!");
									document.getElementById('Instrument').focus();
									return false;
								}
							}
							else
							{
								toastr.error("Select PO!");
								document.getElementById('PO').focus();
								return false;
							}	
						}
						else
						{
							toastr.error("Select Document Sub Type!");
							document.getElementById('DocSubType').focus();
							return false;
						}
						
					}
					else
				{
					toastr.error("Select Employee!");
					document.getElementById('EmployeeRecID').focus();
					return false;	
				}
			}
			else
			{
				toastr.error("Select Headquarter!");
				document.getElementById('RegionTerritoryHQRecID').focus();
				return false;	
			}
		}
		else
		{
			toastr.error("Select Territory!");
			document.getElementById('TerritoryRecID').focus();
			return false;	
		}
	}
	else
	{
		toastr.error("Select Region!");
		document.getElementById('RegionRecID').focus();
		return false;
	}
	}


	else
	{
		toastr.error("Select Document Type!");
		document.getElementById('DocumentTypeRecID').focus();
		return false;	
	}
	
}

/*************************************************Document Index Validation End**********************************************************/

$(document).ready(function() {

var LoggedInUser = document.getElementById('LoggedInUser').value;
var Edit		 = document.getElementById('Edit').value;
//alert(LoggedInUser);

 $('#DocumentTypeRecID').find('option').remove().end();
 	//var DocumentType = document.getElementById('DocumentTypeRecIDhdn').value;	
	if(Edit.value=='')
	{
	var DocumentType = $('#DocumentTypeRecID').val();
	//var DocumentType = document.getElementById('DocumentTypeRecID').value;
	
	}
	else
	{
	var DocumentType = document.getElementById('DocumentTypeRecIDhdn').value;	
	
	//$("#DocumentTypeRecID").val('DocumentType');
	}
	
	//var POID = document.getElementById('PORecIDhdn').value;	
	//alert(DocumentType);

		$.ajax({
				url:'getDocumentType.php',
				type:'GET',
				data:{UserRecID:LoggedInUser,Edit:Edit},
				dataType:'json',
				cache:false,
				success:function(data){
			
				//data=JSON.parse(data); //no need if dataType is set to json
				var ddl = document.getElementById('DocumentTypeRecID');  	
						 
				for(var c=0;c<data.length;c++)
				{ 
					var option = document.createElement('option');
					
					option.value = data[c].DTRecID;
					option.text  = data[c].DTName;
											 
					ddl.appendChild(option);
					
				}
				$('#DocumentTypeRecID option').each(function() {
				 if($(this).val() == DocumentType) {
				 $(this).prop("selected", true);
				
				/*$('#PO option').each(function() {
				 if($(this).val() == POID) {
				 $(this).prop("selected", true);
				 */
			
				//return OnDocumentTypeSelect();
				//return CustomerSegmentValidation();
					 }
					/* else
					{
				
					return OnDocumentTypeSelect();
					return CustomerSegmentValidation();
					}*/
					
				});
			},
			complete:function(data){
			
				return OnDocumentTypeSelect();
				return CustomerSegmentValidation();
			},
				error:function(jxhr){
				alert(jxhr.responseText);
		
			}
		
			}); 
	

//return OnDocumentTypeSelect();




//return IQOQPQAppl();

//return SDAppl();
});



function OnDocumentTypeSelect()
{
	//var DocumentType = document.getElementById('DocumentTypeRecID').value;
	var Edit			  = document.getElementById("Edit");
	var Error			  = document.getElementById("Error");
	var InstallationDocRecIDhdn	= document.getElementById('InstallationDocRecIDhdn').value;
	if(Edit.value=='')
	{
	var DocumentType = $('#DocumentTypeRecID').val();
	//var DocumentType = document.getElementById('DocumentTypeRecID').value;
	
	}
	else
	{
	var DocumentType = document.getElementById('DocumentTypeRecIDhdn').value;	
	
	//$("#DocumentTypeRecID").val('DocumentType');
	}
	//alert(DocumentType);
	
	var RegionApplicable = document.getElementById('RegionApplicable').value;
	var TerritoryApplicable = document.getElementById('TerritoryApplicable').value;
	var HeadquarterApplicable = document.getElementById('HeadquarterApplicable').value;
	
		 $.ajax({
			url:'getDocSubTypeCheckValue.php',
			type:'GET',
			data:{doctypeid:DocumentType},
			dataType:'json',
			cache:false,
			success:function(data){
			
			if(data['SubTypeAppl']==undefined)
			{
				var x=0;
			}
			else
			{
			var x=data['SubTypeAppl'];	
			}
	
			
			//alert(x);
		
			//on document type select
				if(DocumentType==1)
				{
					if(x==1)
					{
						document.getElementById('DocSubTypeDiv').style.display= "block";
					}
					else
					{
						document.getElementById('DocSubTypeDiv').style.display= "none";
					}
					
					//$("#ProductSegmentDiv").remove(); 
					 document.getElementById('DocumentNoDiv').style.display= "block";
					 document.getElementById('DocNoStar').style.display= "inline";
					 document.getElementById('DocumentDateDiv').style.display= "block";
					 //document.getElementById('DocDateStar').style.display= "block";
					 if(RegionApplicable==1)
					 {
						 document.getElementById('RegionTextDiv').style.display= "block";	 
						
					 }
					 else
					 {
						document.getElementById('RegionDiv').style.display= "block";
					 }
					 
					 if(TerritoryApplicable==1)
					 {
						 document.getElementById('TerritoryTextDiv').style.display= "block";	 
						
					 }
					 else
					 {
						document.getElementById('TerritoryDiv').style.display= "block";
					 }
					 
					 if(HeadquarterApplicable==1)
					 {
						document.getElementById('HeadquarterTextDiv').style.display= "block";
						document.getElementById('EmployeeTextDiv').style.display= "block";
					 }
					 else
					 {
						document.getElementById('HeadquarterDiv').style.display= "block";
						document.getElementById('EmployeeDiv').style.display= "block"; 	
					 }
					 
					document.getElementById('CustomerRCDiv').style.display= "none";
					document.getElementById('CustomerSegmentRCDiv').style.display= "none";
					
					var psrcdiv =  document.getElementById('ProductSegmentRCDiv');
					if (typeof(psrcdiv) != 'undefined' && psrcdiv != null)
					{
					  // exists.
					  document.getElementById('ProductSegmentRCDiv').style.display= "none";
					}
					
					
					document.getElementById('ValidityDiv').style.display= "none";
					document.getElementById('SecurityDepositApplDiv').style.display= "none";
					document.getElementById('DocumentNameDiv').style.display= "none";
					document.getElementById('DocumentDescDiv').style.display= "none";
					
					document.getElementById('NotifyDiv').style.display= "none";
					
					document.getElementById('PODiv').style.display= "none";
					document.getElementById('InstrumentDiv').style.display= "none";
					document.getElementById('InstrumentSrNoDiv').style.display= "none";
					document.getElementById('InstallationDateDiv').style.display= "none";
					document.getElementById('AMCMonthsDiv').style.display= "none";
					document.getElementById('AMCValueDiv').style.display= "none";
					document.getElementById('IQOQPQApplicableDiv').style.display= "none";
					document.getElementById('PerformedDateDiv').style.display= "none";
					document.getElementById('IQOQPQFileDiv').style.display= "none";
					
					 //document.getElementById('EmployeeDiv').style.display= "block";
					 document.getElementById('CustomerDiv').style.display= "block";
					 document.getElementById('CustomerSegmentDiv').style.display= "block";
					
					var psdiv =  document.getElementById('ProductSegmentDiv');
					if (typeof(psdiv) != 'undefined' && psdiv != null)
					{
					  // exists.
					  psdiv.style.display= "block";
					}
					
					 document.getElementById('ValueDiv').style.display= "block"; 
					
					 
					 
					
					
					
					if(Edit.value!=1 && Error.value=='')
						{
							 SubTypeChange(1);
						}
						
					return CustomerSegmentValidation();
					
				}
				else if(DocumentType==2)
				{
					//$("#ProductSegmentRCDiv").remove(); 
					if(x==1)
					{
						document.getElementById('DocSubTypeDiv').style.display= "block";
					}
					else
					{
						document.getElementById('DocSubTypeDiv').style.display= "none";
					}
					
					document.getElementById('DocumentNoDiv').style.display= "block";
					document.getElementById('DocNoStar').style.display= "none";
					document.getElementById('DocumentDateDiv').style.display= "block";
					//document.getElementById('DocDateStar').style.display= "none";
					
					if(RegionApplicable==1)
					 {
						 document.getElementById('RegionTextDiv').style.display= "block";	 
						
					 }
					 else
					 {
						document.getElementById('RegionDiv').style.display= "block";
					 }
					 
					 if(TerritoryApplicable==1)
					 {
						 document.getElementById('TerritoryTextDiv').style.display= "block";	 
						
					 }
					 else
					 {
						document.getElementById('TerritoryDiv').style.display= "block";
					 }
					 
					 if(HeadquarterApplicable==1)
					 {
						document.getElementById('HeadquarterTextDiv').style.display= "block";
						document.getElementById('EmployeeTextDiv').style.display= "block";
					 }
					 else
					 {
						document.getElementById('HeadquarterDiv').style.display= "block";
						document.getElementById('EmployeeDiv').style.display= "block"; 	
						
					 }
					 
					document.getElementById('CustomerDiv').style.display= "none";
					document.getElementById('CustomerSegmentDiv').style.display= "none";
					var psdiv =  document.getElementById('ProductSegmentDiv');
					if (typeof(psdiv) != 'undefined' && psdiv != null)
					{
					  // exists.
					  psdiv.style.display= "none";
					}
					document.getElementById('ValidityDiv').style.display= "block";
					document.getElementById('SecurityDepositApplDiv').style.display= "block";
					document.getElementById('DocumentNameDiv').style.display= "none";
					document.getElementById('DocumentDescDiv').style.display= "none";
					
					document.getElementById('NotifyDiv').style.display= "none";
					
					document.getElementById('PODiv').style.display= "none";
					document.getElementById('InstrumentDiv').style.display= "none";
					document.getElementById('InstrumentSrNoDiv').style.display= "none";
					document.getElementById('InstallationDateDiv').style.display= "none";
					document.getElementById('AMCMonthsDiv').style.display= "none";
					document.getElementById('AMCValueDiv').style.display= "none";
					document.getElementById('IQOQPQApplicableDiv').style.display= "none";
					document.getElementById('PerformedDateDiv').style.display= "none";
					document.getElementById('IQOQPQFileDiv').style.display= "none";
					document.getElementById('ValueDiv').style.display= "none"; 
					
					document.getElementById('CustomerRCDiv').style.display= "block";
					document.getElementById('CustomerSegmentRCDiv').style.display= "block";
					document.getElementById('ProductSegmentRCDiv').style.display= "block";
					
					if(Edit.value!=1 && Error.value=='')
						{
							 SubTypeChange(2);
						}
						
						return CustomerSegmentValidation(),SDAppl();
					
				}
				else if(DocumentType==3)
				{	
					 document.getElementById('DocumentNoDiv').style.display= "none";
					 document.getElementById('DocNoStar').style.display= "none";
					 document.getElementById('DocumentDateDiv').style.display= "none";
					 //document.getElementById('DocDateStar').style.display= "none";
					 document.getElementById('RegionDiv').style.display= "none";
					 document.getElementById('RegionTextDiv').style.display= "none";
					 document.getElementById('TerritoryDiv').style.display= "none";
					 document.getElementById('TerritoryTextDiv').style.display= "none";
					 document.getElementById('HeadquarterDiv').style.display= "none";
					 document.getElementById('HeadquarterTextDiv').style.display= "none";
					 document.getElementById('EmployeeDiv').style.display= "none";
					 document.getElementById('EmployeeTextDiv').style.display= "none";
					 document.getElementById('CustomerDiv').style.display= "none";
					 document.getElementById('CustomerSegmentDiv').style.display= "none";
					 var psdiv =  document.getElementById('ProductSegmentDiv');
					if (typeof(psdiv) != 'undefined' && psdiv != null)
					{
					  // exists.
					  psdiv.style.display= "none";
					}
					 document.getElementById('ValueDiv').style.display= "none";
					 document.getElementById('ValidityDiv').style.display= "none";
					 document.getElementById('SecurityDepositApplDiv').style.display= "none";
					 document.getElementById('SecurityDepositTypeDiv').style.display= "none";
					document.getElementById('SecurityDepositNoDiv').style.display= "none";
					document.getElementById('SecurityDepositAmountDiv').style.display= "none";
					document.getElementById('SecurityDepositDateDiv').style.display= "none";
					document.getElementById('BankNameDiv').style.display= "none";
					document.getElementById('BranchNameDiv').style.display= "none";
					document.getElementById('NotifyDiv').style.display= "none";
					
					
					document.getElementById('DocumentNameDiv').style.display= "block";
					document.getElementById('DocumentDescDiv').style.display= "block";
					if(x==1)
					{
						document.getElementById('DocSubTypeDiv').style.display= "block";
					}
					else
					{
						document.getElementById('DocSubTypeDiv').style.display= "none";
					}
					
					document.getElementById('PODiv').style.display= "none";
					document.getElementById('InstrumentDiv').style.display= "none";
					document.getElementById('InstrumentSrNoDiv').style.display= "none";
					document.getElementById('InstallationDateDiv').style.display= "none";
					document.getElementById('AMCMonthsDiv').style.display= "none";
					document.getElementById('AMCValueDiv').style.display= "none";
					document.getElementById('IQOQPQApplicableDiv').style.display= "none";
					document.getElementById('PerformedDateDiv').style.display= "none";
					document.getElementById('IQOQPQFileDiv').style.display= "none";
					
					document.getElementById('CustomerRCDiv').style.display= "none";
					document.getElementById('CustomerSegmentRCDiv').style.display= "none";
					document.getElementById('ProductSegmentRCDiv').style.display= "none";
						
						if(Edit.value!=1 && Error.value=='')
						{
							 SubTypeChange(3);
						}
						
						return CustomerSegmentValidation();
						
				}
				
				else if(DocumentType==4)
				{
					document.getElementById('DocumentNoDiv').style.display= "none";
					 document.getElementById('DocNoStar').style.display= "none";
					 document.getElementById('DocumentDateDiv').style.display= "none";
					// document.getElementById('DocDateStar').style.display= "none";
					 document.getElementById('RegionDiv').style.display= "none";
					 document.getElementById('RegionTextDiv').style.display= "none";
					 document.getElementById('TerritoryDiv').style.display= "none";
					 document.getElementById('TerritoryTextDiv').style.display= "none";
					 document.getElementById('HeadquarterDiv').style.display= "none";
					 document.getElementById('HeadquarterTextDiv').style.display= "none";
					 document.getElementById('EmployeeDiv').style.display= "none";
					 document.getElementById('EmployeeTextDiv').style.display= "none";
					 document.getElementById('CustomerDiv').style.display= "none";
					 document.getElementById('CustomerSegmentDiv').style.display= "none";
					 var psdiv =  document.getElementById('ProductSegmentDiv');
					if (typeof(psdiv) != 'undefined' && psdiv != null)
					{
					  // exists.
					  psdiv.style.display= "none";
					}
					 document.getElementById('ValueDiv').style.display= "none";
					 document.getElementById('ValidityDiv').style.display= "none";
					 document.getElementById('SecurityDepositApplDiv').style.display= "none";
					 document.getElementById('SecurityDepositTypeDiv').style.display= "none";
					document.getElementById('SecurityDepositNoDiv').style.display= "none";
					document.getElementById('SecurityDepositAmountDiv').style.display= "none";
					document.getElementById('SecurityDepositDateDiv').style.display= "none";
					document.getElementById('BankNameDiv').style.display= "none";
					document.getElementById('BranchNameDiv').style.display= "none";
					if(x==1)
					{
						document.getElementById('DocSubTypeDiv').style.display= "block";
					}
					else
					{
						document.getElementById('DocSubTypeDiv').style.display= "none";
					}
					
					
					document.getElementById('DocumentNameDiv').style.display= "block";
					document.getElementById('DocumentDescDiv').style.display= "block";
					document.getElementById('NotifyDiv').style.display= "block";
					
					document.getElementById('PODiv').style.display= "none";
					document.getElementById('InstrumentDiv').style.display= "none";
					document.getElementById('InstrumentSrNoDiv').style.display= "none";
					document.getElementById('InstallationDateDiv').style.display= "none";
					document.getElementById('AMCMonthsDiv').style.display= "none";
					document.getElementById('AMCValueDiv').style.display= "none";
					document.getElementById('IQOQPQApplicableDiv').style.display= "none";
					document.getElementById('PerformedDateDiv').style.display= "none";
					document.getElementById('IQOQPQFileDiv').style.display= "none";
					
					document.getElementById('CustomerRCDiv').style.display= "none";
					document.getElementById('CustomerSegmentRCDiv').style.display= "none";
					
					var psrc1div =  document.getElementById('ProductSegmentRCDiv');
					if (typeof(psrc1div) != 'undefined' && psrc1div != null)
					{
					  // exists.
					  psrc1div.style.display= "none";
					}
					
					if(Edit.value!=1 && Error.value=='')
						{
							 SubTypeChange(4);
						}
						return CustomerSegmentValidation();
				}
				else if(DocumentType==5)
				{
					if(x==1)
					{
						document.getElementById('DocSubTypeDiv').style.display= "block";
					}
					else
					{
						document.getElementById('DocSubTypeDiv').style.display= "none";
					}
					 
					 
					 
					 if(RegionApplicable==1)
					 {
						 document.getElementById('RegionTextDiv').style.display= "block";	 
						
					 }
					 else
					 {
						document.getElementById('RegionDiv').style.display= "block";
					 }
					 
					 if(TerritoryApplicable==1)
					 {
						 document.getElementById('TerritoryTextDiv').style.display= "block";	 
						
					 }
					 else
					 {
						document.getElementById('TerritoryDiv').style.display= "block";
					 }
					 
					 if(HeadquarterApplicable==1)
					 {
						document.getElementById('HeadquarterTextDiv').style.display= "block";
						document.getElementById('EmployeeTextDiv').style.display= "block";
					 }
					 else
					 {
						document.getElementById('HeadquarterDiv').style.display= "block";
						document.getElementById('EmployeeDiv').style.display= "block"; 	
					 }
					
					 document.getElementById('DocumentNoDiv').style.display= "none";
					 document.getElementById('DocNoStar').style.display= "none";
					 document.getElementById('DocumentDateDiv').style.display= "none";
					 //document.getElementById('DocDateStar').style.display= "none";
					 //document.getElementById('RegionDiv').style.display= "none";
					// document.getElementById('RegionTextDiv').style.display= "none";
					 //document.getElementById('TerritoryDiv').style.display= "none";
					 //document.getElementById('TerritoryTextDiv').style.display= "none";
					 //document.getElementById('HeadquarterDiv').style.display= "none";
					 //document.getElementById('HeadquarterTextDiv').style.display= "none";
					 //document.getElementById('EmployeeDiv').style.display= "none";
					 //document.getElementById('EmployeeTextDiv').style.display= "none";
					 document.getElementById('CustomerDiv').style.display= "none";
					 document.getElementById('CustomerSegmentDiv').style.display= "none";
					 
					var psdiv =  document.getElementById('ProductSegmentDiv');
					if (typeof(psdiv) != 'undefined' && psdiv != null)
					{
					  // exists.
					  psdiv.style.display= "none";
					}
					 document.getElementById('ValueDiv').style.display= "none";
					 document.getElementById('ValidityDiv').style.display= "none";
					 document.getElementById('SecurityDepositApplDiv').style.display= "none";
					 document.getElementById('SecurityDepositTypeDiv').style.display= "none";
					document.getElementById('SecurityDepositNoDiv').style.display= "none";
					document.getElementById('SecurityDepositAmountDiv').style.display= "none";
					document.getElementById('SecurityDepositDateDiv').style.display= "none";
					document.getElementById('BankNameDiv').style.display= "none";
					document.getElementById('BranchNameDiv').style.display= "none";
					
					document.getElementById('DocumentNameDiv').style.display= "none";
					document.getElementById('DocumentDescDiv').style.display= "none";
					
					
					document.getElementById('PODiv').style.display= "block";
					if(Edit.value!='')
					var PO=document.getElementById('PORecIDhdn').value;
					else
					var PO=document.getElementById('PO').value;
					
					document.getElementById('InstrumentDiv').style.display= "block";
					document.getElementById('InstrumentSrNoDiv').style.display= "block";
					document.getElementById('InstallationDateDiv').style.display= "block";
					document.getElementById('AMCMonthsDiv').style.display= "block";
					document.getElementById('AMCValueDiv').style.display= "block";
					document.getElementById('IQOQPQApplicableDiv').style.display= "block";
					
					document.getElementById('CustomerRCDiv').style.display= "none";
					document.getElementById('CustomerSegmentRCDiv').style.display= "none";
					var psrc1div =  document.getElementById('ProductSegmentRCDiv');
					if (typeof(psrc1div) != 'undefined' && psrc1div != null)
					{
					  // exists.
					  psrc1div.style.display= "none";
					}
					
					if(Edit.value!=1 && Error.value=='')
						{
							 SubTypeChange(5);
						}
			
					return CustomerSegmentValidation(),IQOQPQAppl();
					if(Edit!='')
					POChange(PO,Edit.value,InstallationDocRecIDhdn);
					
					//return IQOQPQAppl();
				}
				
				else
				{
					 document.getElementById('DocumentNoDiv').style.display= "none";
					 document.getElementById('DocNoStar').style.display= "none";
					 document.getElementById('DocumentDateDiv').style.display= "none";
					 //document.getElementById('DocDateStar').style.display= "none";
					 document.getElementById('RegionDiv').style.display= "none";
					 document.getElementById('RegionTextDiv').style.display= "none";
					 document.getElementById('TerritoryDiv').style.display= "none";
					 document.getElementById('TerritoryTextDiv').style.display= "none";
					 document.getElementById('HeadquarterDiv').style.display= "none";
					 document.getElementById('HeadquarterTextDiv').style.display= "none";
					 document.getElementById('EmployeeDiv').style.display= "none";
					 document.getElementById('EmployeeTextDiv').style.display= "none";
					 document.getElementById('CustomerDiv').style.display= "none";
					 document.getElementById('CustomerSegmentDiv').style.display= "none";
					  var ps1div =  document.getElementById('ProductSegmentDiv');
					if (typeof(ps1div) != 'undefined' && ps1div != null)
					{
					  // exists.
					  ps1div.style.display= "none";
					}
					 document.getElementById('ValueDiv').style.display= "none";
					 document.getElementById('ValidityDiv').style.display= "none";
					 document.getElementById('SecurityDepositApplDiv').style.display= "none";
					 document.getElementById('SecurityDepositTypeDiv').style.display= "none";
					document.getElementById('SecurityDepositNoDiv').style.display= "none";
					document.getElementById('SecurityDepositAmountDiv').style.display= "none";
					document.getElementById('SecurityDepositDateDiv').style.display= "none";
					document.getElementById('BankNameDiv').style.display= "none";
					document.getElementById('BranchNameDiv').style.display= "none";
					
					document.getElementById('DocumentNameDiv').style.display= "none";
					document.getElementById('DocumentDescDiv').style.display= "none";
					document.getElementById('DocSubTypeDiv').style.display= "none";
					
					
					document.getElementById('PODiv').style.display= "none";
					document.getElementById('InstrumentDiv').style.display= "none";
					document.getElementById('InstrumentSrNoDiv').style.display= "none";
					document.getElementById('InstallationDateDiv').style.display= "none";
					document.getElementById('AMCMonthsDiv').style.display= "none";
					document.getElementById('AMCValueDiv').style.display= "none";
					document.getElementById('IQOQPQApplicableDiv').style.display= "none";
					document.getElementById('PerformedDateDiv').style.display= "none";
					document.getElementById('IQOQPQFileDiv').style.display= "none";
					
					document.getElementById('CustomerRCDiv').style.display= "none";
					document.getElementById('CustomerSegmentRCDiv').style.display= "none";
					
					var psrc2div =  document.getElementById('ProductSegmentRCDiv');
					if (typeof(psrc2div) != 'undefined' && psrc2div != null)
					{
					  // exists.
					  psrc2div.style.display= "none";
					}
					
						return CustomerSegmentValidation();
				}
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		});
	

	//alert(DocSubTypecheck);
	
	
	
	//alert(RegionApplicable);


	
	
	
}


function CustomerSegmentValidation(){
	var checked=false;
	
	var Edit = document.getElementById("Edit");
	
	if(Edit.value=='')
	{
	var DocumentTypeRecID = document.getElementById("DocumentTypeRecID");
	}
	else
	{
	var DocumentTypeRecID = document.getElementById("DocumentTypeRecIDhdn");	
	}
	
	if(DocumentTypeRecID.value==1)
	{
		var abc = [];
		var elements = document.getElementsByName("ProductSegment[]");
		for(var i=0; i < elements.length; i++)
		{
			if(elements[i].checked) {
				checked = true;
				var x=elements[i].value;
				abc.push(x);
				
			}
		}
	
	}
	else
	{
		var abc = [];
		var elements = document.getElementsByName("RCProductSegment[]");
		for(var i=0; i < elements.length; i++)
		{
			if(elements[i].checked) {
				checked = true;
				var x=elements[i].value;
				abc.push(x); 
				
			}
		}	
	}
	
	
		/*if (checked) 
		{*/
		if(DocumentTypeRecID.value==1)
		{
			if(jQuery.inArray("1",abc))
			{
				document.getElementById('NextBtnDiv').style.display= "none";
				document.getElementById('SaveBtnDiv').style.display= "block";	
			}
			else
			{	
				document.getElementById('NextBtnDiv').style.display= "block";
				document.getElementById('SaveBtnDiv').style.display= "none";
			}
		}
		else
		{
			document.getElementById('NextBtnDiv').style.display= "none";
			document.getElementById('SaveBtnDiv').style.display= "block";	
		}
		/*}
		else
		{
		toastr.error("Select Atleast one Product Segment");
		return false;
		}*/
	
}



$(document).on('change', '.btn-file :file', function() {

  var input = $(this),
      numFiles = input.get(0).files ? input.get(0).files.length : 1,
      label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
	  FileSize=this.files[0].size;
	
	 //alert(this.value.match(/ini$/));// || this.value.match(/JPG$/)
	 var FileNameID=input.attr('id');
	
	 if((FileNameID=='fileupload'))
	 {
		if(this.value.match(/pdf$/) || this.value.match(/PDF$/) || this.value.match(/png$/) || this.value.match(/PNG$/) || this.value.match(/jpeg$/) || this.value.match(/JPEG$/))
		{
			if(FileSize<=2097152)
			{
				input.trigger('fileselect', [numFiles, label]);	
			}
			else
			{
				toastr.error('File Size Should be Less Than 2MB!','',{'closeButton':'true'});
				document.getElementById(this.id).value='';
				if(FileNameID=='fileupload')
				{
				document.getElementById("fileuploadTXT").value='';
				document.getElementById("fileuploadTXT").focus();
				}
				return false;
			}
		}
		else
		{
			toastr.error('Only pdf,png,jpeg format allowed!','',{'closeButton':'true'});
			document.getElementById(this.id).value='';
			if(FileNameID=='fileupload')
			{
			document.getElementById("fileuploadTXT").value='';
			document.getElementById("fileuploadTXT").focus();
			}
			return false;
		}
	 }
});






function editDocIndexDetailschk(ID)
{
   
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   var vdeletebutton   =  'deletebutton' + ID;


   
   var vProductTxt   =  "ProductTxt" + ID;
   var vProductLbl   =  "ProductLbl" + ID;
   var vProductStar  =  "ProductStar" + ID;
   
   var vQuantityTxt   =  "QuantityTxt" + ID;
   var vQuantityLbl   =  "QuantityLbl" + ID;
   var vQuantityStar  =  "QuantityStar" + ID;
   
   
   var vValueTxt   =  "ValueTxt" + ID;
   var vValueLbl   =  "ValueLbl" + ID;
   var vValueStar  =  "ValueStar" + ID;
   
	
	  document.getElementById(vsavebutton).style.display     = "inline";
	  document.getElementById(vcancelbutton).style.display  = "inline"; 
	  document.getElementById(veditbutton).style.display      = "none";
document.getElementById(vdeletebutton).style.display      = "none"; 
	  
	  document.getElementById(vProductTxt).style.display  = "inline"; 
	  document.getElementById(vProductStar).style.display  = "inline"; 
	  document.getElementById(vProductLbl).style.display  = "none"; 
	  
	  document.getElementById(vQuantityTxt).style.display  = "inline"; 
	  document.getElementById(vQuantityStar).style.display  = "inline"; 
	  document.getElementById(vQuantityLbl).style.display  = "none"; 
	  
	  document.getElementById(vValueTxt).style.display  = "inline"; 
	  document.getElementById(vValueStar).style.display  = "inline"; 
	  document.getElementById(vValueLbl).style.display  = "none"; 
	
}



function hideThisDocIndexDetailsSaveButton(ID)
{

   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   var vdeletebutton   =  'deletebutton' + ID;
   
   var vProductTxt   =  "ProductTxt" + ID;
   var vProductLbl   =  "ProductLbl" + ID;
   var vProductStar  =  "ProductStar" + ID;
   
   var vQuantityTxt   =  "QuantityTxt" + ID;
   var vQuantityLbl   =  "QuantityLbl" + ID;
   var vQuantityStar  =  "QuantityStar" + ID;
   
   
   var vValueTxt   =  "ValueTxt" + ID;
   var vValueLbl   =  "ValueLbl" + ID;
   var vValueStar  =  "ValueStar" + ID;

	if(document.getElementById(vProductTxt).value!='')
	{
		if(document.getElementById(vQuantityTxt).value!='' && document.getElementById(vQuantityTxt).value>0)
		{
			if(document.getElementById(vValueTxt).value!='' && document.getElementById(vQuantityTxt).value>0)
			{
				
					  document.getElementById(vsavebutton).style.display     = "none";
					  document.getElementById(vcancelbutton).style.display  = "none"; 
					  document.getElementById(veditbutton).style.display      = "inline"; 
document.getElementById(vdeletebutton).style.display      = "inline"; 
					  
					  document.getElementById(vProductTxt).style.display  = "none"; 
					  document.getElementById(vProductStar).style.display  = "none"; 
					  document.getElementById(vProductLbl).style.display  = "inline"; 
					  
					  document.getElementById(vQuantityTxt).style.display  = "none"; 
					  document.getElementById(vQuantityStar).style.display  = "none"; 
					  document.getElementById(vQuantityLbl).style.display  = "inline"; 
					  
					  document.getElementById(vValueTxt).style.display  = "none"; 
					  document.getElementById(vValueStar).style.display  = "none"; 
					  document.getElementById(vValueLbl).style.display  = "inline"; 
					  
					  return true; 
					  form.submit();
				
			}
			else
			{
				toastr.error("Enter Valid Product Value!");
				document.getElementById(vValueTxt).focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter Valid Product Quantity!");
			document.getElementById(vQuantityTxt).focus();
			return false;
		}
	}
	else
	{
		toastr.error("Select Product Name!");
		document.getElementById(vProductTxt).focus();
		return false;
	}
}



function CancelDocIndexDetailsEdit(ID)
{

   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
 var vdeletebutton      =  'deletebutton' + ID;
   
   var vProductTxt   =  "ProductTxt" + ID;
   var vProductLbl   =  "ProductLbl" + ID;
   var vProductStar  =  "ProductStar" + ID;
   
   var vQuantityTxt   =  "QuantityTxt" + ID;
   var vQuantityLbl   =  "QuantityLbl" + ID;
   var vQuantityStar  =  "QuantityStar" + ID;
   
   
   var vValueTxt   =  "ValueTxt" + ID;
   var vValueLbl   =  "ValueLbl" + ID;
   var vValueStar  =  "ValueStar" + ID;

  document.getElementById(vsavebutton).style.display     = "none";
  document.getElementById(vcancelbutton).style.display  = "none"; 
  document.getElementById(veditbutton).style.display      = "inline"; 
 document.getElementById(vdeletebutton).style.display      = "inline"; 
  
  document.getElementById(vProductTxt).style.display  = "none"; 
  document.getElementById(vProductLbl).style.display  = "inline"; 
  document.getElementById(vProductStar).style.display  = "none"; 
  
   document.getElementById(vQuantityTxt).style.display  = "none"; 
   document.getElementById(vQuantityStar).style.display  = "none"; 
   document.getElementById(vQuantityLbl).style.display  = "inline"; 
	  
   document.getElementById(vValueTxt).style.display  = "none"; 
   document.getElementById(vValueStar).style.display  = "none"; 
   document.getElementById(vValueLbl).style.display  = "inline"; 
	  
}


function RegionChange(RegionID,Terr,Head)
{	
	document.getElementById("RCCustomerSegment").value='';
	document.getElementById("RCCustomerRecID").value='';
	$("#ProductSegmentRCDiv").remove();
	
	document.getElementById("CustomerSegment").value='';
	document.getElementById("CustomerRecID").value='';
	$("#ProductSegmentDiv").remove();
	
	//document.getElementById("EmployeeRecID").value='';
	$('#EmployeeRecID').find('option').remove().end();
	 $('#PO').find('option').remove().end();
	
	 
	 $("#EmployeeRecID").append('<option value="">SELECT</option>'); 
	 $("#PO").append('<option value="">SELECT</option>');
	 
	
		
	
	 
	 if(Head==1)
	 {
		 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 }
	 
	 if(Terr==1)
	 {
	 $('#TerritoryRecID').find('option').remove().end(); //clear the customer ddl

	 var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('RegionTerritoryHQRecID').options.add(UserOption);
	 
 	 var rgionid = RegionID; //$('#RegionRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getTerritoryOnEmployee.php',
        type:'GET',
        data:{Region:rgionid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('TerritoryRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].TerritoryName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    });
	}
}


function TerritoryChange(RegionID,TerritoryID,Reg,Head)
{
	document.getElementById("RCCustomerSegment").value='';
	document.getElementById("RCCustomerRecID").value='';
	$("#ProductSegmentRCDiv").remove();
	
	document.getElementById("CustomerSegment").value='';
	document.getElementById("CustomerRecID").value='';
	$("#ProductSegmentDiv").remove();
	
	//document.getElementById("EmployeeRecID").value='';
	 
	 $('#EmployeeRecID').find('option').remove().end();
	 $('#PO').find('option').remove().end();
	 $('#CustomerRecID').find('option').remove().end();
	 $('#RCCustomerRecID').find('option').remove().end();
	 
	 $("#EmployeeRecID").append('<option value="">SELECT</option>'); 
	 $("#PO").append('<option value="">SELECT</option>');
	 
	 $("#CustomerRecID").append('<option value="">SELECT</option>'); 
	 $("#RCCustomerRecID").append('<option value="">SELECT</option>');

	 
	 if(Head==1)
	 {
	 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getHeadquarterOnEmployee.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid,Reg:Reg},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('RegionTerritoryHQRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].HRecID;
			option.text  = data[c].HQName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	}

}


function EmployeeChange(RegionID,TerritoryID,HeadquarterID)
{

	  //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;
	 var hqid		= HeadquarterID//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	$('#EmployeeRecID').find('option').remove().end(); 
	 
    //do the ajax call
    $.ajax({
        url:'getEmployee.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid,Headquarter:hqid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('EmployeeRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].ERecID;
			option.text  = data[c].EName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	

}




function CustomerChange(RegionID,TerritoryID,HeadquarterID)
{
	  //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;
	 var hqid		= HeadquarterID//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	 
	if(Edit.value=='')
	{
		var DocumentTypeRecID = document.getElementById("DocumentTypeRecID");
	}
	else
	{
		var DocumentTypeRecID = document.getElementById("DocumentTypeRecIDhdn");	
	}
	
	if(DocumentTypeRecID.value==1)
	{
		$('#CustomerRecID').find('option').remove().end(); 
		
		document.getElementById("CustomerSegment").value='';
		$("#ProductSegmentDiv").remove(); 
		//do the ajax call
		$.ajax({
			url:'getCustomer.php',
			type:'GET',
			data:{Region:rgionid,Territory:terid,Headquarter:hqid},
			dataType:'json',
			cache:false,
			success:function(data){
		
			//data=JSON.parse(data); //no need if dataType is set to json
			var ddl = document.getElementById('CustomerRecID');  	
					 
			for(var c=0;c<data.length;c++)
			{ 
				var option = document.createElement('option');
				
				option.value = data[c].CRecID;
				option.text  = data[c].CName;
										 
				ddl.appendChild(option);
			}
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
	}
	else
	{
		$('#RCCustomerRecID').find('option').remove().end(); 
		
		document.getElementById("RCCustomerSegment").value='';
		$("#ProductSegmentRCDiv").remove(); 
		
		//do the ajax call
		$.ajax({
			url:'getCustomer.php',
			type:'GET',
			data:{Region:rgionid,Territory:terid,Headquarter:hqid},
			dataType:'json',
			cache:false,
			success:function(data){
		
			//data=JSON.parse(data); //no need if dataType is set to json
			var ddl = document.getElementById('RCCustomerRecID');  	
					 
			for(var c=0;c<data.length;c++)
			{ 
				var option = document.createElement('option');
				
				option.value = data[c].CRecID;
				option.text  = data[c].CName;
										 
				ddl.appendChild(option);
			}
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
		
	}
	

}


//on Security Deposit Applicable Radio Button
 $('input[type=radio][name=SecurityDepositApplicable]').change(function() {
        if (this.value == 1) {
		document.getElementById('SecurityDepositCategoryDiv').style.display= "block";
        document.getElementById('SecurityDepositTypeDiv').style.display="block";
		document.getElementById('SecurityDepositNoDiv').style.display="block";
		document.getElementById('SecurityDepositAmountDiv').style.display="block";
		document.getElementById('SecurityDepositDateDiv').style.display="block";
		document.getElementById('BankNameDiv').style.display="block";
		document.getElementById('BranchNameDiv').style.display="block";
        }
        else if (this.value == 2) {
		document.getElementById('SecurityDepositCategoryDiv').style.display= "none";
        document.getElementById('SecurityDepositTypeDiv').style.display="none";
		document.getElementById('SecurityDepositNoDiv').style.display= "none";
		document.getElementById('SecurityDepositAmountDiv').style.display="none";
		document.getElementById('SecurityDepositDateDiv').style.display= "none";
		document.getElementById('BankNameDiv').style.display="none";
		document.getElementById('BranchNameDiv').style.display="none";
		 
		 document.getElementById('SecurityDepositCategory').value='';
		 document.getElementById('SecurityDepositType').value= '';
		 document.getElementById('SecurityDepositNo').value= '';
		 document.getElementById('SecurityDepositAmount').value= '';
		 document.getElementById('SecurityDepositDate').value= '';
		 document.getElementById('BankName').value='';
		 document.getElementById('BranchName').value='';
        }
    });
 
 
 
 //on IQ / OQ / PQ Applicable radio button
 $('input[type=radio][name=IQOQPQApplicable]').change(function() {
        if (this.value == 1) {
        document.getElementById('PerformedDateDiv').style.display="block";
		document.getElementById('IQOQPQFileDiv').style.display="block";
        }
        else if (this.value == 2) {
        document.getElementById('PerformedDateDiv').style.display="none";
		document.getElementById('IQOQPQFileDiv').style.display= "none";
		
		
		 document.getElementById('PerformedDate').value= '';
		 document.getElementById('fileuploadTXTx').value= '';

        }
    });
 
 /************************************on load IQ/OQ/PQ Applicable************************************************/
function IQOQPQAppl()
{
	 if (document.getElementById('IQOQPQApplicableHidn').value==1) {
         document.getElementById('PerformedDateDiv').style.display="block";
		document.getElementById('IQOQPQFileDiv').style.display="block";
        }
        else if (document.getElementById('IQOQPQApplicableHidn').value==2) {
         document.getElementById('PerformedDateDiv').style.display="none";
		document.getElementById('IQOQPQFileDiv').style.display= "none";
		
		
		 document.getElementById('PerformedDate').value= '';
		 document.getElementById('fileuploadTXTx').value= '';
        }
}
/***********************************security deposit appl end**********************************************************/ 

 
 
 /************************************on load security deposit applicable************************************************/
function SDAppl()
{
	 if (document.getElementById('SecurityDepositApplicableHidn').value==1) {
		 document.getElementById('SecurityDepositCategoryDiv').style.display= "block";
        document.getElementById('SecurityDepositTypeDiv').style.display= "block";
		document.getElementById('SecurityDepositNoDiv').style.display= "block";
		document.getElementById('SecurityDepositAmountDiv').style.display= "block";
		document.getElementById('SecurityDepositDateDiv').style.display= "block";
		document.getElementById('BankNameDiv').style.display= "block";
		document.getElementById('BranchNameDiv').style.display= "block";
        }
        else if (document.getElementById('SecurityDepositApplicableHidn').value==2) {
        document.getElementById('SecurityDepositCategoryDiv').style.display= "none";
		document.getElementById('SecurityDepositTypeDiv').style.display= "none";
		document.getElementById('SecurityDepositNoDiv').style.display= "none";
		document.getElementById('SecurityDepositAmountDiv').style.display= "none";
		document.getElementById('SecurityDepositDateDiv').style.display= "none";
		document.getElementById('BankNameDiv').style.display= "none";
		document.getElementById('BranchNameDiv').style.display= "none";
		
		
		 document.getElementById('SecurityDepositCategory').value='';
		 document.getElementById('SecurityDepositType').value= '';
		 document.getElementById('SecurityDepositNo').value= '';
		 document.getElementById('SecurityDepositAmount').value= '';
		 document.getElementById('SecurityDepositDate').value= '';
		 document.getElementById('BankName').value='';
		 document.getElementById('BranchName').value='';
		 
        }
}
/***********************************security deposit appl end**********************************************************/ 

function CustomerSegmentChange(CustomerID)
{
	
	  //clear the customer ddl
	 var cid 	= CustomerID;
	
	if(Edit.value=='')
	{
		var DocumentTypeRecID = document.getElementById("DocumentTypeRecID");
	}
	else
	{
		var DocumentTypeRecID = document.getElementById("DocumentTypeRecIDhdn");	
	}
	
	if(DocumentTypeRecID.value==1)
	{
		$('#CustomerSegment').value=''; 
		//do the ajax call
		$.ajax({
			url:'getCustomerSegment.php',
			type:'GET',
			data:{Customer:cid},
			dataType:'json',
			cache:false,
			success:function(data){
				
		
			//data=JSON.parse(data); //no need if dataType is set to json
			
		//	document.getElementById('CustomerSegment').value=data;  	
			
			for(var c=0;c<data.length;c++)
			{ 	
				document.getElementById('CustomerSegmentRecIDhdn').value = data[c].CSRecID;
				document.getElementById('CustomerSegment').value = data[c].CSName;
				
				document.getElementById('NextBtnDiv').style.display= "none";
				document.getElementById('SaveBtnDiv').style.display= "block";	
	
			}
			return ProductSegmentChange();
			
			
			
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
	}
	else
	{
		$('#RCCustomerSegment').value=''; 
		//do the ajax call
		$.ajax({
			url:'getCustomerSegment.php',
			type:'GET',
			data:{Customer:cid},
			dataType:'json',
			cache:false,
			success:function(data){
				
		
			//data=JSON.parse(data); //no need if dataType is set to json
			
		//	document.getElementById('CustomerSegment').value=data;  	
			
			for(var c=0;c<data.length;c++)
			{ 	
				document.getElementById('CustomerSegmentRecIDhdn').value = data[c].CSRecID;
				document.getElementById('RCCustomerSegment').value = data[c].CSName;
				
				document.getElementById('NextBtnDiv').style.display= "none";
				document.getElementById('SaveBtnDiv').style.display= "block";	
			}
			return ProductSegmentChange();
			

		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
	}
	

}




function ProductSegmentChange()
{
	  //clear the customer ddl
	// var cid 	= CustomerID;
	var Edit = document.getElementById("Edit");
	
	if(Edit.value=='')
	{
		var DocumentTypeRecID = document.getElementById("DocumentTypeRecID");
	}
	else
	{
		var DocumentTypeRecID = document.getElementById("DocumentTypeRecIDhdn");	
	}
	
	
	 var customerSeg = document.getElementById('CustomerSegmentRecIDhdn').value;
	 
	 
	
		//$("#ProductSegmentDiv :label").remove(); 
	
	//$('label[for=Parent]').remove();
	
	//alert(customerSeg);
	//$('#CustomerSegment').value=''; 
   
	if(DocumentTypeRecID.value==1)
	{
		//$("#ProductSegmentDiv :checkbox").next("label").remove();
		$("#ProductSegmentDiv").remove(); 
		$("#ProductSegmentLbl").remove();
		 //do the ajax call
		$.ajax({
			url:'getProductSegment.php',
			type:'GET',
			data:{customerSeg:customerSeg},
			dataType:'json',
			cache:false,
			success:function(data){
				
		
			//data=JSON.parse(data); //no need if dataType is set to json
			
		//	document.getElementById('CustomerSegment').value=data;  
		
			/*$("#RightDiv").add("div");
			$('div').attr('name', 'ProductSegmentDiv');
			$('div').attr('id', 'ProductSegmentDiv');
			*/
			var RightDiv = document.getElementById("RightDiv");
			
			var div = document.createElement("div");
			div.id = "ProductSegmentDiv";
			div.setAttribute("class" ,"form-group");
			RightDiv.appendChild(div);
			
			var ProductSegmentLbl = document.createElement('label');
			div.appendChild(ProductSegmentLbl);
			ProductSegmentLbl.id = "ProductSegmentLbl";
			var str = "*";
			var str1 = "Product Segment";
			var ProdSegStar = str.fontcolor("red");
			//ProductSegmentLbl.appendChild(document.createTextNode('Product Segment'));
			//ProductSegmentLbl.appendChild(document.createTextNode(ProdSegStar));
			
			document.getElementById("ProductSegmentLbl").innerHTML=str1+ProdSegStar;
			
			//line break///////////
			var br = document.createElement('br');
			div.appendChild(br);
			///
			
			var myDiv = document.getElementById("ProductSegmentDiv");
			var i=0;
			for(var c=0;c<data.length;c++)
			{ 
				var i=i+1;
			
				
				
				var checkBox = document.createElement("input");
				var label = document.createElement("label");
				checkBox.type = "checkbox";
				checkBox.name = "ProductSegment[]";
				checkBox.id = "ProductSegment"+i;
				
				checkBox.setAttribute("class" ,"checkbox-info");
				checkBox.value = data[c].PSRecID;
				checkBox.setAttribute("onchange" ,'return CustomerSegmentValidation();');

				myDiv.appendChild(checkBox);
				myDiv.appendChild(label);
				label.type ="label";
				label.appendChild(document.createTextNode(data[c].PSName));
				//alert(checkBox.onChange);
				
				//line break///////////
				var br = document.createElement('br');
				myDiv.appendChild(br);
			
			
			}
			//document.getElementByClassName('year').onchange = yearTable;
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		
		}); 
	
	}
	else
	{
		$("#ProductSegmentRCDiv").remove(); 
	//	$("#ProductSegmentRCLbl").remove();
	
		//$("#ProductSegmentRCDiv").remove(); 
		
		 //do the ajax call
		$.ajax({
        url:'getProductSegment.php',
        type:'GET',
        data:{customerSeg:customerSeg},
        dataType:'json',
        cache:false,
        success:function(data){
			
	
		//data=JSON.parse(data); //no need if dataType is set to json
	    //document.getElementById('CustomerSegment').value=data;  
			var LeftDiv = document.getElementById("LeftDiv");
			
			var div = document.createElement("div");
			div.id = "ProductSegmentRCDiv";
			div.setAttribute("class" ,"form-group");
			LeftDiv.appendChild(div);
			
			var ProductSegmentRCLbl = document.createElement('label');
			div.appendChild(ProductSegmentRCLbl);
			ProductSegmentRCLbl.id = "ProductSegmentRCLbl";
			
			var str1 = "Product Segment";
			
			//ProductSegmentLbl.appendChild(document.createTextNode('Product Segment'));
			//ProductSegmentLbl.appendChild(document.createTextNode(ProdSegStar));
			
			document.getElementById("ProductSegmentRCLbl").innerHTML=str1;
			
			//line break///////////
			var br = document.createElement('br');
			div.appendChild(br);
			///
	
			var myDiv = document.getElementById("ProductSegmentRCDiv");
			var i=0;
			for(var c=0;c<data.length;c++)
			{ 
				var i=i+1;
				
				var checkBox = document.createElement("input");
				var label = document.createElement("label");
				checkBox.type = "checkbox";
				checkBox.name = "RCProductSegment[]";
				checkBox.id = "RCProductSegment"+i;
				checkBox.value = data[c].PSRecID;
				
				checkBox.setAttribute("onchange" ,'return CustomerSegmentValidation();');
				myDiv.appendChild(checkBox);
				myDiv.appendChild(label);
				label.type ="label";
				label.appendChild(document.createTextNode(data[c].PSName));
				//alert(checkBox.id);
				
				//line break///////////
				var br = document.createElement('br');
				myDiv.appendChild(br);
			
			
			}
		//document.getElementByClassName('year').onchange = yearTable;
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		
		}); 
	
		
	}
	

}


function callTerritoryChange()
{
}


$("#DesignationRecID").change(function(){	 
 	 var designationid = $(this).find("option:selected").attr('value'); // returns value
	 
	 document.getElementById('RegionRecID').selectedIndex=0;
	 
	 $('#TerritoryRecID').find('option').remove().end();
	 $('#RegionTerritoryHQRecID').find('option').remove().end();
	 
	 $("#TerritoryRecID").append('<option value="">SELECT</option>'); 
	 $("#RegionTerritoryHQRecID").append('<option value="">SELECT</option>');
	
    //do the ajax call
    $.ajax({
        url:'getDesApplicableFlagOnEmployee.php',
        type:'GET',
        data:{Designation:designationid},
        dataType:'json',
        cache:false,
        success:function(data){
		 
		for(var c=0;c<data.length;c++)
		{ 
			var Region 		= data[c].RegionApplicable;
			var Territory 	= data[c].TerritoryApplicable;
			var Headquarter = data[c].HeadquarterApplicable;	
			
			document.getElementById('RegionApplicable').value 		= Region;
			document.getElementById('TerritoryApplicable').value 	= Territory;
			document.getElementById('HeadquarterApplicable').value 	= Headquarter;
			
			if(Region==1)
			{  
				$('#RegionDiv').show();
				$('#RegionRecID').attr('required',true);	
			}
			else
			{
				$('#RegionRecID').attr('required',false);	
				$('#RegionDiv').hide();
			}
			
			if(Territory==1)
			{
				$('#TerritoryDiv').show();
				$('#TerritoryRecID').attr('required',true);
				
				if(Region==0)
				{
					RegionChange('-1',Territory,Headquarter);
				}
			}
			else
			{
				$('#TerritoryRecID').attr('required',false);				  
				$('#TerritoryDiv').hide();

			}
			
			if(Headquarter==1)
			{
				$('#HeadquarterDiv').show();
				$('#RegionTerritoryHQRecID').attr('required',true);
				
				if(Region==0 && Territory==0)
				{
					TerritoryChange('-1','-1',Region,Territory)
				}
			}
			else
			{
				$('#RegionTerritoryHQRecID').attr('required',false);
				$('#HeadquarterDiv').hide();
			}
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});


function POChange(POID,Edit,InstallationDocRecID)
{	
	 
	 $('#Instrument').find('option').remove().end(); //clear the customer ddl
var DocIndexProductID = document.getElementById('DocIndexProductIDhdn').value;
	 var UserOption = new Option('SELECT', '', false, false);
	//var POID = document.getElementById('PORecIDhdn').value;	
	
 	 var PO = POID; //$('#RegionRecID').find("option:selected").attr('value'); // returns value
	 var Editvar=Edit;
	// alert(PO);
	 //alert(Editvar);
	 var InstallationDocRecID=InstallationDocRecID;
    //do the ajax call
    $.ajax({
        url:'getInstrument.php',
        type:'GET',
        data:{PO:PO,Edit:Editvar,InstallationDocRecID:InstallationDocRecID},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('Instrument');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RecID;
			option.text  = data[c].InstrumentName;			                         
			ddl.appendChild(option);
		}
		$('#Instrument option').each(function() {
   		 if($(this).val() == DocIndexProductID) {
         $(this).prop("selected", true);
		 }
		}); 
		
/*		var ddlPO = document.getElementById('PO');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.text  = data[c].HeaderRecID;
			option.text  = data[c].PONumber;
			                         
			ddlPO.appendChild(option);
		}
		$('#PO option').each(function() {
   		 if($(this).val() == POID) {
         $(this).prop("selected", true);
		 }
		}); */
		
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    });
	
}



function DocIndexchildvalidation()
{
	var Product = document.getElementById('Product');	
	var Quantity = document.getElementById('Quantity');	
	var Value = document.getElementById('Value');	
	
	if(Product.value!='')
	{
		if(Quantity.value!='' && Quantity.value>0)
		{
			if(Value.value!='' && Value.value>0)
			{
				return true;
			}
			else
			{
				toastr.error("Enter Valid Product Value!");
				document.getElementById('Value').focus();
				return false;	
			}
		}
		else
		{
			toastr.error("Enter Valid Quantity!");
			document.getElementById('Quantity').focus();
			return false;	
		}
	}
	else
	{
		toastr.error("Enter Product!");
		document.getElementById('Product').focus();
		return false;
	}
}




function SubTypeChange(DocType)
{	
	 
	 $('#DocSubType').find('option').remove().end(); //clear the customer ddl

	 var UserOption = new Option('SELECT', '', false, false);
	// window.document.getElementById('DocSubType').options.add(UserOption);
	 
 	 var doctypeid = DocType; 
	 //$('#RegionRecID').find("option:selected").attr('value'); // returns value
	var SubTypeRecID = document.getElementById('SubTypeRecIDHdn').value;
	
    //do the ajax call
    $.ajax({
        url:'getSubType.php',
        type:'GET',
        data:{DocType:doctypeid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('DocSubType');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].DocTypeName;
			                         
			ddl.appendChild(option);
		}
		$('#DocSubType option').each(function() {
				 if($(this).val() == SubTypeRecID) {
				 $(this).prop("selected", true);
				 }
			});
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    });
}





function RegionChangeView(RegionID,Terr,Head)
{	
	
	
	 if(Head==1)
	 {
		 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 }
	 
	 if(Terr==1)
	 {
	 $('#TerritoryRecID').find('option').remove().end(); //clear the customer ddl

	 var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('RegionTerritoryHQRecID').options.add(UserOption);
	 
 	 var rgionid = RegionID; //$('#RegionRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getTerritoryOnEmployee.php',
        type:'GET',
        data:{Region:rgionid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('TerritoryRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].TerritoryName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    });
	}
}


function TerritoryChangeView(RegionID,TerritoryID,Reg,Head)
{
	
	
		
	 if(Head==1)
	 {
	 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getHeadquarterOnEmployee.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid,Reg:Reg},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('RegionTerritoryHQRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].HRecID;
			option.text  = data[c].HQName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	}

}




function POChangeOnRegTerrHQ(RegionID,TerritoryID,HeadquarterID)
{
	  //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;
	 var hqid		= HeadquarterID//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	 
	 var Edit		=document.getElementById("Edit").value
	$('#PO').find('option').remove().end(); 
    //do the ajax call
    $.ajax({
        url:'getPO.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid,Headquarter:hqid,Edit:Edit},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('PO');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].DocIndexRecID;
			option.text  = data[c].DocNo;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	

}


function resetDocumentIndex()
{
	var RegionApplicable = document.getElementById('RegionApplicable').value;
	var TerritoryApplicable = document.getElementById('TerritoryApplicable').value;
	var HeadquarterApplicable = document.getElementById('HeadquarterApplicable').value;

		if(RegionApplicable==1)
		 {
			// document.getElementById('RegionTextDiv').style.display= "block";	 
			 var RegionRecID = document.getElementById('RegionRecIDHdn').value.trim(); 
		 }
		 else
		 {
		 	//document.getElementById('RegionDiv').style.display= "block";
			document.getElementById('RegionRecID').value='';
		 }
		 
		 if(TerritoryApplicable==1)
		 {
			// document.getElementById('TerritoryTextDiv').style.display= "block";	
			 var TerritoryRecID 			= document.getElementById('TerritoryRecIDHDN').value.trim(); 
		 	
		 }
		 else
		 {
		 	//document.getElementById('TerritoryDiv').style.display= "block";
			document.getElementById('TerritoryRecID').value='';
		 }
	 
		 if(HeadquarterApplicable==1)
		 {
		 	//document.getElementById('HeadquarterTextDiv').style.display= "block";
			var RegionTerritoryHQRecID	= document.getElementById('HQRecIDHdn').value.trim();
		 }
		 else
		 {
			//document.getElementById('HeadquarterDiv').style.display= "block";
			document.getElementById('RegionTerritoryHQRecID').value='';		
		 }

	document.getElementById('Customer').value='';
	document.getElementById('DocumentNo').value='';
	document.getElementById('DocumentTypeRecID').value='';
	return false;
	
	
}