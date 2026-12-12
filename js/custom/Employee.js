// JavaScript Document

$(document).ready(function() {
var RegionRecID				= document.getElementById('RegionRecID').value.trim();
var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
var EmployeeCode 			= document.getElementById('EmployeeCode').value.trim();
var EmployeeName 			= document.getElementById('EmployeeName').value.trim();

if($('#Active').is(':checked'))
{
	var Status = 'Active';
}
else if($('#All').is(':checked'))
{
	var Status = 'All';
}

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
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdcenter" ,"orderable": false}
					
				  ],
		ajax:{
				url :"getEmployee.php", // json datasource
				type: "post",  // method  , by default get
				data:{RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,Status:Status,EmployeeCode:EmployeeCode,EmployeeName:EmployeeName},
				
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


function RegionChange(RegionID,Terr,Head)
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


function TerritoryChange(RegionID,TerritoryID,Reg,Head)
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



$(document).ready(function(){
	DisplayUserRights();
});

$("#UserRoleRecID").change(function(){
    DisplayUserRights();
});

function DisplayUserRights()
{
	var UserRole=document.getElementById('UserRoleRecID').value;

	if(UserRole !=-1)
	{
		$.ajax({
			url:'getPermission.php',
			type:'GET',
			data:{textval:UserRole},
			dataType:'json',
			cache:false,
			success:function(data){
		
			document.getElementById('UserRoleDiv').innerHTML = data;    

		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
	
    	}); 
	}
	else
	{
		document.getElementById('UserRoleDiv').innerHTML = '';    
	}
}





function ChangePasswordValidation()
{
	var NewPassword=document.getElementById('NewPassword').value;
	var ConfirmPassword=document.getElementById('ConfirmPassword').value;
	
	if(NewPassword!='')
	{
		if(ConfirmPassword!='')
		{
			if(NewPassword==ConfirmPassword)
			{
				return true;
			}
			else
			{
				toastr.error("Password does not match");
				document.getElementById('NewPassword').focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter Confirm Password");
			document.getElementById('ConfirmPassword').focus();
			return false;	
		}
	}
	else
	{
		toastr.error("Enter New Password");
		document.getElementById('NewPassword').focus();
		return false;	
	}
	
}