// JavaScript Document

var Global=0;
function DocumentSubTypevalidation()
{
	var SubType = document.getElementById('SubType');
	
	if(SubType.value!='')
	{
		return true;
	}
	else
	{
		toastr.error("Enter Document Sub Type!");
		SubType.focus();
		return false;	
	}	
	
}



function editSubTypeDetailschk(ID)
{
	if(Global == 0)
	{
		Global =1;
   
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   
   var vSubTypeTxt   =  "SubTypeTxt" + ID;
   var vSubTypeLbl   =   "SubTypeLbl" + ID;
   var vSubTypeStar   =   "SubTypeStar" + ID;

	
	  document.getElementById(vsavebutton).style.display     = "inline";
	  document.getElementById(vcancelbutton).style.display  = "inline"; 
	  document.getElementById(veditbutton).style.display      = "none"; 
	  
	  document.getElementById(vSubTypeTxt).style.display  = "inline"; 
	  document.getElementById(vSubTypeStar).style.display  = "inline"; 
	  document.getElementById(vSubTypeLbl).style.display  = "none"; 
	}
	else
	{
	toastr.error("Close previous transaction!");
	return false;
	}
}

//====================================================================================================================

function CancelSubTypeDetailsEdit(ID)
{
	
	if(Global == 1)
	{
		Global =0;
	}
	
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton   =  'cancelbutton'+ ID;
   var veditbutton     =  'editbutton' + ID;
   
   var vSubTypeTxt   =  "SubTypeTxt" + ID;
   var vSubTypeLbl   =  "SubTypeLbl" + ID;
   var vSubTypeStar  =  "SubTypeStar" + ID;

  document.getElementById(vsavebutton).style.display     = "none";
  document.getElementById(vcancelbutton).style.display  = "none"; 
  document.getElementById(veditbutton).style.display      = "inline"; 
  
  document.getElementById(vSubTypeTxt).style.display  = "none"; 
  document.getElementById(vSubTypeLbl).style.display  = "inline"; 
  document.getElementById(vSubTypeStar).style.display  = "none"; 
  
  

}

//====================================================================================================================

function hideThisSubTypeDetailsSaveButton(ID)
{

   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   
   var vSubTypeTxt   =  "SubTypeTxt" + ID;
   var vSubTypeLbl   =   "SubTypeLbl" + ID;
   var vSubTypeStar   =  "SubTypeStar" + ID;
   

	if(document.getElementById(vSubTypeTxt).value!='')
	{
	  document.getElementById(vsavebutton).style.display     = "none";
	  document.getElementById(vcancelbutton).style.display  = "none"; 
	  document.getElementById(veditbutton).style.display      = "inline"; 
	  
	  document.getElementById(vSubTypeTxt).style.display  = "none"; 
	  document.getElementById(vSubTypeStar).style.display  = "none"; 
	  document.getElementById(vSubTypeLbl).style.display  = "inline"; 
	  return true; 
	  form.submit();
	}
	else
	{
		toastr.error("Enter Document Sub Type!");
		document.getElementById(vSubTypeTxt).focus();
		return false;
	}
 
}