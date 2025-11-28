// JavaScript Document

jQuery(document).ready(function(){
	/*ajax function calling */

 	$('[data-toggle="tooltip"]').tooltip(); 

 	//Call the Existing client details on create bill
 	$("#existingClient").change(function(){
 		var gname = $(this).val();
 		var parts = gname.split('_', 2);
		id = parts[1];
		var name = parts[0];
		
		var arr = Array();
		$(".loading").show();
		var url = base_url + "call/getCustomerInfo/" + id;
        $.getJSON(url, function (result) {
            $(".loading").hide();

            $.each(result, function (i, field) {
                $("input#gname").val(field.cname);
                $("input#mobile").val(field.cphone);
                $("input#gstin").val(field.ctin);
                $("input#address").val(field.cadd);
                $("input#cstate").val(field.cstate);
                $("input#cstateCode").val(field.cstateCode);
                $("input#newgname").attr("readonly","readonly");
                //REceiver INfo
                $("input#receiverName").val(field.cname);
                $("input#recMobile").val(field.cphone);
                $("input#recGstin").val(field.ctin);
                $("input#recAddress").val(field.cadd);
                $("input#recState").val(field.cstate);
                $("input#recStateCode").val(field.cstateCode);
            })
        });
		/*$.post(base_url + "call/getCustomerInfo", {cid:id}, function(data){
			$(".loading").hide();
			if(data.status == 'ok')
			{
				var result = data.content;
				arr = jQuery.makeArray( result );
				$("input#gname").val(arr[0]);
				$("input#mobile").val(arr[1]);
				$("input#tin").val(arr[2]);
				$("input#gstin").val(arr[2]);
				$("input#address").val(arr[3]);
				$("input#newgname").attr("readonly","readonly");
			}
			else{
				$("input#gname").val('');
				$("input#mobile").val('');
				$("input#tin").val('');
				$("input#gstin").val('');
				$("input#address").val('');
				$("input#newgname").removeAttr("readonly");
			}
		},"json");*/  
	    
	    return false;
	    console.clear();		
 	});

 	//Update the Enter Hits coutner
	/*$("body").on( "keypress", ".itemName", function(event) {			
		if(event.which == 13) 
		{
	        var lastValue = parseInt($("input#enterKeyHits").val());
	        if(lastValue < 15)
	        	$("input#enterKeyHits").val(lastValue+1);
	        else
	        {
	        	alert("Stop Now! Please don't add more Lines/Items in this bill due to Printing Restriction of Bill");
	        	return false;
	        }
	    }
	    if( event.keyCode == 8 )
	    {
	    	alert("back space");
	    	return false;
	    }
	});*/
 	

 	//Add the Row in table on billing page
	$("#addRowBtn").click(function(){
		var row = parseInt($("input#row").val());
		if(row<=11)
		{
			var tblRow = '<tr id="row_'+row+'" ><td><textarea name="pname[]" autocomplete="off" class="form-control itemName"></textarea></td><td><input type="text" name="batch[]" id="batch" autocomplete="off" class="form-control"></td><td><input type="text" name="qty[]" id="qty" autocomplete="off" class="form-control quantity"> <span class="qtyType activeQty" id="qtyKG">Kg</span><span id="qtyGram" class="qtyType">Gram</span><input type="hidden" id="qtyType" value="kg" name="qtyType[]"></td><td><input type="text" name="unit_price[]" id="unit_price" autocomplete="off" class="form-control unitPrice"></td><td><input type="text" name="amount[]" id="amount" autocomplete="off" class="form-control prodAmount"></td><td><a href="javascript:;" class="btn btn-icon-only red delete_billing_row" data-toggle="tooltip" data-placement="top" title="Remove Entry"><i class="fa fa-times"></i></a></td></tr>';
			$("table#orderTable").append(tblRow);	
			$("input#row").val(row+1);
		}
		else
			alert("Sorry! You can't add more items as per Bill Printing restriction");
		return false;
	});

	//Add the Row in table on GST billing page
	$("#addGstRowBtn").click(function(){
		var row = parseInt($("input#row").val());
		if(row<=11)
		{
			var tblRow = '<tr id="row_'+row+'" ><td><textarea name="pname[]" autocomplete="off" class="form-control itemName"></textarea></td><td><input type="text" name="hsn_code[]" id="hsn_code" autocomplete="off" class="form-control"></td><td><input type="text" name="batch[]" id="batch" autocomplete="off" class="form-control"></td><td><input type="text" name="qty[]" id="qty" autocomplete="off" class="form-control gstQuantity"> <span class="qtyType activeQty" id="qtyKG">Kg</span><span id="qtyGram" class="qtyType">Gram</span><input type="hidden" id="qtyType" value="kg" name="qtyType[]"></td><td><input type="text" name="unit_price[]" id="unit_price" autocomplete="off" class="form-control gstUnitPrice"></td><td><input type="text" name="amount[]" id="amount" autocomplete="off" class="form-control gstprodAmount"></td><td><a href="javascript:;" class="btn btn-icon-only red delete_gstbilling_row" data-toggle="tooltip" data-placement="top" title="Remove Entry"><i class="fa fa-times"></i></a></td></tr>';
			$("table#orderTable").append(tblRow);	
			$("input#row").val(row+1);
		}
		else
			alert("Sorry! You can't add more items as per Bill Printing restriction");
		return false;
	});

	//Select the Qty type on create bill
	$("body").on( "click", ".qtyType", function() {		
		var rowID = $(this).parent().parent().attr('id');
		var id = $(this).attr("id");
		$("#"+rowID+" td span.qtyType").removeClass('activeQty');
		if(id === 'qtyKG'){
			$("#"+rowID+" #qtyType").val('kg');
			$("#"+rowID+" #"+id).addClass("activeQty");
		}
		else{
			$("#"+rowID+" #qtyType").val('gram');
			$("#"+rowID+" #"+id).addClass("activeQty");
		}
		return false;
	});

	//Calculate the prodcut Rate with Qty & Rate
	$("body").on( "focusout", ".unitPrice", function() {			
		var rowID = $(this).parent().parent().attr('id');
		var qty = parseFloat($("#"+rowID+" #qty").val());
		var rate = parseFloat($(this).val());
		var qtyType = $("#"+rowID+" #qtyType").val();
		if(qtyType.toLowerCase() == 'gram')
			qty = qty/1000;

		if($.isNumeric(qty) && $.isNumeric(rate) && qty != '' && rate != '')
		{
			var amount = (qty*rate).toFixed(2);
			$("#"+rowID+" #amount").val(amount);
			
			//Calculate total and Net
			var total = 0;
			$('.prodAmount').each(function(){
				if($(this).val() != '' && $(this).val() > 0)
					total += parseFloat($(this).val());
			});

			//Calculating VAT if it is selected
			var vatAmt = 0;
			var vatRatio = parseFloat($("#vat").val());
			if($.isNumeric(vatRatio))
				vatAmt = (total/100)*vatRatio;	

			$("span#billTotal").text((total).toFixed(2));
			$("span#vatTotal").text((vatAmt).toFixed(2));
			$("span#netTotal").text((total+vatAmt).toFixed(2));
			$("input#total_amount").val(total);
			$("input#vatAmt").val(vatAmt);
			$("input#net_amount").val(total+vatAmt);
		}
		else{
			alert("Please enter Proper values in Quantity and Rate")
		}
	});

	//Calculate the prodcut Rate with Qty & Rate
	$("body").on( "keyup", ".quantity", function() {			
		var rowID = $(this).parent().parent().attr('id');
		var qty = parseFloat($(this).val());
		var rate = parseFloat($("#"+rowID+" #unit_price").val());
		var qtyType = $("#"+rowID+" #qtyType").val();
		if(qtyType.toLowerCase() == 'gram')
			qty = qty/1000;

		if($.isNumeric(qty) && $.isNumeric(rate) && qty != '' && rate != '')
		{
			var amount = (qty*rate).toFixed(2);
			$("#"+rowID+" #amount").val(amount);
			
			//Calculate total and Net
			var total = 0;
			$('.prodAmount').each(function(){
				if($(this).val() != '' && $(this).val() > 0)
					total += parseFloat($(this).val());
			});

			//Calculating VAT if it is selected
			var vatAmt = 0;
			var vatRatio = parseFloat($("#vat").val());
			if($.isNumeric(vatRatio))
				vatAmt = (total/100)*vatRatio;	

			$("span#billTotal").text((total).toFixed(2));
			$("span#vatTotal").text((vatAmt).toFixed(2));
			$("span#netTotal").text((total+vatAmt).toFixed(2));
			$("input#total_amount").val(total);
			$("input#vatAmt").val(vatAmt);
			$("input#net_amount").val(total+vatAmt);
		}
	});

	//Calculate the Total if changes in Amount of Product
	$("body").on( "keyup", ".prodAmount", function() {			
		var rowID = $(this).parent().parent().attr('id');
		var amount = parseFloat($(this).val());
		
		if(amount != '')
		{
			//Calculate total and Net
			var total = 0;
			$('.prodAmount').each(function(){
				if($(this).val() != '')
					total += parseFloat($(this).val());
			});

			//Calculating VAT if it is selected
			var vatAmt = 0;
			var vatRatio = parseFloat($("#vat").val());
			if($.isNumeric(vatRatio))
				vatAmt = (total/100)*vatRatio;	

			$("span#billTotal").text((total).toFixed(2));
			$("span#vatTotal").text((vatAmt).toFixed(2));
			$("span#netTotal").text((total+vatAmt).toFixed(2));
			$("input#total_amount").val(total);
			$("input#vatAmt").val(vatAmt);
			$("input#net_amount").val(total+vatAmt);
		}
	});

	// Delete the row of product which added on create bill
	$("body").on( "click", "a.delete_billing_row", function() {	
		
		var parent_id = $(this).parent().parent().attr('id');
		var row_amount = parseFloat($("#"+parent_id+" #amount").val());
		var billTotal = parseFloat($("span#billTotal").text());
		var netTotal = parseFloat($("span#netTotal").text());
		var vatTotal = parseFloat($("span#vatTotal").text());

		if($.isNumeric(row_amount) != '' && billTotal != '' && netTotal != '')
		{
			/*var resetTotalAmount = total_amount - row_amount;
			var resetNetAmount = net_amount - row_amount;

			$("span#billTotal").text((resetTotalAmount).toFixed(2));
			$("span#netTotal").text((resetNetAmount).toFixed(2));
			$("input#total_amount").val((resetTotalAmount).toFixed(2));
			$("input#net_amount").val((resetNetAmount).toFixed(2));*/

			//Calculating vat of this row
			var itemVat = 0;
			var vatRatio = parseFloat($("#vat").val());
			if($.isNumeric(vatRatio))
				itemVat = (row_amount/100)*vatRatio;	

			var av_total = billTotal - row_amount;
			var av_vat = vatTotal - itemVat;
			var av_nettotal = (netTotal) - (row_amount + itemVat);			
			
			$("span#billTotal").text((av_total).toFixed(2));
			$("span#netTotal").text((av_nettotal).toFixed(2));
			$("span#vatTotal").text((av_vat).toFixed(2));

			$("input#total_amount").val(av_total);
			$("input#net_amount").val(av_nettotal);
			$("input#vatAmt").val(av_vat);
		}
		$("#"+parent_id).remove();
		
		//Update the serial number which are higher then row number
		/*var DeletingRowNo = parent_id.substr(parent_id.indexOf("_") + 1)
		$('.serialNo').each(function(){
			var currentRow = parseFloat($(this).val());
			if(currentRow != '' && currentRow > 0)
			{
				if(currentRow > DeletingRowNo)
					$(this).val(currentRow-1);
			}
		});
		var rowCount = $('#orderTable tr').length;
		$("#row").val(rowCount);*/
	});

	//Update the consignee info on duplicate bill
    $("#copyBtn").click(function(e){
    	
    	var newName = $("input#newName").val();
    	var newMobile = $("input#newMobile").val();
    	var newTin = $("input#newTin").val();
    	var newAdd = $("input#newAdd").val();

    	$("span#cName").text(newName);
    	$("span#cMobile").text(newMobile);
    	$("span#cTin").text(newTin);
    	$("span#cAdd").text(newAdd);

    	$("#myModal_autocomplete").removeClass('in');
    });

    //Copy the Consignee Add to receiver add on create bill
    $("#copyAdd").click(function(e){
    	
    	var name = $("#gname").val();
    	if(name == '')
    		name = $("#newgname").val();
    	var mobile = $("#mobile").val();
    	var gstin = $("#gstin").val();
    	var address = $("#address").val();
    	var cstate = $("#cstate").val();
    	var cstateCode = $("#cstateCode").val();

    	if($(this). prop("checked") == true){
			$("#receiverName").val(name);
			$("#recMobile").val(mobile);
			$("#recGstin").val(gstin);
			$("#recAddress").val(address);
			$("#recState").val(cstate);
			$("#recStateCode").val(cstateCode);
		}
		else{
			$("#receiverName").val('');
			$("#recMobile").val('');
			$("#recGstin").val('');
			$("#recAddress").val('');
			$("#recState").val('');
			$("#recStateCode").val('');
		}
    })

    // Delete the row of product which added on create GST bill
	$("body").on( "click", "a.delete_gstbilling_row", function() {	
		
		var parent_id = $(this).parent().parent().attr('id');
		var row_amount = parseFloat($("#"+parent_id+" #amount").val());
		var billTotal = parseFloat($("span#billTotal").text());
		var otherTotal = parseFloat($("span#otherTotal").text());
		var netTotal = parseFloat($("span#netTotal").text());
		var vatTotal = parseFloat($("span#vatTotal").text());

		if($.isNumeric(row_amount) != '' && $.isNumeric(billTotal) && $.isNumeric(netTotal))
		{
			$("#"+parent_id).remove();	
			//Calculating all 3 GST if applied
			calculateGstBillTotal();

			/*var cgstAmt = 0;
			var cgst = parseFloat($("#cgst").val());
			if($.isNumeric(cgst))
				cgstAmt = (row_amount/100)*cgst;

			var sgstAmt = 0;
			var sgst = parseFloat($("#sgst").val());
			if($.isNumeric(sgst))
				sgstAmt = (row_amount/100)*sgst;

			var igstAmt = 0;
			var igst = parseFloat($("#igst").val());
			if($.isNumeric(igst))
				igstAmt = (row_amount/100)*igst;	

			var itemTotalGst = (cgstAmt+sgstAmt+igstAmt);

			var cgstTotal = parseFloat($("span#cgstTotal").text());
			var sgstTotal = parseFloat($("span#sgstTotal").text());
			var igstTotal = parseFloat($("span#igstTotal").text());
			
			var av_total = billTotal - row_amount;
			var av_vat = vatTotal - itemTotalGst;
			var av_nettotal = (netTotal) - (row_amount + itemTotalGst);
			var av_cgst = cgstTotal - cgstAmt;
			var av_sgst = sgstTotal - sgstAmt;
			var av_igst = igstTotal - igstAmt;
			
			$("span#cgstTotal").text((av_cgst).toFixed(2));
			$("span#sgstTotal").text((av_sgst).toFixed(2));
			$("span#igstTotal").text((av_igst).toFixed(2));
			$("span#billTotal").text((av_total).toFixed(2));
			$("span#netTotal").text((av_nettotal).toFixed(2));
			$("span#vatTotal").text((av_vat).toFixed(2));

			$("input#cgstAmt").val(av_cgst);
			$("input#sgstAmt").val(av_sgst);
			$("input#igstAmt").val(av_igst);
			$("input#total_amount").val(av_total);
			$("input#net_amount").val(av_nettotal);
			$("input#vatAmt").val(av_vat);*/
			
		}
	});

    //Calculate the prodcut Rate with Qty & Rate
	$("body").on( "focusout", "#gstItems .gstUnitPrice", function() {			
		var rowID = $(this).parent().parent().attr('id');
		var qty = parseFloat($("#"+rowID+" #qty").val());
		var rate = parseFloat($(this).val());
		var qtyType = $("#"+rowID+" #qtyType").val();
		if(qtyType.toLowerCase() == 'gram')
			qty = qty/1000;

		if($.isNumeric(qty) && $.isNumeric(rate) && qty != '' && rate != '')
		{
			var amount = (qty*rate).toFixed(2);
			$("#"+rowID+" #amount").val(amount);
			
			//Calculate total and Net
			calculateGstBillTotal();

		}
		else{
			alert("Please enter Proper values in Quantity and Rate")
		}
	});

	//Calculate the prodcut Rate with Qty & Rate
	$("body").on( "keyup", "#gstItems .gstQuantity", function() {			
		var rowID = $(this).parent().parent().attr('id');
		var qty = parseFloat($(this).val());
		var rate = parseFloat($("#"+rowID+" #unit_price").val());
		var qtyType = $("#"+rowID+" #qtyType").val();
		if(qtyType.toLowerCase() == 'gram')
			qty = qty/1000;

		if($.isNumeric(qty) && $.isNumeric(rate) && qty != '' && rate != '')
		{
			var amount = (qty*rate).toFixed(2);
			$("#"+rowID+" #amount").val(amount);
			
			//Calculate total and Net
			calculateGstBillTotal();
		}
	});

	//Calculate the Total if changes in Amount of Product
	$("body").on( "keyup", "#gstItems .gstprodAmount", function() {			
		var rowID = $(this).parent().parent().attr('id');
		var amount = parseFloat($(this).val());

		if(amount != '')
		{
			//Calculate the Rate in case rate is not given
			var qty = parseFloat($("#"+rowID+" #qty").val());
			if(qty > 0){
				var rate = amount/qty;
				$("#"+rowID+" #unit_price").val(rate.toFixed(2));
			}
			
			calculateGstBillTotal();
		}
	});
	
});	

