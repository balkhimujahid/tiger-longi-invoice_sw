<script type="text/javascript">
    
    //while invoice print
    function loadInvoice(bill_date,bill_no,billing_id,c_name,mobile,total_amount,vatAmt,net_amount, tcsAmt)
    {
        $("span#bill_date").text(bill_date);
        $("span#bill_no").text("#"+bill_no);
        $("span#c_name").text(c_name);
        $("span#mobile").text(mobile);
        $("span#total_amount").text(total_amount);
        $("span#vatAmt").text(vatAmt);
        $("span#net_amount").text(net_amount);
        $("span#tcsAmt").text(tcsAmt);
        
        var url = base_url+'call/print_bill/'+billing_id;
        $("a#print_btn").attr("href",url);
        
        //Call the test details from DB
        $("#product_loader").show();
        $.post(base_url + "call/getGstBillItems", {billing_id:billing_id}, function(data){
            if(data.status == 'ok')
            {
                $("#product_loader").hide();
                $("table#bill_tests tbody").html(data.content);
            }
            else{
                alert("Something went wrong, please try again later.")
            }
        },"json"); 
    }

    function SetDiscount(discount_amt)
    {
        var total_amount = parseFloat($("input#total_amount").val());        
        var net_amount = (total_amount - discount_amt).toFixed(2);
        $("input#net_amount").val(net_amount);
    }

    function SetDueAmount(paid_amount)
    {
        var net_amount = parseFloat($("input#net_amount").val());        
        var due_amount = (net_amount - paid_amount).toFixed(2);
        $("input#due_amount").val(due_amount);
    }

</script>
<style type="text/css">
    div.pt_details{
        float: left;
        width: 50%;
    }
    .billing_details span{
        float: right;
    }
    #product_loader{
        background-color: rgb(0,0,0);
        opacity: 0.8;
        position: relative;
        width: 100%;
        z-index: 999;
        color: #ffffff;
        text-align: center;
        display: none;
    }
