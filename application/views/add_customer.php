<?php
    if(isset($client) && $client->num_rows() > 0)
    {
        $row = $client->row();
        $cid = $row->cid;
        $cname = $row->cname;
        $cphone = $row->cphone;
        $ctin = $row->ctin;
        $cadd = $row->cadd;
        $cemail = $row->cemail;
        $cstate = $row->cstate;
        $cstateCode = $row->cstateCode;
        $receiverName = $row->receiverName;
        $recMobile = $row->recMobile;
        $recAddress = $row->recAddress;
        $recGstin = $row->recGstin;
        $recState = $row->recState;
        $recStateCode = $row->recStateCode;
        $cregisDate = date("d-m-Y",$row->cregisDate);
        $pageHeading = "Edit Client Info";
        $icon = "pencil";

        $pos = $row->pos;
        $recPos = $row->recPos;

        $ccity = $row->cCity;
        $reccity = $row->recCity;
        $cpincode = $row->cPincode;
        $recpincode = $row->recPincode;
    }
    else{
        $cregisDate = '';
        $cid = '';
        $cname = '';
        $cphone = '';
        $ctin = '';
        $cadd = '';
        $cemail = '';
        $cregisDate = '';
        $cstate = '';
        $cstateCode = '';
        $receiverName = '';
        $recMobile = '';
        $recAddress = '';
        $recGstin = '';
        $recState = '';
        $recStateCode = '';
        $pageHeading = "Add New Client";
        $icon = "plus";

        $pos = '';
        $recPos = '';
        $ccity = '';
        $reccity = '';
        $cpincode = '';
        $recpincode = '';
    }
    
?>

<div class="page-content">
    <?php if(isset($_SESSION['msg']))
        {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }                      
    ?>
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Form Start-->
        <div class="col-md-12">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-green">
                        <i class="icon-<?php echo $icon ?> font-green"></i>
                        <span class="caption-subject bold uppercase"><?php echo $pageHeading ?></span>
                    </div>
                </div>
                <div class="portlet-body form">
                    <form role="form" method="post" class="form-horizontal">
                        <div class="form-body">
                            <input type="hidden" name="cid" id="cid" value="<?php echo $cid ?>">
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="gname">Full Name</label>
                                <div class="col-md-10">
                                    <input type="text" autocomplete="off" required value="<?php echo $cname ?>" class="form-control" id="gname" name="cname" placeholder="Enter client's full Name">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="cphone">Phone/Mobile Number</label>
                                <div class="col-md-10">
                                    <input type="text" autocomplete="off" value="<?php echo $cphone ?>" class="form-control" id="mobile" name="cphone" placeholder="Enter Mobile/Phone Number" pattern="[789][0-9]{9}">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="address">Address</label>
                                <div class="col-md-10">
                                    <textarea class="form-control" rows="4" name="cadd" id="address" placeholder="Enter Complete Address" data-error-container="#editor1_error"><?php echo $cadd ?></textarea>
                                    <div id="editor1_error">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="cstate">State & Code</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $cstate ?>" id="cstate" name="cstate" placeholder="Enter State">
                                    <div class="form-control-focus"></div>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $cstateCode ?>" id="cstateCode" name="cstateCode" placeholder="State Code">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="ccity">City & Pincode</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $ccity ?>" id="ccity" name="ccity" placeholder="Enter City">
                                    <div class="form-control-focus"></div>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $cpincode ?>" id="cpincode" name="cpincode" placeholder="PinCode">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="ctin">GSTIN No</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" id="gstin" name="ctin"  value="<?php echo $ctin ?>" placeholder="Enter Client's TIN No">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="pos">POS</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" id="pos" name="pos"  value="<?php echo $pos ?>" placeholder="Enter Client's POS">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="cemail">Email</label>
                                <div class="col-md-10">
                                    <input type="email" class="form-control" autocomplete="off" value="<?php echo $cemail ?>" id="cemail" name="cemail" placeholder="Enter Email (if any)" min="6" max="100">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <h4><b>Receiver Info</b></h4>
                            </div>
                            <div class="col-md-10" style="margin-top: 10px" >
                                <input type="checkbox" id="copyAdd"><label for="copyAdd">Same as Above</label>
                            </div>

                            <div class="clearfix"></div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="receiverName">Receiver Name</label>
                                <div class="col-md-10">
                                    <input type="text" autocomplete="off" value="<?php echo $receiverName ?>" class="form-control" id="receiverName" name="receiverName" placeholder="Enter receiver Name">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="cphone">Phone/Mobile Number</label>
                                <div class="col-md-10">
                                    <input type="text" autocomplete="off" value="<?php echo $recMobile ?>" class="form-control" id="recMobile" name="recMobile" placeholder="Enter Mobile/Phone Number" pattern="[789][0-9]{9}">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="recAddress">Address</label>
                                <div class="col-md-10">
                                    <textarea class="form-control" rows="4" name="recAddress" id="recAddress" placeholder="Enter Complete Address" data-error-container="#editor1_error"><?php echo $recAddress ?></textarea>
                                    <div id="editor1_error">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="recState">State&Code</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $recState ?>" id="recState" name="recState" placeholder="Enter State">
                                    <div class="form-control-focus"></div>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $recStateCode ?>" id="recStateCode" name="recStateCode" placeholder="State Code">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="ccity">City & Pincode</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $reccity ?>" id="reccity" name="reccity" placeholder="Enter City">
                                    <div class="form-control-focus"></div>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $recpincode ?>" id="recpincode" name="recpincode" placeholder="PinCode">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="recGstin">GSTIN No</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" id="recGstin" name="recGstin"  value="<?php echo $recGstin ?>" placeholder="Enter GSTIN No">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="recPos">POS</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" id="recPos" name="recPos"  value="<?php echo $recPos ?>" placeholder="Enter POS">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            

                        </div>
                        <div class="clearfix"></div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-10">
                                    <button type="submit" name="submit" class="btn blue">Submit</button>
                                    <?php if(isset($client)){ ?>
                                        <button type="button" onclick="history.go(-1)" class="btn default">Cancel</button>
                                    <?php } else{ ?>
                                        <button type="reset" class="btn default">Reset</button>
                                    <?php } ?>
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