//Doing Totaling
function calculateGstBillTotal(){
	var total = 0;
	$('.gstprodAmount').each(function(){
		if($(this).val() != '' && $(this).val() > 0)
			total += parseFloat($(this).val());
	});
	var otherTotal = parseFloat($("#otherTotal").text()); 
	total = total + otherTotal;

	//Calculating all 3 GST if applied
	var cgstAmt = 0;
	var cgst = parseFloat($("#cgst").val());
	if($.isNumeric(cgst))
		cgstAmt = (total/100)*cgst;

	var sgstAmt = 0;
	var sgst = parseFloat($("#sgst").val());
	if($.isNumeric(sgst))
		sgstAmt = (total/100)*sgst;

	var igstAmt = 0;
	var igst = parseFloat($("#igst").val());
	if($.isNumeric(igst))
		igstAmt = (total/100)*igst;	

	var totalGst = (cgstAmt+sgstAmt+igstAmt);

	$("span#cgstTotal").text((cgstAmt).toFixed(2));
	$("span#sgstTotal").text((sgstAmt).toFixed(2));
	$("span#igstTotal").text((igstAmt).toFixed(2));
	$("span#billTotal").text((total-otherTotal).toFixed(2));
	$("span#vatTotal").text((totalGst).toFixed(2));
	$("span#netTotal").text(((total-otherTotal)+totalGst+otherTotal).toFixed(2));

	$("input#cgstAmt").val(cgstAmt);
	$("input#sgstAmt").val(sgstAmt);
	$("input#igstAmt").val(igstAmt);
	$("input#total_amount").val(total-otherTotal);
	$("input#vatAmt").val(totalGst);
	$("input#net_amount").val((total-otherTotal)+totalGst+otherTotal);
}




