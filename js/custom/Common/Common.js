// JavaScript Document
/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------
SrNo	Date		Name		Description
1		14/03/2017	Tejasvi		input type changed to date of production date .. changes made in Onchange function of date.
/-------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

var IDVAL;

function getValueById(elementname,id)
{
	IDVAL = id;

    returnvalue = window.document.getElementById(elementname).value;
	//alert(returnvalue);
	return returnvalue; 
}

function getArrValueById(elementname,id)//Added By Tejasvi
{
	var elementidval	= elementname+id;
    returnvalue = window.document.getElementById(elementidval).value;
	return returnvalue; 
}




function ConfirmBoxMsg()
{
	var result = confirm("Are You Sure?");
	if(result==true)
	{
		
		return true;
	}
	else
	{
		return false;
	}
}

function NoSpecialChar(evt)
{
	//allows hyphen and comma
	var e = window.event || evt; // for trans-browser compatibility
    var charCode = e.which || e.keyCode;
	
	if ((charCode >47 && charCode <58) || (charCode >64 && charCode <91) || (charCode >96 && charCode <123) || (charCode ==45) || (charCode ==32) ||(charCode ==44) || (charCode ==13) || (charCode ==46)  )
	{
	  return true;
	}
	else
	{
	  window.alert("Special Characters Not Allowed!");
	  return false;
	}
}

function onlyNumbers(evt) // for mobile numbers, trs numbers
{
	var e = window.event || evt; // for trans-browser compatibility
    var charCode = e.which || e.keyCode;

    if (charCode > 31 && (charCode < 48 || charCode > 57) && (charCode=46) && (charCode=32))
	{
	  window.alert("Only Numerics Allowed");
	  return false;
	}
	else
	{
    	return true;
	}

}


function onlyNumbersandComma(evt) // for mobile numbers, trs numbers
{
	var e = window.event || evt; // for trans-browser compatibility
    var charCode = e.which || e.keyCode;

 if ((charCode < 48 || charCode > 57) && (charCode!=44))
  
	{
		 window.alert("Only Numerics and comma Allowed");
	  return false;
	 
	}
	else
	{
		 return true;
     
	}

}

function onlyAlphabets(evt)

{

	var e = window.event || evt; // for trans-browser compatibility

    var charCode = e.which || e.keyCode;



    if ((charCode >32 && charCode <65 ) || (charCode >90 && charCode<97) || (charCode >122 && charCode <127)  )

	{

	  window.alert("Only Alphabets Allowed");

	  return false;

	  

	}

	else

	{

      return true;

	}

}


function checkAlphaNumeric(evt) {
	 
	  var e = window.event || evt; // for trans-browser compatibility
    var charCode = e.which || e.keyCode;

  if (charCode<=32 ||(charCode >= 48 && charCode <= 57) ||(charCode >= 65 && charCode <= 90) ||(charCode >= 97 && charCode <= 122))
               
			   {
				    return true;
			   }

            else
	{
		window.alert("Only Alphabets And numbers Allowed");
	  return false;
    	
	}
       
}


function checkAlphaSpecialChar(evt) {
	 
	  var e = window.event || evt; // for trans-browser compatibility
    var charCode = e.which || e.keyCode;

  if (charCode<=32 || (charCode>=32 && charCode<=47) || (charCode >= 64 && charCode <= 90) ||(charCode >= 97 && charCode <= 122))
               
			   {
				    return true;
			   }

            else
	{
		window.alert("Numbers not Allowed");
	  return false;
    	
	}
       
}

function onlyAlphabetDot(evt)

{

    var e = window.event || evt; // for trans-browser compatibility

    var charCode = e.which || e.keyCode;



    if ((charCode >32 && charCode <45 ) || (charCode >46 && charCode <65 ) || (charCode >90 && charCode<97) || (charCode >122 && charCode <127) && (charCode!=46))

    {
	//toastr.error('Only Numerics Allowed','',{'closeButton':'true'});
      window.alert("Only Alphabets and Dot Allowed");

	  return false;

	}

	else
	{
    	return true;
	}



}


