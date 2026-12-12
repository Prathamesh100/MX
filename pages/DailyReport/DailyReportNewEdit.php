<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($DailyReportTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$Error 		= '';
$Edit		= $_GET['Edit'];
$DRRecID	= $_GET['DRRecID'];   

$TrsYrRef = calculateFiscalYearForDate(date('Y-m-d'),'04','03');
$MaxDailyReportDate = date('Y-m-d');//Different in edit mode
$MinDailyReportDate = date('Y-m-d', strtotime('-9 days'));//Allow last 10 days entry
$CopyChildFlag = $CopyChildFromRecID = $deletechild = 0;

$dispMin   = str_replace('-','/',convertdateto($MinDailyReportDate));
$dispMax   = str_replace('-','/',convertdateto($MaxDailyReportDate));

function FetchEmpRTHQData($userid)
{
    $pdo = Database::connect();
    //*******Header Created by
    $SelectDocIndexDetailNew	= $pdo->prepare("SELECT RegionRecID,TerritoryRecID,RegionTerritoryHQRecID
                                                    FROM employee e 
                                                    LEFT JOIN user u ON u.EmployeeRecID=e.RecID
                                                    WHERE u.RecID=$userid");
    $SelectDocIndexDetailNew->execute();
    $SelectDocIndexDetailNewDS	= $SelectDocIndexDetailNew->fetch();
    $vHCRegionRecID			    = $SelectDocIndexDetailNewDS['RegionRecID'];
    $vHCTerritoryRecID		    = $SelectDocIndexDetailNewDS['TerritoryRecID'];
    $vHCHeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
    
    return array($vHCRegionRecID,$vHCTerritoryRecID,$vHCHeadquarterRecID);
    //*******Header Created by
}


if($DRRecID=='')//New
{
    $TrsDate = date('d-m-Y');
    $DurationRecID = $DRTypeRecID = $CallTypeRecID = $Colleague1RecID = $Colleague2RecID = $Colleague3RecID = $HeaderRemark = $DistributorRecID1 = $DistributorRecID2 = $DistributorRecID3 = ''; 
    $DailyReportDate = ''; 
    $Post = $ChildPresentHdn = $ChildApplicableHdn = 0;
    $CheckRecID = -1;
    
    $EmployeeRecID = $LoggedInUser;
    
    list($Reg,$Ter,$Hq) = FetchEmpRTHQData($LoggedInUser);
    
    
    $SelectTrsNoQry = $pdo->prepare("SELECT IFNULL(MAX(TrsNo),0) AS MaxTrs FROM daily_report_header WHERE TrsYrRef=:TrsYrRef");
    $SelectTrsNoQry->bindValue('TrsYrRef',$TrsYrRef);
    $SelectTrsNoQry->execute();
    $SelectTrsNoQryDS = $SelectTrsNoQry->fetch();
    $TrsNo = $TrsYrRef.'/'.($SelectTrsNoQryDS['MaxTrs']+1);
    
    $SelectDRDateQry = $pdo->prepare("SELECT IFNULL(MAX(DailyReportDate),'0000-00-00') AS LastDailyReportDate 
                                            FROM daily_report_header WHERE EmployeeRecID=:EmployeeRecID");
    $SelectDRDateQry->bindValue('EmployeeRecID',$LoggedInUser);
    $SelectDRDateQry->execute();
    $SelectDRDateQryDS = $SelectDRDateQry->fetch();
    $LastDailyReportDate = $SelectDRDateQryDS['LastDailyReportDate'];
    if($LastDailyReportDate!='0000-00-00')
    {
        $DailyReportDate = date('Y-m-d',strtotime(' + 1 days',strtotime($LastDailyReportDate)));
        if($DailyReportDate<$MinDailyReportDate)
        {
            $DailyReportDate = $MinDailyReportDate;
        }
    }
    else
    {
        $DailyReportDate = $MinDailyReportDate;//date('Y-m-d');
    }
}
else if($DRRecID>0)//Edit/View
{
    $CheckRecID = $DRRecID;
    
    $SelectTrsDataTxt = "SELECT * FROM view_dr_hd WHERE DRHeaderRecID=:DRHeaderRecID";
    $SelectTrsDataQry = $pdo->prepare($SelectTrsDataTxt);
    $SelectTrsDataQry->bindValue('DRHeaderRecID',$DRRecID);
    $SelectTrsDataQry->execute();
    $SelectTrsDataQryDS = $SelectTrsDataQry->fetch();
    $TrsDate            = convertdateto($SelectTrsDataQryDS['TrsDate']);
    $TrsNo              = $SelectTrsDataQryDS['TrsYrRef'].'/'.$SelectTrsDataQryDS['TrsNo'];
    $DailyReportDate    = $SelectTrsDataQryDS['DailyReportDate'];
    $DurationRecID      = $SelectTrsDataQryDS['DurationRecID'];
    $DRTypeRecID        = $SelectTrsDataQryDS['DRTypeRecID'];
    $Post               = $SelectTrsDataQryDS['Post'];
    $ChildApplicableHdn = $SelectTrsDataQryDS['DRChildApplicable'];
    $EmployeeRecID      = $SelectTrsDataQryDS['EmployeeRecID'];
    $DistributorRecID1  = $SelectTrsDataQryDS['DistributorRecID1'];
    $DistributorRecID2  = $SelectTrsDataQryDS['DistributorRecID2'];
    $DistributorRecID3  = $SelectTrsDataQryDS['DistributorRecID3'];
    $CallTypeRecID      = $SelectTrsDataQryDS['CallTypeRecID'];
    $Colleague1RecID     = $SelectTrsDataQryDS['Colleague1RecID'];
    $Colleague2RecID     = $SelectTrsDataQryDS['Colleague2RecID'];
    $Colleague3RecID     = $SelectTrsDataQryDS['Colleague3RecID'];
    $HeaderRemark        = $SelectTrsDataQryDS['HeaderRemark'];
    
    $CheckChildEntry = $pdo->prepare("SELECT COUNT(*) AS ChildCount FROM daily_report_child WHERE DRHeaderRecID=:DRHeaderRecID");
    $CheckChildEntry->bindValue('DRHeaderRecID',$DRRecID);
    $CheckChildEntry->execute();
    $CheckChildEntryDS = $CheckChildEntry->fetch();
    $ChildPresentHdn    = $CheckChildEntryDS['ChildCount'];
    
    list($Reg,$Ter,$Hq) = FetchEmpRTHQData($EmployeeRecID);
    
    //In edit mode lock period based on Trs date
    $MaxDailyReportDate = date('Y-m-d',strtotime($TrsDate));
    $MinDailyReportDate = date('Y-m-d', strtotime($TrsDate. ' - 9 days'));//Allow last 10 days entry
    $dispMin   = str_replace('-','/',convertdateto($MinDailyReportDate));
    $dispMax   = str_replace('-','/',convertdateto($MaxDailyReportDate));
}
  
/*
if(isset($_POST['Next']))
{
    $DailyReportDate    = $_POST['DailyReportDate'];
    $DurationRecID      = $_POST['DurationRecID'];
    $DRTypeRecID        = $_POST['DRTypeRecID'];
    $ChildApplicableHdn = $_POST['ChildApplicableHdn'];
    $ChildPresentHdn    = $_POST['ChildPresentHdn'];
    
    $CopyChildFlag      = $_POST['CopyChildFlag'];
    $CopyChildFromRecID = $_POST['CopyChildFromRecID'];
    $deletechild        = $_POST['deletechild'];
    $HeaderRemark       = $_POST['HeaderRemark'];
    
    
    $dispMin   = str_replace('-','/',convertdateto($MinDailyReportDate));
    $dispMax   = str_replace('-','/',convertdateto($MaxDailyReportDate));
    
    $CallTypeRecID = $Colleague1RecID = $Colleague2RecID = $Colleague3RecID = '';
    
    if($DRTypeRecID==1)//Fieldwork
    {
        $CallTypeRecID      = $_POST['CallTypeRecID'];
        if($CallTypeRecID==2)//Joint
        {
            $Colleague1RecID     = $_POST['Colleague1RecID'];
            $Colleague2RecID     = $_POST['Colleague2RecID'];
            $Colleague3RecID     = $_POST['Colleague3RecID'];
        }
        else
        {
            $Colleague1RecID = $Colleague2RecID = $Colleague3RecID = 0;
            $CopyChildFlag = $CopyChildFromRecID = 0;
        }
    }
    else
    {
        $Colleague1RecID = $Colleague2RecID = $Colleague3RecID = 0;
        $CopyChildFlag = $CopyChildFromRecID = 0;
    }
    
    
    if($DRTypeRecID==6)//visit at dealers office
    {
        $DistributorRecID = $_POST['DistributorRecID'];
    }
    else
    {
        $DistributorRecID = 0;
    }
    
    
    
    
    if(($DailyReportDate<$MinDailyReportDate) || ($DailyReportDate>$MaxDailyReportDate))
    {
        $Error = "Select DR Date within : ".$dispMin."  -  ".$dispMax;
    }
    else if($DurationRecID=='')
    {
        $Error = "Select Duration";
    }
    else if($DRTypeRecID=='')
    {
        $Error = "Select DR Type";
    }
    else if($ChildApplicableHdn==0 && $ChildPresentHdn>0)
    {
        $Error = "Cannot change DR Type. Products present.";
    }
    else if($DRTypeRecID==6 && $DistributorRecID=='')
    {
        $Error = "Select Distributor";
    }
    else if($DRTypeRecID==1 && $CallTypeRecID=='')
    {
        $Error = "Select Call Type";
    }
    else if($CallTypeRecID==2 && $Colleague1RecID=='')
    {
        $Error = "Select Colleague 1 Name";
    }
    /*else if($CallTypeRecID==2 && $Colleague2RecID=='')
    {
        $Error = "Select Colleague 2 Name";
    }
    else if($CallTypeRecID==2 && $Colleague3RecID=='')
    {
        $Error = "Select Colleague 3 Name";
    }*///
    /*else
    {
        if($DRRecID>0)
        {
            $EmployeeRecIDCheck = $EmployeeRecID;
        }
        else
        {
            $EmployeeRecIDCheck = $LoggedInUser;
        }
        //Check if valid entries for Duration. FD-1 HD-2.
        $CheckNoOfEntryQry = $pdo->prepare("SELECT COUNT(*) AS HDCount,DurationRecID,RecID 
                                                FROM daily_report_header 
                                                WHERE DailyReportDate=:DailyReportDate AND RecID!=:RecID
                                                AND EmployeeRecID=:EmployeeRecID");
        $CheckNoOfEntryQry->bindValue('DailyReportDate',$DailyReportDate);
        $CheckNoOfEntryQry->bindValue('RecID',$CheckRecID);
        $CheckNoOfEntryQry->bindValue('EmployeeRecID',$EmployeeRecIDCheck);
        $CheckNoOfEntryQry->execute();
        $CheckNoOfEntryQryDS = $CheckNoOfEntryQry->fetch();
        $HDCount             = $CheckNoOfEntryQryDS['HDCount'];
        $checkDurationRecID  = $CheckNoOfEntryQryDS['DurationRecID'];
        
        
        if($checkDurationRecID==1 && $HDCount==1)
        {
            $Error = "Entry for selected DR Date already present";
        }
        else if($checkDurationRecID==2 && $HDCount==2)
        {
            $Error = "Entry for selected DR Date already present";
        }
        else if($checkDurationRecID==2 && $HDCount==1 && $checkDurationRecID!=$DurationRecID)
        {
            $Error = "Entry for selected DR Date already present";
        }
        else
        {
            if($DRRecID=='')//New
            {
                try
                {
                    $InsertQry = $pdo->prepare("INSERT INTO daily_report_header(EmployeeRecID,DailyReportDate,DurationRecID,DRTypeRecID,
                                                    CallTypeRecID,Colleague1RecID,Colleague2RecID,Colleague3RecID,IsJointCall,JointCallRecID,HeaderRemark,
                                                    DistributorRecID)
                                                    VALUES(:EmployeeRecID,:DailyReportDate,:DurationRecID,:DRTypeRecID,:CallTypeRecID,
                                                    :Colleague1RecID,:Colleague2RecID,:Colleague3RecID,:IsJointCall,:JointCallRecID,:HeaderRemark,
                                                    :DistributorRecID)");
                    $InsertQry->bindValue('EmployeeRecID',$LoggedInUser);
                    $InsertQry->bindValue('DailyReportDate',$DailyReportDate);
                    $InsertQry->bindValue('DurationRecID',$DurationRecID);
                    $InsertQry->bindValue('DRTypeRecID',$DRTypeRecID);
                    $InsertQry->bindValue('CallTypeRecID',$CallTypeRecID);
                    $InsertQry->bindValue('Colleague1RecID',$Colleague1RecID);
                    $InsertQry->bindValue('Colleague2RecID',$Colleague2RecID);
                    $InsertQry->bindValue('Colleague3RecID',$Colleague3RecID);
                    $InsertQry->bindValue('IsJointCall',$CopyChildFlag);
                    $InsertQry->bindValue('JointCallRecID',$CopyChildFromRecID);
                    $InsertQry->bindValue('HeaderRemark',$HeaderRemark);
                    $InsertQry->bindValue('DistributorRecID',$DistributorRecID);
                    $InsertQry->execute();

                    $DRRecID = $pdo->LastInsertId();
                }
                catch(Exception $e)
                {
                    $Error = "Something went wrong";
                }
            }
            else if($DRRecID>0)//Edit
            {
                try
                {
                    $UpdateQry = $pdo->prepare("UPDATE daily_report_header SET DailyReportDate=:DailyReportDate,DurationRecID=:DurationRecID,
                                                    DRTypeRecID=:DRTypeRecID,CallTypeRecID=:CallTypeRecID,Colleague1RecID=:Colleague1RecID,
                                                    Colleague2RecID=:Colleague2RecID,Colleague3RecID=:Colleague3RecID,
                                                    TmpUpdatedUser=:TmpUpdatedUser,IsJointCall=:IsJointCall,JointCallRecID=:JointCallRecID,
                                                    HeaderRemark=:HeaderRemark,DistributorRecID=:DistributorRecID
                                                    WHERE RecID=:RecID");
                    $UpdateQry->bindValue('DailyReportDate',$DailyReportDate);
                    $UpdateQry->bindValue('DurationRecID',$DurationRecID);
                    $UpdateQry->bindValue('DRTypeRecID',$DRTypeRecID);
                    $UpdateQry->bindValue('CallTypeRecID',$CallTypeRecID);
                    $UpdateQry->bindValue('Colleague1RecID',$Colleague1RecID);
                    $UpdateQry->bindValue('Colleague2RecID',$Colleague2RecID);
                    $UpdateQry->bindValue('Colleague3RecID',$Colleague3RecID);
                    $UpdateQry->bindValue('TmpUpdatedUser',$LoggedInUser);
                    $UpdateQry->bindValue('IsJointCall',$CopyChildFlag);
                    $UpdateQry->bindValue('JointCallRecID',$CopyChildFromRecID);
                    $UpdateQry->bindValue('HeaderRemark',$HeaderRemark);
                    $UpdateQry->bindValue('DistributorRecID',$DistributorRecID);
                    $UpdateQry->bindValue('RecID',$DRRecID);
                    $UpdateQry->execute();
                }
                catch(Exception $e)
                {
                    $Error = "Something went wrong";
                }
            }
            
            if($CallTypeRecID==2 && $deletechild==1)
            {
                $Deletechild = $pdo->prepare("DELETE FROM daily_report_child WHERE DRHeaderRecID=:DRHeaderRecID");
                $Deletechild->bindValue('DRHeaderRecID',$DRRecID);
                $Deletechild->execute();
                
                if($CopyChildFromRecID>0)
                {
                    $CopyChildQry = $pdo->prepare("INSERT INTO daily_report_child(DRHeaderRecID,CustomerRecID,ProductSegmentRecID,ProductRecID,
                                                        Department,PersonContacted1,PersonContacted1PhoneNo,PersonContacted1EmailID,
                                                        PersonContacted2,PersonContacted2PhoneNo,PersonContacted2EmailID,PersonContacted3,PersonContacted3PhoneNo,
                                                        PersonContacted3EmailID,SampleProvided,HeaderRemark) 
                                                        SELECT :CurrentHeaderID,CustomerRecID,ProductSegmentRecID,ProductRecID,
                                                        Department,PersonContacted1,PersonContacted1PhoneNo,PersonContacted1EmailID,
                                                        PersonContacted2,PersonContacted2PhoneNo,PersonContacted2EmailID,PersonContacted3,PersonContacted3PhoneNo,
                                                        PersonContacted3EmailID,SampleProvided,HeaderRemark
                                                        FROM daily_report_child
                                                        WHERE DRHeaderRecID=:CopyChildFromRecID");
                    $CopyChildQry->bindValue('CurrentHeaderID',$DRRecID);
                    $CopyChildQry->bindValue('CopyChildFromRecID',$CopyChildFromRecID);
                    $CopyChildQry->execute();
                }
            } 
        }
        
        if($Error=='')
        {
            if(isset($_POST['Next']))
            {
                if(!headers_sent())	
                {
                    header("Location:DailyReportChild.php?Edit=$Edit&DRRecID=$DRRecID");
                }
                else
                {
                    echo "<script>window.location.href='DailyReportChild.php?Edit=$Edit&DRRecID=$DRRecID';</script>";
                }	
            }
            /*else if(isset($_POST['Save']))
            {
                if(!headers_sent())	
                {
                    header("Location:DailyReportView.php");
                }
                else
                {
                    echo "<script>window.location.href='DailyReportView.php';</script>";
                }	
            }*/
        /*}
    }    
}*/


$RTHAppQry = $pdo->prepare("SELECT RegionApplicable,TerritoryApplicable,HeadquarterApplicable
                                FROM employee e
                                LEFT JOIN designation d ON d.RecID= e.DesignationRecID
                                WHERE e.RecID=:EmployeeRecID");
$RTHAppQry->bindValue('EmployeeRecID',$EmployeeRecID);
$RTHAppQry->execute();
$RTHAppQryDS = $RTHAppQry->fetch();
$RegionApplicable       = $RTHAppQryDS['RegionApplicable'];
$TerritoryApplicable    = $RTHAppQryDS['TerritoryApplicable'];
$HeadquarterApplicable  = $RTHAppQryDS['HeadquarterApplicable'];


include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../DailyReport/DailyReportView.php">Daily Call Report </a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-calendar-check-o"></i><strong class="h5">Daily Call Report   </strong>
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
	                   <?php if($Post==0)
                        {
                        ?>
					   <button type="button"  name="postBtn" id="postBtn" <?php if($Edit==1 || ($ChildPresentHdn>0 && $DRRecID!='')){?> class="btn btn-outline-danger btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php } ?> onClick="DRConfirmPostBoxMsg(<?php echo $DRRecID; ?>);" form="DailyReportNewForm"><i class="fa fa-lock">&nbsp;Post</i></button>
					   <?php
                        }
                        ?>
						
					</div>
				</div>
				<div class="card-actions">
					<button onClick="window.location='../DailyReport/DailyReportView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</button>
				</div>
			</div>
			
			
			<form id="DailyReportNewForm" method="post" action="" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger" ><?php echo $Error;?></div><?php }?>
                <div class="alert alert-danger" name="HeadErr" id="HeadErr" style="display:none"><?php echo $Error;?></div>
                <input type="hidden" name="EditHdn" id="EditHdn" value="<?php echo $Edit; ?>">
                <input type="hidden" name="ChildApplicableHdn" id="ChildApplicableHdn" value="<?php echo $ChildApplicableHdn; ?>">
                <input type="hidden" name="ChildPresentHdn" id="ChildPresentHdn" value="<?php echo $ChildPresentHdn; ?>">
                <input type="hidden" name="MinDailyReportDate" id="MinDailyReportDate" value="<?php echo $MinDailyReportDate; ?>">
                <input type="hidden" name="MaxDailyReportDate" id="MaxDailyReportDate" value="<?php echo $MaxDailyReportDate; ?>">
                <input type="hidden" name="dispMin" id="dispMin" value="<?php echo $dispMin; ?>">
                <input type="hidden" name="dispMax" id="dispMax" value="<?php echo $dispMax; ?>">
                <input type="hidden" name="HidReg" id="HidReg" value="<?php echo $Reg; ?>">
                <input type="hidden" name="HidTer" id="HidTer" value="<?php echo $Ter; ?>">
                <input type="hidden" name="HidHq" id="HidHq" value="<?php echo $Hq; ?>">
                <input type="hidden" name="HidEmp" id="HidEmp" value="<?php echo $EmployeeRecID; ?>">
                <input type="hidden" name="DRHeaderID" id="DRHeaderID" value="<?php echo $DRRecID; ?>">
                <input type="hidden" name="CopyChildFlag" id="CopyChildFlag" value="<?php echo $CopyChildFlag; ?>">
                <input type="hidden" name="CopyChildFromRecID" id="CopyChildFromRecID" value="<?php echo $CopyChildFromRecID; ?>">
                <input type="hidden" name="deletechild" id="deletechild" value="<?php echo $deletechild; ?>">
                
			
				<div class="row">
						<div class="col-md-6">
							<div class="form-group">
							<label class="control-label-sm" for="TrsDate"> Trs  Date </label>
								<input type="text" class="form-control form-control" id="TrsDate" name="TrsDate" value="<?php echo $TrsDate;?>"  readonly="readonly" >
							</div>
							
							<div class="form-group">
							<label class="control-label-sm" for="TrsNo"> Trs  No </label>
								<input type="text" class="form-control form-control" id="TrsNo" name="TrsNo" 
							  value="<?php echo $TrsNo;?>"  readonly="readonly"  >
							</div>
							
							
							
                            <div class="form-group ">
								<label class="form-control-label" for="DailyReportDate">DR Date <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
								<input type="date" class="form-control" id="DailyReportDate" name="DailyReportDate" placeholder="DR Date" value="<?php echo $DailyReportDate;?>"  min="<?php echo $MinDailyReportDate;?>"  max="<?php echo $MaxDailyReportDate;?>" <?php if($Edit==2){?> disabled="disabled"<?php } ?> onchange="ColleagueCondition('<?php echo $Colleague1RecID;?>','<?php echo $Colleague2RecID;?>','<?php echo $Colleague3RecID;?>');" >
							</div>
                            
                            <div class="form-group ">
								<label class="form-control-label" for="DurationRecID">Duration <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
								<select class="form-control form-control" name="DurationRecID" id="DurationRecID" required oninvalid="toastr.error('Select Duration!','',{'closeButton':'true'});" <?php if($Edit==2){?> disabled="disabled"<?php }?> onchange="ColleagueCondition('<?php echo $Colleague1RecID;?>','<?php echo $Colleague2RecID;?>','<?php echo $Colleague3RecID;?>');" >
								<option value="">SELECT</option>
                                <?php 
                                $SelectDurationQry = $pdo->prepare("SELECT * FROM duration ORDER BY Duration");
                                $SelectDurationQry->execute();
                                $SelectDurationQryDS = $SelectDurationQry->fetchAll();
                                foreach($SelectDurationQryDS as $drow)
                                {
                                $DRecID         = $drow['RecID'];
                                $DurationName   = $drow['Duration'];
                                ?>
                                <option value="<?php echo $DRecID; ?>" <?php if($DRecID==$DurationRecID){?> selected="selected"<?php }?>><?php echo $DurationName; ?></option>
                                <?php
                                }
                                ?>
								</select>
							</div>
                            
                            <div class="form-group ">
								<label class="form-control-label" for="DRTypeRecID">DR Type <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
								<select class="form-control form-control" name="DRTypeRecID" id="DRTypeRecID" required oninvalid="toastr.error('Select DR Type!','',{'closeButton':'true'});" onchange="DRTypechange();" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php 
                                $SelectDRTypeQry = $pdo->prepare("SELECT * FROM dr_type ORDER BY DRType");
                                $SelectDRTypeQry->execute();
                                $SelectDRTypeQryDS = $SelectDRTypeQry->fetchAll();
                                foreach($SelectDRTypeQryDS as $dtrow)
                                {
                                $DTRecID      = $dtrow['RecID'];
                                $DRTypeName   = $dtrow['DRType'];
                                ?>
                                <option value="<?php echo $DTRecID; ?>" <?php if($DTRecID==$DRTypeRecID){?> selected="selected"<?php }?>><?php echo $DRTypeName; ?></option>
                                <?php
                                }
                                ?>
								</select>
							</div> 
						</div>
                    
                        <div class="col-md-6">
                            <div class="form-group " id="Distributor1Div" style="display:none">
								<label class="form-control-label" for="DistributorRecID1">Distributor 1 <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
								<select class="form-control form-control" name="DistributorRecID1" id="DistributorRecID1" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php 
                                $SelectDist1QryTxt = "SELECT DISTINCT d.RecID,d.DistributorCode,d.DistributorName
                                                            FROM distributor_ch dch
                                                            LEFT JOIN distributor d ON d.RecID=dch.DistributorRecID
                                                            WHERE d.RecID!=-1";
                                if($RegionApplicable>0)$SelectDist1QryTxt.=" AND dch.RegionRecID=:RegionRecID";
                                if($TerritoryApplicable>0)$SelectDist1QryTxt.=" AND dch.TerritoryRecID=:TerritoryRecID";
                                if($HeadquarterApplicable>0)$SelectDist1QryTxt.=" AND dch.HeadquarterRecID=:HeadquarterRecID";
                                $SelectDist1QryTxt.=" ORDER BY d.DistributorName";
                                $SelectDist1Qry = $pdo->prepare($SelectDist1QryTxt);
                                if($RegionApplicable>0)$SelectDist1Qry->bindValue('RegionRecID',$Reg);
                                if($TerritoryApplicable>0)$SelectDist1Qry->bindValue('TerritoryRecID',$Ter);
                                if($HeadquarterApplicable>0)$SelectDist1Qry->bindValue('HeadquarterRecID',$Hq);
                                $SelectDist1Qry->execute();
                                $SelectDist1QryDS = $SelectDist1Qry->fetchAll();
                                foreach($SelectDist1QryDS as $ddrow)
                                {
                                $D1DistRecID         = $ddrow['RecID'];
                                $D1Distributor       = $ddrow['DistributorCode'].' - '.$ddrow['DistributorName'];
                                ?>
                                <option value="<?php echo $D1DistRecID; ?>" <?php if($D1DistRecID==$DistributorRecID1){?> selected="selected"<?php }?>><?php echo $D1Distributor; ?></option>
                                <?php
                                }
                                ?>
								</select>
							</div> 
                            
                            <div class="form-group " id="Distributor2Div" style="display:none">
								<label class="form-control-label" for="DistributorRecID2">Distributor 2 <?php if($Edit!=2){?><font style="color:#FF0000"></font><?php }?></label>
								<select class="form-control form-control" name="DistributorRecID2" id="DistributorRecID2" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php 
                                $SelectDist2QryTxt = "SELECT DISTINCT d.RecID,d.DistributorCode,d.DistributorName
                                                            FROM distributor_ch dch
                                                            LEFT JOIN distributor d ON d.RecID=dch.DistributorRecID
                                                            WHERE d.RecID!=-1";
                                if($RegionApplicable>0)$SelectDist2QryTxt.=" AND dch.RegionRecID=:RegionRecID";
                                if($TerritoryApplicable>0)$SelectDist2QryTxt.=" AND dch.TerritoryRecID=:TerritoryRecID";
                                if($HeadquarterApplicable>0)$SelectDist2QryTxt.=" AND dch.HeadquarterRecID=:HeadquarterRecID";
                                $SelectDist2QryTxt.=" ORDER BY d.DistributorName";
                                $SelectDist2Qry = $pdo->prepare($SelectDist2QryTxt);
                                if($RegionApplicable>0)$SelectDist2Qry->bindValue('RegionRecID',$Reg);
                                if($TerritoryApplicable>0)$SelectDist2Qry->bindValue('TerritoryRecID',$Ter);
                                if($HeadquarterApplicable>0)$SelectDist2Qry->bindValue('HeadquarterRecID',$Hq);
                                $SelectDist2Qry->execute();
                                $SelectDist2QryDS = $SelectDist2Qry->fetchAll();
                                foreach($SelectDist2QryDS as $ddrow)
                                {
                                $D2DistRecID         = $ddrow['RecID'];
                                $D2Distributor       = $ddrow['DistributorCode'].' - '.$ddrow['DistributorName'];
                                ?>
                                <option value="<?php echo $D2DistRecID; ?>" <?php if($D2DistRecID==$DistributorRecID2){?> selected="selected"<?php }?>><?php echo $D2Distributor; ?></option>
                                <?php
                                }
                                ?>
								</select>
							</div> 
                            
                            <div class="form-group " id="Distributor3Div" style="display:none">
								<label class="form-control-label" for="DistributorRecID3">Distributor 3 <?php if($Edit!=2){?><font style="color:#FF0000"></font><?php }?></label>
								<select class="form-control form-control" name="DistributorRecID3" id="DistributorRecID3" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php 
                                $SelectDist3QryTxt = "SELECT DISTINCT d.RecID,d.DistributorCode,d.DistributorName
                                                            FROM distributor_ch dch
                                                            LEFT JOIN distributor d ON d.RecID=dch.DistributorRecID
                                                            WHERE d.RecID!=-1";
                                if($RegionApplicable>0)$SelectDist3QryTxt.=" AND dch.RegionRecID=:RegionRecID";
                                if($TerritoryApplicable>0)$SelectDist3QryTxt.=" AND dch.TerritoryRecID=:TerritoryRecID";
                                if($HeadquarterApplicable>0)$SelectDist3QryTxt.=" AND dch.HeadquarterRecID=:HeadquarterRecID";
                                $SelectDist3QryTxt.=" ORDER BY d.DistributorName";
                                $SelectDist3Qry = $pdo->prepare($SelectDist3QryTxt);
                                if($RegionApplicable>0)$SelectDist3Qry->bindValue('RegionRecID',$Reg);
                                if($TerritoryApplicable>0)$SelectDist3Qry->bindValue('TerritoryRecID',$Ter);
                                if($HeadquarterApplicable>0)$SelectDist3Qry->bindValue('HeadquarterRecID',$Hq);
                                $SelectDist3Qry->execute();
                                $SelectDist3QryDS = $SelectDist3Qry->fetchAll();
                                foreach($SelectDist3QryDS as $ddrow)
                                {
                                $D3DistRecID         = $ddrow['RecID'];
                                $D3Distributor       = $ddrow['DistributorCode'].' - '.$ddrow['DistributorName'];
                                ?>
                                <option value="<?php echo $D3DistRecID; ?>" <?php if($D3DistRecID==$DistributorRecID3){?> selected="selected"<?php }?>><?php echo $D3Distributor; ?></option>
                                <?php
                                }
                                ?>
								</select>
							</div> 
                            
                            <div class="form-group " id="CallTypeDiv" style="display:none">
								<label class="form-control-label" for="CallTypeRecID">Call Type <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
								<select class="form-control form-control" name="CallTypeRecID" id="CallTypeRecID"  onchange="ColleagueCondition('<?php echo $Colleague1RecID;?>','<?php echo $Colleague2RecID;?>','<?php echo $Colleague3RecID;?>');" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php 
                                $SelectCallTypeQry = $pdo->prepare("SELECT * FROM call_type ORDER BY CallType");
                                $SelectCallTypeQry->execute();
                                $SelectCallTypeQryDS = $SelectCallTypeQry->fetchAll();
                                foreach($SelectCallTypeQryDS as $dtrow)
                                {
                                $CallTRecID     = $dtrow['RecID'];
                                $CallTypeName   = $dtrow['CallType'];
                                ?>
                                <option value="<?php echo $CallTRecID; ?>" <?php if($CallTRecID==$CallTypeRecID){?> selected="selected"<?php }?>><?php echo $CallTypeName; ?></option>
                                <?php
                                }
                                ?>
								</select>
							</div>
                            
                            
                            <div class="form-group " id="Colleague1Div" <?php if($CallTypeRecID==2){?> style="display:block" <?php }else{?> style="display:none" <?php }?> >
								<label class="form-control-label" for="Colleague1RecID">Colleague 1 Name <?php if($Edit!=2){?><font style="color:#FF0000">*</font><?php }?></label>
								<select class="form-control form-control" name="Colleague1RecID" id="Colleague1RecID" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php /*added
                                $SelectColleague1Txt = "SELECT * FROM employee WHERE RecID!=:RecID";
                                if($Reg>0)$SelectColleague1Txt.=" AND RegionRecID=:RegionRecID";
                                /*if($Ter>0)$SelectColleagueTxt.=" AND TerritoryRecID=:TerritoryRecID";
                                if($Hq>0)$SelectColleagueTxt.=" AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID";*/
                               /*added $SelectColleague1Txt.=" ORDER BY EmployeeName";
                                $SelectColleague1Qry = $pdo->prepare($SelectColleague1Txt);
                                $SelectColleague1Qry->bindValue('RecID',$EmployeeRecID);
                                if($Reg>0)$SelectColleague1Qry->bindValue('RegionRecID',$Reg);
                                /*if($Ter>0)$SelectColleagueQry->bindValue('TerritoryRecID',$Ter);
                                if($Hq>0)$SelectColleagueQry->bindValue('RegionTerritoryHQRecID',$Hq);*/
                               /*added $SelectColleague1Qry->execute();
                                $SelectColleague1QryDS = $SelectColleague1Qry->fetchAll();
                                foreach($SelectColleague1QryDS as $dtrow)
                                {
                                $ColRecID       = $dtrow['RecID'];
                                $Colleague1Name = $dtrow['EmployeeName'];
                                ?>
                                <option value="<?php echo $ColRecID; ?>" <?php if($ColRecID==$Colleague1RecID){?> selected="selected"<?php }?>><?php echo $Colleague1Name; ?></option>
                                <?php
                                }*/
                                ?>
								</select>
							</div>
                            
                            <div class="form-group " id="Colleague2Div" <?php if($CallTypeRecID==2){?> style="display:block" <?php }else{?> style="display:none" <?php }?> >
								<label class="form-control-label" for="Colleague2RecID">Colleague 2 Name <?php if($Edit!=2){?><font style="color:#FF0000"></font><?php }?></label>
								<select class="form-control form-control" name="Colleague2RecID" id="Colleague2RecID" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php /*added
                                $SelectColleague2Txt = "SELECT * FROM employee WHERE RecID!=:RecID";
                                if($Reg>0)$SelectColleague2Txt.=" AND RegionRecID=:RegionRecID";
                                /*if($Ter>0)$SelectColleagueTxt.=" AND TerritoryRecID=:TerritoryRecID";
                                if($Hq>0)$SelectColleagueTxt.=" AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID";*/
                               /*added $SelectColleague2Txt.=" ORDER BY EmployeeName";
                                $SelectColleague2Qry = $pdo->prepare($SelectColleague2Txt);
                                $SelectColleague2Qry->bindValue('RecID',$EmployeeRecID);
                                if($Reg>0)$SelectColleague2Qry->bindValue('RegionRecID',$Reg);
                                /*if($Ter>0)$SelectColleagueQry->bindValue('TerritoryRecID',$Ter);
                                if($Hq>0)$SelectColleagueQry->bindValue('RegionTerritoryHQRecID',$Hq);*/
                                /*added$SelectColleague2Qry->execute();
                                $SelectColleague2QryDS = $SelectColleague2Qry->fetchAll();
                                foreach($SelectColleague2QryDS as $dtrow)
                                {
                                $ColRecID       = $dtrow['RecID'];
                                $Colleague2Name = $dtrow['EmployeeName'];
                                ?>
                                <option value="<?php echo $ColRecID; ?>" <?php if($ColRecID==$Colleague2RecID){?> selected="selected"<?php }?>><?php echo $Colleague2Name; ?></option>
                                <?php
                                }*/
                                ?>
								</select>
							</div>
                            
                            <div class="form-group " id="Colleague3Div" <?php if($CallTypeRecID==2){?> style="display:block" <?php }else{?> style="display:none" <?php }?> >
								<label class="form-control-label" for="Colleague3RecID">Colleague 3 Name <?php if($Edit!=2){?><font style="color:#FF0000"></font><?php }?></label>
								<select class="form-control form-control" name="Colleague3RecID" id="Colleague3RecID" <?php if($Edit==2){?> disabled="disabled" <?php }?> >
								<option value="">SELECT</option>
								<?php /*added
                                $SelectColleague3Txt = "SELECT * FROM employee WHERE RecID!=:RecID";
                                if($Reg>0)$SelectColleague3Txt.=" AND RegionRecID=:RegionRecID";
                                /*if($Ter>0)$SelectColleagueTxt.=" AND TerritoryRecID=:TerritoryRecID";
                                if($Hq>0)$SelectColleagueTxt.=" AND RegionTerritoryHQRecID=:RegionTerritoryHQRecID";*/
                               /*added $SelectColleague3Txt.=" ORDER BY EmployeeName";
                                $SelectColleague3Qry = $pdo->prepare($SelectColleague3Txt);
                                $SelectColleague3Qry->bindValue('RecID',$EmployeeRecID);
                                if($Reg>0)$SelectColleague3Qry->bindValue('RegionRecID',$Reg);
                                /*if($Ter>0)$SelectColleagueQry->bindValue('TerritoryRecID',$Ter);
                                if($Hq>0)$SelectColleagueQry->bindValue('RegionTerritoryHQRecID',$Hq);*/
                               /*added $SelectColleague3Qry->execute();
                                $SelectColleague3QryDS = $SelectColleague3Qry->fetchAll();
                                foreach($SelectColleague3QryDS as $dtrow)
                                {
                                $ColRecID       = $dtrow['RecID'];
                                $Colleague3Name = $dtrow['EmployeeName'];
                                ?>
                                <option value="<?php echo $ColRecID; ?>" <?php if($ColRecID==$Colleague3RecID){?> selected="selected"<?php }?>><?php echo $Colleague3Name; ?></option>
                                <?php
                                }*/
                                ?>
								</select>
							</div>
                            
                            <div class="form-group ">
								<label class="form-control-label" for="HeaderRemark">Remark <?php if($Edit!=2){?><font id="Remarkstar" color="#FF0000" style="display:none">*</font><?php }?></label>
                                <textarea type="date" class="form-control" id="HeaderRemark" name="HeaderRemark" placeholder="Remark"  <?php if($Edit==2){?> disabled="disabled"<?php } ?> ><?php echo $HeaderRemark; ?></textarea>
							</div>
                        </div>
				    </div>
                
                    <div class="row">
                        <div class="col-md-6">
                            <?php if($Post!=1)//Unposted HeaderNextSubmitCheck
                            {
                            ?>
							<div class="form-group" id="NextBtnDiv" >
								<button type="button" class="btn btn-primary" name="Next" id="Next" value="Next" onclick=" HeaderSubmitCheck('next','<?php echo $DRRecID; ?>');" > Next >></button>
								&nbsp;&nbsp;
							</div>
                            
                            <div class="form-group" id="SaveBtnDiv" >
								<button type="button" class="btn btn-primary" name="Save" id="Save" value="Save" onclick=" HeaderSubmitCheck('save','<?php echo $DRRecID; ?>');"> Save </button>
								&nbsp;&nbsp;
							</div>
                            <?php 
                            } 
                            else
                            {
                            ?>
                            <div class="form-group" id="ReadNextBtnDiv" >
								<button type="button" class="btn btn-primary" name="next" id="next" value="Next" onClick="location.href='DailyReportChild.php?DRRecID=<?php echo $DRRecID; ?>&Edit=<?php echo $Edit; ?>'"> Next >></button>
								&nbsp;&nbsp;
							</div>
                            <div class="form-group" id="ReadSaveBtnDiv" >
								<button type="button" class="btn btn-primary" name="Ok" id="Ok" value="OK" onClick="location.href='DailyReportView.php'" > OK </button>
								&nbsp;&nbsp;
							</div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
            </div>
            </form>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
    
<script>

$(document).ready(function() {
    DRTypechange();
    
    ColleagueCondition('<?php echo $Colleague1RecID;?>','<?php echo $Colleague2RecID;?>','<?php echo $Colleague3RecID;?>');
    
});
    
function ColleagueCondition(coll1,coll2,coll3)
{
    var EditHdn             = document.getElementById('EditHdn').value;
    var DailyReportDate     = document.getElementById('DailyReportDate').value;
    var DurationRecID       = document.getElementById('DurationRecID').value;
    var DRTypeRecID         = document.getElementById('DRTypeRecID').value;
    var HidEmp              = document.getElementById('HidEmp').value;      
    var DRHeaderID          = document.getElementById('DRHeaderID').value; 
    
    var RegionID        = document.getElementById('HidReg').value;
    var Territory       = document.getElementById('HidTer').value;
    var Headquarter     = document.getElementById('HidHq').value;
  
    if(DRTypeRecID==1)//field work
    {
        var CallTypeRecID       = document.getElementById('CallTypeRecID').value;
        
        if(CallTypeRecID==2)//Joint call
        {
            DurationRecID = 1;
            document.getElementById('DurationRecID').value = 1;
            document.getElementById('Colleague1Div').style.display= "block";
            document.getElementById('Colleague2Div').style.display= "block";
            document.getElementById('Colleague3Div').style.display= "block";

            $('#Colleague1RecID').find('option').remove().end(); //clear the distributor ddl
            $('#Colleague2RecID').find('option').remove().end(); //clear the distributor ddl
            $('#Colleague3RecID').find('option').remove().end(); //clear the distributor ddl


            $.ajax({
                url:'getColleagueDisplayCondition.php',
                type:'GET',
                data:{EditHdn:EditHdn,drdate:DailyReportDate,durationid:DurationRecID,drtypeid:DRTypeRecID,calltypeid:CallTypeRecID,emp:HidEmp,DRHeaderID:DRHeaderID},
                dataType:'json',
                cache:false,
                success:function(data){

                var firsttrsPresent                                 = data['firsttrsPresent'];  
                document.getElementById('CopyChildFlag').value      = data['CopyChildFlag'];  
                document.getElementById('CopyChildFromRecID').value = data['CopyChildFromRecID']; 
                document.getElementById('deletechild').value        = data['deletechild']; 
                
                if(firsttrsPresent==0)
                {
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

                            if(coll1==data[c].ERecID && coll1!='')
                            {
                                option1.selected = true;
                            }

                            option2.value = data[c].ERecID;
                            option2.text  = data[c].EName;

                            if(coll2==data[c].ERecID && coll2!='')
                            {
                                option2.selected = true;
                            }

                            option3.value = data[c].ERecID;
                            option3.text  = data[c].EName;

                            if(coll3==data[c].ERecID && coll3!='')
                            {
                                option3.selected = true;
                            }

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
                    $('#Colleague1RecID').find('option').remove().end(); //clear the distributor ddl
                    var ddl1        = document.getElementById('Colleague1RecID');
                    var option1     = document.createElement('option');
                    option1.value   = data['firsttrsColleague1RecID'];
                    option1.text    = data['firsttrsColleague1Name'];
                    ddl1.appendChild(option1);

                    $('#Colleague2RecID').find('option').remove().end(); //clear the distributor ddl
                    var ddl2        = document.getElementById('Colleague2RecID');
                    var option2     = document.createElement('option');
                    option2.value   = data['firsttrsColleague2RecID'];
                    option2.text    = data['firsttrsColleague2Name'];
                    ddl2.appendChild(option2);

                    $('#Colleague3RecID').find('option').remove().end(); //clear the distributor ddl
                    var ddl3        = document.getElementById('Colleague3RecID');
                    var option3     = document.createElement('option');
                    option3.value   = data['firsttrsColleague3RecID'];
                    option3.text    = data['firsttrsColleague3Name'];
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
}
</script>
    
<script type="text/javascript" src="../../js/custom/DailyReport.js"></script>
