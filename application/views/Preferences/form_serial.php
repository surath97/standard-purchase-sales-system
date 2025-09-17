<style>
    #invoice2{
        min-height: 1123px !important;
    }
</style>
<div class="content-wrapper" id="invoice2" style="min-height: 962px;">

    <section class="content-header pull-left">
        <h1 >
            <i class="fa fa-briefcase"></i>
            Customize Serial Numbers
        </h1>

    </section>
    <br/><br/>

    <section class="content">
      
        <form action="" method="post">
        
            <div class="col-sm-12">
                <table class="table" style="width:100%">
                    <thead style="background:#FFF">
                        <tr>
                            <th>Form Name</th>
                            <th>Starting Index</th>
                            <th>Serial Number</th>
                        </tr>
                    
                    </thead>
                
                    <tbody>
                        <?php
                            $i  =   0;
                            foreach($serialData as $row){?>
                        
                            <tr>
                                <td><input type="hidden" class="form-control" name="form<?php echo $i;?>" id="form<?php echo $i;?>" value="<?php echo $row->form;?>"/><?php echo $row->comment;?></td>
                                <td><input type="text" class="form-control" name="start<?php echo $i;?>" id="start<?php echo $i;?>" value="<?php echo $row->start;?>"/></td>
                                <td><input type="text" class="form-control" name="num<?php echo $i;?>" id="num<?php echo $i;?>" value="<?php echo $row->num;?>"/></td>
                        
                            </tr>
                        
                        
                        <?php $i++; } ?>
                    
                    </tbody>
                </table>
            
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-success btn-flat pull-right" name="submit" value="submit"><i class="fa fa-save"></i> Save</button>
                
                </div>
            
                <input type="hidden" name="rowCount" id="rowCount" value="<?php echo count($serialData);?>"/>
            </div>
        
        </form>
            <div class="apnel-footer">

            </div>
    </section>
</div>