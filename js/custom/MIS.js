// JavaScript Document

function getValue(elementname) 
{
    returnvalue = window.document.getElementById(elementname).value;
	return returnvalue;
}


$(document).ready(function() {
   
    
   
    $("#view").attr('disabled', true);
    $("#downloadpdf").attr('disabled', true);
    $("#downloadcsv").attr('disabled', false);
    
    $("#view").prop('checked', false);
    $("#downloadpdf").prop('checked', false);
    $("#downloadcsv").prop('checked', true);
} );


$(function() {  
  $('input[name="daterange"]').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
  });
});





$('input:radio[name="reportstype"]').change(
function(){
    $('select#CalYear').prop('selectedIndex',0);
    $('select#MonthFrom').prop('selectedIndex',0);
	$('select#MonthTo').prop('selectedIndex',0);
	$('select#RegionCmb').prop('selectedIndex',0);
	$('select#TerritoryCmb').prop('selectedIndex',0);
	$('select#HeadquarterCmb').prop('selectedIndex',0);
/*	$('#EmployeeNameTxt').val('');
	$('#CustomerNameTxt').val('');
	$('select#CompanyNameTxt').prop('selectedIndex',0);
	$('select#ProductGroupNameTxt').prop('selectedIndex',0);
	$('#ProductNameTxt').val('');
  */  
    
	$('#MonthFrom').find('option').remove().end();
	$('#MonthTo').find('option').remove().end();
	$('#TerritoryCmb').find('option').remove().end();
	$('#HeadquarterCmb').find('option').remove().end();
	
    $('#MonthFrom').append('<option value="-1">SELECT</option>');
	$('#MonthTo').append('<option value="-1">SELECT</option>');
	$('#TerritoryCmb').append('<option value="-1">SELECT</option>');
	$('#HeadquarterCmb').append('<option value="-1">SELECT</option>');
	
    var LogInRegionApplicable = $('#LogInRegionApplicable').val();
    var LogInTerritoryApplicable = $('#LogInTerritoryApplicable').val(); 
    var LogInHeadquarterApplicable = $('#LogInHeadquarterApplicable').val(); 
    
	$('#MonthFromStar').hide();
	$('#MonthToStar').hide();
    $('#RegionStar').hide();
	$('#TerritoryStar').hide();
	$('#HQStar').hide();
	
	
	 if (($(this).is(':checked') && $(this).val() == 'RetailSale') || ($(this).is(':checked') && $(this).val() == 'RetailSaleNew')) {
		document.getElementById('daterangetype').innerHTML = ' ';
        $("#downloadpdf").prop('checked', false);
        $("#downloadcsv").prop('checked', true);
        $("#downloadpdf").attr('disabled', true);
		$("#downloadcsv").attr('disabled', false);
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		//$("#EmployeeHiddenDiv").hide();
		//$("#CustomerHiddenDiv").hide();
		//$("#CompanyHiddenDiv").show();
		//$("#ProductGroupHiddenDiv").show();
		//$("#ProductHiddenDiv").show();
        
        $("#CalYearHiddenDiv").show();
		$("#MonthHiddenDiv").show();
	}
	
	else
	{
        $("#view").attr('disabled', true);
        $("#downloadpdf").attr('disabled', true);
		$("#downloadcsv").attr('disabled', false);
		
		document.getElementById('daterangetype').innerHTML = '';
	}

    
    if(LogInHeadquarterApplicable==1)
    {
        $('#HeadquarterCmb').trigger('change');
    }
    else if(LogInTerritoryApplicable==1)
    {
        $('#TerritoryCmb').trigger('change');
    }
    else if(LogInRegionApplicable==1)
    {
        $('#RegionCmb').trigger('change');
    }
    
    //$('#CompanyNameTxt').trigger('change');
});


