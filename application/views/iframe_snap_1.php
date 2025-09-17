<div class="chart" id="charth" style="min-width: 310px; max-width: 800px; height: 207px; margin: 0 auto">
    <!--                                            <canvas id="horBarChart" height="128"></canvas>-->
</div>
<script src="<?php echo base_url('assets/plugins/jQuery/jQuery-2.1.4.min.js'); ?>" type="text/javascript"></script>

<script src="<?PHP echo base_url('assets/plugins/Highcharts-5.0.4/code/highcharts.js');?>"></script>

<script>
    //    $("#dates").change(function () {
    //        var from_date =$("#from").val();
    //        var to_date =$("#to").val();
    //        var cus_name =$("#customer2").val();
    //
    //        $.ajax({
    //            url:"<?PHP //echo base_url('Snapshot_con/viewsaleByItemDetailsReport_via_ajax');?>//",
    //            type: 'POST',
    //            data: {
    //                from:from_date,
    //                to:to_date,
    //                customer2:cus_name
    //            },
    //            success: function (data) {
    //
    //                var json_data = JSON.parse(data);
    //                alert(json_data[0]['totalCost']);
    ////                alert(json_data.length);
    //                for (var i=0; i<json_data.length; i++){
    //
    ////                    alert(json_data[i]['totalCost']);
    //                }
    //
    //            }
    //        });
    //    });

    <?PHP

    if (!empty($table_data2)) {

    $i=0;
    $tot_amount = '';
    $item = '';
    foreach ($table_data2 as $t_data2) {

        $tot_amount[$i] =$t_data2->totalCost;
        $item[$i] =$t_data2->Item;
        $i++;
    }
    ?>
    var dataSeries = [{

        name: "Amount Rs",
        data: [
            
            <?php $z=0;
                foreach($tot_amount as $rowx){
                if($z<5){?>
                    <?PHP echo $rowx; ?>
                
                <?php if($z<4){?>,<?php } ?>
            
            <?php $z++;}} ?>
            
        
        ]
    }];

    var chartSeriesData = [];

    var chartCategory = [];

    $(function () {
        Highcharts.setOptions({
            lang: {
                decimalPoint: '.',
                thousandsSep: ','
            }
        });
        var chart_item = Highcharts.chart('charth', {
            chart: {
                type: 'bar'
            },
            title: {
                text: null
            },
            xAxis: {
                categories: [
                    
                    
                    <?php $z=0;
                foreach($item as $rowx){
                if($z<5){?>
                    '<?PHP echo $rowx; ?>'
                
                <?php if($z<4){?>,<?php } ?>
            
            <?php $z++;}} ?>

                
                ],
                title: {
                    text: null
                },
                labels: {
                    enabled: false
                }
            },
            yAxis: {
                stackLabels: {
                    formatter: function() {
                        return this.axis.chart.xAxis[0].categories[this.x];
                    },
                    enabled: true,
                    verticalAlign: 'bottom',
                    align: 'left',
                    y: 10
                },
                min: 0,
                title: {
                    text: null,
//                    align: 'high'
                },
                labels: {
                    overflow: 'justify'
                }
            },
            tooltip: {
                //                valueSuffix: ' Thousands'
                pointFormat: '{series.name}: {point.y}'
            },
            plotOptions: {
                bar: {
                    stacking: 'normal'
                },
                series: {
                    cursor:'pointer',
                    events: {
                        click: function () {
                            window.top.location.href ="<?PHP echo base_url('Report_two/saleByItemDetailsReport');?>";
                        }
                    },
                    point: {
                        events: {
//                                update: function () {
//                                    if (!confirm('change?')) {
//                                        return false;
//                                    }
//                                }
                        }
                    }
                }
            },

            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'top',
                x: -302,
                y: 343,
                floating: true,
                borderWidth: 1,
                backgroundColor: ((Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'),
                shadow: true
            },
            credits: {
                enabled: false
            },
            series: dataSeries
        });

        $("#dates").change(function () {
            var from_date =$("#from").val();
            var to_date =$("#to").val();
            var cus_name =$("#customer2").val();

            for (var k=0; k<5; k++){

                document.getElementById('totamount' + k).value = 0;
                document.getElementById('item' + k).value = '';
//                        alert('gfdhgj');
            }

            $.ajax({
                url:"<?PHP echo base_url('Snapshot_con/viewsaleByItemDetailsReport_via_ajax');?>",
                type: 'POST',
                data: {
                    from:from_date,
                    to:to_date,
                    customer2:cus_name
                },
                success: function (data) {

//                            alert(data);
                    var json_data = JSON.parse(data);

                    $.each(json_data, function() {

                        if(this.name!="TOTAL" && this.data!="0")
                        {

                            var series_name = this.name;
                            var series_data = this.data;

                            var series = [
                                series_name
                            ];

                            var series2 =[
                                parseFloat(series_data)
                            ];

                            chartSeriesData.push(series2);
                            chartCategory.push(series);
                            alert(chartCategory);

                        }

                    });
                }
            });

            var chart_item = Highcharts.chart('charth', {
                chart: {
                    type: 'bar'
                },
                title: {
                    text: null
                },
                xAxis: {
                    categories: null,
                    title: {
                        text: null
                    },
                    labels: {
                        enabled: false
                    }
                },
                yAxis: {
                    stackLabels: {
                        formatter: function() {
                            return this.axis.chart.xAxis[0].categories[this.x];
                        },
                        enabled: true,
                        verticalAlign: 'bottom',
                        align: 'left',
                        y: 10
                    },
                    min: 0,
                    title: {
                        text: null,
//                        align: 'high'
                    },
                    labels: {
                        overflow: 'justify'
                    }
                },
                tooltip: {
                    //                valueSuffix: ' Thousands'
                    pointFormat: '{series.name}: {point.y}'
                },
                plotOptions: {
                    bar: {
                        stacking: 'normal'
                    },
                    series: {
                        cursor:'pointer',
                        events: {
                            click: function () {
                                window.top.location.href ="<?PHP echo base_url('Report_two/saleByItemDetailsReport');?>";
                            }
                        },
                        point: {
                            events: {
//                                update: function () {
//                                    if (!confirm('change?')) {
//                                        return false;
//                                    }
//                                }
                            }
                        }
                    }
                },

                legend: {
                    layout: 'vertical',
                    align: 'right',
                    verticalAlign: 'top',
                    x: -40,
                    y: -80,
                    floating: true,
                    borderWidth: 1,
                    backgroundColor: ((Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'),
                    shadow: true
                },
                credits: {
                    enabled: false
                },
//                    updateChart: function() {
//                        this.dataSeries.forEach(function(serie) {
//                            if(this.chart.series[0]){
//                                this.chart.series[0].remove(true);
//                            }
//
//                            this.chart.addSeries(document.getElementById('totamount0').value, false);
//                        }.bind(this));
//                        this.chart.redraw();
//                        this.chart.hideLoading();
//                    },
                series: chartSeriesData
            });
        });

        //initialize options for highchart



    });

    <?PHP
    }
    ?>

</script>