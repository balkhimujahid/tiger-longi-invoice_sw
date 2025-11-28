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
        <div class='alert alert-warning'><i data-dismiss='alert' class='icon-remove close'></i><b>Attention!!</b> Please click on Submit after making any changes in the bill</div>
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h1>Update GST Bill</h1>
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
            <form method="post" action="<?php echo base_url().'call/create_gstbill' ?>" class="form-inline margin-bottom-40" role="form">
                <input type="hidden" name="enterKeyHits" id="enterKeyHits" value="<?php echo $brow->enterKeyHits ?>">
                <input type="hidden" name="bill_no" value="<?php echo $bill_no ?>">
                <input type="hidden" name="billSession" value="<?php echo $brow->billSession ?>">

                <!-- Date Start -->
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Billing Date & Revrce Charges</span>
                        </div>
                    </div>
                    
                    <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input class="form-control form-control-inline input-medium date-picker" size="16" name="billDate" type="text" value="<?php echo date("d-m-Y", $brow->billDate) ?>" data-date-format="dd-mm-yyyy"/>
                                        <span class="help-block">Invoice Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select class="form-control" name="reverseCharges" id="reverseCharges"> 
                                            <option value="">Revrce Charges</option>
                                            <option <?php if($brow->reverseCharges == 'Yes') echo 'selected="selected"'; ?> value="Yes">Yes</option>
                                            <option <?php if($brow->reverseCharges == 'No') echo 'selected="selected"'; ?> value="No">No</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                        <i class="fa fa-undo"></i>
                                    </div>
                                </div>
                            </div>-->
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" value="<?php echo $brow->pono ?>" class="form-control" id="pono" name="pono" placeholder="P.O No">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" value="<?php echo $brow->way_billno ?>" class="form-control" id="way_billno" name="way_billno" placeholder="Way Bill No">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br>                        
                        </div>
                    </div>                
                </div>
                <!-- Date End -->

                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">E-Invoice Info</span>
                        </div>
                    </div>
                    
                    <div class="portlet-body form">
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select class="form-control" name="supply_type_code" id="supply_type_code"> 
                                            <option value="">Supply Type Code</option>
                                            <option value="B2B" <?php if($brow->supply_type_code == 'B2B') echo 'selected="selected"'; ?>>B2B</option>
                                            <option value="SEZWP" <?php if($brow->supply_type_code == 'SEZWP') echo 'selected="selected"'; ?>>SEZWP</option>
                                            <option value="SEZWOP" <?php if($brow->supply_type_code == 'SEZWOP') echo 'selected="selected"'; ?>>SEZWOP</option>
                                            <option value="EXPWP" <?php if($brow->supply_type_code == 'EXPWP') echo 'selected="selected"'; ?>>EXPWP</option>
                                            <option value="EXPWOP" <?php if($brow->supply_type_code == 'EXPWOP') echo 'selected="selected"'; ?>>EXPWOP</option>
                                            <option value="DEXP" <?php if($brow->supply_type_code == 'DEXP') echo 'selected="selected"'; ?>>DEXP</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select class="form-control" name="igst_on_intra" id="igst_on_intra"> 
                                            <option value="">Igst On Intra</option>
                                            <option value="Yes" <?php if($brow->igst_on_intra == 'Yes') echo 'selected="selected"'; ?>>YES</option>
                                            <option value="No" <?php if($brow->igst_on_intra == 'No') echo 'selected="selected"'; ?>>NO</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select class="form-control " name="document_type" id="document_type"> 
                                            <option value="">Document Type</option>
                                            <option value="Tax Invoice" <?php if($brow->document_type == 'Tax Invoice') echo 'selected="selected"'; ?>>Tax Invoice</option>
                                            <option value="Credit Note" <?php if($brow->document_type == 'Credit Note') echo 'selected="selected"'; ?>>Credit Note</option>
                                            <option value="Debit Note" <?php if($brow->document_type == 'Debit Note') echo 'selected="selected"'; ?>>Debit Note</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php /* <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" class="form-control" id="document_no" name="document_no" placeholder="Document Number">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div> */ ?>
                            <input type="hidden" id="document_no" name="document_no">

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input class="form-control form-control-inline input-medium date-picker" size="16" name="document_date" type="text" value="<?php if(!empty($brow->document_date)) echo $brow->document_date; else echo date("d-m-Y"); ?>" data-date-format="dd-mm-yyyy"/>
                                        <span class="help-block">Document Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class="clearfix"></div><br>                        
                        </div>
                    </div>                
                </div>

                <!-- Customer INfo Start -->
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Update Consignee Info</span>
                        </div>
                    </div>
                    
                    <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="hidden" id="newgname" value="<?php echo $brow->cname ?>" >
                                        <select id="existingClient" name="cid" class="form-control select2_category">
                                            <option value="0">Existing Consignee</option>
                                            <?php 
                                            if($clients->num_rows() > 0)
                                            {
                                                foreach($clients->result() as $crow)
                                                {
                                                    $selected = '';
                                                    if($crow->cid == $brow->cid)
                                                        $selected = 'selected="selected"';
                                                        
                                            ?>
                                            <option <?php echo $selected  ?> value="<?php echo $crow->cname.'_'.$crow->cid ?>"><?php echo $crow->cname ?></option>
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
                                        <input type="text" name="mobile" id="mobile" autocomplete="off" class="form-control" placeholder="Mobile/Phone Number" value="<?php echo $brow->cphone ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Customer Mobile/Phone No...</span>
                                        <i class="fa fa-phone"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="gstin" id="gstin" autocomplete="off" class="form-control" placeholder="Buyer's GSTIN No" value="<?php echo $brow->ctin ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Buyer's GSTIN No...</span>
                                        <i class="fa fa-credit-card"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="pos" id="pos" autocomplete="off" class="form-control" placeholder="Buyer's POS" value="<?php echo $brow->pos ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Buyer's POS</span>
                                        <i class="fa fa-credit-card"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="address" id="address" value="<?php echo $brow->cadd ?>" autocomplete="off" class="form-control" placeholder="Destination/Address"/>
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Full Address...</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div> 
                            <div class="clearfix"></div><br> <br> 
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="cstate" id="cstate" value="<?php echo $brow->cstate ?>" autocomplete="off" class="form-control" placeholder="State">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter State</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="cstateCode" id="cstateCode" value="<?php echo $brow->cstateCode ?>" autocomplete="off" class="form-control" placeholder="State Code">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter State Code</span>
                                        <i class="fa fa-code"></i>
                                    </div>
                                </div>
                            </div>
                                                    
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="ccity" id="ccity" autocomplete="off" class="form-control" placeholder="City" value="<?php echo $brow->cCity ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter City</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="cpincode" id="cpincode" autocomplete="off" class="form-control" placeholder="Pincode" value="<?php echo $brow->cPincode ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Pincode</span>
                                        <i class="fa fa-code"></i>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>                
                </div>
                <!-- Customer INfo End -->

                <!-- Receiver INfo Start -->
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Enter Receiver Info</span>
                        </div>
                        <div class="caption" style="margin-left: 20px" >
                            <input type="checkbox" id="copyAdd"><label for="copyAdd">Same as Above</label>
                        </div>
                    </div>
                    
                    <div class="portlet-body form">
                        <div class="row">
                            
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" name="receiverName" id="receiverName" class="form-control" placeholder="Receiver Name" value="<?php echo $brow->receiverName ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Receiver Full Name...</span>
                                        <i class="icon-user"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recMobile" id="recMobile" autocomplete="off" class="form-control" placeholder="Mobile/Phone Number" value="<?php echo $brow->recMobile ?>" pattern="[789][0-9]{9}">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Mobile/Phone No...</span>
                                        <i class="fa fa-phone"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recGstin" id="recGstin" autocomplete="off" class="form-control" placeholder="GSTIN No" value="<?php echo $brow->recGstin ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter GSTIN No...</span>
                                        <i class="fa fa-credit-card"></i>
                                    </div>
                                </div>
                            </div>  
                            <div class="clearfix"></div><br><br>
                            
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recPos" id="recPos" autocomplete="off" class="form-control" placeholder="POS" value="<?php echo $brow->recPos ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter POS</span>
                                        <i class="fa fa-credit-card"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recAddress" id="recAddress" autocomplete="off" class="form-control" placeholder="Destination/Address" value="<?php echo $brow->recAddress ?>"/>
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Full Address...</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div> 
                            <div class="clearfix"></div><br><br>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recState" id="recState" autocomplete="off" class="form-control" placeholder="State" value="<?php echo $brow->recState ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter State</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recStateCode" id="recStateCode" autocomplete="off" class="form-control" placeholder="State Code" value="<?php echo $brow->recStateCode ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter State Code</span>
                                        <i class="fa fa-code"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="reccity" id="reccity" autocomplete="off" class="form-control" placeholder="City" value="<?php echo $brow->recCity ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter City</span>
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" name="recpincode" id="recpincode" autocomplete="off" class="form-control" placeholder="Pincode" value="<?php echo $brow->recPincode ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Pincode</span>
                                        <i class="fa fa-code"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br>                        
                        </div>
                    </div>                
                </div>
                <!-- Receiver INfo End -->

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
                                        <input type="text" autocomplete="off"  class="form-control" name="dispathThrough" id="dispathThrough" placeholder="Dispath Through" value="<?php echo $brow->dispathThrough ?>" >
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
                                        <input type="text" autocomplete="off"  class="form-control" name="bilttyNo" id="bilttyNo" placeholder="Biltty Number" value="<?php echo $brow->bilttyNo ?>" pattern="[789][0-9]{9}">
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
                                        <input  placeholder="Dispatch Date"  class="form-control form-control-inline input-medium date-picker" size="16" name="dispatchDate" type="text" data-date-format="dd-mm-yyyy" value="<?php echo date("d-m-Y", $brow->dispatchDate) ?>"/>
                                        <span class="help-block">Dispatch Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" style="margin-top:22px" class="form-control" name="transMode" id="transMode" placeholder="Transportation Mode" value="<?php echo $brow->transMode ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Transport Mode...</span>
                                        <i class="fa fa-map-o"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" style="margin-top:22px" class="form-control" name="vehicleNo" id="vehicleNo" placeholder="Vehicle No" value="<?php echo $brow->vehicleNo ?>">
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Vehicle No...</span>
                                        <i class="fa fa-truck"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select class="form-control" name="paymode" id="paymode" style="margin-top:22px" > 
                                            <option value="">Pay Mode</option>
                                            <option <?php if($brow->paymode == 'Cash') echo 'selected="selected"' ?> value="Cash">Cash</option>
                                            <option <?php if($brow->paymode == 'Cheque') echo 'selected="selected"' ?> value="Cheque">Cheque</option>
                                            <option <?php if($brow->paymode == 'Debit/Credit Card') echo 'selected="selected"' ?> value="Debit/Credit Card">Debit/Credit Card</option>
                                            <option <?php if($brow->paymode == 'Net Banking') echo 'selected="selected"' ?> value="Net Banking">Net Banking</option>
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
                                        <textarea class="form-control" name="deliveryTerms" placeholder="Terms of Delivery" id="deliveryTerms"><?php echo $brow->deliveryTerms ?></textarea> 
                                        <div class="form-control-focus">
                                        </div>
                                        <span class="help-block">Enter Terms of Delivery (if any)...</span>
                                        <i class="fa fa-list"></i>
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
                    <div class="portlet-body form" id="gstItems">
                        <!--Table STart -->
                        <div class="row" style="padding:10px" >
                            <table id="orderTable" class="table table-striped table-bordered table-hover">
                                <tr>
                                    <!--<th>SR. NO.</th> --> 
                                    <th>Description</th>
                                    <th>HSN/SAC Code</th>
                                    <th>Batch No</th>
                                    <th style="width: 21%">Qty</th>
                                    <th>Rate</th>
                                    <th>Total Amount</th>
                                    <th>Action</th>                                    
                                </tr>
                                <?php
                                    foreach($products->result() as $prow)
                                    {
                                ?>
                                <tr id="row_id_<?php echo $prow->bill_pr_id ?>">
                                 <input type="hidden" value="<?php echo $prow->bill_pr_id ?>" name="bill_pr_id[]">
                                    <td>
                                        <textarea name="pname[]" autocomplete="off" class="form-control itemName" onkeydown="checkEnterHits(event)"><?php echo $prow->pname ?></textarea>
                                    </td>
                                    <td>
                                        <input type="text" name="hsn_code[]" value="<?php echo $prow->hsn_code ?>" id="hsn_code" autocomplete="off" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->batch ?>" name="batch[]" id="batch" autocomplete="off" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->qty ?>" name="qty[]" id="qty" autocomplete="off" class="form-control gstQuantity">
                                        <span class="qtyType <?php if($prow->qtyType == 'kg') echo 'activeQty' ?>" id="qtyKG">Kg</span><span class="qtyType <?php if($prow->qtyType == 'gram') echo 'activeQty' ?>" id="qtyGram">Gram</span>
                                        <input type="hidden" id="qtyType" value="<?php echo $prow->qtyType ?>" name="qtyType[]">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->unit_price ?>" name="unit_price[]" id="unit_price" autocomplete="off" class="form-control gstUnitPrice">
                                    </td>
                                    <td>
                                        <input type="text" value="<?php echo $prow->amount ?>" name="amount[]" id="amount" autocomplete="off" class="form-control gstprodAmount">
                                    </td>
                                    <td>
                                        <a onclick="delete_gstbill_row('gst_billing_product','<?php echo $prow->bill_pr_id ?>','<?php echo $prow->amount ?>');" href="javascript:;" class="btn btn-icon-only red" data-toggle="tooltip" data-placement="top" title="Delete Entry">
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
                            <div class="col-md-1">
                                <button id="addGstRowBtn" type="button" class="btn yellow-crusta"><i class="icon-plus"></i> More</button>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" class="form-control" id="other_charges" name="other_charges" onkeyup="setOtherCharges(this.value)" value="<?php echo $brow->other_charges ?>" placeholder="Other Charges(if any)">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="form-group form-md-line-input form-md-floating-label">
                                        <div class="input-group left-addon right-addon" style="padding-top:0">
                                            <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'cgst')" name="cgst" id="cgst" placeholder="CGST %" value="<?php echo $brow->cgst ?>" >
                                            <span class="input-group-addon" id="cgstTotal"><?php echo $brow->cgstAmt ?></span>
                                            <label for="cgst"></label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-group left-addon right-addon" style="padding-top:0">
                                        <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'sgst')" name="sgst" id="sgst" placeholder="SGST %" value="<?php echo $brow->sgst ?>">
                                        <span class="input-group-addon" id="sgstTotal"><?php echo $brow->sgstAmt ?></span>
                                        <label for="sgst"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-group left-addon right-addon" style="padding-top:0">
                                        <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'igst')" name="igst" id="igst" placeholder="IGST %" value="<?php echo $brow->igst ?>">
                                        <span class="input-group-addon" id="igstTotal"><?php echo $brow->igstAmt ?></span>
                                        <label for="sgst"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-group left-addon right-addon" style="padding-top:0">
                                        <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'tcs')" name="tcs" id="tcs" placeholder="TCS %" value="<?php echo $brow->tcs ?>">
                                        <!--<span class="input-group-addon" id="tcsTotal">0</span>-->
                                        <label for="tcs"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2" style="text-align:right" >
                                <p>
                                    <b>Total Amount: </b><span id="billTotal"><?php echo $brow->total_amount ?></span><br>
                                    <b>Other Charges: </b><span id="otherTotal"><?php echo $brow->other_charges ?></span><br>
                                    <b>TAX: </b><span id="vatTotal"><?php echo $brow->totalGst ?></span><br>
                                    <b>TCS: </b><span id="tcsTotal"><?php echo $brow->tcsAmt ?></span><br>
                                    <b>Net Amount: </b><span id="netTotal"><?php echo $brow->net_amount ?></span>
                                </p>
                                <input type="hidden" name="total_amount" value="<?php echo $brow->total_amount ?>" id="total_amount">
                                <input type="hidden" name="net_amount" value="<?php echo $brow->net_amount ?>" id="net_amount">
                                <input type="hidden" name="cgstAmt" value="<?php echo $brow->cgstAmt ?>" id="cgstAmt">
                                <input type="hidden" name="sgstAmt" value="<?php echo $brow->sgstAmt ?>" id="sgstAmt">
                                <input type="hidden" name="igstAmt" value="<?php echo $brow->igstAmt ?>" id="igstAmt">
                                <input type="hidden" name="tcsAmt" value="<?php echo $brow->tcsAmt ?>" id="tcsAmt">
                            </div>  

                            <div class="clearfix"></div>
                            <div class="col-md-12">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" name="declaration" class="form-control" placeholder="Declaration" value="<?php echo $brow->declaration ?>">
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
    <!-- END PAGE CONTENT-->
    <?php } else{ ?>
        <h1>Something went wrong. <a href="#" onclick="history.go(-1)">Click here</a> to go back</h1>
    <?php } ?>
</div>