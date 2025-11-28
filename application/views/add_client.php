<?php
    if(isset($user) && $user->num_rows() > 0)
    {
        $row = $user->row();
        $user_id = $row->user_id;
        $full_name = $row->full_name;
        $contact_no = $row->contact_no;
        $firm = $row->firm;
        $address = $row->address;
        $email = $row->email;
        $username = $row->username;
        $user_pass = $my_this->Dycrypt_pass($row->user_pass);
        $from = date("Y-m-d",$row->accountStartDate);
        $to = date("Y-m-d",$row->accountExpireDate);
        $licenseKey = $row->licenseKey;
        $userStatus = $row->userStatus;
        $pageHeading = "Edit Client Info";
        $icon = "pencil";
    }
    else{
        $user_id = '';
        $full_name = '';
        $contact_no = '';
        $firm = '';
        $address = '';
        $email = '';
        $username = '';
        $user_pass = '';
        $userStatus = '';
        $from = '';
        $to = '';
        $licenseKey = rand(1111111111,9999999999);
        $pageHeading = "Add New Client";
        $icon = "plus";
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
                            <input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id ?>">
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="full_name">Full Name</label>
                                <div class="col-md-10">
                                    <input type="text" autocomplete="off" value="<?php echo $full_name ?>" class="form-control" id="full_name" name="full_name" placeholder="Enter client's full Name">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="firm">Firm Name</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $firm ?>" id="firm" name="firm" placeholder="Enter Firm Name">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="contact_no">Mobile Number</label>
                                <div class="col-md-10">
                                    <input type="text" autocomplete="off" value="<?php echo $contact_no ?>" class="form-control" id="contact_no" name="contact_no" placeholder="Enter Mobile Number">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="address">Address</label>
                                <div class="col-md-10">
                                    <textarea class="wysihtml5 form-control" rows="4" name="address" placeholder="Enter Complete Address" data-error-container="#editor1_error"><?php echo $address ?></textarea>
                                    <div id="editor1_error">
                                    </div>
                                </div>
                            </div>

                            <h4><b>Login Details</b></h4><hr>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="email">Email</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $email ?>" id="email" name="email" placeholder="Enter Email">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="username">Username</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $username ?>" id="username" name="username" placeholder="Enter Username">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="user_pass">Password</label>
                                <div class="col-md-10">
                                    <input type="password" class="form-control" autocomplete="off" value="<?php echo $user_pass ?>" id="user_pass" name="user_pass" placeholder="Enter Password">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-radios">
                                <label class="col-md-2 control-label">Status</label>
                                <div class="md-radio-inline">
                                    <div class="md-radio">
                                        <input type="radio" id="radio14" required <?php if($userStatus == '1') echo 'checked=""' ?> name="userStatus" class="md-radiobtn" value="1">
                                        <label for="radio14">
                                        <span></span>
                                        <span class="check"></span>
                                        <span class="box"></span>
                                        Activate</label>
                                    </div>
                                    <div class="md-radio has-error">
                                        <input type="radio" id="radio15" required <?php if($userStatus == '0') echo 'checked=""' ?> name="userStatus" class="md-radiobtn" value="0">
                                        <label for="radio15">
                                        <span></span>
                                        <span class="check"></span>
                                        <span class="box"></span>
                                        Deactivate</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="control-label col-md-2">Account Period</label>
                                <div class="col-md-10">
                                    <div class="input-group input-large date-picker input-daterange" data-date="2012-11-10" data-date-format="yyyy-mm-dd">
                                        <input type="text" class="form-control" value="<?php echo $from ?>" name="accountStartDate">
                                        <span class="input-group-addon">
                                        to </span>
                                        <input type="text" class="form-control" value="<?php echo $to ?>" name="accountExpireDate">
                                    </div>
                                    <!-- /input-group -->
                                    <span class="help-block">
                                    Select date range </span>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="username">License Key</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" autocomplete="off" value="<?php echo $licenseKey ?>" id="licenseKey" name="licenseKey" placeholder="Enter License Key">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-10">
                                    <button type="submit" name="submit" class="btn blue">Submit</button>
                                    <?php if(isset($user)){ ?>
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