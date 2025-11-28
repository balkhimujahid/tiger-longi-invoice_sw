<div class="page-content">
    <?php if(isset($_SESSION['msg']))
        {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }                      
    ?>
    <div id="alert"></div>
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
        <!--Record TAble Start-->
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet box blue-hoki">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-users"></i>Manage All Clients
                    </div>
                    <div class="tools">
                    </div>
                </div>
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover" id="sample_6">
                        <thead>
                            <tr>
                                <th class="hide"></th>
                                <th>Sr No.</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Login Detail</th>
                                <th>Valid Till</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($all_users->num_rows() > 0)
                            {
                                $i = 1;                    
                                foreach ($all_users->result() as $row)
                                    {
                            
                            ?>
                            <tr id="row_id_<?php echo $row->user_id ?>">
                                <td class="hide"></td>
                                <td><?php echo $i; ?></td>
                                <td><?php echo ucfirst($row->full_name). "<br><b>Ph:</b> ".$row->contact_no; ?></td>
                                <td><?php echo $row->address; ?></td>
                                <td><?php echo "<b>Email:</b> ".$row->email."<br><b>Username</b>: ".$row->username."<br><b>Password:</b> ".$my_this->Dycrypt_pass($row->user_pass) ?></td>                     
                                <td><?php echo date("d/m/Y", $row->accountStartDate).' - '.date("d/m/Y", $row->accountExpireDate) ?></td>
                                <td>
                                    <div class="clearfix">
                                        <a  href="<?php echo base_url().'call/add_client/'.$row->user_id ?>" data-toggle="tooltip" data-placement="top" title="Edit Client Record" class="btn btn-icon-only default">
                                            <i class="icon-pencil"></i>
                                        </a>
                                        <a onclick="setStatus('users','<?php echo $row->user_id ?>','0');" style="<?php if($row->userStatus == '0'){ echo "display:none"; }?>" id="activate_<?php echo $row->user_id ?>" href="javascript:;" data-toggle="tooltip" data-placement="top" title="Click to Deactivate" class="btn btn-icon-only green">
                                            <i class="icon-check"></i>
                                        </a>
                                        <a onclick="setStatus('users','<?php echo $row->user_id ?>','1');"  style="<?php if($row->userStatus == '1'){ echo "display:none";}?>" id="deactivate_<?php echo $row->user_id ?>" href="javascript:;" data-toggle="tooltip" data-placement="top" title="Click to Activate" class="btn btn-icon-only yellow">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a onclick="delete_record('users','<?php echo $row->user_id ?>');" href="javascript:;" class="btn btn-icon-only red" data-toggle="tooltip" data-placement="top" title="Click to Delete">
                                            <i class="icon-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php  $i++; }} ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
        <!--Record TAble End-->
    </div>
    <!-- END PAGE CONTENT-->
</div>