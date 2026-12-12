<?php
include '../../common/globalrights.php';
?>
<!--
 * GenesisUI - Bootstrap 4 Admin Template
 * @version v1.8.4
 * @link https://genesisui.com
 * Copyright (c) 2017 creativeLabs Łukasz Holeczek
 * @license Commercial
 -->
<!DOCTYPE html>
<html lang="en">

<head>

    <meta  charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description">
	<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta name="author" >
    <meta name="keyword" content="Bootstrap,Admin,Template,Open,Source,AngularJS,Angular,Angular2,jQuery,CSS,HTML,RWD,Dashboard,Vue,Vue.js,React,React.js">
    <link rel="shortcut icon" href="../../img/fav.png">


    <title>MX Retail Sales</title>

    <!-- Icons -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet">
    <link href="../../css/simple-line-icons.css" rel="stylesheet">
	<link href="../../css/glyphicons.css" rel="stylesheet">

    <!-- Main styles for this application -->
    <link href="../../css/style.css" rel="stylesheet">
	
	 <!-- custom styles for this application -->
    <link href="../../css/custom.css" rel="stylesheet">
	<link href="../../css/checkbox_css.css" rel="stylesheet">
	
	    <!-- Bootstrap and necessary plugins -->
    <script src="../../js/libs/jquery.min.js"></script>
	
    <script src="../../js/libs/tether.min.js"></script>
    <script src="../../js/libs/bootstrap.min.js"></script>
    <script src="../../js/libs/pace.min.js"></script>



	<script type="text/javascript" src="../../js/custom/User.js"></script>
	<script type="text/javascript" src="../../js/custom/UserRole.js"></script>
	<script type="text/javascript" src="../../js/custom/Headquarter.js"></script>
	<script type="text/javascript" src="../../js/custom/District.js"></script>

	<script type="text/javascript" src="../../js/custom/Common/Common.js"></script>
    <script type="text/javascript" src="../../js/custom/DistributorChild.js"></script>
<script src="../../js/custom/Common/myminiAJAX.js"></script>


</head>

<!-- BODY options, add following classes to body to change options

// Header options
1. '.header-fixed'					- Fixed Header

// Sidebar options
1. '.sidebar-fixed'					- Fixed Sidebar
2. '.sidebar-hidden'				- Hidden Sidebar
3. '.sidebar-off-canvas'		- Off Canvas Sidebar
4. '.sidebar-compact'				- Compact Sidebar Navigation (Only icons)

// Aside options
1. '.aside-menu-fixed'			- Fixed Aside Menu
2. '.aside-menu-hidden'			- Hidden Aside Menu
3. '.aside-menu-off-canvas'	- Off Canvas Aside Menu

// Footer options
1. 'footer-fixed'						- Fixed footer

-->
<?php 
$pdo = Database::connect();
$SelectUserManagerQry	= $pdo->prepare("SELECT Username,UsernameAlias FROM user WHERE RecID=$LoggedInUser");
$SelectUserManagerQry->execute();
$SelectUserManagerQryDS	= $SelectUserManagerQry->fetch();

$profilepic		= '';//$SelectUserManagerQryDS['UserPhoto'];
$Username		= $SelectUserManagerQryDS['Username'];
$UsernameAlias	= $SelectUserManagerQryDS['UsernameAlias'];


$SelectCompanyQry	= $pdo->prepare("SELECT CompanyName FROM company WHERE RecID=1");
$SelectCompanyQry->execute();
$SelectCompanyQryDS	= $SelectCompanyQry->fetch();


$CompName		= $SelectCompanyQryDS['CompanyName'];


if($profilepic=='')
{
	//$profilepic='../img/avatars/user.png';
}


