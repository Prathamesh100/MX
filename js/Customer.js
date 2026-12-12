// JavaScript Document


$(document).ready(function() {

var CustomerName 			= document.getElementById('CustomerName').value.trim();
var CustomerSegmentRecID	= document.getElementById('CustomerSegmentRecID').value.trim();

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
					{class: "Viewtd resultstdleft" },
					{class: "Viewtd resultstdleft" },
					{class: "Viewtd resultstdleft" },
					{class: "Viewtd resultstdleft" },
					{class: "Viewtd resultstdleft" },
					{class: "Viewtd resultstdleft" },
					{class: "Viewtd resultstdcenter" }
					
				  ],
		ajax:{
				url :"getCustomer.php", // json datasource
				type: "post",  // method  , by default get
				data:{RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,CustomerName:CustomerName,CustomerSegmentRecID:CustomerSegmentRecID},
				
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