function onlyNumbersDecimal(evt)

{

    var e = window.event || evt; // for trans-browser compatibility

    var charCode = e.which || e.keyCode;



    if (charCode > 31 && (charCode < 48 || charCode > 57) && (charCode!=46))

    {
	//toastr.error('Only Numerics Allowed','',{'closeButton':'true'});
      window.alert("Only Numerics Allowed");

	  return false;

	}

	else
	{
    	return true;
	}



}


function checkAlphaNumericHifunWithoutSpace(evt)  // Alphabates numbers slash n hi-fun allowd; space not allowed

{

	 

	var e = window.event || evt; // for trans-browser compatibility

    var charCode = e.which || e.keyCode;

   

  if(charCode<32 ||(charCode >= 48 && charCode <= 57) ||(charCode >= 65 && charCode <= 90) ||(charCode >= 97 && charCode <= 122) || (charCode==45) || (charCode==47))

      {
         
		return true;

	  }

  else

	{

		window.alert("Only Alphabets , numbers  and - / Allowed");

	  return false;

    	

	}

}


function checkAlphaNumeriWithDash(evt)  // Alphabates numbers -

{

	 

	var e = window.event || evt; // for trans-browser compatibility

    var charCode = e.which || e.keyCode;

   

  if(charCode<32 || (charCode >= 48 && charCode <= 57) ||(charCode >= 65 && charCode <= 90) ||(charCode >= 97 && charCode <= 122) || (charCode==45))

      {
         
		return true;

	  }

  else

	{

		window.alert("Only Alphabets , numbers and -  Allowed");

	  return false;

    	

	}

}

function NoSpace(evt)
{
	var e = window.event || evt; 
    var charCode = e.which || e.keyCode;
	if (charCode ==32)
	{
		window.alert("Space Not Allowed!");
		return false;
	}
	else
	{
	  return true;
	}
}


function NoSpecialCharValidation(evt)
{
	// Does not allow ' " = : &
	var e = window.event || evt; 
    var charCode = e.which || e.keyCode;
	if ((charCode ==39) || (charCode == 34) || (charCode == 61) || (charCode ==58) || (charCode ==38)  )
	{
	  window.alert("Special Characters Not Allowed!");
	  return false;
	}
	else
	{
	  
	  return true;
	}
}

function convertdateto($date) //    input ymd  , output dmy 

{

	

$date_array = explode("-",$date); // split the array

$var_year = $date_array[0]; //day seqment

$var_month = $date_array[1]; //month segment

$var_day = $date_array[2]; //year segment

$new_date_format = "$var_day-$var_month-$var_year"; // join them together

return $new_date_format;

}

function deletechk(formid)
{
	var result=confirm("Are You Sure??");
	if(result==true)
	{
		document.getElementById(formid).submit();
		return true;
	}
	else
	{
		return false;
	}
}


//For input type text.
function ValidateSingleDate(dateid,fieldnameerr)//Added By Tejasvi
{
	var dateid				= dateid;
	var fieldnameerr		= fieldnameerr;
	var dateforvalidation 	= document.getElementById(dateid);
	//var serverdate 			= document.getElementById("HiddenServerDate");
	
	var today = new Date();
	var dd = ("0" + today.getDate()).slice(-2);
	var mm = ("0" + (today.getMonth() + 1)).slice(-2); //January is 0!
	var yyyy = today.getFullYear();
	
	var serverdate = dd+'-'+mm+'-'+yyyy;
	
	var DateToValidate 		= dateforvalidation.value.split('-');
	var Serverdate 			= serverdate.split('-');
	
	
	var COMTODate=new Date();
	COMTODate.setFullYear(DateToValidate[2],(DateToValidate[1] - 1 ),DateToValidate[0]);
	
	var ServerDate=new Date();
	ServerDate.setFullYear(Serverdate[2],(Serverdate[1] - 1 ),Serverdate[0]);     
	
	
	if (COMTODate <= ServerDate)
	{	
		if(dateid=='ProductionDate')//Point(1)Tejasvi(Old)
		{
			ProdChildDisplay();
		}
		return true;
	}
	else
	{
		alert(fieldnameerr);
		dateforvalidation.value='';
		dateforvalidation.focus();
		if(dateid=='ProductionDate')
		{
			ProdChildDisplay();
		}
		return false;
	}
}

