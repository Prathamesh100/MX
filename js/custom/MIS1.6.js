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
	$('#PONumberHiddenDiv').hide();
	$("#DateRangeHiddenDiv").hide();
	
	$("#CustomerHiddenDiv").hide();
	$("#SOHiddenDiv").hide();
    $("#DREmpHiddenDiv").hide();
	$("#TargetYearHiddenDiv").hide();
	$("#TargetTypeHiddenDiv").hide();
	
	$("#CustomerSegmentHiddenDiv").hide();
	
	$("#TargetMonthHiddenDiv").hide();
    
    $("#DRRegionHiddenDiv").hide();//DR Change
    $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
    $("#DRTypeHiddenDiv").hide();
    $("#CompanyHiddenDiv").hide();
    $("#SingleMonthHiddenDiv").hide();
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
    $('select#DRType').prop('selectedIndex',0);//DR Change
/*	$('#EmployeeNameTxt').val('');
	$('#CustomerNameTxt').val('');
	$('select#CompanyNameTxt').prop('selectedIndex',0);
	$('select#ProductGroupNameTxt').prop('selectedIndex',0);
	$('#ProductNameTxt').val('');
  */  
    
    $('select#CompanyCmb').prop('selectedIndex',0);
    
    $('select#DRRegionCmb').prop('selectedIndex',0);//DR Change
    $('select#DRTerritoryCmb').prop('selectedIndex',0);
    $('select#DRHeadquarterCmb').prop('selectedIndex',0);
    $('select#DREmployeeCmb').prop('selectedIndex',0);
    
    
	$('#MonthFrom').find('option').remove().end();
	$('#MonthTo').find('option').remove().end();
	$('#TerritoryCmb').find('option').remove().end();
	$('#HeadquarterCmb').find('option').remove().end();
    
    $('#DRTerritoryCmb').find('option').remove().end();//DR Change
	$('#DRHeadquarterCmb').find('option').remove().end();
    //$('#DRHeadquarterCmb').find('option').remove().end();
    
 //   $('#CompanyCmb').find('option').remove().end();
  //  $('#CompanyCmb').prop('selectedIndex',0);
	
    $('#MonthFrom').append('<option value="-1">SELECT</option>');
	$('#MonthTo').append('<option value="-1">SELECT</option>');
	$('#TerritoryCmb').append('<option value="-1">SELECT</option>');
	$('#HeadquarterCmb').append('<option value="-1">SELECT</option>');
    
    $('#DRTerritoryCmb').append('<option value="-1">SELECT</option>');//DR Change
	$('#DRHeadquarterCmb').append('<option value="-1">SELECT</option>');
    
    //$('#CompanyCmb').append('<option value="-1">SELECT</option>');
	
    var LogInRegionApplicable = $('#LogInRegionApplicable').val();
    var LogInTerritoryApplicable = $('#LogInTerritoryApplicable').val(); 
    var LogInHeadquarterApplicable = $('#LogInHeadquarterApplicable').val(); 
    
	$('#MonthFromStar').hide();
	$('#MonthToStar').hide();
    $('#RegionStar').hide();
	$('#TerritoryStar').hide();
	$('#HQStar').hide();
	$('#SOStar').hide();
    $('#DREmpStar').hide();
	$('#CustomerStar').hide();
	$("#CustomerHiddenDiv").hide();
	$("#SOHiddenDiv").hide();
	$("#TargetYearHiddenDiv").hide();
	$("#TargetTypeHiddenDiv").hide();
	
	
	$('#TargetMonthFromStar').hide();
	$('#TargetMonthToStar').hide();
	$("#CustomerSegmentHiddenDiv").hide();
	
	$("#TargetMonthHiddenDiv").hide();
    $("#DRRegionHiddenDiv").hide();//DR Change
    $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
    $("#DREmpHiddenDiv").hide();
    $("#DRTypeHiddenDiv").hide();
	$("#CompanyHiddenDiv").hide();
    $("#SingleMonthHiddenDiv").hide();
	
	 if ($(this).is(':checked') && $(this).val() == 'RetailSaleNew') {
	//	document.getElementById('daterangetype').innerHTML = '';
		
        $("#downloadpdf").prop('checked', false);
        $("#downloadcsv").prop('checked', true);
        $("#downloadpdf").attr('disabled', true);
		$("#downloadcsv").attr('disabled', false);
		$("#CalYearHiddenDiv").show();
		$("#MonthHiddenDiv").show();
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		$('#PONumberHiddenDiv').hide();
		$('#DistributorHiddenDiv').show();
		$('#InvoiceNoHiddenDiv').show();
		$('#ProductSegmentHiddenDiv').show();
		$('#ProductHiddenDiv').show();
		$("#DateRangeHiddenDiv").hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
         
		$("#TargetYearHiddenDiv").hide();
		$("#TargetTypeHiddenDiv").hide();
		//$("#EmployeeHiddenDiv").hide();
		//$("#CustomerHiddenDiv").hide();
		//$("#CompanyHiddenDiv").show();
		//$("#ProductGroupHiddenDiv").show();
		//$("#ProductHiddenDiv").show();
        
        $("#CalYearHiddenDiv").show();
		$("#MonthHiddenDiv").show();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
         $("#DRRegionHiddenDiv").hide();//DR Change
         $("#DRTerritoryHiddenDiv").hide();
        $("#DRHeadquarterHiddenDiv").hide();
          $("#DREmpHiddenDiv").hide();
         $("#DRTypeHiddenDiv").hide();
         $("#CompanyHiddenDiv").hide();
         $("#SingleMonthHiddenDiv").hide();
	
	}
	else if ($(this).is(':checked') && $(this).val() == 'POData')
	{
		$("#DateRangeHiddenDiv").show();
		$("#PONumberHiddenDiv").show();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").hide();
		$("#TerritoryHiddenDiv").hide();
		$("#HeadquarterHiddenDiv").hide();
		$('#DistributorHiddenDiv').show();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
		$("#TargetYearHiddenDiv").hide();
		$("#TargetTypeHiddenDiv").hide();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
         $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
        $("#CompanyHiddenDiv").show();
        $("#SingleMonthHiddenDiv").hide();
	
	}
	else if ($(this).is(':checked') && $(this).val() == 'Target')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").show();
		$("#TargetYearHiddenDiv").show();
		$("#TargetTypeHiddenDiv").hide();
		$('#SOStar').show();
		$('#CustomerStar').show();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
         $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
	$("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	}
	else if ($(this).is(':checked') && $(this).val() == 'CustomerWiseTarget')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").show();
		$("#TargetYearHiddenDiv").show();
		$("#TargetTypeHiddenDiv").show();
		
		$('#TargetMonthFromStar').show();
		$('#TargetMonthToStar').show();
		$("#CustomerSegmentHiddenDiv").show();
	
		$("#TargetMonthHiddenDiv").show();
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
         $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
	$("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	}
	else if ($(this).is(':checked') && $(this).val() == 'AnnualTarget')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").show();
		$("#TargetYearHiddenDiv").show();
		$('#SOStar').hide();
		$('#CustomerStar').hide();
		$("#TargetTypeHiddenDiv").hide();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
         $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
	$("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	}
    else if ($(this).is(':checked') && $(this).val() == 'BusinessReport')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").show();
		$("#MonthHiddenDiv").show();
		$("#RegionHiddenDiv").hide();
		$("#TerritoryHiddenDiv").hide();
		$("#HeadquarterHiddenDiv").hide();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
		$("#TargetYearHiddenDiv").hide();
		$('#SOStar').hide();
		$('#CustomerStar').hide();
		$("#TargetTypeHiddenDiv").hide();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
         $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
	$("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	}
     else if ($(this).is(':checked') && $(this).val() == 'BusinessReport2')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").show();
		$("#MonthHiddenDiv").show();
		$("#RegionHiddenDiv").hide();
		$("#TerritoryHiddenDiv").hide();
		$("#HeadquarterHiddenDiv").hide();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
		$("#TargetYearHiddenDiv").hide();
		$('#SOStar').hide();
		$('#CustomerStar').hide();
		$("#TargetTypeHiddenDiv").hide();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").show();
	
		$("#TargetMonthHiddenDiv").hide();
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
         $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
	$("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	}
    else if ($(this).is(':checked') && $(this).val() == 'DailyReport')//DR Change
	{
		$("#DateRangeHiddenDiv").show();
        $("#DRRegionHiddenDiv").show();
        $("#DRTerritoryHiddenDiv").show();
    $("#DRHeadquarterHiddenDiv").show();
         $("#DREmpHiddenDiv").show();
        $("#DRTypeHiddenDiv").show();
        
        
        
        
        $("#SOHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").hide();
		$("#TerritoryHiddenDiv").hide();
		$("#HeadquarterHiddenDiv").hide();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#CustomerHiddenDiv").hide();
		$("#TargetYearHiddenDiv").hide();
		$("#TargetTypeHiddenDiv").hide();
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
		$("#TargetMonthHiddenDiv").hide();
        $('#DRRegionCmb').trigger('change');
       //$('#DRHeadquarterCmb').trigger('change');
        //populateDREmployee();
	$("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	}
    else if ($(this).is(':checked') && $(this).val() == 'DailyReportAttendance')//DR Change
	{
		
		$("#CalYearHiddenDiv").show();
        $("#SingleMonthHiddenDiv").show();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").hide();
		$("#TerritoryHiddenDiv").hide();
		$("#HeadquarterHiddenDiv").hide();
		$('#PONumberHiddenDiv').hide();
		$('#DistributorHiddenDiv').hide();
		$('#InvoiceNoHiddenDiv').hide();
		$('#ProductSegmentHiddenDiv').hide();
		$('#ProductHiddenDiv').hide();
		$("#DateRangeHiddenDiv").hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
         
		$("#TargetYearHiddenDiv").hide();
		$("#TargetTypeHiddenDiv").hide();
    
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
         $("#DRRegionHiddenDiv").show();//DR Change
        $("#DRRegionStar").hide();
         $("#DRTerritoryHiddenDiv").show();
        $("#DRHeadquarterHiddenDiv").hide();
          $("#DREmpHiddenDiv").hide();
         $("#DRTypeHiddenDiv").hide();
         $("#CompanyHiddenDiv").hide();
	}
	else if ($(this).is(':checked') && $(this).val() == 'pendingstock')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		$('#DistributorHiddenDiv').show();
		$('#InvoiceNoHiddenDiv').show();
		$('#ProductSegmentHiddenDiv').show();
		$('#ProductHiddenDiv').show();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
		$("#TargetYearHiddenDiv").hide();
		$('#SOStar').hide();
		$('#CustomerStar').hide();
		$("#TargetTypeHiddenDiv").hide();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
        
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
        $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
       $("#CompanyHiddenDiv").hide(); 
        $("#SingleMonthHiddenDiv").hide();
	
	}
    
    else if ($(this).is(':checked') && $(this).val() == 'pendingsummarystock')
	{
		$("#DateRangeHiddenDiv").hide();
		$("#PONumberHiddenDiv").hide();
		$("#CalYearHiddenDiv").hide();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").show();
		$("#TerritoryHiddenDiv").show();
		$("#HeadquarterHiddenDiv").show();
		$('#DistributorHiddenDiv').show();
		$('#InvoiceNoHiddenDiv').show();
		$('#ProductSegmentHiddenDiv').show();
		$('#ProductHiddenDiv').show();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
		$("#TargetYearHiddenDiv").hide();
		$('#SOStar').hide();
		$('#CustomerStar').hide();
		$("#TargetTypeHiddenDiv").hide();
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
        
        $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRTerritoryHiddenDiv").hide();
    $("#DRHeadquarterHiddenDiv").hide();
        $("#DREmpHiddenDiv").hide();
        $("#DRTypeHiddenDiv").hide();
        $("#CompanyHiddenDiv").hide();
        $("#SingleMonthHiddenDiv").hide();
	
	}
     else if ($(this).is(':checked') && $(this).val() == 'primarysale')//DR Change
	{
		
		$("#CalYearHiddenDiv").show();
        $("#SingleMonthHiddenDiv").show();
		$("#MonthHiddenDiv").hide();
		$("#RegionHiddenDiv").hide();
		$("#TerritoryHiddenDiv").hide();
		$("#HeadquarterHiddenDiv").hide();
		$('#PONumberHiddenDiv').hide();
		$('#DistributorHiddenDiv').show();
		$('#InvoiceNoHiddenDiv').show();
		$('#ProductSegmentHiddenDiv').show();
		$('#ProductHiddenDiv').show();
		$("#DateRangeHiddenDiv").hide();
		$("#CustomerHiddenDiv").hide();
		$("#SOHiddenDiv").hide();
         
		$("#TargetYearHiddenDiv").hide();
		$("#TargetTypeHiddenDiv").hide();
    
		
		$('#TargetMonthFromStar').hide();
		$('#TargetMonthToStar').hide();
		$("#CustomerSegmentHiddenDiv").hide();
	
		$("#TargetMonthHiddenDiv").hide();
         $("#DRRegionHiddenDiv").hide();//DR Change
        $("#DRRegionStar").hide();
         $("#DRTerritoryHiddenDiv").hide();
        $("#DRHeadquarterHiddenDiv").hide();
          $("#DREmpHiddenDiv").hide();
         $("#DRTypeHiddenDiv").hide();
         $("#CompanyHiddenDiv").hide();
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
        $('#DRHeadquarterCmb').trigger('change');
    }
    else if(LogInTerritoryApplicable==1)
    {
        $('#TerritoryCmb').trigger('change');
        $('#DRTerritoryCmb').trigger('change');
    }
    else if(LogInRegionApplicable==1)
    {
        $('#RegionCmb').trigger('change');
        $('#DRRegionCmb').trigger('change');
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
		var RegionCmb = TerritoryCmb = HeadquarterCmb = CalYear = MonthFrom = MonthTo = Distributor = InvoiceNo = ProductSegment= Product=TargetMonthFrom=TargetMonthTo=DRType= SingleMonth=-1;
		//var CustomerNameTxt = CompanyNameTxt = ProductGroupNameTxt = ProductNameTxt = '';
        var PONumber='';
        var daterange = '';
		
		var Customer=CustomerSegment='';
        
		
			//var daterange	= $('#daterange').val();
		
			var CalYear		 	= $('#CalYear').val();
			var MonthFrom 	 	= $('#MonthFrom').val();
			var MonthTo 	 	= $('#MonthTo').val();
		
			var RegionCmb 	 	= $('#RegionCmb').val();
		
			var TerritoryCmb 	= $('#TerritoryCmb').val();
		
			var HeadquarterCmb 	= $('#HeadquarterCmb').val();
		
			var Distributor 	= $('#Distributor').val();

			var InvoiceNo 		= $('#InvoiceNo').val();

			var ProductSegment 	= $('#ProductSegment').val();

			var Product 		= $('#Product').val();
			
			var PONumber 		= $('#PONumber').val();
			
			var daterange 		= $('#daterange').val();
			
			var Customer 		= $('#Customer').val();
			
			var SO		 		= $('#SO').val();
			var TargetYear 		= $('#TargetYear').val();
			var TargetType 		= $('#TargetType').val();
			
			var TargetMonthFrom 	= $('#TargetMonthFrom').val();
			var TargetMonthTo	 	= $('#TargetMonthTo').val();
			var CustomerSegment 	= $('#CustomerSegment').val();
            
            var DRRegionCmb 	 	= $('#DRRegionCmb').val();//DR Change
            var DRTerritoryCmb 	= $('#DRTerritoryCmb').val();
            var DRHeadquarterCmb 	= $('#DRHeadquarterCmb').val();
            var DREmployeeCmb 	= $('#DREmployeeCmb').val();
            var DRType 	= $('#DRType').val();
        
            var CompanyCmb 	= $('#CompanyCmb').val();
        var SingleMonth 	= $('#SingleMonth').val();
        
        //alert(MonthFrom);
        //alert(MonthTo)
        
		//alert(CompanyCmb);
	
		if($('#RetailSaleNew').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}
		else if($('#POData').is(':checked') && daterange=='')
		{
			toastr.error('Select Date Range');
		}
		/*else if($('#Target').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}*/
		
		else if($('#Target').is(':checked') && RegionCmb==-1)
		{
			toastr.error('Select Region');
		}
		else if($('#Target').is(':checked') && TerritoryCmb==-1)
		{
			toastr.error('Select Territory');
		}
		else if($('#Target').is(':checked') && HeadquarterCmb==-1)
		{
			toastr.error('Select Headquarter');
		}
		else if($('#Target').is(':checked') && SO=='')
		{
			toastr.error('Select SO');
		}
		else if($('#Target').is(':checked') && TargetYear==-1)
		{
			toastr.error('Select Target Year');
		}
		/*else if($('#Target').is(':checked') && CustomerSegment=='')
		{
			toastr.error('Select Customer');
		}
		else if($('#Target').is(':checked') && TargetType==-1)
		{
			toastr.error('Select Target Type');
		}*/
		
		
		else if($('#CustomerWiseTarget').is(':checked') && RegionCmb==-1)
		{
			toastr.error('Select Region');
		}
		else if($('#CustomerWiseTarget').is(':checked') && TerritoryCmb==-1)
		{
			toastr.error('Select Territory');
		}
		else if($('#CustomerWiseTarget').is(':checked') && HeadquarterCmb==-1)
		{
			toastr.error('Select Headquarter');
		}
		else if($('#CustomerWiseTarget').is(':checked') && SO=='')
		{
			toastr.error('Select SO');
		}
		else if($('#CustomerWiseTarget').is(':checked') && TargetYear==-1)
		{
			toastr.error('Select Target Year');
		}
		else if(($('#CustomerWiseTarget').is(':checked')) && (TargetMonthFrom!=-1 && TargetMonthTo!=-1 ) && (parseInt(TargetMonthFrom)>parseInt(TargetMonthTo)))
		{
			toastr.error('Month From can not be greater than Month To');	
		}
		else if($('#CustomerWiseTarget').is(':checked') && CustomerSegment=='')
		{
			toastr.error('Select Customer Segment');
		}
		else if($('#CustomerWiseTarget').is(':checked') && TargetType==-1)
		{
			toastr.error('Select Target Type');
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
        
        else if($('#CustomerWiseTarget').is(':checked') && TargetYear==-1)
		{
			toastr.error('Select Target Year');
		}
		else if(($('#CustomerWiseTarget').is(':checked')) && (TargetMonthFrom!=-1 && TargetMonthTo!=-1 ) && (parseInt(TargetMonthFrom)>parseInt(TargetMonthTo)))
		{
			toastr.error('Month From can not be greater than Month To');	
		}
		else if($('#CustomerWiseTarget').is(':checked') && CustomerSegment=='')
		{
			toastr.error('Select Customer Segment');
		}
		else if(($('#RetailSaleNew').is(':checked')) && (MonthFrom!=-1 && MonthTo!=-1 ) && (parseInt(MonthFrom)>parseInt(MonthTo)))
		{
			toastr.error('Month From can not be greater than Month To');	
		}
		
		else if($('#AnnualTarget').is(':checked') && TargetYear==-1)
		{
			toastr.error('Select Target Year');
		}
		else if($('#BusinessReport').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}
        else if($('#BusinessReport').is(':checked') && MonthFrom==-1)
		{
			toastr.error('Select Month From');
		}
        else if($('#BusinessReport').is(':checked') && MonthTo==-1)
		{
			toastr.error('Select Month To');
		}
		else if(($('#BusinessReport').is(':checked')) && (MonthFrom!=-1 && MonthTo!=-1 ) && (parseInt(MonthFrom)>parseInt(MonthTo)))
		{
			toastr.error('Month From can not be greater than Month To');	
		}
        else if($('#BusinessReport2').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}
        else if($('#BusinessReport2').is(':checked') && MonthFrom==-1)
		{
			toastr.error('Select Month From');
		}
        else if($('#BusinessReport2').is(':checked') && MonthTo==-1)
		{
			toastr.error('Select Month To');
		}
		else if(($('#BusinessReport2').is(':checked')) && (MonthFrom!=-1 && MonthTo!=-1 ) && (parseInt(MonthFrom)>parseInt(MonthTo)))
		{
			toastr.error('Month From can not be greater than Month To');	
		}
		else if($('#BusinessReport2').is(':checked') && CustomerSegment==-1)
		{
			toastr.error('Select Customer Segment');
		}
        else if($('#DailyReport').is(':checked') && daterange=='')
		{
			toastr.error('Select Date Range');
		}
        else if($('#DailyReportAttendance').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}
        else if($('#DailyReportAttendance').is(':checked') && SingleMonth==-1)
		{
			toastr.error('Select Month');
		}
        /*else if($('#DailyReportAttendance').is(':checked') && DRRegionCmb==-1)
		{
			toastr.error('Select Region');
		}*/
         else if($('#primarysale').is(':checked') && CalYear==-1)
		{
			toastr.error('Select Year');
		}
        else if($('#primarysale').is(':checked') && SingleMonth==-1)
		{
			toastr.error('Select Month');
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
				FindNoOfRecordsFunc('RetailSaleNew',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
			if($('#POData').is(':checked'))
			{
				FindNoOfRecordsFunc('POData',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
			if($('#Target').is(':checked'))
			{
				FindNoOfRecordsFunc('Target',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
			if($('#CustomerWiseTarget').is(':checked'))
			{
				FindNoOfRecordsFunc('CustomerWiseTarget',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
			if($('#AnnualTarget').is(':checked'))
			{
				FindNoOfRecordsFunc('AnnualTarget',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
            if($('#BusinessReport').is(':checked'))
			{
				FindNoOfRecordsFunc('BusinessReport',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
             if($('#BusinessReport2').is(':checked'))
			{
				FindNoOfRecordsFunc('BusinessReport2',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
            if($('#DailyReport').is(':checked'))
			{
				FindNoOfRecordsFunc('DailyReport',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
            if($('#DailyReportAttendance').is(':checked'))
			{
				FindNoOfRecordsFunc('DailyReportAttendance',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
            if($('#pendingstock').is(':checked'))
			{
				FindNoOfRecordsFunc('pendingstock',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
            if($('#pendingsummarystock').is(':checked'))
			{
				FindNoOfRecordsFunc('pendingsummarystock',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
            if($('#primarysale').is(':checked'))
			{
				FindNoOfRecordsFunc('primarysale',CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth); //daterange,
			}
			
		}
	}
}



function FindNoOfRecordsFunc(reporttype,CalYear,MonthFrom,MonthTo,RegionCmb,TerritoryCmb,HeadquarterCmb,Distributor,InvoiceNo,ProductSegment,Product,Downloadtype,daterange,PONumber,Customer,SO,TargetYear,TargetType,CustomerSegment,TargetMonthFrom,TargetMonthTo,DRRegionCmb,DRTerritoryCmb,DRHeadquarterCmb,DREmployeeCmb,DRType,CompanyCmb,SingleMonth)
{
	var ddl = 0;
	//do the ajax call
    $.ajax({
        url:'getNoOfRecordsForMIS.php',
        type:'GET',
        data:{ReportType:reporttype,CalYear:CalYear,MonthFrom:MonthFrom,MonthTo:MonthTo,RegionCmb:RegionCmb,TerritoryCmb:TerritoryCmb,HeadquarterCmb:HeadquarterCmb,Distributor:Distributor,InvoiceNo:InvoiceNo,ProductSegment:ProductSegment,Product:Product,daterange:daterange,PONumber:PONumber,Customer:Customer,SO:SO,TargetYear:TargetYear,TargetType:TargetType,CustomerSegment:CustomerSegment,TargetMonthFrom:TargetMonthFrom,TargetMonthTo:TargetMonthTo,DRRegionCmb:DRRegionCmb,DRTerritoryCmb:DRTerritoryCmb,DRHeadquarterCmb:DRHeadquarterCmb,DREmployeeCmb:DREmployeeCmb,DRType:DRType,CompanyCmb:CompanyCmb,SingleMonth:SingleMonth}, //DateRange:daterange,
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
			
			
			if(reporttype=='POData')
			{
				if(Downloadtype==2)//CSV
				{
					location.href='POCSVDump.php?CalYear='+CalYear+'&Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&MonthFrom='+MonthFrom+'&MonthTo='+MonthTo+'&Distributor='+Distributor+'&InvoiceNo='+InvoiceNo+'&ProductSegment='+ProductSegment+'&Product='+Product+'&DateRange='+daterange+'&PONumber='+PONumber+'&Company='+CompanyCmb; //DateRange='+daterange+'&
				}
			}
			
			if(reporttype=='Target')
			{
				if(Downloadtype==2)//CSV
				{
					location.href='TargetEntryReport.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear; 

					/*if(TargetType==1)
					{
					location.href='TargetMachineCSVDump.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear+'&Customer='+Customer+'&TargetType='+TargetType; 
					}*/
					
					if(TargetType==2)
					{
					location.href='TargetCSVDump1.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear+'&Customer='+Customer+'&TargetType='+TargetType; //DateRange='+daterange+'&
					}
					/*if(TargetType==-1)
					{
					location.href='AnnualTargetSheet.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear+'&Customer='+Customer; 
					}*/
				}
			}
			
		/*	if(reporttype=='AnnualTarget')
			{
				if(Downloadtype==2)//CSV
				{
					
					if(TargetType==-1)
					{
					location.href='AnnualTargetSheet.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear+'&Customer='+Customer; 
					}
				}
			}*/
			
			
			if(reporttype=='CustomerWiseTarget')
			{
				if(Downloadtype==2)//CSV
				{
					if(TargetType==1)
					{
					location.href='TargetMachineCSVDump.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear+'&Customer='+Customer+'&TargetType='+TargetType; 
					}
					if(TargetType==2)
					{
						
					location.href='CustomerWiseTargetReport.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear+'&CustomerSegment='+CustomerSegment+'&TargetType='+TargetType+'&TargetMonthFrom='+TargetMonthFrom+'&TargetMonthTo='+TargetMonthTo; //DateRange='+daterange+'&
					}
				}
			}
			
			
			if(reporttype=='AnnualTarget')
			{
				if(Downloadtype==2)//CSV
				{		
				location.href='AnnualTargetSheetNew.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&SO='+SO+'&TargetYear='+TargetYear; 				
				}
			}
            
            if(reporttype=='BusinessReport')
			{  
                    if(Downloadtype==2)//CSV
                    {		
                    location.href='BusinessReport.php?CalYear='+CalYear+'&TargetMonthFrom='+MonthFrom+'&TargetMonthTo='+MonthTo; 	//+'&CustomerSegment='+CustomerSegment			
                    }
             
			}
            
            if(reporttype=='BusinessReport2')
			{
               
                    if(Downloadtype==2)//CSV
                    {		
                    location.href='BusinessCustomerSegmentReport.php?CalYear='+CalYear+'&TargetMonthFrom='+MonthFrom+'&TargetMonthTo='+MonthTo+'&CustomerSegment='+CustomerSegment; 	//			
                    }
               
			}
            if(reporttype=='DailyReport')
			{
				if(Downloadtype==2)//CSV
				{
					location.href='DailyReportCSV.php?DRRegion='+DRRegionCmb+'&DRTerritory='+DRTerritoryCmb+'&DRHeadquarter='+DRHeadquarterCmb+'&DateRange='+daterange+'&DREmployeeCmb='+DREmployeeCmb+'&DRType='+DRType; //DateRange='+daterange+'&
				}
			}
            
            if(reporttype=='DailyReportAttendance')
			{
				if(Downloadtype==2)//CSV
				{
					location.href='DailyReportAttendanceCSV.php?CalYear='+CalYear+'&SingleMonth='+SingleMonth+'&DRRegion='+DRRegionCmb+'&DRTerritory='+DRTerritoryCmb; 
				} 
			}
            
            if(reporttype=='pendingstock')
			{
               
                    if(Downloadtype==2)//CSV
                    {		
                    location.href='PendingStockReport.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&Distributor='+Distributor+'&InvoiceNo='+InvoiceNo+'&ProductSegment='+ProductSegment+'&Product='+Product; 	//			
                        
                    }
               
			}
            
            if(reporttype=='pendingsummarystock')
			{
               
                    if(Downloadtype==2)//CSV
                    {		
                    location.href='PendingInvoiceSummaryReport.php?Region='+RegionCmb+'&Territory='+TerritoryCmb+'&Headquarter='+HeadquarterCmb+'&Distributor='+Distributor+'&InvoiceNo='+InvoiceNo+'&ProductSegment='+ProductSegment+'&Product='+Product; 	//			
                        
                    }
               
			}
            
            if(reporttype=='primarysale')
			{
				if(Downloadtype==2)//CSV
				{
					location.href='PrimarySaleDataDump.php?CalYear='+CalYear+'&SingleMonth='+SingleMonth+'&Distributor='+Distributor+'&InvoiceNo='+InvoiceNo+'&ProductSegment='+ProductSegment+'&Product='+Product; 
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
 //   var LogInRegionApplicable = document.getElementById('LogInRegionApplicable').value;
	//var LogInTerritoryApplicable = document.getElementById('LogInTerritoryApplicable').value;
	//var LogInHeadquarterApplicable = document.getElementById('LogInHeadquarterApplicable').value;
	
    var Region 		= $('#RegionCmb').val(); // returns value
    var Territory 	= $('#TerritoryCmb').val(); // returns value
    var Headquarter = $('#HeadquarterCmb').val(); // returns value
    
    $('#Distributor').find('option').remove().end(); //clear the distributor ddl
	 
	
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
    
    if($('#DailyReportAttendance').is(':checked') || $('#primarysale').is(':checked'))
    {
        $('#SingleMonth').find('option').remove().end(); //clear the customer ddl
    }
    else
    {
        $('#MonthFrom').find('option').remove().end(); //clear the customer ddl
	    $('#MonthTo').find('option').remove().end(); //clear the customer ddl
    }
	 
	 
 	 var yearid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getMonth.php',
        type:'GET',
        data:{YearRecID:yearid},
        dataType:'json',
        cache:false,
        success:function(data){
 
            
        if($('#DailyReportAttendance').is(':checked') || $('#primarysale').is(':checked'))
        {
            var ddl = document.getElementById('SingleMonth');
        }
        else
        {
            var ddl = document.getElementById('MonthFrom');  
		    var dd2 = document.getElementById('MonthTo'); 
        }
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option1 = document.createElement('option');
			var option2 = document.createElement('option');
			
			option1.value = data[c].MRecID;
			option1.text  = data[c].MonthName;
			
			option2.value = data[c].MRecID;
			option2.text  = data[c].MonthName;
			                         
            if($('#DailyReportAttendance').is(':checked') || $('#primarysale').is(':checked'))
            {
                 ddl.appendChild(option1);
            }
            else
            {
                 ddl.appendChild(option1);
			     dd2.appendChild(option2);
            }
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});


function populateSO()
{
	
	
    var Region 		= $('#RegionCmb').val(); // returns value
    var Territory 	= $('#TerritoryCmb').val(); // returns value
    var Headquarter = $('#HeadquarterCmb').val(); // returns value
    
    $('#SO').find('option').remove().end(); //clear the distributor ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getSO.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('SO');  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].SORecID;
			option.text  = data[c].SOName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}


function populateCustomer()
{
	
	
    var Region 		= $('#RegionCmb').val(); // returns value
    var Territory 	= $('#TerritoryCmb').val(); // returns value
    var Headquarter = $('#HeadquarterCmb').val(); // returns value
    
    $('#Customer').find('option').remove().end(); //clear the distributor ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getCustomerName.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('Customer');  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].CRecID;
			option.text  = data[c].CName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}




$("#TargetYear").change(function(){
								 
	if($('#CustomerWiseTarget').is(':checked'))
	{
		 $('#TargetMonthFrom').find('option').remove().end(); //clear the customer ddl
		 $('#TargetMonthTo').find('option').remove().end(); //clear the customer ddl
		 
		 var yearid = $(this).find("option:selected").attr('value'); // returns value
		
		//do the ajax call
		$.ajax({
			url:'getTargetMonth.php',
			type:'GET',
			data:{YearRecID:yearid},
			dataType:'json',
			cache:false,
			success:function(data){
		
			//data=JSON.parse(data); //no need if dataType is set to json
			var ddl = document.getElementById('TargetMonthFrom');  
			var dd2 = document.getElementById('TargetMonthTo');  
					 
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
	}
	
});

//DR Change
function populateDREmployee()
{
    var Region  = $('#DRRegionCmb').val(); // returns value
    var terr    = $('#DRTerritoryCmb').val(); // returns value
    var hq      = $('#DRHeadquarterCmb').val(); // returns value
    
    
    $('#DREmployeeCmb').find('option').remove().end(); //clear the distributor ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getDREmployee.php',
        type:'GET',
        data:{Region:Region,Territory:terr,HQ:hq},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('DREmployeeCmb');  	
		 //alert(data.length);
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].CRecID;
			option.text  = data[c].CName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}


function resetValuesDRTerritory()
{
	var UserOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('DRTerritoryCmb').options.length = 0;
	window.document.getElementById('DRTerritoryCmb').options.add(UserOption);
	window.document.getElementById('DRTerritoryCmb').disabled = false;
}

function populateDRTerritory(xmlindata) 
{
var xmldata = xmlindata.getElementsByTagName('u');
	if(xmldata.length <= 0) {
	//alert("Data Unavailable");
		return;
	}

	window.document.getElementById('DRTerritoryCmb').options.length = 0;
	var firstOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('DRTerritoryCmb').options.add(firstOption);

	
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
		window.document.getElementById('DRTerritoryCmb').options.add(newOption);
	}
	window.document.getElementById('DRTerritoryCmb').disabled = false;
}


function resetValuesDRHQ()
{
	var UserOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('DRHeadquarterCmb').options.length = 0;
	window.document.getElementById('DRHeadquarterCmb').options.add(UserOption);
	window.document.getElementById('DRHeadquarterCmb').disabled = false;
}

function populateDRHQ(xmlindata) 
{
var xmldata = xmlindata.getElementsByTagName('u');
	if(xmldata.length <= 0) {
	//alert("Data Unavailable");
		return;
	}

	window.document.getElementById('DRHeadquarterCmb').options.length = 0;
	var firstOption = new Option('SELECT', '-1', false, false);
	window.document.getElementById('DRHeadquarterCmb').options.add(firstOption);

	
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
		window.document.getElementById('DRHeadquarterCmb').options.add(newOption);
	}
	window.document.getElementById('DRHeadquarterCmb').disabled = false;
}