$(window).load(function(){
  setTimeout(function(){ $('.notify').fadeOut() }, 3000);
  $("#cancel").hide();
});

setInterval(function(){ $('.alert').addClass("hide").removeClass("show") }, 20000);

//Update the Enter Hits coutner
function checkEnterHits(evt)
{
	var lastValue = parseInt($("input#enterKeyHits").val());
	if(evt.which == 13) 
	{
        if(lastValue < 15)
        	$("input#enterKeyHits").val(lastValue+1);
        else
        {
        	alert("Stop Now! Please don't add more Lines/Items in this bill due to Printing Restriction of Bill");
        	return false;
        }
    }
    /*if( evt.keyCode == 8 )
    {
    	$("input#enterKeyHits").val(lastValue-1);
    }*/
}


//Update Total after seletion of VAT
function setVat(vat)
{
    var total_amount = parseFloat($("#billTotal").text());
    var vatAmt = (total_amount/100)*vat;
    $("#netTotal").text((total_amount + vatAmt).toFixed(2));
    $("#net_amount").val((total_amount + vatAmt));

    $("#vatTotal").text((vatAmt).toFixed(2));
    $("#vatAmt").val(vatAmt);
}

//Update Total after seletion of GST
function setGst(vat,type)
{
	if($.isNumeric(vat))
	{
		var cgstTotal = parseFloat($("#cgstTotal").text());
		var sgstTotal = parseFloat($("#sgstTotal").text());
		var igstTotal = parseFloat($("#igstTotal").text());		    
	    if(type == 'cgst')
	    {
		    var otherTotal = parseFloat($("#otherTotal").text());
		    var total_amount = parseFloat($("#billTotal").text());
		    var vatAmt = ((total_amount+otherTotal)/100)*vat;

		    var net_amount = total_amount+otherTotal+vatAmt+sgstTotal+igstTotal;
		    $("#netTotal").text((net_amount).toFixed(2));
		    $("#net_amount").val((net_amount));

		    var vatTotal = vatAmt+sgstTotal+igstTotal;
		    $("#vatTotal").text((vatTotal).toFixed(2));
		    $("#cgstTotal").text((vatAmt).toFixed(2));
		    $("#cgstAmt").val(vatAmt);
		}
		else if(type == 'sgst')
	    {
		    var otherTotal = parseFloat($("#otherTotal").text());
		    var total_amount = parseFloat($("#billTotal").text());
		    var vatAmt = ((total_amount+otherTotal)/100)*vat;

		    var net_amount = total_amount+otherTotal+vatAmt+cgstTotal+igstTotal;
		    $("#netTotal").text((net_amount).toFixed(2));
		    $("#net_amount").val((net_amount));

		    var vatTotal = vatAmt+cgstTotal+igstTotal;
		    $("#vatTotal").text((vatTotal).toFixed(2));
		    $("#sgstTotal").text((vatAmt).toFixed(2));
		    $("#sgstAmt").val(vatAmt);
		}
		else if(type == 'igst')
	    {
		    var otherTotal = parseFloat($("#otherTotal").text());
		    var total_amount = parseFloat($("#billTotal").text());
		    var vatAmt = ((total_amount+otherTotal)/100)*vat;

		    var net_amount = total_amount+otherTotal+vatAmt+cgstTotal+sgstTotal;
		    $("#netTotal").text((net_amount).toFixed(2));
		    $("#net_amount").val((net_amount));

		    var vatTotal = vatAmt+cgstTotal+sgstTotal;
		    $("#vatTotal").text((vatTotal).toFixed(2));
		    $("#igstTotal").text((vatAmt).toFixed(2));
		    $("#igstAmt").val(vatAmt);
		}
		else if(type == 'tcs')
	    {
		    var otherTotal = parseFloat($("#otherTotal").text());
		    var total_amount = parseFloat($("#billTotal").text());
		    var vatAmt = ((total_amount+otherTotal)/100)*vat;

		    var net_amount = total_amount+otherTotal+cgstTotal+sgstTotal+igstTotal;
		    
		    //Calculate TCS amount
		    var tcsAmt = (net_amount / 100) * vat;

		    net_amount = total_amount+otherTotal+cgstTotal+sgstTotal+igstTotal+tcsAmt;
		    $("#netTotal").text((net_amount).toFixed(2));
		    $("#net_amount").val((net_amount));

		    $("#tcsTotal").text((tcsAmt).toFixed(2));
		    //$("#tcsTotal2").text((tcsAmt).toFixed(2));
		    $("#tcsAmt").val(tcsAmt);
		}
	}
}
function setOtherCharges(amount){
	amount = parseFloat(amount);
	$("#otherTotal").text((amount).toFixed(2));
	//Calculate total and TAX
	calculateGstBillTotal();
}

