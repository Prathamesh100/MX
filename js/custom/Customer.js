// JavaScript Document


$(document).ready(function() {

var CustomerName 			= document.getElementById('CustomerName').value.trim();
var CustomerSegmentRecID	= document.getElementById('CustomerSegmentRecID').value.trim();

var RegionApplicable		= document.getElementById('RegionApplicable').value.trim();
var TerritoryApplicable		= document.getElementById('TerritoryApplicable').value.trim();
var HeadquarterApplicable	= document.getElementById('HeadquarterApplicable').value.trim();

    
if($('#Active').is(':checked'))
{
	var Status = 'Active';
}
else if($('#All').is(':checked'))
{
	var Status = 'All';
}

	if(RegionApplicable!=1)
	{
		 document.getElementById('RegionDiv').style.display= "block";
		 var RegionRecID				= document.getElementById('RegionRecID').value.trim();
		 document.getElementById('RegionTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('RegionDiv').style.display= "none";
		 var RegionRecID			= document.getElementById('LoggedINRegionRecID').value.trim();
		 document.getElementById('RegionTextDiv').style.display= "block";
	}

	if(TerritoryApplicable!=1)
	{
		 document.getElementById('TerritoryDiv').style.display= "block";
		 var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
		 document.getElementById('TerritoryTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('TerritoryDiv').style.display= "none";
		 var TerritoryRecID		= document.getElementById('LoggedINTerritoryRecID').value.trim();
		 document.getElementById('TerritoryTextDiv').style.display= "block";
	}

	if(HeadquarterApplicable!=1)
	{
		 document.getElementById('HeadquarterDiv').style.display= "block";
		 var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('HeadquarterDiv').style.display= "none";
		 var RegionTerritoryHQRecID	= document.getElementById('LoggedINHeadquarterRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "block";
	}

//alert(RegionTerritoryHQRecID);
	$('.datatable').DataTable( {
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdcenter" ,"orderable": false}
					
				  ],
		ajax:{
				url :"getCustomer.php", // json datasource
				type: "post",  // method  , by default get
				data:{RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,CustomerName:CustomerName,CustomerSegmentRecID:CustomerSegmentRecID,Status:Status},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="7" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":     "No data available in table" },
		responsive: true		
 	});
});



$("#RegionRecID").change(function(){
	 $('#TerritoryRecID').find('option').remove().end(); //clear the customer ddl
	 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 
	 var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('RegionTerritoryHQRecID').options.add(UserOption);
	 
 	 var rgionid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getTerritoryOnCustomer.php',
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
	
});


$("#TerritoryRecID").change(function(){
	 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 
	 var rgionid = $('#RegionRecID').find("option:selected").attr('value'); // returns value
 	 var terid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getHeadquarterOnCustomer.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid},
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
	
});



$("#CustomerSegmentRecID").change(function(){
	 $('#CustomerSubSegmentRecID').find('option').remove().end(); //clear the customer ddl
	 
	
	 
 	 var custsegid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getSubSegmentOnCustSeg.php',
        type:'GET',
        data:{CustomerSegmentRecID:custsegid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var dl = document.getElementById('CustomerSubSegmentRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].SRecID;
			option.text  = data[c].SubSegName;
			                         
			dl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});




$("#StateRecID").change(function(){
	 $('#DistrictRecID').find('option').remove().end(); //clear the customer ddl

	 
	/* var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('DistrictRecID').options.add(UserOption);
	 */
 	 var stateid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getDistrictOnCustomer.php',
        type:'GET',
        data:{State:stateid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('DistrictRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].DRecID;
			option.text  = data[c].DistrictName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});


///Child validations
function CustCCheckValidation(id)
{
	var ContactPersonName	= $('#ContactPersonName'+id).val().trim();
    var PhoneNo	            = $('#PhoneNo'+id).val().trim();
    var EmailID	            = $('#EmailID'+id).val().trim();

	if(ContactPersonName=='')
	{
        toastr.error("Enter Contact Person Name!");
		$('#ContactPersonName'+id).focus();
		return false;	
	}
    else if(PhoneNo=='')
	{
        toastr.error("Enter Phone No!");
		$('#PhoneNo'+id).focus();
		return false;	
	}
	else
	{
		if(id=='' && id!='0')
		{
			$('#AddBtn'+id).prop('type','submit');
			$("#CustomerNewForm").submit();
			return true;
		}
		else
		{
			$('#SaveBtn'+id).prop('type','submit');
			$("#CustomerNewForm").submit();
			return true;
		}
	}
}

function deletechkCustC(id)
{
	var result = confirm("Are you sure?");
	
	if(result==true)
	{
		$('#DeleteBtn'+id).prop('type','submit');
		$("#CustomerNewForm").submit();
		return true;
	}
	else
	{
		return false;
	}
}


var ContactEditMode	= 0;

function EditCustCChild(id)
{
	var ContactPersonNameLabel	= 'ContactPersonNameLabel'+id;
    var PhoneNoLabel			= 'PhoneNoLabel'+id;
    var EmailIDLabel			= 'EmailIDLabel'+id;
    
	var ContactPersonName	    = 'ContactPersonName'+id;
    var PhoneNo	                = 'PhoneNo'+id;
    var EmailID	                = 'EmailID'+id;
	
	var editbutton			= 'EditBtn'+id;
	var savebutton			= 'SaveBtn'+id;
	var cancelbutton		= 'NotSaveBtn'+id;
	var deletebutton		= 'DeleteBtn'+id;
	
	if(ContactEditMode==0)
	{
		ContactEditMode= 1;		
		document.getElementById(ContactPersonNameLabel).style.display='none';
        document.getElementById(PhoneNoLabel).style.display='none';
        document.getElementById(EmailIDLabel).style.display='none';
        
		document.getElementById(ContactPersonName).style.display='inline';
        document.getElementById(PhoneNo).style.display='inline';
        document.getElementById(EmailID).style.display='inline';
		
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
