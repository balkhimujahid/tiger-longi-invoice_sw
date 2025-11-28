<style type="text/css">
	.customer_copy, .lab_copy{
		float: left;
		width: 100%;
		height: auto;
	}
	.lab_copy{
		border-left: 1px dashed;
	}
	.date_div{
		border-bottom: 1px solid #ccc;
	    float: left;
	    width: 100%;
	    padding-bottom: 10px;
	}
	.date_div .bill_no_box{
		text-align: right;
	}
	.pat_doc_div{
		padding: 10px 0;
	    line-height: 25px;
	}
	.pt_details{
		float: left;
	}
	.pat_doc_div .pt_box
	{
		width: 60%;
	}
	.pat_doc_div  .dr_box{
		width: 40%;
		text-align: right;
	}
	.pat_doc_div .sex_box,.pat_doc_div .date_box{
		text-align: right;
	}	
	.test_list{
		min-height: 300px;
	    height: auto;
	    border: 1px solid #333;
	    padding: 0;
	    margin: 0;
	}
	table.invoice {
	    width: 100%;
	    font-family: arial;
	    border-collapse: collapse;
	    border: none;
	}

	table.invoice th,table.invoice td
	{
		border: none;
		padding:5px;
	}
	table.invoice th{
		border-bottom: 1px solid #333;
	}
	table.invoice .product_list
	{
		height:400px;
		vertical-align:top;
	}
	table.invoice .product_list  p {
	   margin:3px;
	}
	.billing_details{
		margin-top: 10px;
	}
	.billing_details .col-md-6{
		float: left;
		width: 50%;
		height: auto;
	}
	.billing_details span{
	    float: right;
	}
	.billing_test{
		width: 100%;
	    line-height: 20px;
	}
	.billing_test span{
		float: left;
		padding-left: 10px;
	}

	ul.heading, ul.bill_tests{
		width: 98%;
	    list-style: none;
	    border: 1px solid;
	    float: left;
	    padding: 5px;
	    margin: 10px;
	}
	ul.heading{
		border-bottom: none;
		margin-bottom: 0;
	}
	ul.bill_tests{
		margin-top: 0;
		height: auto;
		min-height: 250px;
	}

	ul.heading li{
		 float: left;
	}

	ul.bill_tests li{
		float: left;
		padding-left: 5px;
	}
	.header_img{
		margin-bottom: 10px;
	}
	.footer_img{
		margin-top: 10px;
	}
</style>
</head>

<body>



<?php

$x = 50;  
$y = 10;
$z = $x / $y ;
?> 


