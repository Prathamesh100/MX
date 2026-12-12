// JavaScript Document
$(document).ready(function() {
		   
    $.ajax({
			url :"getDistinctSpecLength.php", 
			type: "get",  
			
			success : function(data)
                 {	  var data = $.parseJSON(data); 
				 
				  	  var xaxisarr=data['SpecLength'];
					  var yaxisAccepted=data['AcceptedSpCount'];
					  var yaxisRejected=data['RejectedSpoolCount'];
					 
					  
		
				  var barChartData = {
					labels : xaxisarr, // x axis labels
					datasets : [
					  {
						backgroundColor : 'rgba(88,214,181,0.5)',
						borderColor : 'rgba(88,214,181,0.8)',
						highlightFill: 'rgba(88,214,181,0.75)',
						highlightStroke: 'rgba(88,214,181,1)',
						data:yaxisAccepted,
						label: 'Accepted',
					  },
					  {
						backgroundColor : 'rgba(151,187,205,0.5)',
						borderColor : 'rgba(151,187,205,0.8)',
						highlightFill : 'rgba(151,187,205,0.75)',
						highlightStroke : 'rgba(151,187,205,1)',
						data:yaxisRejected,
						label: 'Rejected',
					  }
					]
				  }
				  var ctx = document.getElementById('LnDistBarChart');
				  var chart = new Chart(ctx, {
					type: 'bar',
					data: barChartData,
					options: {
					  responsive: true,
					  scales: {
							yAxes: [{
							  scaleLabel: {
								display: true,
								labelString: 'Spool Count'
							  }
							}],
							xAxes: [{
							  scaleLabel: {
								display: true,
								labelString: 'Spec Length'
							  }
							}]
						  }     
					}
				  });
                 }
    		
	  		});
	
	
 });