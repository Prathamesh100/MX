// JavaScript Document


function HQCheckValidation(id)
{
	var RegionTerritoryHQName	= $('#RegionTerritoryHQName'+id).val().trim();

	if(RegionTerritoryHQName!='')
	{	
		if(id=='' && id!='0')
		{
			$('#AddBtn'+id).prop('type','submit');
			$("#TerritoryNewForm").submit();
			return true;
		}
		else
		{
			$('#SaveBtn'+id).prop('type','submit');
			$("#TerritoryNewForm").submit();
			return true;
		}
	}
	else
	{
		toastr.error("Enter Headquarter!");
		$('#RegionTerritoryHQName'+id).focus();
		return false;
	}
}

var HQEditMode	= 0;

function EditHQChild(id)
{
	var HQLabel					= 'HQLabel'+id;
	var RegionTerritoryHQName	= 'RegionTerritoryHQName'+id;
	
	var editbutton			= 'EditBtn'+id;
	var savebutton			= 'SaveBtn'+id;
	var cancelbutton		= 'NotSaveBtn'+id;
	var deletebutton		= 'DeleteBtn'+id;
	
	if(HQEditMode==0)
	{
		HQEditMode= 1;		
		document.getElementById(HQLabel).style.display='none';
		document.getElementById(RegionTerritoryHQName).style.display='inline';
		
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
	$("#TerritoryNewForm").submit();
}

function deletechkHQ(id)
{
	var result = confirm("Are you sure?");
	
	if(result==true)
	{
		$('#DeleteBtn'+id).prop('type','submit');
		$("#TerritoryNewForm").submit();
		return true;
	}
	else
	{
		return false;
	}
}

function checkTotalHQ(totalrec)
{
	if(totalrec<=0)
	{
		toastr.error('Please add at least one Headquarter to this territory');
	}
	else
	{
		window.location.href='TerritoryView.php';
	}
}


	
