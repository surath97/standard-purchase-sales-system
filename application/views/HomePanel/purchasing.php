<!-- Content Wrapper. Contains page content -->
<style>
    .popular-brand{
        height:280px;
    }
    .popular-bran-left{
        height:200px;
    }
    .boxdash{
        color:#3D8EB9;
        background-color:#5677fc;
        width:24%;
        height:200px;
        padding:10px;
        display:inline-block;
        margin-top:10px;
    }
    .boxdash:hover{
        cursor:pointer;
    }
    .boxdash h3{
        color:#3D8EB9;
        font-weight:200;
    }
    /* entire container, keeps perspective */
    .flip-container {
        perspective: 1000px;
    }
    /* flip the pane when hovered */
    .flip-container:hover .flipper, .flip-container.hover .flipper {
        transform: rotateY(180deg);
        cursor:pointer;
    }

    .flip-container, .front, .back {

    }

    /* flip speed goes here */
    .flipper {
        transition: 0.6s;
        transform-style: preserve-3d;

    }

    /* hide back of pane during swap */
    .front{
        backface-visibility: hidden;

        top: 0;
        bottom: 0;
        margin: auto;
        position: absolute;
        left: 0;
        right: 0;

    }

    /* front pane, placed above back */
    .front {
        z-index: 2;
        /* for firefox 31 */
        transform: rotateY(0deg);
    }

    /* back, initially hidden pane */
    .back {
        backface-visibility: hidden;
        color:#3D8EB9;
        font-weight:200;
        height:160px;
        overflow:hidden;
        transform: rotateY(180deg);
    }
    .back p{
        font-size:16px;
        font-weight:300;
        position:relative;
        top:40px;
    }
    hr{
        border:1px solid  #3D8EB9;
    }
</style>


<div class="content-wrapper">

    <!-- Content Header (Page header) -->

    <!-- Main content -->
    <section class="content" style="min-height:1000px;">        <!-- Info boxes -->
        <div style="background: #249991;color:white;" class="">
            <div class="col-md-1 pull-left">
                <a href="<?php echo base_url(); ?>Welcome/dashbord"><h3> <i class="fa fa-home" style="font-size: 60px; color: rgba(255, 255, 255, 0.8);"></i></h3></a>
            </div>
            <div class="col-md-8 ">
                <h3>Purchasing</h3>
                <h4>Order products and pay your bills on time to maintain great vendor relations.</h4>
                <p> </p>
            </div>
            <div class="col-md-2 pull-right">
                <h3> <i class="fa fa-shopping-cart" style="font-size: 50px; color: rgba(255, 255, 255, 0.8);"></i></h3>
            </div>
            <div class="clearfix"> </div>
        </div><br/><br/>

        <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:75px;" class="popular-brand col-md-3">
            <div class="col-md-12 popular-bran-left">
                <h3>GRN</h3>
                <hr>
                <p>Create GRN</p>
                <p> </p>
                <p> </p>
                <br/><br/> 
            </div>
            <p><center> <a href="<?php echo base_url(); ?>Grn_control/LoadAddNewGRNView"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

            <div class="clearfix"> </div>
        </div>

        <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:75px;" class="popular-brand col-md-3">
            <div class="col-md-12 popular-bran-left">
                <h3>GRN Returns </h3>
                <hr>
                <p>Crete GRN Returns </p>
                <p> </p>
                <p> </p>
                <br/><br/> 
            </div>
            <p><center> <a href="<?php echo base_url(); ?>Grn_returns_control/LoadAddNewAccountView"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

            <div class="clearfix"> </div>
        </div>

        <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:75px;" class="popular-brand col-md-3">
            <div class="col-md-12 popular-bran-left">
                <h3>Issue Note</h3>
                <hr>
                <p>Create Issue Note</p>
                <p> </p>
                <p> </p>
                <br/><br/> 
            </div>
            <p><center> <a href="<?php echo base_url(); ?>Issue_note_controll/LoadAddNewAccountView"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

            <div class="clearfix"> </div>
        </div>

        <div style="clear:both;"></div><br/><br/>

        <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:75px;" class="popular-brand col-md-3">
            <div class="col-md-12 popular-bran-left">
                <h3>Bills</h3>
                <hr>
                <p>Stop stressing about paying your vendors, enter bill and make easier your payments.</p>
                <p> </p>
                <p> </p>
                <br/><br/> 
            </div>
            <p><center> <a href="<?php echo base_url(); ?>Bill_Controll/LoadAddBill_View"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

            <div class="clearfix"> </div>
        </div>

        <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:75px;" class="popular-brand col-md-3">
            <div class="col-md-12 popular-bran-left">
                <h3>Pay Bill</h3>
                <hr>
                <p>View your upcoming payments so you will never be caught off-guard by bills again.</p>
                <p> </p>
                <p> </p>
                <br/><br/> 
            </div>
            <p><center> <a href="<?php echo base_url(); ?>Pay_bill_control/loadAddpayBill_view"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

            <div class="clearfix"> </div>
        </div>
        <div style="clear:both;"></div><br/><br/>
    </section>


</div><!-- ./wrapper -->

