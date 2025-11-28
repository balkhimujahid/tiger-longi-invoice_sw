
<div class="page-content">
    <?php if(isset($_SESSION['msg']))
        {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        } 
        if($bill_details->num_rows() > 0)
        {
            $brow = $bill_details->row();
            $billing_id = $brow->billing_id;  
            $bill_no = $brow->bill_no;                   
    ?>
    <!-- BEGIN PAGE HEAD -->
    <div class="page-head">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h1>Update Bill</h1>
        </div>
        <div class="page-title pull-right">
            <h1><small>Invoice No: <?php echo $brow->billSession ?> </small><?php echo $bill_no ?></h1>
        </div>
        <!-- END PAGE TITLE -->
    </div>
    <!-- END PAGE HEAD -->
   
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Form Start-->
        <div class="col-md-12">
            <!-- Customer INfo Start -->
            <form method="post" action="<?php echo base_url().'call/create_bill' ?>" class="form-inline margin-bottom-40" role="form">
                <input type="hidden" name="enterKeyHits" id="enterKeyHits" value="<?php echo $brow->enterKeyHits ?>">
                <input type="hidden" name="bill_no" value="<?php echo $bill_no ?>">
                <input type="hidden" name="billSession" value="<?php echo $brow->billSession ?>">
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Update Consignee Info</span>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!--BAsic INfo STart -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select id="existingClient" class="form-control select2_category">
                                            <option value="null_0">Existing Consignee</option>
                                            <?php 
                                            if($clients->num_rows() > 0)
                                            {
                                                foreach($clients->result() as $crow)
                                                {
                                                    if($crow->cname.'_'.$crow->cid == $brow->gname.'_'.$crow->cid)
                                                        $selected = 'selected="selected"';
                                                    else
                                                        $selected = '';
                                            ?>
                                            <option <?php echo $selected ?> value="<?php echo $crow->cname.'_'.$crow->cid ?>"><?php echo $crow->cname ?></option>
                                            <?php }} ?>
                                        </select>
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Consignee Full Name...</span>
                                        <i class="icon-user"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="hidden" value="<?php echo $brow->gname ?>" name="gname" id="gname"> <!--fill the value when existing consignee will selected-->
                                        <input type="text" autocomplete="off" name="newgname" id="newgname" class="form-control" placeholder="OR New Consignee">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter New Consignee Full Name...</span>
                                        <i class="icon-user"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input class="form-control form-control-inline input-medium date-picker" size="16" name="billDate" type="text" value="<?php echo date("Y-m-d", $brow->billDate) ?>" data-date-format="yyyy-mm-dd"/>
                                        <span class="help-block">Invoice Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="mobile" id="mobile" autocomplete="off" class="form-control" value="<?php echo $brow->mobile ?>" placeholder="Mobile/Phone Number">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Customer Mobile/Phone No...</span>
                                        <i class="fa fa-phone"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="tin" id="tin" autocomplete="off" class="form-control" value="<?php echo $brow->tin ?>" placeholder="Buyer's TIN No">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Buyer's TIN No...</span>
                                        <i class="fa fa-credit-card"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="address" id="address" autocomplete="off" class="form-control" value="<?php echo $brow->address ?>" placeholder="Destination/Address"/>
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Full Address...</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div> 
                            <div class="clearfix"></div><br>                        
                        </div>
                        <!--BAsic INfo End-->
                    </div>                
                </div>
                <!-- Customer INfo End -->

                <!--Delivery Box STart-->
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Enter Dispatch Info</span>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" value="<?php echo $brow->dispathThrough ?>" class="form-control" name="dispathThrough" id="dispathThrough" placeholder="Dispath Through">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Dispath Method...</span>
                                        <i class="fa fa-truck"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off"  class="form-control" value="<?php echo $brow->bilttyNo ?>" name="bilttyNo" id="bilttyNo" placeholder="Biltty Number">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Biltty Number...</span>
                                        <i class="fa fa-truck"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input  placeholder="Dispatch Date"  class="form-control form-control-inline input-medium date-picker" size="16" value="<?php echo date("Y-m-d", $brow->dispatchDate) ?>" name="dispatchDate" type="text" data-date-format="yyyy-mm-dd"/>
                                        <span class="help-block">Dispatch Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>
                            
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select class="form-control" name="paymode" id="paymode" style="margin-top:22px" > 
                                            <option value="">Pay Mode</option>
                                            <option <?php if($brow->paymode == 'Cash') echo 'selected="selected"' ?> value="Cash">Cash</option>
                                            <option <?php if($brow->paymode == 'Cheque') echo 'selected="selected"' ?> value="Cheque">Cheque</option>
                                            <option <?php if($brow->paymode == 'Debit/Credit Card') echo 'selected="selected"' ?> value="Debit/Credit Card">Debit/Credit Card</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                        <i class="fa fa-money"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <textarea class="form-control" name="deliveryTerms" placeholder="Terms of Delivery" id="deliveryTerms"><?php echo $brow->deliveryTerms ?></textarea> 
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Terms of Delivery (if any)...</span>
                                        <i class="fa fa-truck"></i>
                                    </div>
                                </div>
                            </div>                            
                            <div class="clearfix"></div><br>
                        </div>
                    </div>                
                </div>
                <!--Delivery box End-->

                <!--Item Entries Start-->
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Update Product/Item Detail</span>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!--Table STart -->
                        <div class="row" style="padding:10px" >
                            <table id="orderTable" class="table table-striped table-bordered table-hover">
                                <tr>
                                    <!--<th>SR. NO.</th> --> 
                                    <th>DESCRIPTION</th>
                                    <th>BATCH NO</th>
                                    <th>QUANTITY</th>
                                    <th>RATE Per KG</th>
                                    <th>TOTAL AMOUNT</th>
                                    <th>ACTION</th>                                    
                                </tr>
                                <?php
                                    foreach($products->result() as $prow)
                                    {
                                ?>
                                <tr id="row_id_<?php echo $prow->bill_pr_id ?>">
                                    <td>
                                        <textarea name="pname[]" autocomplete="off" class="form-control itemName" onkeydown="checkEnterHits(event)"><?php echo $prow->pname ?></textarea>
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->batch ?>" name="batch[]" id="batch" autocomplete="off" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->qty ?>" name="qty[]" id="qty" autocomplete="off" class="form-control quantity">
                                        <span class="qtyType <?php if($prow->qtyType == 'kg') echo 'activeQty' ?>" id="qtyKG">Kg</span><span class="qtyType <?php if($prow->qtyType == 'gram') echo 'activeQty' ?>" id="qtyGram">Gram</span>
                                        <input type="hidden" id="qtyType" value="<?php echo $prow->qtyType ?>" name="qtyType[]">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->unit_price ?>" name="unit_price[]" id="unit_price" autocomplete="off" class="form-control unitPrice">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->amount ?>" name="amount[]" id="amount" autocomplete="off" class="form-control prodAmount">
                                    </td>
                                    <td>
                                        <a onclick="delete_bill_row('billing_product','<?php echo $prow->bill_pr_id ?>','<?php echo $prow->amount ?>');" href="javascript:;" class="btn btn-icon-only red" data-toggle="tooltip" data-placement="top" title="Delete Entry">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </td>
                                </tr>   
                                <?php } //loop close
                                    if($products->num_rows() > 0) //In case of Edit Bill
                                    {
                                ?>
                                    <input type="hidden" value="<?php echo $products->num_rows()+1 ?>" id="row">
                                    <input type="hidden" value="<?php echo $billing_id ?>" name="billing_id" id="billing_id">
                                <?php } else { ?>
                                    <input type="hidden" value="1" id="row">
                                <?php } ?>
                            </table>
                        </div>
                        <!--Table End -->

                        <div class="clearfix"></div><br>
                        <!--Amount Info Start-->
                        <div class="row">
                            <div class="col-md-3">
                                <button id="addRowBtn" type="button" class="btn yellow-crusta"><i class="icon-plus"></i> More</button>
                            </div>
                            <div class="col-md-1"></div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <select class="form-control pull-right" name="vatType" id="vatType"> 
                                        <option value="">Select TAX Type</option>
                                        <option <?php if($brow->vatType == 'VAT') echo 'selected=""' ?> value="VAT">VAT</option>
                                        <option <?php if($brow->vatType == 'CST') echo 'selected=""' ?> value="CST">CST</option>
                                    </select> 
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <select class="form-control pull-right" onchange="setVat(this.value)" name="vat" id="vat"> 
                                        <option value="">Select TAX</option>
                                        <option <?php if($brow->vat == '2') echo 'selected=""' ?> value="2">2%</option>
                                        <option <?php if($brow->vat == '5.5') echo 'selected=""' ?> value="5.5">5.5%</option>
                                        <option <?php if($brow->vat == '14.5') echo 'selected=""' ?> value="14.5">14.5%</option>                                        
                                    </select> 
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-2" style="text-align:right" >
                                <p>
                                    <b>Total Amount: </b><span id="billTotal"><?php echo round($brow->total_amount) ?></span><br>
                                    <b>TAX: </b><span id="vatTotal"><?php echo round($brow->vatAmt) ?></span><br>
                                    <b>Net Amount: </b><span id="netTotal"><?php echo round($brow->net_amount) ?></span>
                                </p>
                                <input type="hidden" name="total_amount" value="<?php echo $brow->total_amount ?>" id="total_amount">
                                <input type="hidden" name="net_amount" value="<?php echo $brow->net_amount ?>" id="net_amount">
                                <input type="hidden" name="vatAmt" value="<?php echo $brow->vatAmt ?>" id="vatAmt">
                            </div>  

                            <div class="clearfix"></div>
                            <div class="col-md-12">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" value="<?php echo $brow->declaration ?>" autocomplete="off" name="declaration" class="form-control" placeholder="Declaration">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Your Declaration (if any)...</span>
                                        <i class="icon-info"></i>
                                    </div>
                                </div>
                            </div>                                    
                        </div>
                        <!--Amount Info End-->

                        <br><br>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" id="cancelBtn" onclick="history.go(-1)" style="margin-left:10px" class="btn yellow pull-right">CANCEL <i class="fa fa-times"></i></button>
                                    <button type="submit" name="submit" class="btn green pull-right">UPDATE <i class="fa fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>                
                </div>
                <!--Item Entries End-->
            </form>
        </div>
        <!--Form End-->
    </div>
    <!-- END PAGE CONTENT-->
    <?php } else{ ?>
        <h1>Something went wrong. <a href="#" onclick="history.go(-1)">Click here</a> to go back</h1>
    <?php } ?>
</div>