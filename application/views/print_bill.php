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
		$extraRaws = 0;
		if($bill->num_rows() > 0)
		{
			$row = $bill->row();
			$bill_date = date("d F Y", $row->billDate);
			$bill_no = $row->bill_no;
			if(strlen($bill_no) == 1)
				$bill_no = '00'.$bill_no;
			else if(strlen($bill_no) == 2)
				$bill_no = '0'.$bill_no;
			else
				$bill_no = $bill_no;

			$enterKeyHits = $row->enterKeyHits;
			if($enterKeyHits == 0)
				$extraRaws = 11;
			if($enterKeyHits == 1)
				$extraRaws = 10;
			else if($enterKeyHits == 2)
				$extraRaws = 9;
			else if($enterKeyHits == 3)
				$extraRaws = 8;
			else if($enterKeyHits == 4)
				$extraRaws = 7;
			else if($enterKeyHits == 5)
				$extraRaws = 6;
			else if($enterKeyHits == 6)
				$extraRaws = 5;
			else if($enterKeyHits == 7)
				$extraRaws = 4;
			else if($enterKeyHits == 8)
				$extraRaws = 3;
			else if($enterKeyHits == 9)
				$extraRaws = 2;
			else if($enterKeyHits == 10)
				$extraRaws = 1;
			else if($enterKeyHits >= 11)
				$extraRaws = 0;
	?>
	<div class="portlet light">
		<div class="portlet-body">
			<div class="invoice">
				<div class="row invoice-logo">
					<div class="col-xs-12">
						<center><small><b>VAT INVOICE</b></small></center>
						<strong id="invoiceType">ORIGINAL : BUYER COPY</strong> 
						<img src="<?php echo base_url() ?>images/ganeshji.png" class="img-responsive ganeshJi"/>
						<p>
							 <strong>LONGI INDUSTRIES</strong>
							 <span class="muted">Mfg. of Tiger Longi Mirch Powder - Pickle - Spices</span>
						</p>
						<center>
							<b>Unit-1:</b> G1-83, Karni Industrial Area, Pugal Road, Bikaner - 334001 (Raj) India<br>
							<b>Unit-2:</b> H1-226-E, Karni Industrial Area, Pugal Road, Bikaner - 334001 (Raj) India<br>
							<b>Customer Care:</b> 0151-2253753 | <b>Tel:</b> 0151-2253695 | <b>Mob:</b> +91 9929093297, 9928093498<br>
							<b>Email:</b> info@tigerlongi.com | <b>Web:</b> www.tigerlongi.com
						</center>
						<img src="<?php echo base_url() ?>images/logo.png" class="img-responsive tigerLogo" alt="Longi Industries"/>
					</div>
				</div>
				<hr/>

				<!--Second Raw STart-->
				<div class="row">
					<div class="col-xs-6 consigneeBox">
						<ul class="list-unstyled">							
							<li><strong>CONSIGNEE:</strong> <span id="cName"><?php echo $row->gname ?></span></li>
							<li><b>Phone: </b> <span id="cMobile"><?php echo $row->mobile ?></span> </li>
							<li><strong>Address:</strong> <span id="cAdd"><?php echo $row->address ?></span></li>							
						</ul>
					</div>
					<div class="col-xs-6 tinAddressBox invoice-payment">
						<ul class="list-unstyled">
							<li>
								<strong>Invoice No LI / <?php echo $row->billSession ?> :</strong> <span><?php echo $bill_no ?></span>
							</li>
							<li>
								<strong>Date:</strong> <?php echo $bill_date ?>
							</li>
							<li>
								<strong>Buyer TIN:</strong> <span id="cTin"><?php echo $row->tin ?></span>
							</li>							
						</ul>
					</div>
				</div>
				<!--Second Raw End-->

				<!--Third Raw STart-->
				<div class="row thirdRaw">
					<div class="col-xs-5 box dispatchThrough">
						<div class="info" style="border-right:0" >
							<p><b>Dispatch Through: </b> <?php echo $row->dispathThrough ?></p>
							<p><b>Biltty No: </b> <?php echo $row->bilttyNo ?></p>
							<p><b>Dispatch Date: </b> <?php if($row->dispatchDate != 0){ echo date("d M, Y", $row->dispatchDate);}  ?></p>
						</div>
					</div>
					<div class="col-xs-3 box paymode">
						<div class="info" style="border-right:0" >
							<p><b>Mode/Terms of Payment: </b><br><?php echo $row->paymode ?></p>
						</div>
					</div>
					<div class="col-xs-4 box deliveryTerms">
						<div class="info">
							<p><b>Terms of Delivery: </b><?php echo $row->deliveryTerms ?></p>
						</div>
					</div>
				</div>
				<!--Third Raw End-->

				<!--Items Raw start-->
				<div class="row">
					<div class="col-xs-12">
						<table class="table table-striped table-bordered table-hover">
						<thead>
						<tr>
							<th style="width:60px">SR NO.</th>
							<th>DESCRIPTION</th>
							<th>BATCH NO</th>
							<th>QUANTITY</th>
							<th class="align-right">RATE Per KG</th>
							<th class="align-right">AMOUNT</th>
						</tr>
						</thead>
						<tbody>
							<?php 
								if($bill_prod -> num_rows() > 0)
								{
									$i = 1;
									foreach($bill_prod->result() as $brow)
									{
							?>
							<tr>
								<td><?php echo $i ?></td>
								<td class="hidden-480">
									<?php 
										//echo $brow->pname 
										$text = explode("\n", $brow->pname);
										echo "<p>" . implode("</p><p>", array_values($text)) 
									?>
								</td>
								<td><?php echo $brow->batch ?></td>
								<td><?php echo $brow->qty.' '. ucfirst($brow->qtyType) ?></td>
								<td class="align-right"><?php echo $brow->unit_price ?></td>
								<td class="align-right"><?php echo $brow->amount ?></td>
							</tr>
							<?php $i++; }} ?>
							<?php for($c=$bill_prod->num_rows()+1; $c<=$extraRaws; $c++){ ?>
							<tr>
								<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
							</tr>
							<?php } ?>
						</tbody>
						</table>
					</div>
				</div>
				<!--Items Raw End-->

				<!--Amount Raw STart-->
				<div class="row">
					<div class="col-xs-8">
						<div class="well amountWords">
							<p><b>Rupees in Words: </b> <?php echo convertAmtToWords(round($row->net_amount)) ?></p>
						</div>
					</div>
					<div class="col-xs-4 invoice-block">
						<ul class="list-unstyled amounts">
							<li><strong class="pull-left">Total: </strong><i class="fa fa-inr"></i><?php echo currencyIndianFormat( round($row->total_amount) ) ?></li>
							<li><strong class="pull-left"><?php if($row->vatType == 'VAT') echo "VAT"; else echo "CST"; echo "(".$row->vat."%)"; ?>:</strong><i class="fa fa-inr"></i><?php echo currencyIndianFormat( round($row->vatAmt) ) ?> </li>
							<li><strong class="pull-left">Grand Total:</strong><i class="fa fa-inr"></i><?php echo currencyIndianFormat( round($row->net_amount)) ?></li>
						</ul>
					</div>
				</div>
				<hr>
				<!--Amount Raw End-->

				<!--T&C and Company Info start-->
				<div class="row">
					<div class="col-xs-6 compVatTin">
						<p class="vats">
							<b>Company's VAT TIN:</b> 08311305517<br>
							<b>Company's CST No.:</b> 08311305517<br>
							<b>Company's PAN:</b> AACFL2159B<br>
							<b>Company's FSSAI Lic. No:</b> 10014013000733<br>
						</p>
						<p><b>Declaration: </b><?php echo $row->declaration ?></p>
					</div>
					<div class="col-xs-6 terms">
						<p><b>Terms & Conditions</b></p>
						<ul class="list-unstyled">
							<li>24% Interest will be charged on the payment of the bill after 7 days.</li>
							<li>Goods once sold will not be taken back.</li>
							<li>Cheque return service charge shall be 500/- Per Cheque.</li>
							<li>Subject to Bikaner Jurisdiction only.</li>
							<li>E. & O. E.</li>
						</ul>
					</div>
				</div>
				<!--T&C and Company Info end-->

				<!--Bank Info Info start-->
				<div class="row">
					<div class="col-xs-9">
						<div class="well bankDetails">
							<!--<p class="iciciBank">1. ICICI Bank Ltd. - A/c No. 023405002179, Silver Square, Rani Bazar, Bikaner | IFSC: ICIC0000234</p>
							<p>2. State Bank of Bikaner and Jaipur - A/c No. 61020616261, Jassusar Gate, Bikaner | IFSC: SBBJ0010312</p>-->
							<img src="<?php echo base_url() ?>/images/longiBankAcc.jpg" width="100%">
						</div>
					</div>
					<div class="col-xs-3">
						<center>
							For <b>LONGI INDUSTRIES</b><br> 
							<small style="margin-top:30px;width:100%;float:left" >(AUTHORISED SIGNATORY)</small>
						</center>
					</div>
				</div>
				<!--Bank Info End-->

				<!--Print option start-->
				<div class="row" id="printDiv" >
					<div class="col-xs-8"></div>
					<div class="col-xs-4 pull-right" style="text-align:right" >
						<div class="form-group form-md-line-input has-info">
	                        <div class="input-icon">
	                            <select class="form-control" id="printOpt"> 
	                                <option value="all">All Copies</option>
	                                <option value="org">Original: Buyer Copy</option>
	                                <option value="dup">Duplicate: Buyer Copy</option>
	                                <option value="ter">Triplicate: Transporter Copy</option>
	                                <option value="offc">Quadruplicate: Office Copy</option>
	                            </select> 
	                            <div class="form-control-focus">
	                            </div>
	                            <i class="fa fa-print"></i>
	                        </div>
	                    </div>
						<a class="btn btn-lg green hidden-print margin-bottom-5" href="#myModal_autocomplete" title="Create Duplicate Copy of this Bill" data-toggle="modal">
							Duplicate Copy <i class="fa fa-print"></i>
						</a>
						<a class="btn btn-lg yellow-crusta hidden-print margin-bottom-5" onclick="printBill()">
							Print <i class="fa fa-print"></i>
						</a>
						<a href="<?php echo base_url().'call/manage_bill' ?>" class="btn btn-lg red hidden-print margin-bottom-5">
							All Bills <i class="fa fa-inr"></i>
						</a>
					</div>
				</div>
				<!--Print option End-->
			</div>
		</div>

		<!-- modal start -->
        <div id="myModal_autocomplete" class="modal fade" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                        <h4 class="modal-title">Enter New Details</h4>
                    </div>
                    <div class="modal-body form">
                        <form method="post" class="form-horizontal form-row-seperated">
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Consignee Name</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                    <i class="fa fa-user"></i>
                                    </span>
                                    <input type="text" autocomplete="off" id="newName" class="form-control"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Phone/Mobile</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                    <i class="fa fa-phone"></i>
                                    </span>
                                    <input type="text" autocomplete="off" id="newMobile" class="form-control"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">TIN No</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                    <i class="fa fa-credit-card"></i>
                                    </span>
                                    <input type="text" autocomplete="off" id="newTin" class="form-control"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Address</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                    <i class="fa fa-map-marker"></i>
                                    </span>
                                    <input type="text" autocomplete="off" id="newAdd" class="form-control"/>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="copyBtn" class="btn btn-primary"><i class="fa fa-check"></i> Update Info</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- modal end -->

	</div>
	<?php } else{ ?>
		<h1>Something went wrong. <a href="#" onclick="history.go(-1)">Click here</a> to go back</h1>
	<?php } ?>
	<!-- END PAGE CONTENT-->