function setTcsCharges(amount){
	amount = parseFloat(amount);
	$("#otherTotal").text((amount).toFixed(2));
	//Calculate total and TAX
	calculateGstBillTotal();
}

//Status Function
function setStatus(table,id,status){
	$(".loading").show();
		$.post(base_url + "status",  { table : table, id : id, status : status }, function(data){					
		$(".loading").hide();
		//alert(data);
		if(data=='true')
		{
			$('#alert').addClass("alert alert-success show").removeClass("alert-error hide");
			$('#alert').html('<h4><i class="icon-ok-sign"></i>Success!</h4><p>Status has been changed sucessfully</p>');	
			setTimeout(function(){ location.reload() }, 1000);
			/*if(status == "Y" || status == "1")
			{
				$("#activate_"+id).hide();
				$("#deactivate_"+id).show();				
			}
			else
			{
				$("#activate_"+id).show();
				$("#deactivate_"+id).hide();				
			}*/	
		}
		else
		{
			$('#alert').addClass("alert alert-error show").removeClass("alert-success hide");
			$('#alert').html('<h4><i class="fa fa-times"></i>Error!</h4><p>Status is not changed</p>');			
		}
		console.clear();
	});//End post functioon
	return false;
}

//Delete  Function
function delete_record(table,id){
	
	var con=confirm("Do you want to delete this record ?");
	if(con == true)
	{
		$(".loading").show();
		$.post(base_url + "delete",  { table : table, id : id }, function(data){					
		$(".loading").hide();
			//alert(data);
			if(data=='exist')
			{
				$('#alert').addClass("alert alert-warning show").removeClass("alert-success alert-danger hide");
				$('#alert').html('<strong>Warning!</strong> This record is used with some other Record. You can not delete it');
			}
			else if(data=='true')
			{
				$('#alert').addClass("alert alert-success show").removeClass("alert-warning alert-danger hide");
				$('#alert').html('<strong>Success!</strong> Record is deleted successfully.');
				$("tr#row_id_"+id).remove();

				if(table == 'backup') //If remove entry of backup			
					location.reload();
			}
			else
			{
				$('#alert').addClass("alert alert-danger show").removeClass("alert-success alert-warning hide");
				$('#alert').html('<strong>Error!</strong> Record is not deleted. There might be an error.');
			}
			console.clear();
		});//End post functioon
	}
	return false;
}

