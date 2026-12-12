<?php
include '../../common/global.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
include('../../common/navigationbar.php');

//Check if months are generated.
$CurrentYear = date('Y');

$CheckIfMonthGeneratedQry = $pdo->prepare("SELECT * FROM fin_year WHERE FinYear=:FinYear");
$CheckIfMonthGeneratedQry->bindValue('FinYear',$CurrentYear);
$CheckIfMonthGeneratedQry->execute();
$TotalFinMonthfrDisYr = $CheckIfMonthGeneratedQry->rowCount();

if($TotalFinMonthfrDisYr==0)
{
	$CallFinMonthProc = $pdo->prepare("CALL GenerateMonths(:FinYear)");
	$CallFinMonthProc->bindValue('FinYear',$CurrentYear);
	$CallFinMonthProc->execute();
}
?>
   <!-- Breadcrumb -->
            

            <div class="container-fluid">
			<br />
			 <div><!--card-columns cols-2-->
 				      <!--<div class="card">
                            <div class="card-header">
                               Stock Length Distribution
                             
                            </div>
                            <div class="card-block" >
                                <div class="chart-wrapper">
                                    <canvas id="LnDistBarChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>-->
				</div>
				</div>
			</div>
			
			


<?php 
include('../../common/footer.php');
?>

<script src="../../js/custom/barchart.js"></script>