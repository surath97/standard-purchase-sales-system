<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Class Wise Budget
        </h1>
    </section>

    <section class="content">
        <div class="box col-sm-12 row"  style="padding: 0px">


                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                        <h5 class=" box-title col-sm-11">
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        </h5>
                        <br>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                            <h5 class=" box-title col-sm-11">
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                            </h5>
                        <br>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>


            <?php
                 $months =   array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
                 $months2 =   array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
                $month_new  =   substr($month,0,3);

                $z          =   1;
                $budget_year_new    =   substr($budget_year,strlen($budget_year)-2,2);

                foreach ($months as $row){
                    if($row==$month_new){
                        $month_row  =   $z;
                    }
                    $z++;
                }

                $zz =   $month_row;
            $year_short = $budget_year_new;
                for($i=1;$i<=12;$i++){
                    if($zz>12){
                        $year_short++;
                        $zz=1;
                    }

                    $month_name =   $months2[$zz-1]." ".$year_short."#".($zz);
                    $months[$i-1]=    $month_name;
                    $zz++;
                }

                $budget_name    =   "Budget by class ";

                if($year_short!=$budget_year_new){
                    $budget_name.=  $budget_year."-".$year_short;
                }else{
                    $budget_name.=  $budget_year;
                }

                $first   =   $months[0];
                $first2  =   $months[count($months)-1];

                $first  =   explode("#",$first);
                $first  =   $first[0];

                $first2  =   explode("#",$first2);
                $first2  =   $first2[0];

            if($pnl=="1"){
                    $budget_name.= "(".$first." - ".$first2.")(".$class.") By Profit & loss";
                }else{
                    $budget_name.= "(".$first." - ".$first2.")(".$class.") - By Balance Sheet";
                }

            ?>



                <div class="col-sm-12">
                    <h4 style="font-weight: 300;">[<?php echo $budget_name;?>]</h4>
                    <form action="<?php echo base_url('Budget_con/submitForm');?>" method="post">
                        <input type="hidden" name="budget_year" id="budget_year" class="form-control" value="<?php echo $budget_year;?>" />
                        <input type="hidden" name="pnl" id="pnl" class="form-control" value="<?php echo $pnl;?>" />
                        <input type="hidden" name="month" id="month" class="form-control" value="<?php echo $month;?>" />
                        <input type="hidden" name="name" id="name" class="form-control" value="<?php echo $budget_name;?>" />
                        <input type="hidden" name="class" id="class" class="form-control" value="<?php echo $class;?>" />
                        <input type="hidden" name="budget_type" id="budget_type" class="form-control" value="class" />

                        <p style="color:red;width: 30%;float: left;">* If can't see data scroll right</p>
                        <button style="float:right;margin-bottom: 20px;" class="btn btn-info btn-flat" name="save" value="save" id="save"> <i class="fa fa-save"></i> Save & Close</button>
                        <br/>
                        <div class="col-sm-12" style="overflow: auto">
                            <table style="width: 100%" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Account</th>
                                        <th>Annual</th>
                                        <?php
                                            foreach($months as $row){
                                                $rowz   =   explode("#",$row);
                                        ?>
                                            <th><?php echo $rowz[0];?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>

                               <?php $color='class="primary"'; $i=0; foreach ($res as $row){ if($color=='class="primary"'){$color='class="active"';}else{$color='class="primary"';}?>
                                   <tr <?php echo $color;?>>
                                       <td><input type="hidden" readonly name="account_<?php echo $i;?>" id="account_<?php echo $i;?>" value="<?php echo $row->subName2;?>" />  <?php echo $row->accountName;?></td>
                                       <td>
                                           <input style="width: 80px;text-align: right" value="<?php echo number_format($row->annual,2);?>"  type="text" readonly name="annual_<?php echo $i;?>" id="annual_<?php echo $i;?>" />

                                       </td>

                                       <?php
                                       $z   =   1;
                                       foreach($months as $rows){
                                           $rowz   =   explode("#",$rows);
                                           ?>
                                           <td>
                                               <input type="hidden" name="monthid_<?php echo $z;?>_<?php echo $i;?>" value="<?php echo $rowz[1];?>"/>
                                               <input style="width: 70px;text-align: right" type="text" value="<?php echo number_format($row->{'mon'.$rowz[1]},2);?>" name="month_<?php echo $z;?>_<?php echo $i;?>" onchange="calcAll();" id="month_<?php echo $z;?>_<?php echo $i;?>" /> </td>
                                       <?php $z++;} ?>

                                   </tr>


                                <?php $i++;} ?>
                            </table>
                        </div>
                        <input type="hidden" name="rowCount" id="rowCount" value="<?php echo $i;?>" />
                    </form>
                </div>

            <div class="apnel-footer"></div>
        </div>
    </section>
</div>

<script>
    function calcAll() {
        var rows    =   $("#rowCount").val();

        var grid_total  =   0;

        for(var i = 0 ; i<rows;i++){
            var grid_total  =   0;
            for(var z =1 ; z<=12 ; z++){
                var tot = document.getElementById('month_'+z+ "_"+ i).value;
                if(tot!=""){
                    tot     = parseFloat(tot.replace(/[^0-9-.]/g, ''));

                    if(isNaN(tot)){tot=0;}

                    $('#month_'+z+ "_"+ i).val(accounting.formatNumber(tot,2,","));

                    grid_total  +=  tot;
                }
            }

            $("#annual_"+i).val(accounting.formatNumber(grid_total,2,","));

        }
    }

    window.onload=function () {
        $("body").addClass('sidebar-collapse');
    }
</script>

<style>
    .budget_img{
        background: url('<?php echo base_url('assets/img/budget_home_1.jpg');?>');
        background-position-x: 0%;
        background-size: auto auto;
        width: 284px;
        height: 360px;
        background-size: cover;
        background-position-x: -20px;
    }
</style>