//Delete Function for billing row
function delete_bill_row(table,id,prodTotalAmt){
	
	var con=confirm("Do you want to delete this record ?");
	if(con == true)
	{
		$(".loading").show();
		$.post(base_url + "delete",  { table : table, id : id }, function(data){					
		$(".loading").hide();
			if(data=='true')
			{
				//Calculating vat of this row
				prodTotalAmt = parseFloat(prodTotalAmt);
				var itemVat = 0;
				var vatRatio = parseFloat($("#vat").val());
				if($.isNumeric(vatRatio))
					itemVat = (prodTotalAmt/100)*vatRatio;	

				var billTotal = parseFloat($("span#billTotal").text());
				var netTotal = parseFloat($("span#netTotal").text());
				var vatTotal = parseFloat($("span#vatTotal").text());
				
				var av_total = billTotal - prodTotalAmt;
				var av_vat = vatTotal - itemVat;
				var av_nettotal = (netTotal) - (prodTotalAmt + itemVat);
				
				
				$("span#billTotal").text((av_total).toFixed(2));
				$("span#netTotal").text((av_nettotal).toFixed(2));
				$("span#vatTotal").text((av_vat).toFixed(2));

				$("input#total_amount").val(av_total);
				$("input#net_amount").val(av_nettotal);
				$("input#vatAmt").val(av_vat);
				$("tr#row_id_"+id).remove();
				$("#cancelBtn").hide();
			}
			else
			{
				alert("Something went wrong, plese try again later.");
			}
			console.clear();
		});//End post functioon
	}
	return false;
}