function validatedateHtml(inputText)  
{
	//var dateformat = /^(0?[1-9]|[12][0-9]|3[01])[\/\-](0?[1-9]|1[012])[\/\-]\d{4}$/;  //dd-mm-yyyy
	//var dateformat = /^(0?[1-9]|1[012])[\/\-](0?[1-9]|[12][0-9]|3[01])[\/\-]\d{4}$/;  //mm-dd-yyyy
	var dateformat = /^\d{4}[\/\-](0?[1-9]|1[012])[\/\-](0?[1-9]|[12][0-9]|3[01])$/;  //yyyy-mm-dd
	// Match the date format through regular expression 
	
	if(inputText.value.match(dateformat))  
	{  
		//document.form1.text1.focus();  
		//Test which seperator is used '/' or '-'  
		var opera1 = inputText.value.split('/');  
		var opera2 = inputText.value.split('-');  
		lopera1 = opera1.length;  
		lopera2 = opera2.length; 
		
		// Extract the string into month, date and year  
		
		if (lopera1>1)  
		{  
			var pdate = inputText.value.split('/');  
		}  
		else if (lopera2>1)  
		{ 
			var pdate = inputText.value.split('-');  
		}  
		var dd = parseInt(pdate[2]);  
		var mm  = parseInt(pdate[1]);  
		var yy = parseInt(pdate[0]);  
		
		// Create list of days of a month [assume there is no leap year by default]  
		
		var ListofDays = [31,28,31,30,31,30,31,31,30,31,30,31];  
		
		if (mm==1 || mm>2)  
		{  
			if (dd>ListofDays[mm-1])  
			{  
				alert('Invalid date format!');  
				inputText.value='';
				inputText.focus();
				return false;  
			}
			else
			{
				return true;
			}
		}  
		if (mm==2)  
		{ 
			var lyear = false; 
			
			if ( (!(yy % 4) && yy % 100) || !(yy % 400))   
			{  
				lyear = true;  
			}  
			if ((lyear==false) && (dd>=29))  
			{  
				alert('Invalid date format!'); 
				inputText.value='';
				inputText.focus();
				return false;  
			}  
			else if ((lyear==true) && (dd>29))  
			{  
				alert('Invalid date format!'); 
				inputText.value='';
				inputText.focus();
				return false;  
			}
			else
			{
				return true;
			}
		}  
	}  
	else  
	{  
		alert("Invalid date format!");  
		inputText.value='';
		inputText.focus();
		return false;  
	}  
}  

function SingleDateValidationHtmlDate(dateid,fieldnameerr)//Added By Tejasvi
{
	var dateid				= dateid;
	var fieldnameerr		= fieldnameerr;
	var dateforvalidation 	= document.getElementById(dateid);
	
	var today = new Date();
	var dd = ("0" + today.getDate()).slice(-2);
	var mm = ("0" + (today.getMonth() + 1)).slice(-2); //January is 0!
	var yyyy = today.getFullYear();
	
	var serverdate = dd+'-'+mm+'-'+yyyy;
	
	var DateToValidate 		= dateforvalidation.value.split('-');
	var Serverdate 			= serverdate.split('-');
	
	
	var COMTODate=new Date();
	COMTODate.setFullYear(DateToValidate[0],(DateToValidate[1] - 1 ),DateToValidate[2]);
	
	var ServerDate=new Date();
	ServerDate.setFullYear(Serverdate[2],(Serverdate[1] - 1 ),Serverdate[0]);     
	
	if(dateforvalidation.value!='')
	{
		var ValiddateResult	= validatedateHtml(dateforvalidation);
		
		if(ValiddateResult==true)
		{
			if(COMTODate <= ServerDate)
			{	
				if(dateid=='ProductionDate')//Point(1)Tejasvi(New)
				{
					ProdChildDisplay();
				}
				return true;
			}
			else
			{
				alert(fieldnameerr);
				dateforvalidation.value='';
				dateforvalidation.focus();
				return false;
			}
		}
		else
		{
			return false;
		}
	}
	else 
	{
		return false;
	}
}