<?php 
	if($bill->num_rows() > 0)
	{
		$row = $bill->row();
		$bill_date = date("d-m-Y", $row->date_regis);
		$c_name = ucfirst($row->gname);
?>
<div id="container">
	<!-- Shop Bill Copy start -->
	<div class="col-md-12 customer_copy">
		<div id="row">
	    	<div>
	    		<div class="header_img">
	    			<?php 
	    				if($_SESSION['user_id'] == 1){
	    					$header_img = "header.jpg";
	    					$footer_img = "footer.jpg";
	    				}
	    				else{
	    					$header_img = "header1.jpg";
	    					$footer_img = "footer1.jpg";
	    				}
	    			?>
	    			<img src="<?php echo base_url() ?>images/<?php echo $header_img ?>" width="100%;" >
	    		</div>
				 <div class="clearfix"></div>
		       
		    	<div class="date_div">
		        	<span class="pull-left">
		        		<div class="pt_details pt_box">Customer Name: <?php echo "<b>".$c_name."</b>"; ?></div>
		    	<br>
		        		<div class="pt_details dr_box">Mobile No. : <b><?php echo $row->mobile ?></b></div>
		    	</span>
		        	<span class="pull-right bill_no_box">
		        		Bill No: <b> #<?php echo $row->bill_no ?></b><br>
		        		Date: <b> <?php echo $bill_date ?></b>
		        	</span>
		        </div>
		        <div class="clearfix"></div>
		        <div class="pat_doc_div">
		    			    </div>
	        </div>
	    </div>
	    <div class="row test_list">
			<!--<ul class="heading">
        		<li style="width:5%"><b>No</b></li>
        		<li style="width:30%"><b>Product Name</b></li>
        		<li style="width:10%"><b>Ct</b></li>
        		<li style="width:10%"><b>Unit Price</b></li>
        		<li style="width:8%"><b>Net Wt</b></li>
        		<li style="width:7%"><b>Gross Wt</b></li>
        		<li style="width:15%"><b>Labour Cost</b></li>
        		<li style="width:5%"><b>Qty</b></li>
        		<li style="width:10%"><b>Rate</b></li>
        	</ul>
        	<ul class="bill_tests">
        		<?php
		          	if($bill_prod->num_rows() > 0)
		          	{
		          		$i = 1;
		          		foreach($bill_prod->result() as $brow)
		          		{
	          	?>
        		<li style="width:5%"><?php echo $i; ?></li>
        		<li style="width:30%"><?php echo ucfirst($brow->p_name) ?></li>
        		<li style="width:10%"><?php echo $brow->caret ?></li>
        		<li style="width:10%"><?php echo $brow->unit_price ?></li>
        		<li style="width:8%"><?php echo $brow->weight ?></li>
        		<li style="width:7%"><?php echo $brow->gross_wt.' Grm'; ?></li>
        		<li style="width:15%"><?php echo $brow->labour_cost ?></li>
        		<li style="width:5%"><?php echo $brow->qty ?></li>
        		<li style="width:10%"><?php echo $brow->amount ?></li>
        		<?php $i++; }} ?>
        	</ul>-->
        	<table class="invoice">
	          <tr>
	            <th scope="col">No</th>
	            <th scope="col">Product</th>
	            <th scope="col">Qty</th>
	            <th scope="col">Unit Price</th>
                    <th scope="col">Labour Cost</th>
	            <th scope="col">Gross Wt</th>	
	            <th scope="col">Net Wt</th> 
	            <th scope="col">Ct</th>
	            <th scope="col">Rate</th>
	          </tr>
	          <?php
	          	if($bill_prod->num_rows() > 0)
	          	{
	          		$i = 1;
	          		foreach($bill_prod->result() as $brow)
	          		{
	          ?>
	          <tr>
	            <td><?php echo $i; ?></td>
	            <td><?php echo ucfirst($brow->p_name)  ?></td>
                    <td><?php echo $brow->qty ?></td>
	            <td><?php echo $brow->unit_price ?></td>
	           <td> <?php echo $brow->labour_cost/$brow->weight ?> </td>
	            <td><?php if($brow->gross_wt != ''){ echo $brow->gross_wt.' Grm'; } ?></td>


	            <td><?php echo $brow->weight ?></td>
	            <td><?php echo $brow->caret ?></td>



	            <td><?php echo $brow->amount ?></td>
	          </tr>  
	          <?php $i++; }} ?>            
	        </table> 
	    </div>
	    <div class="row billing_details">
	    	<div class="col-md-6">
	    		<p><b>Signature:</b></p>
	    	</div>
	    	<div class="col-md-6">
	    		<p>
	    			<b>Total Amount: </b><span><?php echo $row->total_amount ?></span>
	    			<br><b>Paid Amount: </b><span><?php echo $row->paid_amount ?></span>
	    			<br><b>Payment Status: </b><span><?php if($row->due_amount == 0 || $row->due_amount == 0.00) echo "Clear"; else echo $row->due_amount." Dues" ; ?></span>
	    		</p>
	    	</div>
	    </div>

	    <div class="footer_img">
			<img src="<?php echo base_url() ?>images/<?php echo $footer_img ?>" width="100%;" >
		</div>


    </div>
    <!-- Shop Bill Copy end -->

</div>   
<?php } else{ ?>
	<h3><b>Oops!!</b> Something went wrong. Plese try again later or <a href="<?php echo base_url().'call/manage_bill' ?>"> click here</a> to manage bills.</h3>
<?php } ?>


</body>
</html>


<script type="text/ecmascript">
		
		//window.print();
		//location.href = base_url+'call/manage_bill';	
		//setTimeout(function(){ location.href = history.go(-1); }, 2000);
	
</script>