?>
<body class="app header-fixed sidebar-fixed aside-menu-off-canvas footer-fixed">
    <header class="app-header navbar">
        <button class="navbar-toggler mobile-sidebar-toggler d-lg-none" type="button">☰</button>
        <a class="navbar-brand" href="#"></a>
        <ul class="nav navbar-nav d-md-down-none b-r-1">
            <li class="nav-item">
                <a class="nav-link navbar-toggler sidebar-toggler" href="#">☰</a>
            </li>
        </ul>
		
		<ul class="nav navbar-nav d-md-down-none" style="padding-left:1%; width:400px;">
		 <li><!--<img src="../img/logo/ofologon.png"/>--><?php /*?><img src="<?php echo '../../img/logo/'.$OrgLogo;?>" /><?php */?></li>
		  <a><b><?php echo $CompName;?></b></a>
		</ul>
       <!-- <form class="form-inline float-left b-r-1 px-4 d-md-down-none">
            <i class="fa fa-search"></i>
            <input class="form-control" type="text" placeholder="Search...">
        </form>-->
        <ul class="nav navbar-nav ml-auto">
		
         <li>Welcome , <?php echo $UsernameAlias.'   '.$Username;?> &nbsp; &nbsp;</li>   
			
			<?php 
			if($CompanyMAccess==1 || $UserRoleMAccess==1 || $ProductGroupMAccess==1 || $ProductMAccess==1 || $RegionMAccess==1 || $TerritoryMAccess==1 || $PackSizeMAccess==1 || $ProductSegmentMAccess==1 || $CustomerSegmentMAccess==1 || $DocumentTypeMAccess==1 || $UOMMAccess==1)
			{
			?>
            <li class="nav-item dropdown" id="Nav-settings"><!--d-md-down-none-->
                <a class="nav-link nav-pill" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    <i class="icon-settings"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg">
				
                   
					<?php
					if($CompanyMAccess==1 || $UserRoleMAccess==1)
					{
					?>
						<div class="dropdown-header text-center">
						<strong>Admin</strong>
						</div>
					<?php
					}
					?>	
					
                   <?php if($CompanyMAccess==1){?>
				   		<a class="dropdown-item" href="../Company/CompanyNew.php?CompRecID=1&Edit=1"><i class="fa fa-industry text-warning"></i>Company</a>
					<?php }?>
					<?php if($UserRoleMAccess==1){?>
                   		<a class="dropdown-item" href="../UserRole/UserRoleView.php"><i class="icon-people text-success"></i>User Role</a>
				   <?php }?>
				   
				   
				   <?php
				   if($ProductGroupMAccess==1 || $RegionMAccess==1 || $TerritoryMAccess==1 || $PackSizeMAccess==1 || $ProductSegmentMAccess==1 || $CustomerSegmentMAccess==1 || $DocumentTypeMAccess==1)
				   {
				   ?>
				   		<div class="dropdown-header text-center">
						<strong>Masters</strong>
						</div>
					<?php
					}
					?>
					<?php if($RegionMAccess==1){?>
					<a class="dropdown-item" href="../Region/RegionView.php"><i class="glyphicons glyphicons-map text-primary"></i>Region</a>
					<?php }?>
					
					<?php if($TerritoryMAccess==1){?>
					<a class="dropdown-item" href="../Territory/TerritoryView.php"><i class="icon-location-pin text-primary"></i>Territory</a>
					<?php }?>
					
					<?php if($ProductMAccess==1){?>
						<a class="dropdown-item" href="../PackSize/PackSizeView.php"><i class="glyphicons glyphicons-cd text-primary"></i>Pack Size</a>
					<?php }?>
					
					<?php if($ProductSegmentMAccess==1){?>
					<a class="dropdown-item" href="../ProductSegment/ProductSegmentView.php"><i class="fa fa-product-hunt text-primary"></i>Product Segment</a>
					<?php }?>
					
					<?php if($CustomerSegmentMAccess==1){?>
					<a class="dropdown-item" href="../CustomerSegment/CustomerSegmentView.php"><i class="fa fa-copyright text-primary"></i>Customer Segment</a>
					<?php }?>
					
					<?php if($DocumentTypeMAccess==1){?>
						<a class="dropdown-item" href="../DocumentType/DocumentTypeView.php"><i class="glyphicons glyphicons-duplicate text-primary"></i>Document Type</a>
					<?php }?>
					
					<?php //if($ProductGroupMAccess==1){?>	
					<!--	<a class="dropdown-item" href="../ProductGroup/ProductGroupView.php"><i class="glyphicons glyphicons-package text-primary"></i>Product Group</a>-->
					<?php //}?>
					
					<?php if($UOMMAccess==1){?>	
					<a class="dropdown-item" href="../UOM/UOMView.php"><i class="fa fa-balance-scale text-primary"></i>Unit Of Measure</a>
                	<?php }?>
					
					<?php if($StateMAccess==1){?>	
					<a class="dropdown-item" href="../State/StateView.php"><i class="fa fa-thumb-tack text-primary"></i>State</a>
                	<?php }?>
					
					<!--<?php //if($DistrictMAccess==1){?>	
					<a class="dropdown-item" href="../District/DistrictView.php"><i class="fa fa-map-marker text-primary"></i>District</a>
                	<?php //}?>-->
				</div>
                </div>
            </li>
			<?php
			}
			?>
			
            <li class="nav-item dropdown">
                <a class="nav-link nav-pill avatar" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    <img <?php if($profilepic!=NULL){ ?> src="<?php echo '../../img/avatars/'.$profilepic;?>" <?php } else {?> src="../../img/avatars/user.png"<?php }?> class="img-avatar" alt="admin@bootstrapmaster.com" title="<?php echo $Username;?>"  data-toggle="tooltip" data-placement="bottom" ><!--../img/avatars/user.jpg-->
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-header text-center">
                        <strong>Account</strong>
                    </div>
                    <a class="dropdown-item" href="../Common/ChangePassword.php?UserManagerRecID=<?php echo $LoggedInUser;?>&Edit=1"><i class="icon-lock text-success "></i>Change Password</a>  
                    <a class="dropdown-item" href="../Common/logout.php"><i class="icon-logout text-danger"></i> Logout</a>
                </div>
            </li>
            <li >&nbsp;&nbsp;&nbsp;</li>

        </ul>
    </header>

    <div class="app-body" style="clear:both; height:auto">
        <div class="sidebar">
            <nav class="sidebar-nav">
                <ul class="nav">
             
                    <li class="nav-item">
                        <a class="nav-link" href="../Common/home.php"><i class="icon-home"></i>Dashboard</a> <!--<span class="badge badge-info">NEW</span>-->
                    </li>
					
					<?php
					if($DistributorMAccess==1 || $EmployeeMAccess==1 || $CustomerMAccess==1 || $ProductMAccess==1)
					{
					?>
					<li class="nav-item nav-dropdown">
                        <a class="nav-link nav-dropdown-toggle" href="#"><i class="icon-note"></i> Masters</a>
                        <ul class="nav-dropdown-items">
						
							<?php 
							if($DistributorMAccess==1)
							{
							?>
                            <li class="nav-item nav-dropdown"><a class="nav-link" href="../Distributor/DistributorView.php" title="Distributor" data-toggle="tooltip" data-placement="bottom"><i class="fa fa-sitemap"></i>Distributor</a>
							</li>
							<?php
							}
							?>
							
							<?php
							if($EmployeeMAccess==1)
							{
							?>
                            <li class="nav-item nav-dropdown"><a class="nav-link" href="../Employee/EmployeeView.php" title="Employee" data-toggle="tooltip" data-placement="bottom">
							<i class="icon-user"></i>Employee</a>
							</li>
							<?php
							}
							?>
							
							<?php
							if($CustomerMAccess==1)
							{
							?>
                            <li class="nav-item nav-dropdown"><a class="nav-link" href="../Customer/CustomerView.php" title="Customer" data-toggle="tooltip" data-placement="bottom"><i class="glyphicons glyphicons-user"></i>Customer</a>
							</li>
							<?php
							}
							?>
							
							<?php if($ProductMAccess==1){?>
						<li class="nav-item nav-dropdown"><a class="nav-link" href="../Product/ProductView.php" title="Product" data-toggle="tooltip" data-placement="bottom"><i class="glyphicons glyphicons-lab-alt"></i>Product</a></li>
					<?php }?>
					
                        </ul>
                    </li>
					<?php
					}
					?>
					
				
					
					<?php
					//$testdaterange =date('01/m/Y') .' - '. date('d/m/Y');
						
					if($DocumentIndexTAccess==1 || $PrimarySaleTAccess==1 || $RetailSaleTAccess==1 || $PurchaseOrderTAccess==1 || $TargetTAccess==1 || $PriceListTAccess==1)
					{
					?>
					<li class="nav-item nav-dropdown">
                        <a class="nav-link nav-dropdown-toggle" href="#"><i class="icon-briefcase"></i> Transaction</a>
                        <ul class="nav-dropdown-items">
						<?php if($DocumentIndexTAccess==1){?>
						 <li class="nav-item nav-dropdown"><a class="nav-link" href="../DocumentIndex/DocumentIndexView.php" title="Document Index" data-toggle="tooltip" data-placement="bottom"><i class="fa fa-file-text"></i>Document Index</a>
							</li>
							<?php }?>
							<?php if($PrimarySaleTAccess==1){?>
							 <li class="nav-item nav-dropdown"><a class="nav-link" href="../PrimarySale/PrimarySaleView.php" title="Primary Sale" data-toggle="tooltip" data-placement="bottom"><i class="glyphicons glyphicons-charts"></i>Primary Sale</a>
							</li>
							<?php }?>
							<?php if($RetailSaleTAccess==1){?>
                           <li class="nav-item nav-dropdown"><a class="nav-link" href="../RetailSale/RetailSaleView.php" title="Retail Sale" data-toggle="tooltip" data-placement="bottom"><i class="glyphicons glyphicons-charts"></i>Retail Sale</a>
							</li>
							<?php }?>
							<?php if($PurchaseOrderTAccess==1){?>
							 <li class="nav-item nav-dropdown"><a class="nav-link" href="../PurchaseOrder/PurchaseOrderView.php" title="Purchase Order" data-toggle="tooltip" data-placement="bottom"><i class="glyphicons glyphicons-list-alt"></i>Purchase Order</a>
							</li>
							<?php }?>
							<?php if($TargetTAccess==1){?>
							 <li class="nav-item nav-dropdown"><a class="nav-link" href="../Target/TargetView.php" title="Target" data-toggle="tooltip" data-placement="bottom"><i class="fa fa-bullseye"></i>Target</a>
							</li>
							<?php }?>
							<?php if($PriceListTAccess==1){?>
							 <li class="nav-item nav-dropdown"><a class="nav-link" href="../PriceList/PriceListView.php" title="Price List" data-toggle="tooltip" data-placement="bottom"><i class="fa fa-list-alt"></i>Price List</a>
							</li>
							<?php }?>
							 <?php if($DailyReportTAccess==1){?>
							 <li class="nav-item nav-dropdown"><a class="nav-link" href="../DailyReport/DailyReportView.php" title="Daily Report" data-toggle="tooltip" data-placement="bottom"><i class="fa fa-calendar-check-o"></i>Daily Call Report</a>
							</li>
							<?php }?>
							<!--<li class="nav-item nav-dropdown"><a class="nav-link" href="../Target/TargetView.php" title="Target" data-toggle="tooltip" data-placement="bottom"><i class="icon-target"></i>Target</a>
							</li>-->
                        </ul>
                    </li>
					<?php }?>
					<!--Rate Approval = check-square-o -->
					
					
					<?php if($RetailSaleRAccess==1 || $AnnualTargetRAccess==1){ ?>	
                    	<li class="nav-item nav-dropdown"><a class="nav-link" href="../MIS/MISReports.php"><i class="fa fa-line-chart"></i>Reports</a></li>
					<?php } ?>

                </ul>
            </nav>
        </div>

        <!-- Main content -->
        <main class="main">