function ValidateScheduleDate(dateid,fieldnameerr)
{

	var dateid				= dateid; //alert('2');
	var fieldnameerr		= fieldnameerr; //alert('3');
	var dateforvalidation 	= document.getElementById(dateid); //alert('4');
	var serverdate 			= document.getElementById("HiddenServerDate"); //alert('5');
	
	var DateToValidate 		= dateforvalidation.value.split('-'); //alert('6');
	var Serverdate 			= serverdate.value.split('-'); //alert('7');
	
	
	var COMTODate=new Date(); //alert('8');
	COMTODate.setFullYear(DateToValidate[2],(DateToValidate[1] - 1 ),DateToValidate[0]); //alert('9');
	
	var ServerDate=new Date(); //alert('10');
	ServerDate.setFullYear(Serverdate[2],(Serverdate[1] - 1 ),Serverdate[0]);   //alert('11');  
	
	
	if (COMTODate > ServerDate)
	{
		return true;
	}
	else
	{
		alert(fieldnameerr);
		dateforvalidation.value='';
		dateforvalidation.focus();
		return false;
	}
}

//Added By Tejasvi
function FromDateToDateValidation(fromdate,todate)
{
	var fromdcrdate = document.getElementById(fromdate);
	var todcrdate 	= document.getElementById(todate);
	//var serverdate 	= document.getElementById("HiddenServerdateTxt");
	
	var today = new Date();
	var dd = ("0" + today.getDate()).slice(-2);
	var mm = ("0" + (today.getMonth() + 1)).slice(-2); //January is 0!
	var yyyy = today.getFullYear();
	
	var serverdate = dd+'-'+mm+'-'+yyyy;
	
	var FROMDCRdate = fromdcrdate.value.split('-');
	var TODcrdate 	= todcrdate.value.split('-');
	var Serverdate 	= serverdate.split('-');

	var COMFROMDate=new Date();
	COMFROMDate.setFullYear(FROMDCRdate[2],(FROMDCRdate[1] - 1 ), FROMDCRdate[0]);
	
	
	var COMTODate=new Date();
	COMTODate.setFullYear(TODcrdate[2],(TODcrdate[1] - 1 ),TODcrdate[0]);
	
	
	var ServerDate=new Date();
	ServerDate.setFullYear(Serverdate[2],(Serverdate[1] - 1 ),Serverdate[0]);     

	if ((COMFROMDate <= COMTODate) || (todcrdate.value=='' && COMFROMDate <= ServerDate))
	{
		if (COMTODate <= ServerDate)
		{
			return true;
		}
		else
		{
			alert("To Date cannot be greater than Current date");
			todcrdate.value='';
			todcrdate.focus();
			return false;
		}
	}
	else
	{
		alert("From Date cannot be greater than To date");
		fromdcrdate.value='';
		fromdcrdate.focus();
		return false;
	}

	/*if (COMTODate <= ServerDate)
	{
		if (COMFROMDate <= COMTODate)
		{
			return true;
		}
		else
		{
			alert("From Date cannot be greater than To date");
			fromdcrdate.value='';
			fromdcrdate.focus();
			return false;
		}
	}
	else
	{
		alert("To Date cannot be greater than Current date");
		todcrdate.value='';
		todcrdate.focus();
		return false;
	}*/
}


