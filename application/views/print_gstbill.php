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
		$extraRaws = 0;
		if($bill->num_rows() > 0)
		{
			$row = $bill->row();
			$bill_date = date("d F Y", $row->billDate);
			$bill_no = $row->bill_no;
			
			if(strlen($bill_no) == 1)
				$bill_no = '000'.$bill_no;
			else if(strlen($bill_no) == 2)
				$bill_no = '00'.$bill_no;
			else if(strlen($bill_no) == 3)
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
						<img src="<?php echo base_url() ?>images/ganeshji.png" class="img-responsive ganeshJi"/>
						<p>
							 <strong>LONGI INDUSTRIES</strong>
							 <span class="muted">Mfg. of Tiger Longi Mirch Powder - Pickle - Spices</span>
						</p>
						<center style="font-size: 12px" >
							<b>Unit-1:</b> G1-83, Karni Industrial Area, Pugal Road, Bikaner - 334001 (Raj) India<br>
							<b>Unit-2:</b> H1-226-E, Karni Industrial Area, Pugal Road, Bikaner - 334001 (Raj) India<br>
							<b>Customer Care:</b> 0151-2253753 | <b>Tel:</b> 0151-2253695 | <b>Mob:</b> +91 9929093297, 9928093498<br>
							<b>Email:</b> info@tigerlongi.com | <b>Web:</b> www.tigerlongi.com
						</center>
						<img src="<?php echo base_url() ?>images/logo.png" class="img-responsive tigerLogo" alt="Longi Industries"/>
					</div>
					<div class="clearfix"></div> <!--<br>-->
					
					<div class="col-xs-2 certNumbers">
						<b>PAN NO:</b> AACFL2159B
					</div>
					<div class="col-xs-2 certNumbers">
						<b>IEC:</b> AACFL2159B
					</div>
					<div class="col-xs-2 certNumbers">
						<center><b>GSTIN NO:</b> 08AACFL2159B1ZP</center>
					</div>
					<div class="col-xs-2 certNumbers">
						<b>FSSAI LIC. NO:</b> 10014013000733
					</div>
					<div class="col-xs-2 certNumbers">
						<b>TAN NO:</b> JDHL00758C
					</div>

				</div>

				<div class="billBody">
					<div class="row topHeading">
						<div class="col-xs-12">
							<h1 style="font-size:16px"><?php echo $heading ?></h1>
							<strong id="invoiceType">ORIGINAL : BUYER COPY</strong> 
						</div>
					</div>
					<!--First Raw STart-->
					<div class="row firstRow">
						<div class="col-xs-6">
							<ul class="list-unstyled">							
								<!--<li><strong>Revrce Charge:</strong> <span><?php echo $row->reverseCharges ?></span> </li>-->
								<li><strong>Invoice No: </strong> <span> <?php if(isset($bill_no_text)) echo $bill_no_text.' - ' ?> LI / <?php echo $row->billSession.'/'. $bill_no ?></span> </li>
								<li><b>Invoice Date: </b> <span><?php echo $bill_date ?></span> </li>
								<li>
									<strong>State:</strong> <span>Rajasthan</span>
									<span class="stateCode"><b>State Code </b>08</span>
								</li>
								<li>&nbsp; </li>							
							</ul>
						</div>
						<div class="col-xs-6">
							<ul class="list-unstyled">
								<li><strong>Transportation Mode :</strong> <span><?php echo $row->dispathThrough ?></span></li>
								<li><strong>Vehical No:</strong> <?php echo $row->vehicleNo ?></li>
								<li><strong>Date of Supply:</strong> <?php if($row->dispatchDate != 0){ echo date("d M, Y", $row->dispatchDate);}  ?></li>	
								<li><strong>Place of Supply:</strong> <?php echo $row->recState ?></li>						
							</ul>
						</div>
					</div>
					<!--First Raw End-->

					<!--
					<div class="row secondRow">
						<div class="col-xs-6">
							<h2>E-Invoice Info</h2>
							<ul class="list-unstyled">							
								<li><strong>Supply Type Code:</strong> <span id="cName"><?php echo $row->supply_type_code ?></span></li>
								<li><strong>IGST on Intra:</strong> <span id="cAdd"><?php echo $row->igst_on_intra ?></span></li>
								<li><b>Document Type: </b> <span id="cMobile"><?php echo $row->document_type ?></span> </li>
								<li><b>Document Number: </b> <span id=""><?php echo $row->document_no ?></span> </li>
								<li><b>Document Date: </b> <span id=""><?php echo $row->document_date ?></span> </li>
																	
							</ul>
						</div>
					</div>
					-->

					<!--Second Raw STart-->
					<div class="row secondRow">
						<div class="col-xs-6">
							<h2>Details of the Receiver | Billed to:</h2>
							<ul class="list-unstyled">							
								<li><strong>Name:</strong> <span id="cName"><?php echo $row->cname ?></span></li>
								<li><strong>Address:</strong> <span id="cAdd"><?php echo $row->cadd ?></span></li>
								<li><b>Phone: </b> <span id="cMobile"><?php echo $row->cphone ?></span> </li>
								<li><b>GSTIN: </b> <span id=""><?php echo $row->ctin ?></span> </li>
								<li><b>POS: </b> <span id=""><?php echo $row->pos ?></span> </li>
								<li>
									<b>State: </b> <span id=""><?php echo $row->cstate ?></span>
									<span class="stateCode"><b>State Code </b> <?php echo $row->cstateCode ?></span>
								</li>											
							</ul>
						</div>
						<div class="col-xs-6">
							<h2>Details of the Consignee | Shipped to:</h2>
							<ul class="list-unstyled">
								<li><strong>Name:</strong> <span><?php echo $row->receiverName ?></span></li>
								<li><strong>Address:</strong> <span><?php echo $row->recAddress ?></span></li>
								<li><b>Phone: </b> <span><?php echo $row->recMobile ?></span> </li>
								<li><b>GSTIN: </b> <span><?php echo $row->recGstin ?></span> </li>
								<li><b>POS: </b> <span><?php echo $row->recPos ?></span> </li>
								<li>
									<b>State: </b> <span id=""><?php echo $row->recState ?></span>
									<span class="stateCode"><b>State Code </b> <?php echo $row->recStateCode ?></span>
								</li>							
							</ul>
						</div>
					</div>
					<!--Second Raw End-->

					<!--Third Raw STart-->
					<div class="row thirdRow">
						<div class="col-xs-6">
							<ul class="list-unstyled">
								<li><strong>P.O No:</strong> <span><?php echo $row->pono ?></span></li>
							</ul>
						</div>
						<div class="col-xs-6">
							<ul class="list-unstyled">
								<li><strong>Way Bill No:</strong> <span><?php echo $row->way_billno ?></span></li>
							</ul>
						</div>
					</div>
					<!--Third Raw End-->

					<!--Items Raw start-->
					<div class="row" style="margin-top: 10px;padding:0 3px" >
						<div class="col-xs-12">
							<table class="table table-striped table-bordered table-hover">
							<thead>
							<tr>
								<th rowspan="2" style="width:60px">Sr No.</th>
								<th rowspan="2">Description</th>
								<th rowspan="2">HSN/SAC Code</th>
								<th rowspan="2">Batch No</th>
								<th rowspan="2">Qty</th>
								<th rowspan="2" class="align-right">Rate</th>
								<th rowspan="2" class="align-right">Amount</th>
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
											$text = explode("\n", $brow->pname);
											echo "<p>" . implode("</p><p>", array_values($text)) 
										?>
									</td>
									<td><?php echo $brow->hsn_code ?></td>
									<td><?php echo $brow->batch ?></td>
									<td><?php echo $brow->qty.' '. ucfirst($brow->qtyType) ?></td>
									<td class="align-right"><?php echo currencyIndianFormat($brow->unit_price) ?></td>
									<td class="align-right"><?php echo currencyIndianFormat($brow->amount) ?></td>
								</tr>
								<?php $i++; }} ?>
								<?php for($c=$bill_prod->num_rows()+1; $c<=$extraRaws; $c++){ ?>
								<tr>
									<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
								</tr>
								<?php } ?>
							</tbody>
							</table>
						</div>
					</div>
					<!--Items Raw End-->

					<div class="row totalListing">
						<div class="col-xs-8" style="padding-left: 5px;margin-top: 10px" >
							<div class="col-xs-12 bankRupeesWords">
								<p><b>Rupees in Words: </b> <?php echo convertAmtToWords($row->net_amount) ?></p>
								<center>
									<h4 style="margin: 3px 0" ><b>Bank Details</b></h4> 
									<b>STATE BANK OF INDIA A/C No: 61020616261 IFSC: SBIN0031312</b><Br><Br>
									<!--<b>ICICI BANK LTD A/C No: 023405002179 IFSC: ICIC0000234</b>-->
								</center>
							</div>
						</div>

						<div class="col-xs-4" style="text-align: right; padding-right: 5px;padding-left: 0 ">
							<ul class="list-unstyled">							
								<li><b>Total: </b> <i class="fa fa-inr"></i><span><?php echo currencyIndianFormat( $row->total_amount)?></span></li>
								<li><b>Other Charges: </b> <i class="fa fa-inr"></i><span><?php echo currencyIndianFormat($row->other_charges)?></span></li>
								<li><b>CGST (<?php echo $row->cgst ?>%) : </b> <i class="fa fa-inr"></i><span><?php echo currencyIndianFormat($row->cgstAmt) ?><span></li>
								<li><b>SGST (<?php echo $row->sgst ?>%) : </b> <i class="fa fa-inr"></i><span> <?php echo currencyIndianFormat($row->sgstAmt) ?></span></li>
								<li><b>IGST (<?php echo $row->igst ?>%) :</b><i class="fa fa-inr"></i><span><?php echo currencyIndianFormat($row->igstAmt) ?></li>
								<li><b>Total GST: </b><i class="fa fa-inr"></i> <span><?php echo currencyIndianFormat($row->totalGst) ?></span></li>

								<li><b>Total Amt Inc. GST: </b><i class="fa fa-inr"></i> <span><?php echo currencyIndianFormat($row->total_amount + $row->other_charges + $row->totalGst) ?></span></li>

								<li><b>TCS (<?php echo $row->tcs ?>%): </b><i class="fa fa-inr"></i> <span><?php echo currencyIndianFormat($row->tcsAmt) ?></span></li>

								<li><b>Grand Total: </b><i class="fa fa-inr"></i><span><?php echo currencyIndianFormat($row->net_amount) ?></span></li>
							</ul>
						</div>
					</div>

					<!--Amount Raw STart-->
					<!--<div class="row AmountRow">
						<div class="col-xs-2" style="width: 23%">
							<p><b>Total Amount Before Tax</b><br><span><?php echo currencyIndianFormat($row->total_amount) ?></span></p>
						</div>
						<div class="col-xs-2" style="width: 14%">
							<p><b>CGST Amount</b><br><span><?php echo currencyIndianFormat($row->cgstAmt) ?></span></p>
						</div>
						<div class="col-xs-2" style="width: 14%">
							<p><b>SGST Amount</b><br><span><?php echo currencyIndianFormat($row->sgstAmt) ?></span></p>
						</div>
						<div class="col-xs-2" style="width: 14%">
							<p><b>IGST Amount</b><br><span><?php echo currencyIndianFormat($row->igstAmt) ?></span></p>
						</div>
						<div class="col-xs-2" style="width: 15%">
							<p><b>Tax Amount GST</b><br><span><?php echo currencyIndianFormat($row->totalGst) ?></span></p>
						</div>
						<div class="col-xs-2" style="width: 20%">
							<p><b>Total Amount After Tax</b><br><span><?php echo currencyIndianFormat($row->net_amount) ?></span></p>
						</div>
					</div>

					<div class="row amountInWords">
						<div class="col-xs-12">
							<center><b>Rupees in Words: </b> <?php echo convertAmtToWords($row->net_amount) ?></center>
						</div>
					</div>					
					<div class="row bankInfo">
						<div class="col-xs-12">
							<center>
								<h4 style="margin: 3px 0" ><b>Bank Details</b></h4> 
								<b>STATE BANK OF INDIA A/C No: 61020616261 IFSC: SBIN0031312</b><Br>
								<b>ICICI BANK LTD A/C No: 023405002179 IFSC: ICIC0000234</b>
							</center>
						</div>
					</div>-->
					

					<!--T&C and Company Info start-->
					<div class="row signRow">
						<div class="col-xs-6 terms" style="padding-left: 5px; padding-bottom:5px; border-right: 1px solid #222" >
							<p><b>T&C : E. & O.E</b></p>
							<ul class="list-unstyled">
								<li>24% Interest will be charged on the payment of the bill after 7 days.</li>
								<li>Goods once sold will not be taken back.</li>
								<li>Cheque return service charge shall be 500/- Per Cheque.</li>
								<li>Subject to Bikaner Jurisdiction only.</li>
								<li>E. & O. E.</li>
							</ul>
						</div>
						<div class="col-xs-6 stampBox">
							<center>
								<small>I/We hereby certify that food/foods mentioned in this invoice is/are warranted to be of the nature and quality which it/these purports/purported to be.<!--Certified that the particulars given are true and correct--></small><br>

								For <b>LONGI INDUSTRIES</b><br> 
								<small style="margin-top:30px;width:100%;float:left" >(AUTHORISED SIGNATORY)</small>
							</center>
						</div>
					</div>
					<!--T&C and Company Info end-->
				</div>
				<?php if(!empty($row->declaration)){ ?>
				<p><b>Declaration: </b><?php echo $row->declaration ?></p>
				<?php } ?>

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
						<a class="btn btn-lg yellow-crusta hidden-print margin-bottom-5" onclick="printBill()">
							Print <i class="fa fa-print"></i>
						</a>
						<?php
							if(isset($bill_no_text))
								$url = base_url().'call/manage_performa';
							else
								$url = base_url().'call/manage_gstbill';
						?>
						<a href="<?php echo $url ?>" class="btn btn-lg red hidden-print margin-bottom-5">
							All Bills <i class="fa fa-inr"></i>
						</a>
					</div>
				</div>
				<!--Print option End-->
			</div>
		</div>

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