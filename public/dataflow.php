<?php
$theme = "SELECT * FROM theme where status='1'";
$theme_result=$db->query($theme);
while($row = $theme_result->fetcharray(SQLITE3_ASSOC)){
$theme_type=$row['type'];
$theme_main=$row['main'];
$theme_box=$row['box'];
$theme_top=$row['top'];
$theme_footer=$row['footer'];
$theme_graph=$row['graph'];
}
$dataPoints1 = array(
	array("label"=> "Mar 16", "y"=> 2236.12),
	array("label"=> "Mar 17", "y"=> 334.87),
	array("label"=> "Apr 05", "y"=> 1140.30),
	array("label"=> "Apr 10", "y"=> 3235.30),
	array("label"=> "Jul 11", "y"=> 239.50),
	array("label"=> "Jul 16", "y"=> 2250.82),
	array("label"=> "Aug 12", "y"=> 2374.70)
);
$dataPoints2 = array( 
	array("label"=> "Mar 16", "y"=> 1326.12),
	array("label"=> "Mar 17", "y"=> 3224.87),
	array("label"=> "Apr 05", "y"=> 4440.30),
	array("label"=> "Apr 10", "y"=> 3125.30),
	array("label"=> "Jul 11", "y"=> 12139.50),
	array("label"=> "Jul 16", "y"=> 11150.82),
	array("label"=> "Aug 12", "y"=> 274.70)
);
$dataPoints3 = array( 
	array("label"=>"Oxygen", "symbol" => "O","y"=>46.6),
	array("label"=>"Silicon", "symbol" => "Si","y"=>27.7),
	array("label"=>"Aluminium", "symbol" => "Al","y"=>13.9)
);
$dataPoints4 = array(
	array("label"=> "Mar 16", "y"=> 11236.12),
	array("label"=> "Mar 17", "y"=> 22234.87),
	array("label"=> "Apr 05", "y"=> 40.30),
	array("label"=> "Apr 10", "y"=> 35.30),
	array("label"=> "Jul 11", "y"=> 39.50),
	array("label"=> "Jul 16", "y"=> 50.82),
	array("label"=> "Aug 12", "y"=> 74.70)
);
$dataPoints5 = array(
	array("label"=> "2007", "y"=> 247510 ),
	array("label"=> "2008", "y"=> 254831 ),
	array("label"=> "2009", "y"=> 273445 ),
	array("label"=> "2010", "y"=> 260203 ),
	array("label"=> "2011", "y"=> 319355 ),
	array("label"=> "2012", "y"=> 276240 ),
	array("label"=> "2013", "y"=> 268565 ),
	array("label"=> "2014", "y"=> 259367 ),
	array("label"=> "2015", "y"=> 249080 ),
	array("label"=> "2016", "y"=> 267812 )
);
 