function GenerateReportFunction()
{
    
	
	if($('input[name=reportstype]:checked').length<=0)
	{
		toastr.error('Select Report Option');
	}
	else
	{
		//Check Report Type
		var RegionCmb = TerritoryCmb = HeadquarterCmb = CalYear = MonthFrom = MonthTo = Distributor = InvoiceNo = ProductSegment= Product= -1;
		//var CustomerNameTxt = CompanyNameTxt = ProductGroupNameTxt = ProductNameTxt = '';
        
        var daterange = '';
        
		
			//var daterange	= $('#daterange').val();
		
			var CalYear = $('#CalYear').val();
		
			var MonthFrom 	= $('#MonthFrom').val();
			var MonthTo 	= $('#MonthTo').val();
		
			var RegionCmb 	= $('#RegionCmb').val();
		
			var TerritoryCmb = $('#TerritoryCmb').val();
		
			var HeadquarterCmb 	= $('#HeadquarterCmb').val();
		
			var Distributor = $('#Distributor').val();

			var InvoiceNo = $('#InvoiceNo').val();

			var ProductSegment 	= $('#ProductSegment').val();

			var Product 	= $('#Product').val();
		
	
		if($('#RetailSaleNew').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}
		/*else if(($('#RetailSaleNew').is(':checked')) && (MonthFrom==-1 && MonthTo==-1))
		{
			toastr.error('Select Month From and To');	
		}
		else if(($('#RetailSaleNew').is(':checked')) && (MonthTo==-1))
		{
			toastr.error('Select Month To');	
		}
		else if(($('#RetailSaleNew').is(':checked')) && (MonthFrom==-1))
		{
			toastr.error('Select Month From');	
		}*/
		else if(($('#RetailSaleNew').is(':checked')) && (MonthFrom!=-1 && MonthTo!=-1 ) && (MonthFrom>MonthTo))
		{
			toastr.error('Month From can not be greater than Month To');	
		}
		
		else if($('input[name=downloadtype]:checked').length<=0)
		{
			toastr.error('Select Output Option');
		}
		else
		{
			//Check Download Type
			if($('#view').is(':checked'))
			{
				var Downloadtype	= 0;
			}
			else if($('#downloadpdf').is(':checked'))
			{
				var Downloadtype	= 1;
			}
			else if($('#downloadcsv').is(':checked'))
			{
				var Downloadtype	= 2;
			}
			
		
			if($('#RetailSaleNew').is(':checked'))
			{
				FindNoOfRecordsFunc('RetailSaleNew',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype); //daterange,
			}
			
		}
	}
}

