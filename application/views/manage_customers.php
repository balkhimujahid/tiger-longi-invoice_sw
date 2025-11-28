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
                    <div class="pull-right">
                        <a style="margin-top:3px" href="<?php echo base_url().'call/add_customer' ?>" class="btn default"><i class="icon-plus"></i> Add New</a>

                        <a style="margin-top:3px" href="<?php echo base_url().'call/print_customers' ?>" class="btn yellow"><i class="fa fa-print"></i> Print</a>
                    </div>
                </div>
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover" id="sample_6">
                        <thead>
                            <tr>
                                <th class="hide"></th>
                                <th>Sr No.</th>
                                <th>Name</th>
                                <th>Phone/Email</th>
                                <th>Address</th>
                                <th>GSTIN No</th>
                                <th>Created On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($clients->num_rows() > 0)
                            {
                                $i = 1;                    
                                foreach ($clients->result() as $row)
                                    {
                            
                            ?>
                            <tr id="row_id_<?php echo $row->cid ?>">
                                <td class="hide"></td>
                                <td><?php echo $i; ?></td>
                                <td><?php echo ucfirst($row->cname) ?></td>
                                <td><?php echo "<b>Ph:</b> ".$row->cphone."<br><b>Email:</b> ".$row->cemail; ?></td>
                                <td><?php echo $row->cadd; ?></td>
                                <td><?php echo $row->ctin ?></td>
                                <td><?php echo date("d-m-Y", $row->cregisDate) ?></td>
                                <td>
                                    <div class="clearfix">
                                        <a  href="<?php echo base_url().'call/add_customer/'.$row->cid ?>" data-toggle="tooltip" data-placement="top" title="Edit Client Record" class="btn btn-icon-only blue">
                                            <i class="icon-pencil"></i>
                                        </a>
                                        <a onclick="delete_record('customer','<?php echo $row->cid ?>');" href="javascript:;" class="btn btn-icon-only red" data-toggle="tooltip" data-placement="top" title="Click to Delete">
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