$dataPoints6 = array(
	array("label"=> "2007", "y"=> 612 ),
	array("label"=> "2008", "y"=> 864 ),
	array("label"=> "2009", "y"=> 891 ),
	array("label"=> "2010", "y"=> 1212 ),
	array("label"=> "2011", "y"=> 1818 ),
	array("label"=> "2012", "y"=> 4327 ),
	array("label"=> "2013", "y"=> 9036 ),
	array("label"=> "2014", "y"=> 17691 ),
	array("label"=> "2015", "y"=> 24893 ),
	array("label"=> "2016", "y"=> 36054 )
);
?>
<script>
window.onload = function () {
 
var chart1 = new CanvasJS.Chart("chartContainer1", {
	animationEnabled: true,
	title: {
		text: "Expense Per Day"
	},
	axisX: {
		title: "",
		suffix: ""
	},
	axisY: {
		title: "",
		suffix: " ₱ "
	},
     toolTip: {
        shared: true
    },
	theme: "<?php echo"{$theme_graph}" ?>",
	data: [{
        type: "line",
        name: "Income",
		color: "#16ab48",
        showInLegend: true,
		xValueType: "dateTime",
		xValueFormatString: "MMM YYYY",
		yValueFormatString: "₱ #,##0",
		dataPoints: <?php echo json_encode($dataPoints1, JSON_NUMERIC_CHECK); ?>
	},
	{
        type: "line",
        name: "Expense",
		color: "#fc4747",
		lineDashType: "dash",
        showInLegend: true,
		xValueType: "dateTime",
		xValueFormatString: "MMM YYYY",
		yValueFormatString: "₱ #,##0",
		dataPoints: <?php echo json_encode($dataPoints2, JSON_NUMERIC_CHECK); ?>
   }]
});

var chart2 = new CanvasJS.Chart("chartContainer2", {
	animationEnabled: true,
	title:{
		text: "Expense Per Month"
	},
	axisY: {
		title: "",
		includeZero: true,
		prefix: "₱ ",
		suffix:  ""
	},
     toolTip: {
        shared: true
    },
	theme: "<?php echo"{$theme_graph}" ?>",
	data: [{
        type: "line",
        name: "Income",
		color: "#16ab48",
        showInLegend: true,
		xValueType: "dateTime",
		xValueFormatString: "MMM YYYY",
		yValueFormatString: "₱#,##0",
		dataPoints: <?php echo json_encode($dataPoints1, JSON_NUMERIC_CHECK); ?>
	},
	{
        type: "line",
        name: "Expense",
		color: "#fc4747",
		lineDashType: "dash",
        showInLegend: true,
		xValueType: "dateTime",
		xValueFormatString: "MMM YYYY",
		yValueFormatString: "₱#,##0",
		dataPoints: <?php echo json_encode($dataPoints2, JSON_NUMERIC_CHECK); ?>
	}]
});
var chart3 = new CanvasJS.Chart("chartContainer3", {
	theme: "light2",
	animationEnabled: true,
	title: {
		text: ""
	},
	theme: "<?php echo"{$theme_graph}" ?>",
	data: [{
		type: "doughnut",
		indexLabel: "{symbol} - {y}",
		yValueFormatString: "#,##0.0\"%\"",
		showInLegend: true,
		legendText: "{label} : {y}",
		dataPoints: <?php echo json_encode($dataPoints3, JSON_NUMERIC_CHECK); ?>
	}]
});
var chart4 = new CanvasJS.Chart("chartContainer4", {
	animationEnabled: true,
	title: {
		text: "System Budget"
	},
	axisX: {
		title: "",
		suffix: ""
	},
	axisY: {
		title: "",
		suffix: " ₱ "
	},
	theme: "<?php echo"{$theme_graph}" ?>",
	data: [{
		type: "column",
		markerSize: 0,
		color: "#16ab48",
		xValueFormatString: "#,##0",
		yValueFormatString: "₱ #,##0.000",
		dataPoints: <?php echo json_encode($dataPoints4, JSON_NUMERIC_CHECK); ?>
	}]
});
    var chart5 = new CanvasJS.Chart("chartContainer5", {
        animationEnabled: true,
        theme: "light2",
        title: {
            text: "Yearly Income VS Expense"
        },
        axisX: {
            valueFormatString: "MMM YYYY"
        },
        axisY: {
            prefix: "₱",
            labelFormatter: addSymbols
        },
        toolTip: {
            shared: true
        },
        legend: {
            cursor: "pointer",
            itemclick: toggleDataSeries
        },
		theme: "<?php echo"{$theme_graph}" ?>",
        data: [
        {
            type: "splineArea",
            name: "Budget",
			markerBorderColor: "white",
			color: "#16ab48",
			markerBorderThickness: 2,
            showInLegend: true,
			xValueType: "dateTime",
            xValueFormatString: "MMM YYYY",
            yValueFormatString: "₱#,##0",
            dataPoints: <?php echo json_encode($dataPoints5, JSON_NUMERIC_CHECK); ?>
        },
        {
            type: "spline",
            name: "Expense",
			color: "#fc4747",
			lineDashType: "dash",
            showInLegend: true,
			xValueType: "dateTime",
            xValueFormatString: "MMM YYYY",
            yValueFormatString: "₱#,##0",
            dataPoints: <?php echo json_encode($dataPoints6, JSON_NUMERIC_CHECK); ?>
        }]
    });
chart1.render();
chart2.render();
chart3.render();
chart4.render();
chart5.render();
 
function addSymbols(e){
	var suffixes = ["", "K", "M", "B"];
 
	var order = Math.max(Math.floor(Math.log(Math.abs(e.value)) / Math.log(1000)), 0);
	if(order > suffixes.length - 1)
		order = suffixes.length - 1;
 
	var suffix = suffixes[order];
	return CanvasJS.formatNumber(e.value / Math.pow(1000, order)) + suffix;
}
 
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}
 
}

</script>