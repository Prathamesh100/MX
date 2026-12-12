// JavaScript Document
$Global = 0;

//***********************************View Page Validations **********************************************
function RegionChangeView(RegionID,Terr,Head)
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
        url:'getTerritory.php',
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

function TerritoryChangeView(RegionID,TerritoryID,Reg,Head)
{
	
	 if(Head==1)
	 {
	 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getHeadquarter.php',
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

function PopulateEmplyeeonChangeView()
{	    
    $('#FilEmployeeRecID').find('option').remove().end(); //clear the distributor ddl
	 var RegionID       = document.getElementById('RegionRecID').value;
     var Territory      = document.getElementById('TerritoryRecID').value;
     var Headquarter    = document.getElementById('RegionTerritoryHQRecID').value;
	
    //do the ajax call
    $.ajax({
        url:'getEmployee.php',
        type: 'GET',
        data:{Region:RegionID,Territory:Territory,Headquarter:Headquarter},//,Territory:Territory,Headquarter:Headquarter
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('FilEmployeeRecID');  	
		 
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

function DRUnpost(headerid,isjointcall)
{
    if(isjointcall==1)
    {
        var ConfirmTxt = "Colleague entries present. Do you want to unpost this record?";
    }
    else
    {
       var ConfirmTxt = "Are you sure?";
    }
    
    var confirmmsg = confirm(ConfirmTxt);
    
    if(confirmmsg==true)
    {
        $.ajax({
            url:'UnPostDR.php',
            type:'POST',
            data:{DRRecID:headerid,isjointcall:isjointcall},
            dataType:'json',
            cache:false,
            success:function(data){


            for(var c=0;c<data.length;c++) 
            {    
               var status  = data[c].status;
               var message = data[c].message;

                if(status=='Success')
                {
                    window.location.href='DailyReportView.php';
                }
                else if(status=='Error')
                {
                    toastr.error(message);
                }
            }

        },
            error:function(jxhr){
                toastr.error(jxhr.responseText); 
        }
        });
    }
}

/*function DeleteDR(headerid)
{
    var confirmmsg = confirm("Are you sure?");
    
    if(confirmmsg==true)
    {
        $.ajax({
            url:'DeleteDRHeader.php',
            type:'POST',
            data:{DRRecID:headerid},
            dataType:'json',
            cache:false,
            success:function(data){


            for(var c=0;c<data.length;c++) 
            {    
               var status  = data[c].status;
               var message = data[c].message;

                if(status=='Success')
                {
                    window.location.href='DailyReportView.php';
                }
                else if(status=='Error')
                {
                    toastr.error(message);
                }
            }

        },
            error:function(jxhr){
                toastr.error(jxhr.responseText); 
        }
        });
    }
}*/
//**************************************Header Page Validations **********************************************************
function DRTypechange()
{
    var EditHdn     = document.getElementById('EditHdn').value;
    var DRTypeRecID = document.getElementById('DRTypeRecID').value;
    
    
    if(DRTypeRecID==1)//field work
    {
        document.getElementById('CallTypeDiv').style.display= "block";
    }
    else
    {
        document.getElementById('CallTypeRecID').value = '';
        $('#Colleague1RecID').find('option').remove().end(); //clear the ddl
        $('#Colleague2RecID').find('option').remove().end(); //clear the ddl
        $('#Colleague3RecID').find('option').remove().end(); //clear the ddl
        document.getElementById('CallTypeDiv').style.display= "none";	
        document.getElementById('Colleague1Div').style.display= "none";
        document.getElementById('Colleague2Div').style.display= "none";
        document.getElementById('Colleague3Div').style.display= "none";
    }
    
    if(DRTypeRecID==6)//visit at dealer office
    {
        document.getElementById('Distributor1Div').style.display= "block";
        document.getElementById('Distributor2Div').style.display= "block";
        document.getElementById('Distributor3Div').style.display= "block";
        
        if(EditHdn!=2)
            document.getElementById('Remarkstar').style.display= "inline";
    }
    else
    {
        if(EditHdn!=2)
            document.getElementById('Remarkstar').style.display= "none";
        
        document.getElementById('DistributorRecID1').value = '';
        document.getElementById('DistributorRecID2').value = '';
        document.getElementById('DistributorRecID3').value = '';
        document.getElementById('Distributor1Div').style.display= "none";
        document.getElementById('Distributor2Div').style.display= "none";
        document.getElementById('Distributor3Div').style.display= "none";
    }
    
    $.ajax({
		url:'getDRTChildApplicability.php',
		type:'GET',
		data:{drtypeid:DRTypeRecID},
		dataType:'json',
		cache:false,
		success:function(data){
            
        var drtChildApplicable = data['ChildApplicable'];   
		document.getElementById('ChildApplicableHdn').value = drtChildApplicable;
            
        if(EditHdn!=2)//New or Edit Mode
        {
            if(drtChildApplicable==1)//Fieldwork
            {
                document.getElementById('NextBtnDiv').style.display= "block";	
                document.getElementById('SaveBtnDiv').style.display= "none";	
            }
            else
            {
                document.getElementById('NextBtnDiv').style.display= "none";
                document.getElementById('SaveBtnDiv').style.display= "block";	
            }
        }
        else if(EditHdn==2)//Readonly Mode
        {
            if(drtChildApplicable==1)//Fieldwork
            {
                document.getElementById('ReadNextBtnDiv').style.display= "block";	
                document.getElementById('ReadSaveBtnDiv').style.display= "none";
            }
            else
            {
                document.getElementById('ReadNextBtnDiv').style.display= "none";	
                document.getElementById('ReadSaveBtnDiv').style.display= "block";
            }
        }
        
	},
    error:function(jxhr){
    alert(jxhr.responseText);
	}
	});
}



/*function CallTypechange()
{
    var EditHdn         = document.getElementById('EditHdn').value;
    var CallTypeRecID   = document.getElementById('CallTypeRecID').value;
    
    var RegionID        = document.getElementById('HidReg').value;
    var Territory       = document.getElementById('HidTer').value;
    var Headquarter     = document.getElementById('HidHq').value;
    var HidEmp          = document.getElementById('HidEmp').value;
    
    if(CallTypeRecID==2)//Joint
    {
        document.getElementById('Colleague1Div').style.display= "block";
        document.getElementById('Colleague2Div').style.display= "block";
        document.getElementById('Colleague3Div').style.display= "block";
        
        $('#Colleague1RecID').find('option').remove().end(); //clear the distributor ddl
        $('#Colleague2RecID').find('option').remove().end(); //clear the distributor ddl
        $('#Colleague3RecID').find('option').remove().end(); //clear the distributor ddl
	 
	
        //do the ajax call
        $.ajax({
            url:'getColleague.php',
            type:'GET',
            data:{Region:RegionID,Territory:Territory,Headquarter:Headquarter,Emp:HidEmp},
            dataType:'json',
            cache:false,
            success:function(data){

            var ddl1 = document.getElementById('Colleague1RecID');
            var ddl2 = document.getElementById('Colleague2RecID');
            var ddl3 = document.getElementById('Colleague3RecID');

            for(var c=0;c<data.length;c++)
            { 
                var option1 = document.createElement('option');
                var option2 = document.createElement('option');
                var option3 = document.createElement('option');

                option1.value = data[c].ERecID;
                option1.text  = data[c].EName;
                
                option2.value = data[c].ERecID;
                option2.text  = data[c].EName;
                
                option3.value = data[c].ERecID;
                option3.text  = data[c].EName;

                ddl1.appendChild(option1);
                ddl2.appendChild(option2);
                ddl3.appendChild(option3);
            }
        },
            error:function(jxhr){
            alert(jxhr.responseText);

        }
        }); 
    }
    else
    {
        document.getElementById('Colleague1Div').style.display= "none";
        document.getElementById('Colleague2Div').style.display= "none";
        document.getElementById('Colleague3Div').style.display= "none";
    }
}
*/

     
function DRConfirmPostBoxMsg(headrecordid)
{
    var ChildPresentHdn     = document.getElementById('ChildPresentHdn').value;
    var ChildApplicableHdn  = document.getElementById('ChildApplicableHdn').value;
    
    if(ChildApplicableHdn==1 && ChildPresentHdn==0)
    {
        toastr.error('Products not entered.');
		return false;
    }
    else
    {
        var confirmval = confirm("Are you sure?");
        if(confirmval==true)
        {
            /*$("#postBtn").prop('type', 'submit');
	        $("#DailyReportNewForm").submit();*/
            
            $.ajax({
                url:'PostDR.php',
                type:'POST',
                data:{DRRecID:headrecordid,ChildPresentHdn:ChildPresentHdn,ChildApplicableHdn:ChildApplicableHdn},
                dataType:'json',
                cache:false,
                success:function(data){


                for(var c=0;c<data.length;c++) 
                {    
                   var status  = data[c].status;
                   var message = data[c].message;

                    if(status=='Success')
                    {
                        window.location.href='DailyReportView.php';
                    }
                    else if(status=='Error')
                    {
                        $('#HeadErr').show();
                        $('#HeadErr').html(message);  
                    }
                }

            },
                error:function(jxhr){
                    $('#HeadErr').show();
                    $('#HeadErr').html(jxhr.responseText);  
            }
            });
        }
        else
        {
            //return false;
        }
    }
}


function HeaderSubmitCheck(hbtntype,DRRecID)
{
    var DailyReportDate     = new Date(document.getElementById('DailyReportDate').value);
    var DurationRecID       = document.getElementById('DurationRecID').value;
    var DRTypeRecID         = document.getElementById('DRTypeRecID').value;
    var ChildPresentHdn     = document.getElementById('ChildPresentHdn').value;
    var ChildApplicableHdn  = document.getElementById('ChildApplicableHdn').value;
    var MinDailyReportDate  = new Date(document.getElementById('MinDailyReportDate').value);
    var MaxDailyReportDate  = new Date(document.getElementById('MaxDailyReportDate').value);
    
    var DRDate                = document.getElementById('DailyReportDate').value;
    var MinDRDate             = document.getElementById('MinDailyReportDate').value;
    var MaxDRDate             = document.getElementById('MaxDailyReportDate').value;
    
    var CopyChildFlag         = document.getElementById('CopyChildFlag').value;
    var CopyChildFromRecID    = document.getElementById('CopyChildFromRecID').value;
    var deletechild           = document.getElementById('deletechild').value;
    var EditHdn              = document.getElementById('EditHdn').value;
    
    var HeaderRemark         = document.getElementById('HeaderRemark').value.trim();
    var EmployeeRecID       = document.getElementById('HidEmp').value;
    
    if(DRTypeRecID==1)//Fiedwork
    {
        var CallTypeRecID   = document.getElementById('CallTypeRecID').value;
        if(CallTypeRecID==2)//Joint
        {
            var Colleague1RecID  = document.getElementById('Colleague1RecID').value;
            var Colleague2RecID  = document.getElementById('Colleague2RecID').value;
            var Colleague3RecID  = document.getElementById('Colleague3RecID').value;
        }
        else
        {
            var Colleague1RecID = '';var Colleague2RecID = '';var Colleague3RecID = '';
        }
    }
    else
    {
        var CallTypeRecID = '';
        var Colleague1RecID = '';var Colleague2RecID = '';var Colleague3RecID = '';
    }
    
    if(DRTypeRecID==6)//visit to dealers office
    {
        var DistributorRecID1  = document.getElementById('DistributorRecID1').value;
        var DistributorRecID2  = document.getElementById('DistributorRecID2').value;
        var DistributorRecID3  = document.getElementById('DistributorRecID3').value;
    }
    else
    {
        var DistributorRecID1  = 0;
        var DistributorRecID2  = 0;
        var DistributorRecID3  = 0;
    }
    
    if(DRRecID=='' || DRRecID==undefined)
	{
		var vmode = 'insert';
	}
	else
	{
		var vmode = 'update';
	}

    if(DailyReportDate<MinDailyReportDate || DailyReportDate>MaxDailyReportDate)
    {
        toastr.error('Invalid Date');
		return false;
    }
    else if(DurationRecID=='')
    {
        toastr.error('Select Duration');
		return false;
    }
    else if(DRTypeRecID=='')
    {
        toastr.error('Select DR Type');
		return false;
    }
    else if(ChildApplicableHdn==0 && ChildPresentHdn>0)
    {
        toastr.error('Cannot change DR Type. Products present.');
		return false;
    }
    else if(DRTypeRecID==6 && DistributorRecID1=='')
    {
        toastr.error('Select Distributor 1');
		return false;
    }
    else if(DRTypeRecID==1 && CallTypeRecID=='')
    {
        toastr.error('Select Call Type');
		return false;
    }
    else if(CallTypeRecID==2 && Colleague1RecID=='')
    {
        toastr.error('Select Colleague 1 Name');
		return false;
    }
    /*else if(CallTypeRecID==2 && Colleague2RecID=='')
    {
        toastr.error('Select Colleague 2 Name');
		return false;
    }
    else if(CallTypeRecID==2 && Colleague3RecID=='')
    {
        toastr.error('Select Colleague 3 Name');
		return false;
    }*/
    else if(DRTypeRecID==6 && HeaderRemark=='')
    {
        toastr.error('Enter Remark ');
		return false;
    }
    else
    {
        
        $.ajax({
        url:'SaveDailyReport.php',
        type:'POST',
        data:{vmode:vmode,DRRecID:DRRecID,DailyReportDate:DRDate,DurationRecID:DurationRecID,DRTypeRecID:DRTypeRecID,MinDailyReportDate:MinDRDate,MaxDailyReportDate:MaxDRDate,ChildPresentHdn:ChildPresentHdn,ChildApplicableHdn:ChildApplicableHdn,CallTypeRecID:CallTypeRecID,DistributorRecID1:DistributorRecID1,DistributorRecID2:DistributorRecID2,DistributorRecID3:DistributorRecID3,HeaderRemark:HeaderRemark,CopyChildFlag:CopyChildFlag,CopyChildFromRecID:CopyChildFromRecID,deletechild:deletechild,hbtntype:hbtntype,Colleague1RecID:Colleague1RecID,Colleague2RecID:Colleague2RecID,Colleague3RecID:Colleague3RecID,EmployeeRecID:EmployeeRecID },
        dataType:'json',
        cache:false,
        success:function(data){


        for(var c=0;c<data.length;c++) 
        {   
          //  alert(data[c].message);
           // alert(data[c].DRRecID);
           // exit;
           var status  = data[c].status;
           var message = data[c].message;
           var DRRecID = data[c].DRRecID;
    
            if(status=='Success')
            {
                if(hbtntype=='next')
                {
                    window.location.href='DailyReportChild.php?Edit='+EditHdn+'&DRRecID='+DRRecID;
                }
                else if(hbtntype=='save')
                {
                    var confirmonprechecktrs = confirm("Do you want to Post the transaction? once posted, you wont be able to edit the record. ");
                    
                    if(confirmonprechecktrs==true)
                    {
                            $.ajax({
                            url:'PostDR.php',
                            type:'POST',
                            data:{DRRecID:DRRecID,ChildPresentHdn:ChildPresentHdn,ChildApplicableHdn:ChildApplicableHdn},
                            dataType:'json',
                            cache:false,
                            success:function(data){


                            for(var c=0;c<data.length;c++) 
                            {    
                               var status  = data[c].status;
                               var message = data[c].message;

                                if(status=='Success')
                                {
                                    window.location.href='DailyReportView.php';
                                }
                            } 
                            },
                            error:function(jxhr){
                                $('#HeadErr').show();
                                $('#HeadErr').html(jxhr.responseText);  
                            }
                            });
                        //return true; 
                    }
                    else
                    {
                        window.location.href='DailyReportView.php';
                    }
                }
            }
            else if(status=='Error')
            {
                $('#HeadErr').show();
                $('#HeadErr').html(message);  
            }

        } 
        },
        error:function(jxhr){
            $('#HeadErr').show();
            $('#HeadErr').html(jxhr.responseText); 
            alert(jxhr.responseText);
        }
        });
        
    }
}

/*
function HeaderNextSubmitCheck(hbtntype)
{
    var DailyReportDate     = new Date(document.getElementById('DailyReportDate').value);
    var DurationRecID       = document.getElementById('DurationRecID').value;
    var DRTypeRecID         = document.getElementById('DRTypeRecID').value;
    var ChildPresentHdn     = document.getElementById('ChildPresentHdn').value;
    var ChildApplicableHdn  = document.getElementById('ChildApplicableHdn').value;
    var MinDailyReportDate  = new Date(document.getElementById('MinDailyReportDate').value);
    var MaxDailyReportDate  = new Date(document.getElementById('MaxDailyReportDate').value);
    var HeaderRemark         = document.getElementById('HeaderRemark').value;
    
    if(DRTypeRecID==1)//Fiedwork
    {
        var CallTypeRecID   = document.getElementById('CallTypeRecID').value;
        if(CallTypeRecID==2)//Joint
        {
            var Colleague1RecID  = document.getElementById('Colleague1RecID').value;
            var Colleague2RecID  = document.getElementById('Colleague2RecID').value;
            var Colleague3RecID  = document.getElementById('Colleague3RecID').value;
        }
        else
        {
            var Colleague1RecID = '';var Colleague2RecID = '';var Colleague3RecID = '';
        }
    }
    else
    {
        var CallTypeRecID = '';
        var Colleague1RecID = '';var Colleague2RecID = '';var Colleague3RecID = '';
    }
    
    if(DRTypeRecID==6)//visit to dealers office
    {
        var DistributorRecID  = document.getElementById('DistributorRecID').value;
    }
    else
    {
        var DistributorRecID  = 0;
    }
    
    
    if(DailyReportDate<MinDailyReportDate || DailyReportDate>MaxDailyReportDate)
    {
        toastr.error('Invalid Date');
		return false;
    }
    else if(DurationRecID=='')
    {
        toastr.error('Select Duration');
		return false;
    }
    else if(DRTypeRecID=='')
    {
        toastr.error('Select DR Type');
		return false;
    }
    else if(ChildApplicableHdn==0 && ChildPresentHdn>0)
    {
        toastr.error('Cannot change DR Type. Products present.');
		return false;
    }
    else if(DRTypeRecID==6 && DistributorRecID=='')
    {
        toastr.error('Select Distributor');
		return false;
    }
    else if(DRTypeRecID==1 && CallTypeRecID=='')
    {
        toastr.error('Select Call Type');
		return false;
    }
    else if(CallTypeRecID==2 && Colleague1RecID=='')
    {
        toastr.error('Select Colleague 1 Name');
		return false;
    }
    /*else if(CallTypeRecID==2 && Colleague2RecID=='')
    {
        toastr.error('Select Colleague 2 Name');
		return false;
    }
    else if(CallTypeRecID==2 && Colleague3RecID=='')
    {
        toastr.error('Select Colleague 3 Name');
		return false;
    }*/
   /* else
    {
        return true;
    }
}*/
//*********************************Child Landing Page Validations ***********************************************
function DeleteConfirmBoxMsg(id,recordid,headrecordid)
{
    var ConfirmMsg = confirm('Are you sure?');
    if(ConfirmMsg==true)
    {
        $.ajax({
        url:'DeleteDRChildData.php',
        type:'POST',
        data:{VId:id,DRRecID:headrecordid,childRecID:recordid},
        dataType:'json',
        cache:false,
        success:function(data){
	
				 
		for(var c=0;c<data.length;c++) 
        {    
           var status  = data[c].status;
           var message = data[c].message;
            
            if(status=='Success')
            {
				DRModalCloseFunct();
            }
            else if(status=='Error')
            {
                $('#errordiv').show();
                $('#errordiv'+id).html(message);  
            }
        }
           
    },
        error:function(jxhr){
            $('#errordiv').show();
            $('#errordiv').html(jxhr.responseText);  
    }
    });
    }
}


//*********************************Child Modal form Validations **************************************************
$("#largeModal").on("hide.bs.modal", function () {
	DRModalCloseFunct();
});

$(".myEditModalClass").on("hide.bs.modal", function () {
	DRModalCloseFunct();
});

$("#largeModal").on("show.bs.modal", function () {
	ShowHideContPersonFunc('',0,'modalopen');
});


$(".myEditModalClass").on("show.bs.modal", function () {
	ShowHideContPersonFunc(this.dataset.myattr,0,'modalopen'); 
    //$("#CustomerSegment"+this.dataset.myattr).trigger("onchange");
});


function DRModalCloseFunct()
{
	document.getElementById("formView").submit();
}


function ShowHideContPersonFunc(id,action,type)
{
    var DisplayMoreContPer = document.getElementById("DisplayMoreContPer"+id).value;
    
    if((type=='manual' && action==1) || (type=='modalopen' && DisplayMoreContPer==1)) 
    {
        $('.MoreContactPerson').show();//textfields div
        $('#ShowContactPerson'+id).hide();//button
        $('#HideContactPerson'+id).show();//button
        DisplayMoreContPer = 1;
        
        if(type=='manual')
        {
            var first       = document.getElementById('ContactPerson1List'+id);
            var options     = first.innerHTML;

            var second      = document.getElementById('ContactPerson2List'+id);
            var third       = document.getElementById('ContactPerson3List'+id);
            second.innerHTML= options;
            third.innerHTML = options;
        }
    }
    else
    {
        $('#ContactPerson2'+id+',#ContactPerson2PhoneNo'+id+',#ContactPerson2EmailID'+id+',#ContactPerson3'+id+',#ContactPerson3PhoneNo'+id+',#ContactPerson3EmailID'+id).val('');
        $('.MoreContactPerson').hide();
        $('#ShowContactPerson'+id).show();
        $('#HideContactPerson'+id).hide();
        DisplayMoreContPer = 0;
    }
}

function OnCustomerSegmentChange(id,custseg,createdbyid)
{	    
    //$('#Customer').find('option').remove().end(); //clear the distributor ddl
	$('#CustomerList'+id).find('option').remove().end(); //clear the  ddl
    document.getElementById('Customer'+id).value='';
    
    $('#ContactPerson1List'+id).find('option').remove().end();
    document.getElementById('ContactPerson1'+id).value='';
    
    if($('.MoreContactPerson').css('display')=='flex')
    {
        $('#ContactPerson2List'+id).find('option').remove().end();
        document.getElementById('ContactPerson2'+id).value='';
    
        $('#ContactPerson3List'+id).find('option').remove().end();
        document.getElementById('ContactPerson3'+id).value='';
    }
	
    //do the ajax call
    $.ajax({
        url:'getCustomer.php',
        type:'GET',
        data:{CustSeg:custseg,createdbyid:createdbyid},
        dataType:'json',
        cache:false,
        success:function(data){
			
		//var ddl = document.getElementById('Customer'); 
        var ddl = document.getElementById('CustomerList'+id); 
		 //
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.innerHTML = data[c].CustomerName;
			//option.text  = data[c].CustomerName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);
    }
    }); 
}

function ContactPersonOnRetain()
{
    var custseg     = document.getElementById('CustomerSegment').value;
    var customer    = document.getElementById('Customer').value;
    var createdbyid = document.getElementById('HidEmployee').value;
    
    //do the ajax call
    $.ajax({
        url:'getCustomerChildData.php',
        type:'GET',
        data:{CustSeg:custseg,Cust:customer,createdbyid:createdbyid},
        dataType:'json',
        cache:false,
        success:function(data){
			
        var ddl1 = document.getElementById('ContactPerson1List'); 
        if($('.MoreContactPerson').css('display')=='flex')
        {
            var ddl2 = document.getElementById('ContactPerson2List'); 
            var ddl3 = document.getElementById('ContactPerson3List'); 
        }
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option1 = document.createElement('option');
			option1.value = data[c].ContactPersonName;                 
			ddl1.appendChild(option1);
            
            if($('.MoreContactPerson').css('display')=='flex')
            {
                var option2 = document.createElement('option');
			    option2.value = data[c].ContactPersonName; 
                ddl2.appendChild(option2);
                
                var option3 = document.createElement('option');
			    option3.value = data[c].ContactPersonName; 
                ddl3.appendChild(option3);
            }
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);
    }
    }); 
}

function OnCustomerChange(id,customer,createdbyid)
{
    var custseg = document.getElementById('CustomerSegment'+id).value;
    
    $('#ContactPerson1List'+id).find('option').remove().end();
    document.getElementById('ContactPerson1'+id).value='';
    document.getElementById('ContactPerson1PhoneNo'+id).value='';
    document.getElementById('ContactPerson1EmailID'+id).value='';
    
    
    if($('.MoreContactPerson').css('display')=='flex')
    {
        $('#ContactPerson2List'+id).find('option').remove().end();
        document.getElementById('ContactPerson2'+id).value='';
        document.getElementById('ContactPerson2PhoneNo'+id).value='';
        document.getElementById('ContactPerson2EmailID'+id).value='';
    
        $('#ContactPerson3List'+id).find('option').remove().end();
        document.getElementById('ContactPerson3'+id).value='';
        document.getElementById('ContactPerson3PhoneNo'+id).value='';
        document.getElementById('ContactPerson3EmailID'+id).value='';
    }
    
    //do the ajax call
    $.ajax({
        url:'getCustomerChildData.php',
        type:'GET',
        data:{CustSeg:custseg,Cust:customer,createdbyid:createdbyid},
        dataType:'json',
        cache:false,
        success:function(data){
			
        var ddl1 = document.getElementById('ContactPerson1List'+id); 
        if($('.MoreContactPerson').css('display')=='flex')
        {
            var ddl2 = document.getElementById('ContactPerson2List'+id); 
            var ddl3 = document.getElementById('ContactPerson3List'+id); 
        }
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option1 = document.createElement('option');
			option1.value = data[c].ContactPersonName;                 
			ddl1.appendChild(option1);
            
            if($('.MoreContactPerson').css('display')=='flex')
            {
                var option2 = document.createElement('option');
			    option2.value = data[c].ContactPersonName; 
                ddl2.appendChild(option2);
                
                var option3 = document.createElement('option');
			    option3.value = data[c].ContactPersonName; 
                ddl3.appendChild(option3);
            }
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);
    }
    }); 
}


function PopulateContactPersonData(id,cpname,cpphone,cpemail,createdbyid)
{
    var custseg     = document.getElementById('CustomerSegment'+id).value;
    var cust        = document.getElementById('Customer'+id).value;
    
    var namevalue   = document.getElementById(cpname+id).value;
    
    document.getElementById(cpphone+id).value = '';
    document.getElementById(cpemail+id).value = '';
    
     //do the ajax call
    $.ajax({
        url:'getContactPersonData.php',
        type:'GET',
        data:{CustSeg:custseg,Cust:cust,ContactPer:namevalue,createdbyid:createdbyid},
        dataType:'json',
        cache:false,
        success:function(data){
			
		for(var c=0;c<data.length;c++)
		{ 
			document.getElementById(cpphone+id).value = data[c].CPphoneNo;
            document.getElementById(cpemail+id).value = data[c].CPEmailID;
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);
    }
    }); 
}


function OnProductSegmentChange(id,prodseg)
{	    
    $('#ProductList'+id).find('option').remove().end(); //clear the distributor ddl
    document.getElementById('Product'+id).value='';
	 
	
    //do the ajax call
    $.ajax({
        url:'getProduct.php',
        type:'GET',
        data:{ProdSeg:prodseg},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('ProductList'+id);  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.innerHTML = data[c].ProductName;
			//option.text  = data[c].ProductName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}



function ModalSaveRecord(id,recordid,headrecordid)
{
	var CustomerSegment        = document.getElementById('CustomerSegment'+id).value;
	var Customer 			   = document.getElementById('Customer'+id).value;
	var Department             = document.getElementById('Department'+id).value;
	var ContactPerson1         = document.getElementById('ContactPerson1'+id).value;
	var ContactPerson1PhoneNo  = document.getElementById('ContactPerson1PhoneNo'+id).value;
	var ContactPerson1EmailID  = document.getElementById('ContactPerson1EmailID'+id).value;
	var ContactPerson2         = document.getElementById('ContactPerson2'+id).value;
	var ContactPerson2PhoneNo  = document.getElementById('ContactPerson2PhoneNo'+id).value;
	var ContactPerson2EmailID  = document.getElementById('ContactPerson2EmailID'+id).value;
	var ContactPerson3         = document.getElementById('ContactPerson3'+id).value;
	var ContactPerson3PhoneNo  = document.getElementById('ContactPerson3PhoneNo'+id).value;
	var ContactPerson3EmailID  = document.getElementById('ContactPerson3EmailID'+id).value;
	var ProductSegment         = document.getElementById('ProductSegment'+id).value;
	var Product                = document.getElementById('Product'+id).value;
	var Remark                 = document.getElementById('Remark'+id).value;
    var SampleProvided         = document.getElementById('SampleProvided'+id); 
	
	
	if(SampleProvided.checked)
	{
		var SampleProvidedtxt			= 1;
	}
	else
	{
		var SampleProvidedtxt			= 0;
	}
	

	if(recordid=='' && (id==0 || id==''))
	{
		var vmode = 'insert';
	}
	else
	{
		var vmode = 'update';
	}
	
    var confirmboxresult = confirm("Are you sure?");
    if(confirmboxresult==true)
    {
       
	$.ajax({
        url:'SaveDRChildData.php',
        type:'POST',
        data:{Vmode:vmode,VId:id,DRRecID:headrecordid,childRecID:recordid,CustomerSegment:CustomerSegment,Customer:Customer,Department:Department,ContactPerson1:ContactPerson1,ContactPerson1PhoneNo:ContactPerson1PhoneNo,ContactPerson1EmailID:ContactPerson1EmailID,ContactPerson2:ContactPerson2,ContactPerson2PhoneNo:ContactPerson2PhoneNo,ContactPerson2EmailID:ContactPerson2EmailID,ContactPerson3:ContactPerson3,ContactPerson3PhoneNo:ContactPerson3PhoneNo,ContactPerson3EmailID:ContactPerson3EmailID,ProductSegment:ProductSegment,Product:Product,Remark:Remark,SampleProvided:SampleProvidedtxt},
        dataType:'json',
        cache:false,
        success:function(data){
	
				 
		for(var c=0;c<data.length;c++) 
        {    
           var status  = data[c].status;
           var message = data[c].message;
            
            if(status=='Success')
            {
                if(recordid=='' && (id==0 || id==''))
                {
                    $('#addsuccessdiv').show();
                    $('#addsuccessdiv').html(message); 
                    $('#adderrordiv').hide();
                    
                   // ShowHideContPersonFunc('',0,'manual');//do not delete
                    
                    setTimeout(function() { 
                       $('#addsuccessdiv').fadeOut(); 
                   }, 5000);
                }
                else
                {
                    //$('#editsuccessdiv'+id).show();
                    //$('#editsuccessdiv'+id).html(message); 
                    $('#editerrordiv'+id).hide();
                }
                
                if(vmode=='insert')
                {
                    var RetainCustContDetails  = document.getElementById('RetainCustContDetails'+id); 
                    
                    if(RetainCustContDetails.checked)
                    {
                        //retain data
                        ContactPersonOnRetain();
                    }
                    else
                    { 
                       ShowHideContPersonFunc('',0,'manual'); $('#CustomerSegment,#Customer,#Department,#ContactPerson1,#ContactPerson1PhoneNo,#ContactPerson1EmailID,#ContactPerson2,#ContactPerson2PhoneNo,#ContactPerson2EmailID,#ContactPerson3,#ContactPerson3PhoneNo,#ContactPerson3EmailID').val('');
                        $('#CustomerList'+id).find('option').remove().end(); //clear the  ddl
                    }
                    $('#ProductSegment,#Product,#Remark').val('');
                    $("#SampleProvided").prop( "checked", false );
                    $('#ProductList'+id).find('option').remove().end(); //clear the distributor ddl
                }
                else
                {
                    DRModalCloseFunct();  
                }
            }
            else if(status=='Error')
            {
                if(recordid=='' && (id==0 || id==''))
                {
                    $('#adderrordiv').show();
                    $('#adderrordiv').html(message);  
                    $('#addsuccessdiv').hide();
                }
                else
                {
                    $('#editerrordiv'+id).show();
                    $('#editerrordiv'+id).html(message);  
                    $('#editsuccessdiv'+id).hide();
                }

            }
        }
           
    },
        error:function(jxhr){
            //alert(jxhr.responseText);
			
			if(recordid=='' && (id==0 || id==''))
			{
				$('#adderrordiv').show();
            	$('#adderrordiv').html(jxhr.responseText);  
            	$('#addsuccessdiv').hide();
			}
			else
			{
				$('#editerrordiv'+id).show();
            	$('#editerrordiv'+id).html(jxhr.responseText);  
            	$('#editsuccessdiv'+id).hide();
			}  
    }
    });
    }//if
}