</div>

<script>
	function printBill(){
		$("#printDiv").hide();
		var opt = $("#printOpt").val();
		if(opt == 'all')
		{
			var invoiceType = '';
			for(var i=1; i<5; i++)
			{
				if(i == 1)
					invoiceType = 'ORIGINAL: BUYER COPY';
				else if(i == 2)
					invoiceType = 'DUPLICATE: BUYER COPY';
				else if(i == 3)
					invoiceType = 'TRIPLICATE: TRANSPORTER COPY';
				else if(i == 4)
					invoiceType = 'QUADRUPLICATE: OFFICE COPY';
				$("#invoiceType").text(invoiceType);
				window.print();	
			}
		}
		else if(opt == 'org')
		{
			$("#invoiceType").text("ORIGINAL: BUYER COPY");
			window.print();	
		}
		else if(opt == 'dup')
		{
			$("#invoiceType").text("DUPLICATE: BUYER COPY");
			window.print();	
		}	
		else if(opt == 'ter')
		{
			$("#invoiceType").text("TRIPLICATE: TRANSPORTER COPY");
			window.print();	
		}
		else if(opt == 'offc')
		{
			$("#invoiceType").text("QUADRUPLICATE: OFFICE COPY");
			window.print();	
		}
		$("#printDiv").show();
		$("#printOpt").val('all');
		//location.href = base_url+'call/manage_bill';
	}	
</script>