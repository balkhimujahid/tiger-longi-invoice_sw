<div class="page-content">
    <?php if(isset($_SESSION['message']))
        {
            echo $_SESSION['message'];
            unset($_SESSION['message']);
        }                      
    ?>
    <?php echo form_error('currentpass'); ?>
    <?php echo form_error('newpass'); ?>
    <?php echo form_error('confpass'); ?>
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Form Start-->
        <div class="col-md-12">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-red">
                        <i class="icon-lock font-red"></i>
                        <span class="caption-subject bold uppercase">Change Account Password</span>
                    </div>
                </div>
                <div class="portlet-body form">
                    <form role="form" method="post" class="form-horizontal">
                        <div class="form-body">
                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="currentpass">Current Password</label>
                                <div class="col-md-10">
                                    <input type="password" autocomplete="off" class="form-control" name="currentpass" id="currentpass" placeholder="Enter Your Current Password">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="user_pass">New Password</label>
                                <div class="col-md-10">
                                    <input type="password" autocomplete="off" class="form-control" name="newpass" id="newpass" placeholder="Enter Your New Password">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                            <div class="form-group form-md-line-input">
                                <label class="col-md-2 control-label" for="confpass">Confirm Password</label>
                                <div class="col-md-10">
                                    <input type="password" autocomplete="off" class="form-control" name="confpass" id="confpass" placeholder="Please Re-enter Your New Password">
                                    <div class="form-control-focus"></div>
                                </div>
                            </div>

                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-10">
                                    <button type="submit" name="submit" class="btn green">Submit</button>
                                    <button type="reset" class="btn default">Reset</button>                                    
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