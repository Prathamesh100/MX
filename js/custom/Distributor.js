// JavaScript Document

$(document).ready(function() {

var DistributorName			= document.getElementById('DistributorName').value.trim();


var RegionApplicable		= document.getElementById('RegionApplicable').value.trim();
var TerritoryApplicable		= document.getElementById('TerritoryApplicable').value.trim();
var HeadquarterApplicable	= document.getElementById('HeadquarterApplicable').value.trim();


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
		 var HeadquarterRecID	= document.getElementById('HeadquarterRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('HeadquarterDiv').style.display= "none";
		 var HeadquarterRecID	= document.getElementById('LoggedINHeadquarterRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "block";
	}


var Status 					= document.getElementById('Status').checked;

if(Status)
{
	var Active = 1;
}
else
{
	var Active = 0;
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
					{class: "Viewtd resultstdcenter" ,"orderable": false},
					{class: "Viewtd resultstdcenter","orderable": false }
					
				  ],
		ajax:{
				url :"getDistributor.php", // json datasource
				type: "post",  // method  , by default get
				data:{RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,HeadquarterRecID:HeadquarterRecID,DistributorName:DistributorName,Active:Active},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="4" style="text-align:left">No data found in the server</th></tr></tbody>');					 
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
	 $('#HeadquarterRecID').find('option').remove().end();
 	 var rgionid = $(this).find("option:selected").attr('value'); // returns value
	
	//*******Headquarter dropdown null********/
	var hq = document.getElementById('HeadquarterRecID');  	
	var HQoption = document.createElement('option');
			
			HQoption.value = '';
			HQoption.text  = 'SELECT';
	hq.appendChild(HQoption);
	//**************************************/
    
	
	//do the ajax call
	$.ajax({
        url:'getTerritoryOnDistributor.php',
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






/***********************Fetch HQ ***************************************/

$("#TerritoryRecID").change(function(){
	 $('#HeadquarterRecID').find('option').remove().end(); //clear the customer ddl
	 
 	 var rgionid = $('#RegionRecID').find("option:selected").attr('value');
	 var territoryid = $(this).find("option:selected").attr('value');// returns value
	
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
		var ddl = document.getElementById('HeadquarterRecID');  	
				 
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
	
});



