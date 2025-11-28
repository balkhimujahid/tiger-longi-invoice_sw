<?php
$id = $_SESSION['user_type_id'];
?>

<!-- BEGIN SIDEBAR -->
<div class="page-sidebar-wrapper">
    <div class="page-sidebar navbar-collapse collapse">
        <ul class="page-sidebar-menu " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200">
            <li class="sidebar-toggler-wrapper">
                <div class="sidebar-toggler">
                </div>
            </li>
            <?php if($id == 1){ ?>            
            <li class="start <?php if( $class == 'main'){ echo "active open";}?>">
                <a href="<?php  echo base_url() ?>call/dashboard">
                <i class="icon-home"></i>
                <span class="title">Dashboard</span>
                <?php if( $class == 'main'){ echo '<span class="selected"></span>';}?>
            </a>
            </li>

            <li <?php if( $class =='clients'){ echo "class='active open'";}?>>
                <a href="javascript:;">
                <i class="icon-users"></i>
                <span class="title">Clients</span>
                <?php if( $class == 'clients'){ echo '<span class="selected"></span>';}?>
                <span class="arrow <?php if( $class =='clients'){ echo "open";}?>"></span>
                </a>
                <ul class="sub-menu">
                    <li <?php if($class =='clients' && $func =='add_client'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('call','add_client'); 
                            echo site_url($segments); ?>">
                        <i class="icon-plus"></i>
                        Add New Client</a>
                    </li>
                    <li <?php if($class =='clients' && $func =='manage_clients'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('call','manage_clients'); 
                            echo site_url($segments); ?>">
                        <i class="icon-settings"></i>
                        Manage All Clients</a>
                    </li>
                </ul>
            </li>
            <?php } ?>

            <li <?php if( $class =='billing'){ echo "class='active open'";}?>>
                <a href="javascript:;">
                <i class="fa fa-inr"></i>
                <span class="title">Billing</span>
                <?php if( $class == 'billing'){ echo '<span class="selected"></span>';}?>
                <span class="arrow <?php if( $class =='billing'){ echo "open";}?>"></span>
                </a>
                <ul class="sub-menu">
                     <li <?php if($class =='billing' && $func =='create_bill'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('call','create_bill'); 
                            echo site_url($segments); ?>">
                        <i class="fa fa-plus"></i>
                        Create Bill</a>
                    </li>

                    <li <?php if($class =='billing' && $func =='manage_bill'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('call','manage_bill'); 
                            echo site_url($segments); ?>">
                        <i class="fa fa-cog"></i>
                        Manage Bills</a>
                    </li>
                </ul>
            </li>

            <li <?php if( $class =='setting'){ echo "class='active open'";}?>>
                <a href="javascript:;">
                <i class="icon-settings"></i>
                <span class="title">Setting</span>
                <?php if( $class == 'setting'){ echo '<span class="selected"></span>';}?>
                <span class="arrow <?php if( $class =='setting'){ echo "open";}?>"></span>
                </a>
                <ul class="sub-menu">
                    <li <?php if($class =='setting' && $func =='myprofile'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('call','myprofile'); 
                            echo site_url($segments); ?>">
                        <i class="icon-user"></i>
                        My Profile</a>
                    </li>

                    <li <?php if($class =='setting' && $func =='change_password'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('call','change_password'); 
                            echo site_url($segments); ?>">
                        <i class="icon-lock"></i>
                        Change Password</a>
                    </li>
                    
                    <li <?php if($class =='setting' && $func =='logout'){ echo "class='active'";}?>>
                        <a href="<?php $segments = array('login','logout'); 
                            echo site_url($segments); ?>">
                        <i class="fa fa-sign-out"></i>
                        Logout</a>
                    </li>
                    
                </ul>
            </li> 

            <!--<li class="<?php if( $class == 'call'){ echo "active open";}?>">
                <a href="<?php  echo base_url() ?>call/backup">
                    <i class="fa fa-gift"></i>
                    <span class="title">Backup Database</span>
                    <?php if( $class == 'call'){ echo '<span class="selected"></span>';}?>
                </a>
            </li>-->

        </ul>
        <!-- END SIDEBAR MENU -->
    </div>
</div>
<!-- END SIDEBAR -->