//For input type date.
function FromDateToDateValidationHtmlDate(fromdate,todate)
{
	var fromdcrdate = document.getElementById(fromdate);
	var todcrdate 	= document.getElementById(todate);
	//var serverdate 	= document.getElementById("HiddenServerdateTxt");
	
	var today = new Date();
	var dd = ("0" + today.getDate()).slice(-2);
	var mm = ("0" + (today.getMonth() + 1)).slice(-2); //January is 0!
	var yyyy = today.getFullYear();
	
	var serverdate = dd+'-'+mm+'-'+yyyy;
	
	var FROMDCRdate = fromdcrdate.value.split('-');
	var TODcrdate 	= todcrdate.value.split('-');
	var Serverdate 	= serverdate.split('-');
	
	var COMFROMDate=new Date();
	COMFROMDate.setFullYear(FROMDCRdate[0],(FROMDCRdate[1] - 1 ), FROMDCRdate[2]);
	
	
	var COMTODate=new Date();
	COMTODate.setFullYear(TODcrdate[0],(TODcrdate[1] - 1 ),TODcrdate[2]);
	
	
	var ServerDate=new Date();
	ServerDate.setFullYear(Serverdate[2],(Serverdate[1] - 1 ),Serverdate[0]);     

	if(fromdcrdate.value!='' && todcrdate.value!='')
	{
		if ((COMFROMDate <= COMTODate) || (todcrdate.value=='' && COMFROMDate <= ServerDate))
		{
			if (COMTODate <= ServerDate)
			{
				return true;
			}
			else
			{
				alert("To Date cannot be greater than Current date");
				todcrdate.value='';
				todcrdate.focus();
				return false;
			}
		}
		else
		{
			alert("From Date cannot be greater than To date");
			fromdcrdate.value='';
			fromdcrdate.focus();
			return false;
		}
	}
}


function CheckValidDecimal(inputValue,inputId)
{
	var inputValue	= inputValue;
	var inputIdEle	= document.getElementById(inputId);
	
	if(isNaN(inputValue.trim()))
	{
		alert("Invalid Decimal Number");
		inputIdEle.value='';
	}
}

function CheckLengthOfDecimalInput(inputId,Integerlength,Decimallength)
{
	var inputValue		= document.getElementById(inputId).value.trim();
	var inputIdEle		= document.getElementById(inputId);
	var validrec		= 0;
	
	var OnlyInteger		= (Integerlength-Decimallength);
	
	if(Integerlength==15 && Decimallength==4)
	{
		var RgExFrDecimalNo	= /^\d{0,11}(.\d{0,4})?$/;
	}
	else if(Integerlength==13 && Decimallength==4)
	{
		var RgExFrDecimalNo	= /^\d{0,9}(.\d{0,4})?$/;
	}
	
	if(inputValue.includes('.'))
	{
		if(RgExFrDecimalNo.test(inputValue))
		{
			validrec	= 1;
		}
	}
	else
	{
		if(inputValue.length<=OnlyInteger)
		{
			validrec	= 1;
		}
	}

	if(validrec==0)
	{
		alert(OnlyInteger+' digit Integer with '+Decimallength+' decimal places allowed ');
		document.getElementById(inputId).value = '';
	}	
}


$(document).ready(function(){
    $('#selectall').on('click',function(){
        if(this.checked){
            $('.checkbox').each(function(){
                this.checked = true;
            });
        }else{
             $('.checkbox').each(function(){
                this.checked = false;
            });
        }
    });
    
    $('.checkbox').on('click',function(){
        if($('.checkbox:checked').length == $('.checkbox').length){
            $('#selectall').prop('checked',true);
        }else{
            $('#selectall').prop('checked',false);
        }
    });
});




