// JavaScript Document


function PackSizeValidation()
{
	var PackSize		= document.getElementById('PackSize');
	var UnitOfMeasure		= document.getElementById('UnitOfMeasure');
	var UnitSize		= document.getElementById('UnitSize');
	
	
	if(PackSize.value.trim()!='' && PackSize.value>0)
	{
		if(UnitSize.value.trim()!='' && UnitSize.value>0)
		{
			if(UnitOfMeasure.value.trim()!=-1)
			{
				return true;
			}
			else
			{
				toastr.error("Select Unit Of Measure!");
				UnitOfMeasure.focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter valid Unit Size!");
			UnitSize.focus();
			return false;
		}
	}
	else
	{
		toastr.error("Enter valid Pack Size!");
		PackSize.focus();
		return false;
	}
}
	
	