</style>
<div class="page-content">
    <?php if(isset($_SESSION['msg']))
        {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }                      
    ?>
    <div id="alert"></div>
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Record TAble Start-->
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet box yellow-crusta">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="icon-settings"></i>Manage Bills
                    </div>
                    <div class="pull-right">
                        <a style="margin-top:3px" href="<?php echo base_url().'call/create_gstbill' ?>" class="btn default"><i class="icon-plus"></i> Create New Bill</a>
                    </div>
                </div>
                <div class="portlet-body">
                    <!--Search Form Start-->
                    <form method="get">
                        <div class="row form-group">
                            <div class="col-lg-12"><h5><b>SEARCH BILL</b></h5></div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label class="col-form-label">Consignee</label>
                                    <select name="cid" class="form-control select2_category">
                                        <option value="0">Select Consignee</option>
                                        <?php 
                                        if($clients->num_rows() > 0)
                                        {
                                            foreach($clients->result() as $crow)
                                            {
                                                $selected = '';
                                                if(isset($_GET['cid']) && $_GET['cid'] > 0){
                                                    if($_GET['cid'] == $crow->cid)
                                                        $selected = 'selected="selected"';
                                                }
                                        ?>
                                        <option <?php echo $selected ?> value="<?php echo $crow->cid ?>"><?php echo $crow->cname ?></option>
                                        <?php }} ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group ">
                                    <label class="col-form-label">From</label>
                                    <div class="input-icon">
                                        <input class="form-control date-picker" size="16" name="from" type="text" value="<?php if(isset($_GET['from']) && $_GET['from'] !='') echo $_GET['from'] ?>" autocomplete="off" data-date-format="dd-mm-yyyy"/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group ">
                                    <label class="col-form-label">To</label>
                                    <div class="input-icon">
                                        <input class="form-control date-picker" size="16" name="to" type="text" value="<?php if(isset($_GET['to']) && $_GET['to'] !='') echo $_GET['to'] ?>" autocomplete="off" data-date-format="dd-mm-yyyy"/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label class="col-form-label">Records to Show</label>
                                    <input type="text" class="form-control" value="<?php if(isset($_GET['recordsPerPage'])) echo $_GET['recordsPerPage']; else echo $record_limit ?>" name="recordsPerPage" autocomplete="off" id="recordsPerPage">
                                </div>
                            </div>

                            <div class="col-lg-1" style="padding: 0" >
                                <div class="form-group"  style="margin-top: 25px;">
                                    <button type="submit" name="submit" id="submit" class="btn  btn-primary"><i class="fa fa-search"></i></button>
                                    <a href="<?php echo base_url().'call/manage_gstbill' ?>" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Default"><i class="fa fa-undo"></i></a>
                                </div>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped table-bordered table-hover" id=""> <!--sample_6-->
                        <thead>
                            <tr>
                                <th class="hide"></th>
                                <th>S.No.</th>
                                <th>Bill No</th>
                                <th>Consignee Info</th>
                                <th>Billing Info</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($all_bills->num_rows() > 0)
                            {
                                $i = 1;                    
                                foreach ($all_bills->result() as $row)
                                {
                                    $bill_date = date("d-m-Y", $row->billDate);
                                    $total_amount = currencyIndianFormat($row->total_amount);
                                    $vatAmt = currencyIndianFormat($row->totalGst);
                                    $net_amount = currencyIndianFormat($row->net_amount);    
                                    $tcsAmt = currencyIndianFormat($row->tcsAmt);                            
                            ?>
                            <tr id="row_id_<?php echo $row->billing_id ?>" <?php if($row->billStatus == '0'){ ?> style="background:#cb5a5e;color:#fff" <?php } ?>>
                                <td class="hide"></td>
                                <td><?php echo $i ?></td>
                                <td><?php echo "#".$row->bill_no ?></td>
                                <td><?php echo $c_name = $row->cname; echo "<br><b>Ph: </b>". $row->cphone; ?> </td> 
                                <td>
                                    <?php 
                                        echo "<b>Total Amount:</b> ". $total_amount;
                                        echo "<br><b>TAX:</b> ".$vatAmt ;
                                        echo "<br><b>Net Amount:</b> ". $net_amount;
                                    ?>
                                </td>
                                <td><?php echo $bill_date ?></td>                     
                                <td>
                                    <div class="clearfix">
                                        <a onclick="loadInvoice('<?php echo $bill_date ?>','<?php echo $row->bill_no ?>','<?php echo $row->billing_id ?>','<?php echo $c_name ?>','<?php echo $row->cphone ?>','<?php echo $total_amount ?>','<?php echo $vatAmt ?>','<?php echo $net_amount ?>', '<?php echo $tcsAmt ?>',)" href="#myModal_Invoice" data-toggle="modal" title="Load Bill Detail" class="btn btn-icon-only purple">
                                            <i class="fa fa-info-circle"></i>
                                        </a>

                                        <?php if($row->billStatus == '1'){ ?>
                                        <a href="<?php echo base_url().'call/edit_gstbill/'.$row->billing_id ?>" title="Edit Full Bill" class="btn btn-icon-only blue" data-toggle="tooltip" data-placement="top">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <a href="<?php echo base_url().'call/print_gstbill/'.$row->billing_id ?>" title="Print Bill" class="btn btn-icon-only yellow" data-toggle="tooltip" data-placement="top">
                                            <i class="fa fa-print"></i>
                                        </a>

                                        <a href="<?php echo base_url().'call/export_gstbill/'.$row->billing_id ?>" title="Download JSON" class="btn btn-icon-only blue" data-toggle="tooltip" data-placement="top">
                                            <i class="fa fa-download"></i>
                                        </a>
                                        <?php } ?>

                                        <a onclick="setStatus('gst_billing','<?php echo $row->billing_id ?>','0');" style="<?php if($row->billStatus == '0'){ echo "display:none"; }?>" id="activate_<?php echo $row->billing_id ?>" href="javascript:;" data-toggle="tooltip" data-placement="top" title="Click to Cancel Bill" class="btn btn-icon-only green">
                                            <i class="icon-check"></i>
                                        </a>
                                        <a onclick="setStatus('gst_billing','<?php echo $row->billing_id ?>','1');"  style="<?php if($row->billStatus == '1'){ echo "display:none";}?>" id="deactivate_<?php echo $row->billing_id ?>" href="javascript:;" data-toggle="tooltip" data-placement="top" title="Click to Activate Bill" class="btn btn-icon-only yellow">
                                            <i class="fa fa-times"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                            <?php  $i++; }} ?>
                        </tbody>
                    </table>
                    <div class="clearfix"></div>

                    <!--Pagination Start-->
                    <div class="row">
                        <div class="col-lg-6">
                        </div>
                        <div class="col-lg-6">
                            <?php
                                if(isset($page_links))
                                    echo "<div class='ci-pagination pull-right'>".$page_links."</div><div class='clearfix'></div>";
                                echo $record_msg;
                            ?>  
                        </div>
                    </div>
                    <!--Pagination End-->

                </div>
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
        <!--Record TAble End-->

        <!-- bill edit modal start -->
        <div id="myModal_autocomplete" class="modal fade" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class='alert alert-success' style="display:none" id="bill_update_msg">
                            <i data-dismiss='alert' class='icon-remove close'></i>Bill Updated Successfully.
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                        <h4 class="modal-title" id="bill_no"></h4>
                    </div>
                    <div class="modal-body form">
                        <form method="post" id="edit_bill_form" class="form-horizontal form-row-seperated">
                            <input type="hidden" id="billing_id" name="billing_id"  >
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Total Amount</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                        <i class="fa fa-inr"></i>
                                        </span>
                                        <input type="text" disabled="" autocomplete="off"  id="total_amount" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Discount</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                        <i class="fa fa-inr"></i>
                                        </span>
                                        <input type="text" autocomplete="off" onkeyup="SetDiscount(this.value)" placeholder="Discount Amount" id="discount_amt" name="discount_amt" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Net Amount</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                        <i class="fa fa-inr"></i>
                                        </span>
                                        <input type="text" autocomplete="off" id="net_amount" name="net_amount" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Paid Amount</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                        <i class="fa fa-inr"></i>
                                        </span>
                                        <input type="text" autocomplete="off" onkeyup="SetDueAmount(this.value)" id="paid_amount" name="paid_amount" class="form-control"/>
                                        <input type="hidden" id="last_paid_amount">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Due Amount</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                        <i class="fa fa-inr"></i>
                                        </span>
                                        <input type="text" autocomplete="off"  id="due_amount" name="due_amount" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Remarks</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <textarea cols="100" id="remarks" name="remarks" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-check"></i> Save changes</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- bill edit modal end -->

        <!-- bill INvoice modal start -->
        <div id="myModal_Invoice" class="modal fade" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                        <p>
                            <span class="pull-left"><b>Date:</b> <span id="bill_date"></span></span>
                            <span class="pull-right"><b>Bill No:</b> <span id="bill_no"></span></span>
                        </p>
                    </div>
                    <div class="clearfix"></div>
                    <div class="" style="padding:0 15px 10px;float:left;width:100%" >
                        <p style="margin-top:10px">
                            <div class="pt_details"><b>Customer Name:</b> <span id="c_name"></span></div>                            
                            <div class="pt_details" style="text-align:right"><b>Mobile:</b> <span id="mobile"></span></div>
                        </p>
                    </div>
                    <div class="clearfix"></div>
                    
                    <div class="modal-body form">
                        <div class="col-md-12">
                            <table id="bill_tests" class="table table-striped table-bordered table-hover dataTable no-footer">
                                <thead>
                                    <tr>
                                        <th>PRODUCT NAME</th>
                                        <th>RATE</th>
                                        <th>QTY</th>
                                        <th>AMOUNT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                            <div id="product_loader">
                                <img src="<?php echo base_url();?>images/loading.gif"><span> Loading Products...</span>
                            </div>
                            
                        </div>
                        <div class="col-md-7">
                        </div>    
                        <div class="col-md-5 billing_details">
                            <p>
                                <b>Total Amount: </b><span id="total_amount"></span><br>
                                <b>TAX: </b><span id="vatAmt"></span><br>
                                <b>TCS: </b><span id="tcsAmt"></span><br>
                                <b>Net Amount: </b><span id="net_amount"></span><br>
                            </p>
                        </div>    

                        <div class="modal-footer">
                            <a id="print_btn" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- bill INvoice modal end -->
    </div>
    <!-- END PAGE CONTENT-->
</div>