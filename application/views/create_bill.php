<div class="page-content">
    <?php if(isset($_SESSION['msg']))
        {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }                      
        //Setting up Finacial Year
        /*$today = strtotime(date("Y-m-d"));
        $lastDateOfFincYear = strtotime(date("Y-03-31"));
        if($today <= $lastDateOfFincYear)
            $billSession = (date('y')-1).'-'.date('y') ;
        else
            $billSession = date('y').'-'.(date('y')+1);*/
    ?>
    <!-- BEGIN PAGE HEAD -->
    <div class="page-head">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h1>Create Bill</h1>
        </div>
        <div class="page-title pull-right">
            <h1><small>Invoice No: <?php echo $billSession ?> </small><?php echo $bill_no ?></h1>
        </div>
        <!-- END PAGE TITLE -->
    </div>
    <!-- END PAGE HEAD -->
   
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Form Start-->
        <div class="col-md-12">
            <!-- Customer INfo Start -->
            <form method="post" class="form-inline margin-bottom-40" role="form">
                <input type="hidden" name="enterKeyHits" id="enterKeyHits" value="0">
                <input type="hidden" name="bill_no" value="<?php echo $bill_no ?>">
                <input type="hidden" name="billSession" value="<?php echo $billSession ?>">
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Enter Consignee Info</span>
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
                                            ?>
                                            <option value="<?php echo $crow->cname.'_'.$crow->cid ?>"><?php echo $crow->cname ?></option>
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
                                        <input type="hidden" name="gname" id="gname"> <!--fill the value when existing consignee will selected-->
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
                                        <input class="form-control form-control-inline input-medium date-picker" size="16" name="billDate" type="text" value="<?php echo date("Y-m-d") ?>" data-date-format="yyyy-mm-dd"/>
                                        <span class="help-block">Invoice Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="mobile" id="mobile" autocomplete="off" class="form-control" placeholder="Mobile/Phone Number">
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
                                        <input type="text" name="tin" id="tin" autocomplete="off" class="form-control" placeholder="Buyer's TIN No">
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
                                        <input type="text" name="address" id="address" autocomplete="off" class="form-control" placeholder="Destination/Address"/>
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
                                        <input type="text" autocomplete="off"  class="form-control" name="dispathThrough" id="dispathThrough" placeholder="Dispath Through">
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
                                        <input type="text" autocomplete="off"  class="form-control" name="bilttyNo" id="bilttyNo" placeholder="Biltty Number">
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
                                        <input  placeholder="Dispatch Date"  class="form-control form-control-inline input-medium date-picker" size="16" name="dispatchDate" type="text" data-date-format="yyyy-mm-dd"/>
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
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Debit/Credit Card">Debit/Credit Card</option>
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
                                        <textarea class="form-control" name="deliveryTerms" placeholder="Terms of Delivery" id="deliveryTerms"></textarea> 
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
                            <span class="caption-subject bold uppercase">Enter Product/Item Detail</span>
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
                                <?php for($i=1; $i<6; $i++){ ?>
                                <tr id="row_<?php echo $i ?>" >
                                    <!--<td style="width:70px">
                                        <input type="text" value="<?php echo $i ?>" autocomplete="off" class="form-control serialNo">
                                    </td>-->
                                    <td>
                                        <textarea name="pname[]" autocomplete="off" class="form-control itemName" onkeydown="checkEnterHits(event)"></textarea>
                                    </td>
                                    <td>
                                        <input type="text" name="batch[]" id="batch" autocomplete="off" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="qty[]" id="qty" autocomplete="off" class="form-control quantity">
                                        <span class="qtyType activeQty" id="qtyKG">Kg</span><span class="qtyType" id="qtyGram">Gram</span>
                                        <input type="hidden" id="qtyType" value="kg" name="qtyType[]">
                                    </td>
                                    <td>
                                        <input type="text" name="unit_price[]" id="unit_price" autocomplete="off" class="form-control unitPrice">
                                    </td>
                                    <td>
                                        <input type="text" name="amount[]" id="amount" autocomplete="off" class="form-control prodAmount">
                                    </td>
                                    <td>
                                        <a href="javascript:;" class="btn btn-icon-only red delete_billing_row" data-toggle="tooltip" data-placement="top" title="Remove Entry">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </td>
                                </tr>   
                                <?php } ?>
                                <input type="hidden" value="<?php echo $i ?>" id="row">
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
                                    <select required class="form-control pull-right" name="vatType" id="vatType"> 
                                        <option value="">Select TAX Type</option>
                                        <option value="VAT">VAT</option>
                                        <option value="CST">CST</option>
                                    </select> 
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <select required class="form-control pull-right" onchange="setVat(this.value)" name="vat" id="vat"> 
                                        <option value="">Select TAX %</option>
                                        <option value="2">2%</option>
                                        <option value="5.5">5.5%</option>
                                        <option value="14.5">14.5%</option>                                        
                                    </select> 
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-2" style="text-align:right" >
                                <p>
                                    <b>Total Amount: </b><span id="billTotal">0</span><br>
                                    <b>TAX: </b><span id="vatTotal">0</span><br>
                                    <b>Net Amount: </b><span id="netTotal">0</span>
                                </p>
                                <input type="hidden" name="total_amount" id="total_amount">
                                <input type="hidden" name="net_amount" id="net_amount">
                                <input type="hidden" name="vatAmt" id="vatAmt">
                            </div>  

                            <div class="clearfix"></div>
                            <div class="col-md-12">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" name="declaration" class="form-control" placeholder="Declaration">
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
                                    <button type="submit" name="submit" class="btn green pull-right">SUBMIT <i class="fa fa-arrow-right"></i></button>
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
</div>