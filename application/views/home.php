<!DOCTYPE html>

<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
<meta charset="utf-8"/>
<title> <?php if(isset($_SESSION['firm'])) echo $_SESSION['firm']; else echo 'Bharat Jewellers'; ?></title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta http-equiv="Content-type" content="text/html; charset=utf-8">
<meta content="" name="description"/>
<meta content="" name="author"/>
<?php include('include/head.php'); 	?>
</head>

<body class="page-header-fixed page-sidebar-closed-hide-logo">
<div class="clearfix">
</div>
<?php include('include/header.php'); ?>
<script type="text/javascript">
	var base_url = '<?php echo base_url() ?>';
</script>

<div class="page-container">

	<?php
		if($_SESSION['user_type_id'] == 1) 
			include('include/sidebar.php');  
		else{
	?>
		<style type="text/css">
		.page-content-wrapper .page-content{
			margin-left: 0;
		}
		</style>
	<?php } ?>
	<!-- BEGIN CONTENT -->
	<div class="page-content-wrapper">
		<?php 
			//ACCOUNT EXPIRY NOTICE
			$date1=date_create(date("d-m-Y"));
			$date2=date_create(date("d-m-Y", $_SESSION['accountExpireDate']));
			$diff=date_diff($date1,$date2);
			if($diff->format("%a") <= 7)
			{
				echo '<div class="alert alert-warning"><i data-dismiss="alert" class="icon-remove close"></i> <b>Attention!!</b> Your Account is going to Expire on <b>'.date("d-m-Y", $_SESSION["accountExpireDate"]).'</b>. Please contact your service provider to renew the account.</div>'; 
			}
			//Load the View
			$this->load->view($page);	 
		?>
	</div>
	<!-- END CONTENT -->
</div>
<?php include('include/footer.php');  ?>
<div class="loading" style="display:none;">
	<img src="<?php echo base_url();?>images/loading.gif"><span>Processing ...</span>
</div>
</body>
</html>