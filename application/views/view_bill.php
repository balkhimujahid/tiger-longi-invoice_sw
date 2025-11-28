<script type="text/javascript">
    
    function printNow()
    {
        //$("#topTitle").hide();
        $("#actionButton").hide();
        $("#pagetitle").hide();
        $("#mainDiv").removeClass('green');
        //$("#mainDiv").css('margin-top','150px');
        window.print();
        setTimeout(function(){
            $("#topTitle").show();
            $("#actionButton").show();
            $("#pagetitle").show();
            $("#mainDiv").addClass('green');
            //$("#mainDiv").css('margin-top','0px');
        },1000);
        
    }

</script>

<style type="text/css">
    
    input{
        border: none !important;
    }

</style>

<!-- BEGIN PAGE CONTENT-->
<?php
    if($bill->num_rows() > 0)
    {
        $row = $bill->row();
        $cname = '';
        if($row->c_id != 0)
        {
            $option = array('where' => array('c_id' => $row->c_id));
            $query=$this->Main_model->__callSelect('customers',$option);
            if($query->num_rows() > 0)
            {
                $rs = $query->row();
                $cname = $rs->full_name;
            }
        }
        else
            $cname = $row->gname;
    
?>
<div class="invoice">
    <div class="row invoice-logo">
        <div class="col-xs-3 invoice-logo-space">
            <img src="<?php echo base_url(); ?>images/logo.png" class="img-responsive" alt=""/>
        </div>
        <div class="col-xs-9">
             <p style="float: right;position: relative;top: 40px;"> Bill Number: <?php echo $row->bill_no ?> </p>
        </div>
    </div>
    <hr/>
    <div class="row">
    <?php if(isset($_SESSION['msg']))
                {
                    echo $_SESSION['msg'];
                    unset($_SESSION['msg']);
                }               
            ?>
    
        <div class="col-md-12" id="tableWindow" >
            <div class="row">
                <div class="col-xs-12">
                    <div class="portlet box green" id="mainDiv">
                    <div class="portlet-title">
                        <div class="caption" id="pagetitle">
                            <i class="fa fa-list"></i>Bill Details
                        </div>
                    </div>

                    <div class="portlet-body">
                        <form name="frmdata" class="form-horizontal" id ="form_sample_1" method="POST" action="<?php echo base_url() ?>call/create_bill" enctype="multipart/form-data">   
                                <div class="form-body" >
                                   
                                    <div class="row invoice-logo" id="topTitle">
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Customer Name</label>
                                                <div class="col-md-8">
                                                     <input disabled="disabled" type="text" id="gname" name="gname"  value="<?php echo $cname ?>" data-required="1" class="form-control"/>                                                           
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Mobile Number</label>
                                                <div class="col-md-8">
                                                     <input type="text" disabled="disabled" id="mobile" name="mobile"  value="<?php echo $row->mobile ?>" class="form-control"/>                                                           
                                                </div>
                                            </div>
                                        </div>
                                    </div>
 
                                    <div class="col-md-12" style="margin-bottom:30px" >
                                        <table id="orderTable" class="table table-striped table-bordered table-hover dataTable no-footer" role="grid" aria-describedby="sample_2_info">
                                           <tr>
                                                <th>Sr No</th>
                                                <th>Product</th>  
                                                <th>Unit Price</th>
                                                <th>Qty</th>
                                                <th>Amount</th>                                    
                                            </tr> 
                                           <?php
                                                $sql="select * from billing_product bp inner join item_entry ie on ie.entryID = bp.p_id where bp.billing_id = ".$row->billing_id;
                                                $products = $this->Main_model->__callMasterquery($sql);
                                                $i = 1;
                                                if($products->num_rows() > 0)
                                                {
                                                    foreach ($products->result() as $prow)
                                                    {
                                            ?>
                                            <tr>
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $prow->p_name ?></td>  
                                                <td><?php echo $prow->unit_price ?></td>
                                                <td><?php echo $prow->qty ?></td>
                                                <td><?php echo $prow->amount ?></td>                                    
                                            </tr>   
                                            <?php $i++; }} ?>                                                     
                                        </table> 
                                    </div>

                                    <div class="col-xs-3">
                                        <p><b>Payment Mode: </b><br><span>
                                            <?php if($row->payment_type == 'cust'){ echo $cname."<br>".$row->mobile; } else { echo ucfirst($row->payment_type); }  ?>
                                        </span></p>
                                    </div>

                                    <div class="col-xs-9" style="text-align:right" >
                                        <p>
                                            <b>Total Amount: </b><span id="billTotal"><?php echo $row->total_amount ?></span><br>
                                            <b>Discount: </b><span id="discountAmount"><?php echo $row->discount_amt. ' ('.$row->discount.'%)' ?></span><br>
                                            <b>Net Amount: </b><span id="netTotal"><?php echo $row->net_amount ?></span>
                                        </p>                                        
                                    </div>

                                    <div class="col-xs-12" style="margin-top:20px" >
                                        <p><b>Created By: </b>
                                            <span>
                                                <?php 
                                                    $option = array('where' => array('user_id' => $row->create_by));
                                                    $query=$this->Main_model->__callSelect('users',$option);
                                                    if($query->num_rows() > 0)
                                                    {
                                                        $rs = $query->row();
                                                        echo $rs->full_name;
                                                    }
                                                ?>
                                            </span></p>
                                    </div>
                                </div>

                                <div class="form-actions" id="actionButton">
                                    <div class="row">
                                        <div class="col-md-offset-3 col-md-9">
                                            <button type="button" id="printBtn" onclick="printNow()"  class="btn blue">Print</button>
                                            <button type="button" id="printBtn" onclick="history.go(-1)"  class="btn red">Back</button>                                                                             
                                        </div>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
                </div>                
            </div>            
        </div>
    </div>
</div>
<?php } ?>
<!-- END PAGE CONTENT-->
</div>
</div>
<!-- END CONTENT -->