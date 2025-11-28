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
            <h1>Create GST Bill</h1>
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
            <form method="post" class="form-inline margin-bottom-40" role="form">
                <input type="hidden" name="enterKeyHits" id="enterKeyHits" value="0">
                <input type="hidden" name="bill_no" value="<?php echo $bill_no ?>">
                <input type="hidden" name="billSession" value="<?php echo $billSession ?>">
                <!-- Date Start -->
                <div class="portlet light">
                    <div class="portlet-title">
                        <div class="caption font-red">
                            <i class="icon-pencil font-red"></i>
                            <span class="caption-subject bold uppercase">Billing Date</span>
                        </div>
                    </div>
                    
                    <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input class="form-control form-control-inline input-medium date-picker" size="16" name="billDate" type="text" value="<?php echo date("d-m-Y") ?>" data-date-format="dd-mm-yyyy"/>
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
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select> 
                                        <div class="form-control-focus">
                                        </div>
                                        <i class="fa fa-undo"></i>
                                    </div>
                                </div>
                            </div>-->
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" class="form-control" id="pono" name="pono" placeholder="P.O No">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" class="form-control" id="way_billno" name="way_billno" placeholder="Way Bill No">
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
                                            <option value="B2B">B2B</option>
                                            <option value="SEZWP">SEZWP</option>
                                            <option value="SEZWOP">SEZWOP</option>
                                            <option value="EXPWP">EXPWP</option>
                                            <option value="EXPWOP">EXPWOP</option>
                                            <option value="DEXP">DEXP</option>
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
                                            <option value="Yes">YES</option>
                                            <option value="No">NO</option>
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
                                            <option value="Tax Invoice">Tax Invoice</option>
                                            <option value="Credit Note">Credit Note</option>
                                            <option value="Debit Note">Debit Note</option>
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
                                        <input class="form-control form-control-inline input-medium date-picker" size="16" name="document_date" type="text" value="<?php echo date("d-m-Y") ?>" data-date-format="dd-mm-yyyy"/>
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
                            <span class="caption-subject bold uppercase">Enter Consignee Info</span>
                        </div>
                    </div>
                    
                    <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <select id="existingClient" name="cid" class="form-control select2_category">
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
                                        <input type="text" name="mobile" id="mobile" autocomplete="off" class="form-control" placeholder="Mobile/Phone Number" pattern="[789][0-9]{9}">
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
                                        <input type="text" name="gstin" id="gstin" autocomplete="off" class="form-control" placeholder="Buyer's GSTIN No">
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
                                        <input type="text" name="pos" id="pos" autocomplete="off" class="form-control" placeholder="Buyer's POS">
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
                                        <input type="text" name="address" id="address" autocomplete="off" class="form-control" placeholder="Destination/Address"/>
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
                                        <input type="text" name="cstate" id="cstate" autocomplete="off" class="form-control" placeholder="State">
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
                                        <input type="text" name="cstateCode" id="cstateCode" autocomplete="off" class="form-control" placeholder="State Code">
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
                                        <input type="text" name="ccity" id="ccity" autocomplete="off" class="form-control" placeholder="City">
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
                                        <input type="text" name="cpincode" id="cpincode" autocomplete="off" class="form-control" placeholder="Pincode">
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
                                        <input type="text" autocomplete="off" name="receiverName" id="receiverName" class="form-control" placeholder="Receiver Name">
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
                                        <input type="text" name="recMobile" id="recMobile" autocomplete="off" class="form-control" placeholder="Mobile/Phone Number" pattern="[789][0-9]{9}">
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
                                        <input type="text" name="recGstin" id="recGstin" autocomplete="off" class="form-control" placeholder="GSTIN No">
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
                                        <input type="text" name="recPos" id="recPos" autocomplete="off" class="form-control" placeholder="POS">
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
                                        <input type="text" name="recAddress" id="recAddress" autocomplete="off" class="form-control" placeholder="Destination/Address"/>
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
                                        <input type="text" name="recState" id="recState" autocomplete="off" class="form-control" placeholder="State">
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
                                        <input type="text" name="recStateCode" id="recStateCode" autocomplete="off" class="form-control" placeholder="State Code">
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
                                        <input type="text" name="reccity" id="reccity" autocomplete="off" class="form-control" placeholder="City">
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
                                        <input type="text" name="recpincode" id="recpincode" autocomplete="off" class="form-control" placeholder="Pincode">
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
                                        <input  placeholder="Dispatch Date"  class="form-control form-control-inline input-medium date-picker" size="16" name="dispatchDate" type="text" data-date-format="dd-mm-yyyy"/>
                                        <span class="help-block">Dispatch Date...</span>
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div><br><br>

                            <div class="col-md-3">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-icon">
                                        <input type="text" autocomplete="off" style="margin-top:22px" class="form-control" name="transMode" id="transMode" placeholder="Transportation Mode">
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
                                        <input type="text" autocomplete="off" style="margin-top:22px" class="form-control" name="vehicleNo" id="vehicleNo" placeholder="Vehicle No">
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
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Debit/Credit Card">Debit/Credit Card</option>
                                            <option value="Net Banking">Net Banking</option>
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
                                        <textarea class="form-control" name="deliveryTerms" placeholder="Terms of Delivery" id="deliveryTerms"></textarea> 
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
                                    <th style="width: 21%" >Qty</th>
                                    <th>Rate</th>
                                    <th>Total Amount</th>
                                    <th>Action</th>                                    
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
                                        <input type="text" name="hsn_code[]" id="hsn_code" autocomplete="off" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="batch[]" id="batch" autocomplete="off" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="qty[]" id="qty" autocomplete="off" class="form-control gstQuantity">
                                        <span class="qtyType activeQty" id="qtyKG">Kg</span><span class="qtyType" id="qtyGram">Gram</span>
                                        <input type="hidden" id="qtyType" value="kg" name="qtyType[]">
                                    </td>
                                    <td>
                                        <input type="text" name="unit_price[]" id="unit_price" autocomplete="off" class="form-control gstUnitPrice">
                                    </td>
                                    <td>
                                        <input type="text" name="amount[]" id="amount" autocomplete="off" class="form-control gstprodAmount">
                                    </td>
                                    <td>
                                        <a href="javascript:;" class="btn btn-icon-only red delete_gstbilling_row" data-toggle="tooltip" data-placement="top" title="Remove Entry">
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
                            <div class="col-md-1">
                                <button id="addGstRowBtn" type="button" class="btn yellow-crusta"><i class="icon-plus"></i> More</button>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <input type="text" autocomplete="off" value="0" class="form-control" id="other_charges" name="other_charges" onkeyup="setOtherCharges(this.value)" placeholder="Other Charges(if any)">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="form-group form-md-line-input form-md-floating-label">
                                        <div class="input-group left-addon right-addon" style="padding-top:0">
                                            <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'cgst')" name="cgst" id="cgst" placeholder="CGST %">
                                            <span class="input-group-addon" id="cgstTotal">0</span>
                                            <label for="cgst"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-group left-addon right-addon" style="padding-top:0">
                                        <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'sgst')" name="sgst" id="sgst" placeholder="SGST %">
                                        <span class="input-group-addon" id="sgstTotal">0</span>
                                        <label for="sgst"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-group left-addon right-addon" style="padding-top:0">
                                        <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'igst')" name="igst" id="igst" placeholder="IGST %">
                                        <span class="input-group-addon" id="igstTotal">0</span>
                                        <label for="sgst"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group form-md-line-input has-info">
                                    <div class="input-group left-addon right-addon" style="padding-top:0">
                                        <input type="text" class="form-control" autocomplete="off" onkeyup="setGst(this.value,'tcs')" name="tcs" id="tcs" placeholder="TCS %">
                                        <!--<span class="input-group-addon" id="tcsTotal">0</span>-->
                                        <label for="tcs"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2" style="text-align:right" >
                                <p>
                                    <b>Total Amount: </b><span id="billTotal">0</span><br>
                                    <b>Other Charges: </b><span id="otherTotal">0</span><br>
                                    <b>TAX: </b><span id="vatTotal">0</span><br>
                                    <b>TCS: </b><span id="tcsTotal">0</span><br>
                                    <b>Net Amount: </b><span id="netTotal">0</span>
                                </p>
                                <input type="hidden" name="total_amount" id="total_amount">
                                <input type="hidden" name="net_amount" id="net_amount">
                                <input type="hidden" name="cgstAmt" value="0" id="cgstAmt">
                                <input type="hidden" name="sgstAmt" value="0" id="sgstAmt">
                                <input type="hidden" name="igstAmt" value="0" id="igstAmt">
                                <input type="hidden" name="tcsAmt" value="0" id="tcsAmt">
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