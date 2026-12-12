// JavaScript Document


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

function DistributorChange(RegionID,TerritoryID,HeadquarterID)
{
	  //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;
	 var hqid		= HeadquarterID//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	$('#DistributorRecID').find('option').remove().end(); 
    //do the ajax call
    $.ajax({
        url:'getDistributor.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid,Headquarter:hqid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('DistributorRecID');  	
				 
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


function resetPrimarySale()
{
	document.getElementById('RegionRecID').value='';
	document.getElementById('TerritoryRecID').value='';
	document.getElementById('RegionTerritoryHQRecID').value='';
	document.getElementById('DistributorRecID').value='';
	document.getElementById('InvoiceNo').value='';
	document.getElementById('ProductCode').value='';
	return false;
	
	
}




function PrimarySaleConfirmBoxMsg(key)
{
	var result = confirm("Are You Sure?");
	if(result==true)
	{
		 $.ajax({
        url:'PrimarySaleDel.php',
        type:'GET',
        data:{RecID:key},
        dataType:'json',
        cache:false,
        success:function(data){
	
		
		 },
        error:function(jxhr){
        alert(jxhr.responseText);

		}
		}); 
		 
		 	var daterange				= document.getElementById('daterange').value.trim();

		//	var RegionRecID				= document.getElementById('RegionRecID').value.trim();
			//var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
			//var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
			var DistributorRecID	 	= document.getElementById('DistributorRecID').value.trim();
			var InvoiceNo	 			= document.getElementById('InvoiceNo').value.trim();
			var ProductCode			 	= document.getElementById('ProductCode').value.trim();

//alert(daterange);
//alert(uploadeddaterange);
//var DocDateRange	 	= document.getElementById('DocDateRange');
//var UDRange	 			= document.getElementById('UDRange');



			$('.datatable').DataTable( {
				scrollY:        "362px",
				scrollX:        true,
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
							{class: "Viewtd resultstdleft" ,"orderable": false},
							{class: "Viewtd resultstdleft" ,"orderable": false},
							{class: "Viewtd resultstdleft" ,"orderable": false},
							{class: "Viewtd resultstdleft" ,"orderable": false},
							{class: "Viewtd resultstdright","orderable": false },
							{class: "Viewtd resultstdright","orderable": false },
							{class: "Viewtd resultstdright","orderable": false },
                            {class: "Viewtd resultstdright","orderable": false },
							{class: "Viewtd resultstdleft" ,"orderable": false},
							{class: "Viewtd resultstdcenter","orderable": false}
							
							
						  ],
				ajax:{
						url :"getPrimarySale.php", // json datasource
						type: "post",  // method  , by default get
						data:{daterange:daterange,DistributorRecID:DistributorRecID,InvoiceNo:InvoiceNo,ProductCode:ProductCode},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="14" style="text-align:left">No data found in the server</th></tr></tbody>');					 
							$(".datatable_processing").css("display","none");
							
						}
					},
				serverSide: true,
				paging: true,
				"language": { "emptyTable":     "No data available in table" },
				responsive: true	
			});
				return false;
		
			
	
	}
	else
	{
		return false;
	}
}

function check(psrecid)
{
        if(document.getElementById("Active"+psrecid).checked==true) 
         {
             $.ajax({
            url:'InsertDeleteCheckedRecordInTemp.php',
            type:'GET',
            data:{PSRecID:psrecid,Checked:1},
            dataType:'json',
            cache:false,
            success:function(data){


             },
            error:function(jxhr){
            alert(jxhr.responseText);

            }
            }); 
         }
    else
        {
             $.ajax({
            url:'InsertDeleteCheckedRecordInTemp.php',
            type:'GET',
            data:{PSRecID:psrecid,Checked:0},
            dataType:'json',
            cache:false,
            success:function(data){


             },
            error:function(jxhr){
            alert(jxhr.responseText);

            }
            }); 
        }
   
}

function BulkDelete()
{
            $.ajax({
            url:'DeleteRecordFromTempAndPS.php',
            type:'GET',
            data:{PSRecID:1},
            dataType:'json',
            cache:false,
            success:function(data){

                location.reload();
             },
            error:function(jxhr){
            alert(jxhr.responseText);

            }
            }); 
}