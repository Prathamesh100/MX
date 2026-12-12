// JavaScript Document
$Global = 0;
function Packsizechildvalidation()
{
	var PackSize = document.getElementById('PackSizeRecID');
	
	if(PackSize.value!=-1)
	{
		return true;
	}
	else
	{
		toastr.error("Select Product Pack Size!");
		PackSize.focus();
		return false;
		
	}
	
	
	
}



function editPackSizeDetailschk(ID)
{
	 if($Global == 0)
	{
		$Global =1;
   
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
    var vdeletebutton      =  'deletebutton' + ID;
   
   var vPackSizeTxt   =  "PackSizeTxt" + ID;
   var vPackSizeLbl   =   "PackSizeLbl" + ID;
   var vPackSizeStar   =   "PackSizeStar" + ID;

	
	  document.getElementById(vsavebutton).style.display     = "inline";
	  document.getElementById(vcancelbutton).style.display  = "inline"; 
	  document.getElementById(veditbutton).style.display      = "none"; 
	  document.getElementById(vdeletebutton).style.display      = "none"; 
	  
	  document.getElementById(vPackSizeTxt).style.display  = "inline"; 
	  document.getElementById(vPackSizeStar).style.display  = "inline"; 
	  document.getElementById(vPackSizeLbl).style.display  = "none"; 
	  
	 }
	else
	{
	toastr.error('Close previous transaction');
	return false;
	}
	
}

//====================================================================================================================

function CancelPackSizeDetailsEdit(ID)
{
	
	if($Global == 1)
	{
		$Global =0;
	}
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
    var vdeletebutton      =  'deletebutton' + ID;
   
   var vPackSizeTxt   =  "PackSizeTxt" + ID;
   var vPackSizeLbl   =   "PackSizeLbl" + ID;
   var vPackSizeStar   =   "PackSizeStar" + ID;

  document.getElementById(vsavebutton).style.display     = "none";
  document.getElementById(vcancelbutton).style.display  = "none"; 
  document.getElementById(veditbutton).style.display      = "inline"; 
  document.getElementById(vdeletebutton).style.display      = "inline"; 
  
  document.getElementById(vPackSizeTxt).style.display  = "none"; 
  document.getElementById(vPackSizeLbl).style.display  = "inline"; 
  document.getElementById(vPackSizeStar).style.display  = "none"; 

}

//====================================================================================================================

function hideThisPackSizeDetailsSaveButton(ID)
{
	
	 if($Global ==1)
	{
	$Global = 0;
	}
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
    var vdeletebutton      =  'deletebutton' + ID;
   
   var vPackSizeTxt   =  "PackSizeTxt" + ID;
   var vPackSizeLbl   =  "PackSizeLbl" + ID;
   var vPackSizeStar  =  "PackSizeStar" + ID;
   

	if(document.getElementById(vPackSizeTxt).value!=-1)
	{
	  document.getElementById(vsavebutton).style.display     = "none";
	  document.getElementById(vcancelbutton).style.display  = "none"; 
	  document.getElementById(veditbutton).style.display      = "inline"; 
	  document.getElementById(vdeletebutton).style.display      = "inline"; 
	  
	  document.getElementById(vPackSizeTxt).style.display  = "none"; 
	  document.getElementById(vPackSizeStar).style.display  = "none"; 
	  document.getElementById(vPackSizeLbl).style.display  = "inline"; 
	  return true; 
	  form.submit();
	}
	else
	{
		toastr.error("Select Product Pack Size!");
		document.getElementById(vPackSizeTxt).focus();
		return false;
	}
 
}