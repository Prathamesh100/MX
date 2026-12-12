// JavaScript Document

var Global=0;
function DocumentSubSegvalidation()
{
	var SubSeg = document.getElementById('SubSeg');
	
	if(SubSeg.value!='')
	{
		return true;
	}
	else
	{
		toastr.error("Enter Customer Sub Segment!");
		SubSeg.focus();
		return false;	
	}	
	
}



function editSubSegDetailschk(ID)
{
	if(Global == 0)
	{
		Global =1;
   
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   
   var vSubSegTxt   =  "SubSegTxt" + ID;
   var vSubSegLbl   =   "SubSegLbl" + ID;
   var vSubSegStar   =   "SubSegStar" + ID;

	
	  document.getElementById(vsavebutton).style.display     = "inline";
	  document.getElementById(vcancelbutton).style.display  = "inline"; 
	  document.getElementById(veditbutton).style.display      = "none"; 
	  
	  document.getElementById(vSubSegTxt).style.display  = "inline"; 
	  document.getElementById(vSubSegStar).style.display  = "inline"; 
	  document.getElementById(vSubSegLbl).style.display  = "none"; 
	}
	else
	{
	toastr.error("Close previous transaction!");
	return false;
	}
}

//====================================================================================================================

function CancelSubSegDetailsEdit(ID)
{
	
	if(Global == 1)
	{
		Global =0;
	}
	
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton   =  'cancelbutton'+ ID;
   var veditbutton     =  'editbutton' + ID;
   
   var vSubSegTxt   =  "SubSegTxt" + ID;
   var vSubSegLbl   =  "SubSegLbl" + ID;
   var vSubSegStar  =  "SubSegStar" + ID;

  document.getElementById(vsavebutton).style.display     = "none";
  document.getElementById(vcancelbutton).style.display  = "none"; 
  document.getElementById(veditbutton).style.display      = "inline"; 
  
  document.getElementById(vSubSegTxt).style.display  = "none"; 
  document.getElementById(vSubSegLbl).style.display  = "inline"; 
  document.getElementById(vSubSegStar).style.display  = "none"; 
  
  

}

//====================================================================================================================

function hideThisSubSegDetailsSaveButton(ID)
{

   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   
   var vSubSegTxt   =  "SubSegTxt" + ID;
   var vSubSegLbl   =   "SubSegLbl" + ID;
   var vSubSegStar   =  "SubSegStar" + ID;
   

	if(document.getElementById(vSubSegTxt).value!='')
	{
	  document.getElementById(vsavebutton).style.display     = "none";
	  document.getElementById(vcancelbutton).style.display  = "none"; 
	  document.getElementById(veditbutton).style.display      = "inline"; 
	  
	  document.getElementById(vSubSegTxt).style.display  = "none"; 
	  document.getElementById(vSubSegStar).style.display  = "none"; 
	  document.getElementById(vSubSegLbl).style.display  = "inline"; 
	  return true; 
	  form.submit();
	}
	else
	{
		toastr.error("Enter Customer Sub Segment!");
		document.getElementById(vSubSegTxt).focus();
		return false;
	}
 
}