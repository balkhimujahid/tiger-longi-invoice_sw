<script type="text/javascript">
    function SetDiscount(discount_amt)
    {
        var total_amount = parseFloat($("#billTotal").text());
        $("#discountAmount").text(discount_amt);
        $("#netTotal").text((total_amount - discount_amt).toFixed(2));
        $("#net_amount").val((total_amount - discount_amt));
    }
    
    function SetDueAmount(paid_amount)
    {
        var net_amount = parseFloat($("#netTotal").text());
        $("#due_amount").val((net_amount - paid_amount));
    }
</script>

<style type="text/css">
    .form-group.form-md-line-input, .form-group.form-md-line-input > .input-icon .form-control{
        width: 100% !important;
    }
</style>

<?php 

if($bill_details->num_rows() > 0)
{
    $brow = $bill_details->row();
    $billing_id = $brow->billing_id;
?>
<div class="page-content">
    <?php if(isset($_SESSION['msg']))
        {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }                      
    ?>
    <!-- BEGIN PAGE HEAD -->
    <div class="page-head">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h1>Update Bill</h1>
        </div>
        <div class="page-title pull-right">
            <h1>Bill No <small><?php echo $brow->bill_no ?></small></h1>
        </div>
        <!-- END PAGE TITLE -->
    </div>
    <!-- END PAGE HEAD -->
   
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Form Start-->
        <div class="col-md-12">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-green">
                        <i class="icon-pencil font-green"></i>
                        <span class="caption-subject bold uppercase">Update Billing Info</span>
                    </div>

                    <div class="caption font-yellow pull-right">
                        <i class="icon-info font-yellow"></i>
                        <span class="caption-subject bold">Please click on SUBMIT after making any changes in the bill</span>
                    </div>
                
                </div>

                
                <div class="portlet-body form">
                    <form method="post" action="<?php echo base_url() ?>call/create_bill" class="form-inline margin-bottom-40" role="form">
                        <input type="hidden" name="bill_no" value="<?php echo $brow->bill_no ?>">
                        <!--BAsic INfo STart -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" required value="<?php echo $brow->gname ?>" autocomplete="off" name="gname" class="form-control" placeholder="Customer Name">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Customer Full Name...</span>
                                        <i class="icon-user"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="mobile" autocomplete="off" value="<?php echo $brow->mobile ?>"  maxlength="10" class="form-control" placeholder="Mobile Number">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Customer Mobile No...</span>
                                        <i class="fa fa-mobile"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="address" autocomplete="off" value="<?php echo $brow->address ?>" class="form-control" placeholder="Address">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Customer Address...</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="clearfix"></div><br><br>
                            <div class="col-md-3">
                                <div class="form-group" style="width:100%">
                                    <select class="form-control select2_category" id="product_id" data-placeholder="Choose a Product" style="width:100%">
                                        <option value="">Select Product</option> 
                                        <?php
                                            if($products->num_rows() > 0)
                                            {
                                                foreach ($products->result() as $prow) 
                                                {
                                        ?>
                                            <option value="<?php echo $prow->pid ?>"><?php echo ucfirst($prow->pname); ?></option>
                                        <?php }} ?>                              
                                    </select>                                
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" id="unit_price" autocomplete="off" class="form-control" placeholder="Unit Price">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Unit Price...</span>
                                        <i class="fa fa-inr"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input form-md-floating-label">
                                    <div class="input-group left-addon right-addon" style="padding-top:0" >
                                        <input type="text" class="form-control" autocomplete="off"  placeholder="Weight" id="weight">
                                        <span class="input-group-addon">Gram(s)</span>
                                        <label for="form_control_1"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group form-md-line-input has-info">    
                                    <input type="text" id="qty" class="form-control" autocomplete="off" placeholder="Qty">
                                    <div class="form-control-focus"></div>
                                    <span class="help-block">Quantity...</span>                                
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">    
                                    <input type="text" id="labour_cost" class="form-control" autocomplete="off" placeholder="Labour Cost">
                                    <div class="form-control-focus"></div>
                                    <span class="help-block">Labour Cost...</span>                                
                                </div>
                            </div>
                            <div class="col-md-2" style="padding-left:50px" >
                                <button id="addProductBtn" type="button" class="btn green"><i class="icon-plus"></i> Add</button>
                            </div>
                        </div>
                        <!--BAsic INfo End-->

                        <!--Table STart --><br>
                        <div class="row" style="margin-bottom:30px; padding:10px 18px">
                            <table id="orderTable" class="table table-striped table-bordered table-hover">
                                <?php
                                    if($bill_details->num_rows() > 0) //In case of Edit Bill
                                    {
                                        echo '<input type="hidden" value="'.($bill_details->num_rows()+1).'" id="row">';
                                        echo '<input type="hidden" value="'.$billing_id.'" name="billing_id">';     
                                    }
                                    else {
                                ?>
                                    <input type="hidden" value="1" id="row">
                                <?php } ?>
                                <tr>
                                    <th>Product Name</th>  
                                    <th>Unit Price</th>
                                    <th>Wt</th>
                                    <th>Qty</th>
                                    <th>Labour Cost</th>
                                    <th>Amount</th>
                                    <th>Action</th>                                    
                                </tr> 
                                <?php
                                    foreach($bill_details->result() as $brow)
                                    {
                                ?>
                                <tr id="row_id_<?php echo $brow->bill_pr_id ?>" >
                                    <input type="hidden" value="<?php echo $brow->bill_pr_id ?>" name="bill_pr_id[]">
                                    <td><?php echo $brow->pname ?></td>
                                    <td><?php echo $brow->unit_price ?></td>
                                    <td><?php echo $brow->weight.' Grm' ?></td>
                                    <td><?php echo $brow->qty ?></td>
                                    <td><?php echo $brow->labour_cost ?></td>                                    
                                    <td><?php echo $brow->amount ?></td>
                                    <td>
                                        <a onclick="delete_bill_row('billing_product','<?php echo $brow->bill_pr_id ?>','<?php echo $brow->amount ?>','<?php echo $brow->p_id ?>','<?php echo $brow->amount ?>');" class="btn btn-icon-only red"  data-toggle="tooltip" data-placement="top" title="Delete Item"><i class="fa fa-times"></i></a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </table> 
                        </div>
                        <!--Table End -->

                        <!--Amount Info Start-->
                        <div class="row">
                            <div class="col-md-3">
                                <p id="customer_info" style="display:none"></p>
                            </div>
                            <div class="col-md-9" style="text-align:right" >
                                <p>
                                <b>Total Amount: </b><span id="billTotal"><?php echo $brow->total_amount ?></span><br>
                                <b>Discount: </b><span id="discountAmount"><?php echo $brow->discount_amt ?></span><br>
                                <b>Net Amount: </b><span id="netTotal"><?php echo $brow->net_amount ?></span>
                                </p>
                                <input type="hidden" name="total_amount" value="<?php echo $brow->total_amount ?>" id="total_amount">
                                <input type="hidden" name="net_amount" value="<?php echo $brow->net_amount ?>" id="net_amount">
                            </div>                                    
                        </div>
                        <!--Amount Info End-->

                        <!--Amount & Discount Start-->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" value="<?php echo $brow->discount_amt ?>" class="form-control" onkeyup="SetDiscount(this.value)" name="discount_amt" id="discount_amt" placeholder="Discount Amount">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Discount (if any)...</span>
                                        <i class="fa fa-inr"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" class="form-control" value="<?php echo $brow->paid_amount ?>" autocomplete="off" onkeyup="SetDueAmount(this.value)" name="paid_amount" id="paid_amount" placeholder="Paid Amount">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Paid Amount...</span>
                                        <i class="fa fa-inr"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" class="form-control" value="<?php echo $brow->due_amount ?>" autocomplete="off" name="due_amount" id="due_amount" placeholder="Due Amount"> 
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Due Amount...</span>
                                        <i class="fa fa-inr"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>

                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select required class="form-control" name="paymode" id="paymode"> 
                                            <option value="">Pay Mode</option>
                                            <option <?php if($brow->paymode == 'Cash') echo 'selected=""' ?> value="Cash">Cash</option>
                                            <option <?php if($brow->paymode == 'Debit/Credit Card') echo 'selected=""' ?> value="Debit/Credit Card">Debit/Credit Card</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                        <i class="fa fa-money"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <textarea class="form-control" name="remarks" placeholder="Remarks/Comment" id="remarks"><?php echo $brow->remarks ?></textarea> 
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Remarks or comment (if any)...</span>
                                        <i class="fa fa-comments"></i>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!--Amount & Discount Start-->
                        <br><br>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" onclick="history.go(-1)" id="cancelBtn" class="btn yellow pull-right">CANCEL <i class="fa fa-times"></i></button>
                                    <button type="submit" name="submit" class="btn blue pull-right" style="margin-right:10px">SUBMIT <i class="fa fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>                
            </div>
        </div>
        <!--Form End-->
    </div>
    <!-- END PAGE CONTENT-->
</div>
<?php } ?>