//Delete Function for GST billing row
function delete_gstbill_row(table,id,prodTotalAmt){
	
	var con=confirm("Do you want to delete this record ?");
	if(con == true)
	{
		$(".loading").show();
		$.post(base_url + "delete",  { table : table, id : id }, function(data){					
		$(".loading").hide();
			if(data=='true')
			{
				//Calculating vat of this row
				prodTotalAmt = parseFloat(prodTotalAmt);
				//Calculating all 3 GST if applied
				var cgstAmt = 0;
				var cgst = parseFloat($("#cgst").val());
				if($.isNumeric(cgst))
					cgstAmt = (prodTotalAmt/100)*cgst;

				var sgstAmt = 0;
				var sgst = parseFloat($("#sgst").val());
				if($.isNumeric(sgst))
					sgstAmt = (prodTotalAmt/100)*sgst;

				var igstAmt = 0;
				var igst = parseFloat($("#igst").val());
				if($.isNumeric(igst))
					igstAmt = (prodTotalAmt/100)*igst;	

				var itemTotalGst = (cgstAmt+sgstAmt+igstAmt);

				var billTotal = parseFloat($("span#billTotal").text());
				var netTotal = parseFloat($("span#netTotal").text());
				var vatTotal = parseFloat($("span#vatTotal").text());
				var cgstTotal = parseFloat($("span#cgstTotal").text());
				var sgstTotal = parseFloat($("span#sgstTotal").text());
				var igstTotal = parseFloat($("span#igstTotal").text());
				
				var av_total = billTotal - prodTotalAmt;
				var av_vat = vatTotal - itemTotalGst;
				var av_nettotal = (netTotal) - (prodTotalAmt + itemTotalGst);
				var av_cgst = cgstTotal - cgstAmt;
				var av_sgst = sgstTotal - sgstAmt;
				var av_igst = igstTotal - igstAmt;
				
				$("span#cgstTotal").text((av_cgst).toFixed(2));
				$("span#sgstTotal").text((av_sgst).toFixed(2));
				$("span#igstTotal").text((av_igst).toFixed(2));
				$("span#billTotal").text((av_total).toFixed(2));
				$("span#netTotal").text((av_nettotal).toFixed(2));
				$("span#vatTotal").text((av_vat).toFixed(2));

				$("input#cgstAmt").val(av_cgst);
				$("input#sgstAmt").val(av_sgst);
				$("input#igstAmt").val(av_igst);
				$("input#total_amount").val(av_total);
				$("input#net_amount").val(av_nettotal);
				$("input#vatAmt").val(av_vat);
				$("tr#row_id_"+id).remove();
				$("#cancelBtn").hide();
			}
			else
			{
				alert("Something went wrong, plese try again later.");
			}
			console.clear();
		});//End post functioon
	}
	return false;
}







