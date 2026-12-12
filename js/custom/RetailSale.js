// JavaScript Document
$(document).ready(function() {
						   
	return RegionTerritoryHQHideShow();					   
						   
});


function RegionTerritoryHQHideShow()
{

	var RegionApplicable = document.getElementById('RegionApplicableHdn').value;
	var TerritoryApplicable = document.getElementById('TerritoryApplicableHdn').value;
	var HeadquarterApplicable = document.getElementById('HeadquarterApplicableHdn').value;
	
	 if(RegionApplicable==1)
	 {
		 document.getElementById('RegionTextDiv').style.display= "block";	
		 document.getElementById('RegionDiv').style.display= "none";
	 }
	 else
	 {
		document.getElementById('RegionDiv').style.display= "block";
		document.getElementById('RegionTextDiv').style.display= "none";
	 }
	 
	 
	  if(TerritoryApplicable==1)
	 {
		 document.getElementById('TerritoryTextDiv').style.display= "block";	 
		 document.getElementById('TerritoryDiv').style.display= "none";
	 }
	 else
	 {
		document.getElementById('TerritoryDiv').style.display= "block";
		document.getElementById('TerritoryTextDiv').style.display= "none";	 
	 }
	 
	 if(HeadquarterApplicable==1)
	 {
		document.getElementById('HeadquarterTextDiv').style.display= "block";
		document.getElementById('HeadquarterDiv').style.display= "none";
	 }
	 else
	 {
		 document.getElementById('HeadquarterTextDiv').style.display= "none";
		 document.getElementById('HeadquarterDiv').style.display= "block";
	 }
}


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




