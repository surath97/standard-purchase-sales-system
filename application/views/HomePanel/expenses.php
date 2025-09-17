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
         <div style="background:#D6523C;color:white;" class="">
				<div class="col-md-1 pull-left">
					<a href="<?php echo base_url();?>Welcome/dashbord"><h3> <i class="fa fa-home" style="font-size: 60px; color: rgba(255, 255, 255, 0.8);"></i></h3></a>
				</div>
				<div class="col-md-6 ">
				     <h3>Expences</h3>
				     <h4>Stay on top of your companies pendings.</h4>
				     <p> </p>
				</div>
				<div class="col-md-2 pull-right">
					<h3> <i class="fa fa-credit-card" style="font-size: 50px; color: rgba(255, 255, 255, 0.8);"></i></h3>
				</div>
			  <div class="clearfix"> </div>
			</div><br/><br/>
			
			 <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:33px;" class="popular-brand col-md-3">
				<div class="col-md-12 popular-bran-left">
				     <h3>Write Cheque</h3>
					 <hr>
				     <p>Use Write Cheques to track your expences.</p>
				     <p> </p>
					 <p> </p>
					 <br/><br/> 
				</div>
									 <p><center> <a href="<?php echo base_url();?>Write_cheques_controll/Load_AddWriteChques_View"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

			  <div class="clearfix"> </div>
			</div>
			
			 <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:33px;" class="popular-brand col-md-3">
				<div class="col-md-12 popular-bran-left">
				     <h3>Journal</h3>
					 <hr>
				     <p>Use Journal to track your expences.</p>
				     <p> </p>
					 <p> </p>
					 <br/><br/> 
				</div>
									 <p><center> <a href="<?php echo base_url();?>Write_cheques_controll/Load_AddWriteChques_View"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

			  <div class="clearfix"> </div>
			</div>
			
			 <div style="background: #FFFFF7;border:1px solid #3D8EB9;color:#3D8EB9;margin-left:33px;" class="popular-brand col-md-3">
				<div class="col-md-12 popular-bran-left">
				     <h3>Bills</h3>
					 <hr>
				     <p>Stop stressing about paying your vendors, enter bill and make easier your payments.</p>
				     <p> </p>
					 <p> </p>
					 <br/><br/> 
				</div>
					<p><center> <a href="<?php echo base_url();?>Bill_Controll/LoadAddBill_View"><i class="fa fa-plus-circle" style="font-size: 35px; color: #42729B;"></i></a></center></p>

			  <div class="clearfix"> </div>
			</div>
			
			
        </section><!-- /.content -->
     <!-- /.content-wrapper -->

 
    </div><!-- ./wrapper -->

 