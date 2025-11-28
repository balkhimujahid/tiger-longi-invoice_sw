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
        $userStatus = $row->userStatus;
        $pageHeading = "Edit Client Info";
        $icon = "pencil";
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
        <!--License Info box start-->
        <div class="col-md-12">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-red">
                        <i class="fa fa-id-card-o font-red"></i>
                        <span class="caption-subject bold uppercase">License Info</span>
                    </div>
                </div>
                <div class="portlet-body form">
                    <!--BAsic INfo STart -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info">
                                <div class="input-icon">
                                    <b>License Key</b>
                                    <span class="form-control"><?php echo $row->licenseKey ?></span>
                                    <i class="icon-key"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info">
                                <div class="input-icon">
                                    <b>Account Start On</b>
                                    <span class="form-control"><?php echo date("d F Y", $row->accountStartDate) ?></span>
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info">
                                <div class="input-icon">
                                    <b>Account Expire On</b>
                                    <span class="form-control"><?php echo date("d F Y", $row->accountExpireDate) ?></span>
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div><br>                        
                    </div>
                    <!--BAsic INfo End-->
                </div>                
            </div>
        </div>
        <!--License Info box End-->

        <!--Form Start-->
        <div class="col-md-12">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-red">
                        <i class="icon-user font-red"></i>
                        <span class="caption-subject bold uppercase">My Proile</span>
                    </div>
                </div>
                <div class="portlet-body form">
                    <form role="form" method="post" class="form-horizontal">
                        <div class="form-body">
                            <input type="hidden" name="user_id" id="user_id" value="<?php echo $user_id ?>">
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="full_name">Full Name</label>
                                <div class="col-md-10">
                                    <input type="text"  value="<?php echo $full_name ?>" class="form-control" id="full_name" name="full_name" placeholder="Enter client's full Name">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="firm">Firm Name</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control"  value="<?php echo $firm ?>" id="firm" name="firm" placeholder="Enter Firm Name">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="contact_no">Mobile Number</label>
                                <div class="col-md-10">
                                    <input type="text"  value="<?php echo $contact_no ?>" class="form-control" id="contact_no" name="contact_no" placeholder="Enter Mobile Number">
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
                            
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="email">Email</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control"  value="<?php echo $email ?>" id="email" name="email" placeholder="Enter Email">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="username">Username</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control"  value="<?php echo $username ?>" id="username" name="username" placeholder="Enter Username">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-10">
                                    <button type="submit" name="submit" class="btn blue">Update Profile</button>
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