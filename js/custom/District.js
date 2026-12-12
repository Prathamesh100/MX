// JavaScript Document


function DistrictCheckValidation(id)
{
	var DistrictName	= $('#DistrictName'+id).val().trim();

	if(DistrictName!='')
	{	
		if(id=='' && id!='0')
		{
			$('#AddBtn'+id).prop('type','submit');
			$("#StateNewForm").submit();
			return true;
		}
		else
		{
			$('#SaveBtn'+id).prop('type','submit');
			$("#StateNewForm").submit();
			return true;
		}
	}
	else
	{
		toastr.error("Enter District!");
		$('#DistrictName'+id).focus();
		return false;
	}
}

var DistrictEditMode	= 0;

function EditDistrictChild(id)
{
	var DistrictLabel		= 'DistrictLabel'+id;
	var DistrictName		= 'DistrictName'+id;
	
	var editbutton			= 'EditBtn'+id;
	var savebutton			= 'SaveBtn'+id;
	var cancelbutton		= 'NotSaveBtn'+id;
	var deletebutton		= 'DeleteBtn'+id;
	
	if(DistrictEditMode==0)
	{
		DistrictEditMode= 1;		
		document.getElementById(DistrictLabel).style.display='none';
		document.getElementById(DistrictName).style.display='inline';
		
		document.getElementById(editbutton).style.display='none';
		document.getElementById(savebutton).style.display='inline';
		document.getElementById(cancelbutton).style.display='inline';
		document.getElementById(deletebutton).style.display='none';
	}
	else
	{
		toastr.error('Save previous record');
	}	
}

function cancelfunction(id)
{
	$('#NotSaveBtn'+id).prop('type','submit');
	$("#StateNewForm").submit();
}

function deletechkDistrict(id)
{
	var result = confirm("Are you sure?");
	
	if(result==true)
	{
		$('#DeleteBtn'+id).prop('type','submit');
		$("#StateNewForm").submit();
		return true;
	}
	else
	{
		return false;
	}
}

function checkTotalDistrict(totalrec)
{
	if(totalrec<=0)
	{
		toastr.error('Please add at least one District to this State');
	}
	else
	{
		window.location.href='StateView.php';
	}
}


	
// JavaScript Document