function FindNoOfRecordsFunc(reporttype,CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype)
{
	var ddl = 0;
	//do the ajax call
    $.ajax({
        url:'getNoOfRecordsForMIS.php',
        type:'GET',
        data:{ReportType:reporttype,CalYear:CalYear,MonthFrom:MonthFrom,MonthTo:MonthTo,RegionCmb:RegionCmb,TerritoryCmb:TerritoryCmb,HeadquarterCmb:HeadquarterCmb,Distributor:Distributor,InvoiceNo:InvoiceNo,ProductSegment:ProductSegment,Product:Product}, //DateRange:daterange,
        dataType:'json',
        cache:false,
        success:function(data){
		//alert(data);					
		for(var c=0;c<data.length;c++)
		{ 
			ddl = data[c].NoOfRecords; 	
		}	
		
	
		if(ddl<=0)
		{
			toastr.error('No Records Found');
		}
		else
		{
			//Check Report Type
           	if(reporttype=='RetailSaleNew')
			{
				if(Downloadtype==2)//CSV
				{
					location.href='RetailSaleCSVDump.php?CalYear='+CalYear+'&Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&MonthFrom='+MonthFrom+'&MonthTo='+MonthTo+'&Distributor='+Distributor+'&InvoiceNo='+InvoiceNo+'&ProductSegment='+ProductSegment+'&Product='+Product; //DateRange='+daterange+'&
				}
			}
			
		}
		//
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
}


function resetValuesPOBTerritory()
{
	var UserOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('TerritoryCmb').options.length = 0;
	window.document.getElementById('TerritoryCmb').options.add(UserOption);
	window.document.getElementById('TerritoryCmb').disabled = false;
}

function populatePOBTerritory(xmlindata) 
{
var xmldata = xmlindata.getElementsByTagName('u');
	if(xmldata.length <= 0) {
	//alert("Data Unavailable");
		return;
	}

	window.document.getElementById('TerritoryCmb').options.length = 0;
	var firstOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('TerritoryCmb').options.add(firstOption);

	
		for(var i = 0; i < xmldata.length; i++) {
		var Territoryid = '';
		var TerritoryName = '';
		var x, y;

		x = xmlindata.getElementsByTagName('id')[i]; // get type id
		y = x.childNodes[0];
		Territoryid = y.nodeValue;
		
		x = xmlindata.getElementsByTagName('Territory')[i];
		y = x.childNodes[0];
		TerritoryName = y.nodeValue;

		
		var newOption = new Option(TerritoryName,Territoryid, false, false);
		window.document.getElementById('TerritoryCmb').options.add(newOption);
	}
	window.document.getElementById('TerritoryCmb').disabled = false;
}

function resetValuesPOBHQ()
{
	var UserOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('HeadquarterCmb').options.length = 0;
	window.document.getElementById('HeadquarterCmb').options.add(UserOption);
	window.document.getElementById('HeadquarterCmb').disabled = false;
}

function populatePOBHQ(xmlindata) 
{
var xmldata = xmlindata.getElementsByTagName('u');
	if(xmldata.length <= 0) {
	//alert("Data Unavailable");
		return;
	}

	window.document.getElementById('HeadquarterCmb').options.length = 0;
	var firstOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('HeadquarterCmb').options.add(firstOption);

	
		for(var i = 0; i < xmldata.length; i++) {
		var HQid = '';
		var HQ = '';
		var x, y;

		x = xmlindata.getElementsByTagName('id')[i]; // get type id
		y = x.childNodes[0];
		HQid = y.nodeValue;
		
		x = xmlindata.getElementsByTagName('HQ')[i];
		y = x.childNodes[0];
		HQ = y.nodeValue;

		
		var newOption = new Option(HQ,HQid, false, false);
		window.document.getElementById('HeadquarterCmb').options.add(newOption);
	}
	window.document.getElementById('HeadquarterCmb').disabled = false;
}



function populateDistributor()
{
	/*var Region 		= $('#RegionCmb').find("option:selected").attr('value'); // returns value
    var Territory 	= $('#TerritoryCmb').find("option:selected").attr('value'); // returns value
	var Headquarter = $('#HeadquarterCmb').find("option:selected").attr('value'); // returns value*/
    
    var Region 		= $('#RegionCmb').val(); // returns value
    var Territory 	= $('#TerritoryCmb').val(); // returns value
    var Headquarter = $('#HeadquarterCmb').val(); // returns value
    
    $('#Distributor').find('option').remove().end(); //clear the customer ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getDistributorName.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('Distributor');  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].DRecID;
			option.text  = data[c].DName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}

function populateInvoiceNo()
{
	
    
    var Region 		= $('#RegionCmb').val(); // returns value
    var Territory 	= $('#TerritoryCmb').val(); // returns value
    var Headquarter = $('#HeadquarterCmb').val(); // returns value
	var Distributor = $('#Distributor').val(); // returns value
    
    $('#InvoiceNo').find('option').remove().end(); //clear the customer ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getInvoiceNo.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter,Distributor:Distributor},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('InvoiceNo');  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].IRecID;
			option.text  = data[c].IName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}

function populateProduct()
{
	
	var ProductSegment = $('#ProductSegment').val(); // returns value
    
    $('#Product').find('option').remove().end(); //clear the customer ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getProduct.php',
        type:'GET',
        data:{ProductSegment:ProductSegment},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('Product');  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].PRecID;
			option.text  = data[c].PName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}




$("#CalYear").change(function(){
	 $('#MonthFrom').find('option').remove().end(); //clear the customer ddl
	 $('#MonthTo').find('option').remove().end(); //clear the customer ddl
	 
 	 var yearid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getMonth.php',
        type:'GET',
        data:{YearRecID:yearid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('MonthFrom');  
		var dd2 = document.getElementById('MonthTo');  
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option1 = document.createElement('option');
			var option2 = document.createElement('option');
			
			option1.value = data[c].MRecID;
			option1.text  = data[c].MonthName;
			
			option2.value = data[c].MRecID;
			option2.text  = data[c].MonthName;
			                         
			ddl.appendChild(option1);
			dd2.appendChild(option2);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});