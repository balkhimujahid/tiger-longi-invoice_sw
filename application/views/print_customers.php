<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/css/gstinvoice.css">
<script type="text/javascript">
	//While Another Copy of bill 
    function loadBillDetails(billing_id,due_amount)
    {
        $("input#billing_id").val(billing_id);
        $("input#due_amount").val(due_amount);
    }

</script>

<div class="page-content">
	<!-- BEGIN PAGE CONTENT-->
	<?php 
		if($clients->num_rows() > 0)
		{
			$row = $clients->row();
	?>
	<div class="portlet light">
		<div class="portlet-body">
			<div class="invoice">
				<div class="row invoice-logo">
					<div class="col-xs-12">
						<p>
							 <strong>LONGI INDUSTRIES</strong>
							 <span class="muted">Clients List</span>
						</p>
					</div>
				</div>
				<hr style="margin:5px 0" >

				<div class="custBody">
					<!--First Raw STart-->
					<div class="row">
						<?php $i=1; foreach ($clients->result() as $row){ ?>
							<div class="col-xs-4">
								<ul class="list-unstyled">							
									<li><strong><span> <?php echo $i.") ". ucfirst($row->cname) ?></span></strong></li>
									<li><span><?php echo $row->cadd; ?></span> </li>
									<li><span><?php echo $row->cphone ?></span></li>
								</ul>
							</div>
						<?php
							if($i%3 == 0)
								echo '<div class="clearfix"></div> <div class="col-md-12"><hr style="margin:0px 0 5px" ></div>';
							$i++;
							} 
						?>
					</div>
					<!--First Raw End-->
				</div>
			</div>
		</div>

	</div>
	<?php } else{ ?>
		<h1>Something went wrong. <a href="#" onclick="history.go(-1)">Click here</a> to go back</h1>
	<?php } ?>
	<!-- END PAGE CONTENT-->
</div>

<script>
		window.print();		
		location.href = base_url+'call/manage_customers';
		
</script>