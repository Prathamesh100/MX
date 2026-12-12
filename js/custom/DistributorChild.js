function RegionChangex(id)
{

	 $('#TerritoryRecID'+id).find('option').remove().end(); //clear the customer ddl
	 $('#HeadquarterRecID'+id).find('option').remove().end();
 	 //var rgionid = $(this).find("option:selected").attr('value'); // returns value
	var rgionid=document.getElementById('RegionRecID'+id).value;
	//*******Headquarter dropdown null********//
	var hq = document.getElementById('HeadquarterRecID'+id);  	
	var HQoption = document.createElement('option');
			
			HQoption.value = '';
			HQoption.text  = 'SELECT';
			hq.appendChild(HQoption);
	//**************************************//
    
	
	//do the ajax call
	$.ajax({
        url:'getTerritoryOnDistributor.php',
        type:'GET',
        data:{Region:rgionid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('TerritoryRecID'+id);  	
				 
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





/***********************Fetch HQ ***************************************/
function TerritoryChangex(id)
{

	 $('#HeadquarterRecID'+id).find('option').remove().end(); //clear the customer ddl
	 
 	 var rgionid = $('#RegionRecID'+id).find("option:selected").attr('value');
	 //var territoryid = $(this).find("option:selected").attr('value');// returns value
	var territoryid=document.getElementById('TerritoryRecID'+id).value;
	//alert(rgionid);
	//alert(territoryid);
    //do the ajax call
    $.ajax({
        url:'getHeadquarterOnDistributor.php',
        type:'GET',
        data:{Region:rgionid,Territory:territoryid},
        dataType:'json',
        cache:false,
        success:function(data){
		

		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('HeadquarterRecID'+id);  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].RegionTerritoryHQName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
}





function DistributorChildValidation(id)
{
	
	 var RegionRecID				= document.getElementById('RegionRecID'+id).value.trim();
	 var TerritoryRecID				= document.getElementById('TerritoryRecID'+id).value.trim();
	 var HeadquarterRecID			= document.getElementById('HeadquarterRecID'+id).value.trim();
	 
	 if(RegionRecID!='')
	 {
		 if(TerritoryRecID!='')
		 {
			 if(HeadquarterRecID!='')
			 {
				if(id=='')
				{
					$('#AddBtn'+id).prop('type','submit');
					$("#DistributorChildNewForm").submit();
					return true;
				}
				else
				{
					$('#SaveBtn'+id).prop('type','submit');
					$("#DistributorChildNewForm").submit();
					return true;
				}
			 }
			 else
			 {
				toastr.error("Select Headquarter");
				document.getElementById('HeadquarterRecID'+id).focus();
				return false;
			 }
		 }
		 else
		 {
			toastr.error("Select Territory");
			document.getElementById('TerritoryRecID'+id).focus();
			return false; 
		 }
	 }
	 else
	 {
		toastr.error("Select Region");
		document.getElementById('RegionRecID'+id).focus();
		return false; 
	 }
}

var DisChildEditMode=0;
function EditDistributorChild(id)
{
	var RegionLabel				= 'RegionLabel'+id;
	var RegionRecID				= 'RegionRecID'+id;
	
	var TerritoryLabel			= 'TerritoryLabel'+id;
	var TerritoryRecID			= 'TerritoryRecID'+id;
	
	var HQLabel					= 'HQLabel'+id;
	var HeadquarterRecID		= 'HeadquarterRecID'+id;
	
	var editbutton			= 'EditBtn'+id;
	var savebutton			= 'SaveBtn'+id;
	var cancelbutton		= 'NotSaveBtn'+id;
	var deletebutton		= 'DeleteBtn'+id;
	
	if(DisChildEditMode==0)
	{
		DisChildEditMode= 1;		
		
		document.getElementById(RegionLabel).style.display='none';
		document.getElementById(RegionRecID).style.display='inline';
		
		document.getElementById(TerritoryLabel).style.display='none';
		document.getElementById(TerritoryRecID).style.display='inline';
		
		document.getElementById(HQLabel).style.display='none';
		document.getElementById(HeadquarterRecID).style.display='inline';
		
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

function cancelfunctionx(id)
{
	$('#NotSaveBtn'+id).prop('type','submit');
	$("#DistributorChildNewForm").submit();
}

function deletechkDisChild(id)
{
	var result = confirm("Are you sure?");
	
	if(result==true)
	{
		$('#DeleteBtn'+id).prop('type','submit');
		$("#DistributorChildNewForm").submit();
		return true;
	}
	else
	{
		return false;
	}
}

function checkTotalDistChild(totalrec)
{
	if(totalrec<=0)
	{
		toastr.error('Please add at least one Record');
	}
	else
	{
		window.location.href='DistributorView.php';
	}
}