$(document).on('change', '.btn-file :file', function() {

  var input = $(this),
      numFiles = input.get(0).files ? input.get(0).files.length : 1,
      label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
	  FileSize=this.files[0].size;
	
	 //alert(this.value.match(/ini$/));// || this.value.match(/JPG$/)
	 var FileNameID=input.attr('id');
	
	 if((FileNameID=='fileupload'))
	 {
		if(this.value.match(/csv$/) || this.value.match(/CSV$/))
		{
			/*if(FileSize<=2097152)
			{*/
				input.trigger('fileselect', [numFiles, label]);	
			/*}
			else
			{
				toastr.error('File Size Should be Less Than 2MB!','',{'closeButton':'true'});
				document.getElementById(this.id).value='';
				if(FileNameID=='fileupload')
				{
				document.getElementById("fileuploadTXT").value='';
				document.getElementById("fileuploadTXT").focus();
				}
				return false;
			}*/
		}
		else
		{
			toastr.error('Only csv format allowed!','',{'closeButton':'true'});
			document.getElementById(this.id).value='';
			if(FileNameID=='fileupload')
			{
			document.getElementById("fileuploadTXT").value='';
			document.getElementById("fileuploadTXT").focus();
			}
			return false;
		}
	 }
	 
	 if((FileNameID=='fileuploadx'))
	 {
		 
		if(this.value.match(/pdf$/) || this.value.match(/PDF$/) || this.value.match(/jpeg$/) || this.value.match(/JPEG$/) || this.value.match(/png$/) || this.value.match(/PNG$/) || this.value.match(/jpg$/) || this.value.match(/JPG$/))
		{
			/*if(FileSize<=2097152)
			{*/
				input.trigger('fileselect', [numFiles, label]);	
			/*}
			else
			{
				toastr.error('File Size Should be Less Than 2MB!','',{'closeButton':'true'});
				document.getElementById(this.id).value='';
				if(FileNameID=='fileupload')
				{
				document.getElementById("fileuploadTXT").value='';
				document.getElementById("fileuploadTXT").focus();
				}
				return false;
			}*/
		}
		else
		{
			toastr.error('Only PDF,JPEG and PNG format allowed!','',{'closeButton':'true'});
			document.getElementById(this.id).value='';
			if(FileNameID=='fileuploadx')
			{
			document.getElementById("fileuploadTXT").value='';
			document.getElementById("fileuploadTXT").focus();
			}
			return false;
		}
	 }
	 
	 
	 if((FileNameID=='fileuploadIQOQPQ'))
	 {
		if(this.value.match(/pdf$/) || this.value.match(/PDF$/) || this.value.match(/jpeg$/) || this.value.match(/JPEG$/) || this.value.match(/png$/) || this.value.match(/PNG$/) || this.value.match(/jpg$/) || this.value.match(/JPG$/))
		{
			/*if(FileSize<=2097152)
			{*/
				input.trigger('fileselect', [numFiles, label]);	
			/*}
			else
			{
				toastr.error('File Size Should be Less Than 2MB!','',{'closeButton':'true'});
				document.getElementById(this.id).value='';
				if(FileNameID=='fileupload')
				{
				document.getElementById("fileuploadTXT").value='';
				document.getElementById("fileuploadTXT").focus();
				}
				return false;
			}*/
		}
		else
		{
			toastr.error('Only PDF,JPEkG and PNG format allowed!','',{'closeButton':'true'});
			document.getElementById(this.id).value='';
			if(FileNameID=='fileuploadIQOQPQ')
			{
			document.getElementById("fileuploadTXTx").value='';
			document.getElementById("fileuploadTXTx").focus();
			}
			return false;
		}
	 }
});

$(document).ready( function() {
    $('.btn-file :file').on('fileselect', function(event, numFiles, label) {
         
        var input = $(this).parents('.input-groupCustom').find(':text'),
            log = numFiles > 1 ? numFiles + ' files selected' : label;
			
        if( input.length ) {
            input.val(log);
        } else {
            //if( log ) alert(log);
        }
        
    });
});




function onlyNumbersDecimaldesh(evt)

{

    var e = window.event || evt; // for trans-browser compatibility

    var charCode = e.which || e.keyCode;



    if (charCode > 31 && (charCode < 48 || charCode > 57) && (charCode!=46) && (charCode!=45))

    {
	//toastr.error('Only Numerics Allowed','',{'closeButton':'true'});
      window.alert("Only Numerics Allowed");

	  return false;

	}

	else
	{
    	return true;
	}



}
