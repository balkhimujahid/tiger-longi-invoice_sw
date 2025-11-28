<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Call extends CI_Controller {
	
	public function __construct()
	{
        // Your own constructor code
        parent::__construct();
		$this->load->model('Main_model');
		$this->load->library('encrypt');
		$this->load->library('Pagination');
		$this->load->helper(array('form', 'url','email','custom_helper'));		
		$this->load->library('form_validation');
		//$this->load->library('session');
		date_default_timezone_set('Asia/Kolkata'); 
		ini_set('max_execution_time', 1800); //1800 seconds = 30 minutes
		
		if(isset($_SESSION['created_by']))
			define('LOGIN_ID',$_SESSION['created_by']);
	}

	function is_logged_in()
	{
		//$is_logged_in = $this->session->userdata('is_logged_in');
		if(isset($_SESSION['isBillingAdminLoginIn']) && $_SESSION['isBillingAdminLoginIn'] == TRUE)
		{
			return true;
		}
		else{
			redirect('/login', 'location', 301);
		}
	}

	public function index()
	{
		$data['myHelpers']=$this;
		if(!isset($_SESSION['isBillingAdminLoginIn']))
		{
			$this->load->view('login');
		}
		else
		{
			redirect('/call/create_bill', 'location', 301);			
		}
	}
	
	public function dashboard()
	{
		$data=$this->uri_check();
				
		$isLogged = $this->is_logged_in();
		if($isLogged)
		{
			$data['subThis']=$this;
			$data['my_this']=$this;
			//$option = array('where' => array('user_id' => $_SESSION['user_id']));
			/*$data['products'] = $this->Main_model->__callSelect('item_entry');
			$data['customers'] = $this->Main_model->__callSelect('customers');
			$data['billing'] = $this->Main_model->__callSelect('billing');*/

			$data['title'] = 'Admin Dashboard';
			$data['page'] = 'dashboard';
			$this->load->view('home',$data);
		}	
	}

	// Add Users Page
	public function add_client($user_id = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		//print_r($data);exit;
		$data['my_this']=$this;
		if($isLogged && $_SESSION['user_type_id'] == 1)
		{
			if(isset($_POST['submit']))
			{		
				extract($_POST,EXTR_OVERWRITE);
				$accountStartDate = strtotime($accountStartDate);
				$accountExpireDate = strtotime($accountExpireDate);
				if($user_id == '')	//Insert Record
				{
					$datai = array('full_name' => $full_name,'firm'=>$firm,'contact_no' => $contact_no,'address' => $address,
						'userStatus'=>$userStatus,'email' => $email,'username' => $username,'user_pass' => $this->Encrypt_pass($user_pass),'regisDate'=>time(),'user_type_id'=>2,'licenseKey'=>$licenseKey,'accountStartDate'=>$accountStartDate,'accountExpireDate'=>$accountExpireDate);					
					$uid = $this->Main_model->__callInsert('users',$datai);	
					$msg = "Client Added Successfully.";	
				}
				else 	//Edit Record
				{
					$where = array('user_id' => $user_id);
					$record = array('full_name' => $full_name,'firm'=>$firm,'contact_no' => $contact_no,'address' => $address,'userStatus'=>$userStatus,'email' => $email,'username' => $username,'user_pass' => $this->Encrypt_pass($user_pass),'licenseKey'=>$licenseKey,'accountStartDate'=>$accountStartDate,'accountExpireDate'=>$accountExpireDate);
					$update=$this->Main_model->__callUpdate('users',$where,$record);
					$msg = "Client updated Successfully.";					
				}	
				$_SESSION['msg']="<div class='alert alert-success'><i data-dismiss='alert' class='icon-remove close'></i> ".$msg."</div>";
				redirect('call/manage_clients','location','301');					
			}

			//Calling the user types
			/*$sql="select * from user_type where user_type.user_type_id != 1";
			$data['usertypes']=$this->Main_model->__callMasterquery($sql);	*/

			//Calling the data in case of edit
			if($user_id != NULL)
			{
				$sql="select * from users u where u.user_type_id != 1 AND u.user_id = ".$user_id;
				$data['user']=$this->Main_model->__callMasterquery($sql);	
			}
			$data['page'] = 'add_client';
			$this->load->view('home',$data);
		}	
		else
			redirect(base_url());
	}

	// Manage Users Page
	public function manage_clients()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		//print_r($data);exit;
		$data['my_this']=$this;
		if($isLogged && $_SESSION['user_type_id'] == 1)
		{
			//Calling the data
			$sql="select * from users u where u.user_type_id != 1 order by u.user_id desc";
			$data['all_users']=$this->Main_model->__callMasterquery($sql);	
			$data['page'] = 'manage_clients';
			$this->load->view('home',$data);
		}	
		else
			redirect(base_url());
	}
	
	//My Profile Page
	public function myprofile()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		//print_r($data);exit;
		$data['my_this']=$this;
		if($isLogged)
		{
			if(isset($_POST['submit']))
			{		
				extract($_POST,EXTR_OVERWRITE);
				
				$where = array('user_id' => $_SESSION['user_id']);
				$record = array('full_name' => $full_name,'firm'=>$firm,'contact_no' => $contact_no,'address' => $address,'email' => $email,'username' => $username);
				$update=$this->Main_model->__callUpdate('users',$where,$record);
				$msg = "Profile updated Successfully.";					
				$_SESSION['msg']="<div class='alert alert-success'><i data-dismiss='alert' class='icon-remove close'></i> ".$msg."</div>";
			}

			//Calling the data of logged in user
			$sql="select * from users u where u.user_id = ".$_SESSION['user_id'];
			$data['user']=$this->Main_model->__callMasterquery($sql);	
		
			$data['page'] = 'myprofile';
			$this->load->view('home',$data);
		}	
	}

	// Add Customer of client Page
	public function add_customer($cid = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged)
		{
			if(isset($_POST['submit']))
			{		
				extract($_POST,EXTR_OVERWRITE);
				$accountStartDate = strtotime($accountStartDate);
				$accountExpireDate = strtotime($accountExpireDate);
				if($cid == '')	//Insert Record
				{
					$datai = array('cname' => $cname,'cphone'=>$cphone,'ctin' => $ctin,'cadd' => $cadd,'cemail'=>$cemail,'cstate' => $cstate,'cstateCode'=>$cstateCode,'receiverName' => $receiverName,'recMobile' => $recMobile,'recAddress'=>$recAddress,'recGstin' => $recGstin,'recState' => $recState,'recStateCode'=>$recStateCode,'cregisDate'=>time(),'createdBy'=>LOGIN_ID,
					'pos' => $pos,'recPos' => $recPos,'cCity' => $ccity, 'cPincode' => $cpincode,'recCity' => $reccity, 'recPincode' => $recpincode);					
					$uid = $this->Main_model->__callInsert('customer',$datai);	
					$msg = "Client Added Successfully.";	
				}
				else 	//Edit Record
				{
					$where = array('cid' => $cid);
					$record = array('cname' => $cname,'cphone'=>$cphone,'ctin' => $ctin,'cadd' => $cadd,'cemail'=>$cemail,'cstate' => $cstate,'cstateCode'=>$cstateCode,'receiverName' => $receiverName,'recMobile' => $recMobile,'recAddress'=>$recAddress,'recGstin' => $recGstin,'recState' => $recState,'recStateCode'=>$recStateCode,'pos' => $pos,'recPos' => $recPos,'cCity' => $ccity, 'cPincode' => $cpincode,'recCity' => $reccity, 'recPincode' => $recpincode);
					$update=$this->Main_model->__callUpdate('customer',$where,$record);
					$msg = "Client updated Successfully.";					
				}	
				$_SESSION['msg']="<div class='alert alert-success'><i data-dismiss='alert' class='icon-remove close'></i> ".$msg."</div>";
				redirect('call/manage_customers','location','301');					
			}

			//Calling the data in case of edit
			if($cid != NULL)
			{
				$sql="select * from customer c where c.createdBy = ".LOGIN_ID." AND c.cid = ".$cid;
				$data['client']=$this->Main_model->__callMasterquery($sql);	
			}
			$data['page'] = 'add_customer';
			$this->load->view('home',$data);
		}	
	}

	// Manage Customer of clients Page
	public function manage_customers()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		//print_r($data);exit;
		$data['my_this']=$this;
		if($isLogged)
		{
			//Calling the data
			$sql="select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cid desc";
			$data['clients']=$this->Main_model->__callMasterquery($sql);	
			$data['page'] = 'manage_customers';
			$this->load->view('home',$data);
		}	
	}

	// print customers Page
	public function print_customers()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged)
		{
			//Calling the data
			$sql="select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients']=$this->Main_model->__callMasterquery($sql);	
			$data['page'] = 'print_customers';
			$this->load->view('home',$data);
		}	
	}

	public function create_bill()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		
		$data['my_this']=$this;
		if($isLogged)
		{
			if(isset($_POST['submit']))
			{
				extract($_POST,EXTR_OVERWRITE);	
				//echo "<pre>";print_r($_POST);exit;
				//First check the products existing
				$productExist = true;
				/*for($i=0; $i<count($pname); $i++)
				{
					if($pname[$i] != '' && $unit_price[$i] != '' && $qty[$i] != '' && $amount[$i] != '')
						$productExist = true;
				}*/

				if($productExist)
				{
					if($newgname != '') //Assign new customer name in gname
						$gname = $newgname;

					$billDate = strtotime($billDate);
					if($dispatchDate != '')
						$dispatchDate = strtotime($dispatchDate);
					else
						$dispatchDate = 0;
					
					if(isset($billing_id)) //Edit Billing info
					{
						$where = array('billing_id' => $billing_id);
						$datai = array('bill_no'=>$bill_no,'gname' => $gname,'mobile' => $mobile,'tin' => $tin,'billDate' =>$billDate,'address' =>$address,'dispathThrough'=>$dispathThrough,'bilttyNo'=>$bilttyNo,'dispatchDate'=>$dispatchDate,
							'paymode'=>$paymode,'deliveryTerms' =>$deliveryTerms,'vat'=>$vat,'vatType'=>$vatType,'total_amount'=>$total_amount,'net_amount'=>$net_amount,'vatAmt'=>$vatAmt,'billSession'=>$billSession,'declaration'=>$declaration,'enterKeyHits'=>$enterKeyHits);					
						$update = $this->Main_model->__callUpdate('billing',$where,$datai);	

						//First delete the product of bills and then enter them as new
						$delete = $this->Main_model->__callDelete('billing_product' ,$where);
						for($i=0; $i<count($pname); $i++)
						{ 
							if($pname[$i] != '' && $amount[$i] != '')
							{
								$data = array('pname' => $pname[$i],'batch' => $batch[$i],'unit_price' => $unit_price[$i],'qty' => $qty[$i],'qtyType' => $qtyType[$i],'amount' =>$amount[$i],'billing_id' => $billing_id);					
								$last_id=$this->Main_model->__callInsert('billing_product',$data);
							}
						}
						$_SESSION['msg']="<div class='alert alert-success'>
							<i data-dismiss='alert' class='icon-remove close'></i> Bill Updated Successfully</div>";
						redirect('call/print_bill/'.$billing_id,'location','301');					
					}
					else //Insert billing info
					{
						if(isset($pname))
						{
							$datai = array('bill_no'=>$bill_no,'gname' => $gname,'mobile' => $mobile,'tin' => $tin,'billDate' =>$billDate,'address' =>$address,'dispathThrough'=>$dispathThrough,'bilttyNo'=>$bilttyNo,'dispatchDate'=>$dispatchDate,
								'paymode'=>$paymode,'deliveryTerms' =>$deliveryTerms,'vat'=>$vat,'vatType'=>$vatType,'total_amount'=>$total_amount,'net_amount'=>$net_amount,'vatAmt'=>$vatAmt,'createdBy'=>LOGIN_ID,'billRegisDate'=>time(),'billSession'=>$billSession,'declaration'=>$declaration,'enterKeyHits'=>$enterKeyHits);					
							$billing_id=$this->Main_model->__callInsert('billing',$datai);	
							
							for($i=0; $i<count($pname); $i++)
							{
								if($pname[$i] != '' && $amount[$i] != '')
								{
									$data = array('pname' => $pname[$i],'batch' => $batch[$i],'unit_price' => $unit_price[$i],'qty' => $qty[$i],'qtyType' => $qtyType[$i],'amount' =>$amount[$i],'billing_id' => $billing_id);					
									$last_id=$this->Main_model->__callInsert('billing_product',$data);
								}
							}

							$_SESSION['msg']="<div class='alert alert-success'>
							<i data-dismiss='alert' class='icon-remove close'></i> Bill Created Successfully</div>";
							redirect('call/print_bill/'.$billing_id,'location','301');					
						}	
						else
						{
							$_SESSION['msg']="<div class='alert alert-danger'>
							<i data-dismiss='alert' class='icon-remove close'></i> Please select a product</div>";
						}	
					}
				}
				else{
					$_SESSION['msg']="<div class='alert alert-danger'>
							<i data-dismiss='alert' class='icon-remove close'></i> Please Enter the Item/Product in the Bill</div>";
				}				
			}
			
			//Setting up Finacial Year
			$today = strtotime(date("Y-m-d"));
	        $lastDateOfFincYear = strtotime(date("Y-03-31"));
	        if($today <= $lastDateOfFincYear){
	        	$billSession = (date('y')-1).'-'.date('y') ;
	        }
	        else{
	        	$billSession = date('y').'-'.(date('y')+1);
	        }
	        $data['billSession'] = $billSession; //to show on create bill page

	        //Create an entry of billing session in DB
	        $option = array('where' => array('session' => $billSession));
			$query = $this->Main_model->__callSelect('finacial_session',$option);
			if($query->num_rows() == 0) //If already exist then no need to insert
			{
				$rec = array('session'=>$billSession);					
				$billing_id=$this->Main_model->__callInsert('finacial_session',$rec);
			}

			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			//Call the last bill details for bill number
			$sql = "select * from billing b where b.billSession = '$billSession' order by b.billing_id desc limit 1";
			$last_bill = $this->Main_model->__callMasterquery($sql);
			if($last_bill->num_rows() > 0)
			{
				$rs = $last_bill->row();
				$data['bill_no'] = $rs->bill_no + 1;
			}
			else
				$data['bill_no'] = 1;
			
			$data['page'] = 'create_bill';
			$this->load->view('home',$data);
		}			
	}

	// Edit Full Bill
	public function edit_full_bill($billing_id = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		
		$data['my_this']=$this;
		if($isLogged)
		{
			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			//Calling the data
			$sql="select * from billing b where b.billing_id = ".$billing_id;
			$data['bill_details']=$this->Main_model->__callMasterquery($sql);

			$sql="select * from billing_product bp where bp.billing_id = ".$billing_id;
			$data['products']=$this->Main_model->__callMasterquery($sql);

			$data['page'] = 'edit_full_bill';
			$this->load->view('home',$data);
		}			
	}
	
	// Manage Bill Page
	public function manage_bill()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged)
		{
			//Calling the data
			$sql="select * from billing b order by b.billing_id DESC";
			$data['all_bills']=$this->Main_model->__callMasterquery($sql);	
			$data['page'] = 'manage_bill';
			$this->load->view('home',$data);
		}	
	}

	// print Bill Page
	public function print_bill($billing_id = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged && $billing_id != NULL)
		{
			//Calling the data
			$sql="select * from billing b where b.billing_id = ".$billing_id;
			$data['bill']=$this->Main_model->__callMasterquery($sql);

			$sql="select * from billing_product b where b.billing_id = ".$billing_id;
			$data['bill_prod']=$this->Main_model->__callMasterquery($sql);

			$data['page'] = 'print_bill';
			$this->load->view('home',$data);
		}	
	}
	
	//GST Billing 
	public function create_gstbill()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		
		//echo base64_decode("bG9uZ2l0aWdlcg==");exit;
		$data['my_this']=$this;
		if($isLogged)
		{
			if(isset($_POST['submit']))
			{
				extract($_POST,EXTR_OVERWRITE);	
				//echo "<pre>";print_r($_POST);exit;
				//First insert the customer info in DB
				if($cid == 0 && $newgname != '')
				{
					$datai = array('cname' => $newgname,'cphone'=>$mobile,'ctin' => $gstin,'cadd' => $address,'cemail'=>'','cstate' => $cstate,'cstateCode'=>$cstateCode,'receiverName' => $receiverName,'recMobile' => $recMobile,'recGstin'=>$recGstin,'recAddress' => $recAddress,'recState' => $recState,'recStateCode'=>$recStateCode,'cregisDate'=>time(),'createdBy'=>LOGIN_ID,
					'pos' => $pos,'recPos' => $recPos, 'cCity' => $ccity, 'cPincode' => $cpincode,'recCity' => $reccity, 'recPincode' => $recpincode
				);									
					$cid = $this->Main_model->__callInsert('customer',$datai);	
				}
				else{
					if(!empty($cid)){
						$custData = explode("_",$cid);
						$cid = $custData[1];
						$where = array('cid' => $cid);
						$record = array('receiverName' => $receiverName,'recMobile' => $recMobile,'recGstin'=>$recGstin,'recAddress' => $recAddress,'recState' => $recState,'recStateCode'=>$recStateCode, 'pos' => $pos,'recPos' => $recPos,'cCity' => $ccity, 'cPincode' => $cpincode,'recCity' => $reccity, 'recPincode' => $recpincode);
						$update=$this->Main_model->__callUpdate('customer',$where,$record);
					}
				}

				if($cid)
				{
					$billDate = strtotime($billDate);
					if($dispatchDate != '')
						$dispatchDate = strtotime($dispatchDate);
					else
						$dispatchDate = 0;

					if($cgst == '') $cgst = 0;
					if($sgst == '') $sgst = 0;
					if($igst == '') $igst = 0;
					if($other_charges == '') $other_charges = 0;
					$totalGst = ($cgstAmt+$sgstAmt+$igstAmt);
					
					if(isset($billing_id)) //Edit Billing info
					{
						$where = array('billing_id' => $billing_id);
						$datai = array('bill_no'=>$bill_no,'cid' => $cid,'billDate' =>$billDate,'reverseCharges'=>'','pono'=>$pono,'way_billno'=>$way_billno,'dispathThrough'=>$dispathThrough,'bilttyNo'=>$bilttyNo,'dispatchDate'=>$dispatchDate,'transMode'=>$transMode,'vehicleNo'=>$vehicleNo,'paymode'=>$paymode,'deliveryTerms' =>$deliveryTerms,'cgst'=>$cgst,'cgstAmt'=>$cgstAmt,'sgst'=>$sgst,'sgstAmt'=>$sgstAmt,'igst'=>$igst,'igstAmt'=>$igstAmt,'total_amount'=>$total_amount,'other_charges'=>$other_charges,'totalGst'=>$totalGst,'net_amount'=>$net_amount,'billSession'=>$billSession,'declaration'=>$declaration,'enterKeyHits'=>$enterKeyHits, 'tcs' => $tcs, 'tcsAmt' => $tcsAmt
						,'supply_type_code' => $supply_type_code, 'igst_on_intra' => $igst_on_intra, 'document_type' => $document_type, 'document_no' => $document_no, 'document_date' => $document_date);	

						$update = $this->Main_model->__callUpdate('gst_billing',$where,$datai);	

						//First delete the product of bills and then enter them as new
						//$delete = $this->Main_model->__callDelete('gst_billing_product',$where);
						for($i=0; $i<count($pname); $i++)
						{ 
							if($pname[$i] != '' && $amount[$i] != '')
							{
								//Calculating TAX of each item
								$cgstTaxAmt = 0; $sgstTaxAmt = 0; $igstTaxAmt = 0;
								if($cgst != '' && $cgst > 0)
									$cgstTaxAmt = ($amount[$i]/100)*$cgst;
								if($sgst != '' && $sgst > 0)
									$sgstTaxAmt = ($amount[$i]/100)*$sgst;
								if($igst != '' && $igst > 0)
									$igstTaxAmt = ($amount[$i]/100)*$igst;
								//update
								if(isset($bill_pr_id[$i]))
								{
									$bill_pr_Where = array('bill_pr_id' => $bill_pr_id[$i]);
									$bill_pr_Record = array('pname' => $pname[$i],'batch' => $batch[$i],'hsn_code' => $hsn_code[$i],'unit_price' => $unit_price[$i],'qty' => $qty[$i],'qtyType' => $qtyType[$i],'cgstTaxAmt'=>$cgstTaxAmt,'sgstTaxAmt'=>$sgstTaxAmt,'igstTaxAmt'=>$igstTaxAmt,'amount' =>$amount[$i],'billing_id' => $billing_id);					
									$bill_pr_Update=$this->Main_model->__callUpdate('gst_billing_product',$bill_pr_Where,$bill_pr_Record);
								}
								//Insert Record
								else
								{
									$data = array('pname' => $pname[$i],'batch' => $batch[$i],'hsn_code' => $hsn_code[$i],'unit_price' => $unit_price[$i],'qty' => $qty[$i],'qtyType' => $qtyType[$i],'cgstTaxAmt'=>$cgstTaxAmt,'sgstTaxAmt'=>$sgstTaxAmt,'igstTaxAmt'=>$igstTaxAmt,'amount' =>$amount[$i],'billing_id' => $billing_id);					
									$last_id=$this->Main_model->__callInsert('gst_billing_product',$data);
								}
							}
						}
						$_SESSION['msg']="<div class='alert alert-success'>
							<i data-dismiss='alert' class='icon-remove close'></i> Bill Updated Successfully</div>";
						redirect('call/print_gstbill/'.$billing_id,'location','301');					
					}
					else //Insert billing info
					{
						/*
						echo '<pre>';
						print_r($_POST);
						exit;
						*/

						if(!isset($tcs))
							$tcs = 0;
						if(!isset($tcsAmt))
							$tcsAmt = 0;
						
						if(isset($pname) && $pname[0] != '' && isset($amount) && $amount[0] != '')
						{
							$datai = array('bill_no'=>$bill_no,'cid' => $cid,'billDate' =>$billDate,'reverseCharges'=>'','pono'=>$pono,'way_billno'=>$way_billno,'dispathThrough'=>$dispathThrough,'bilttyNo'=>$bilttyNo,'dispatchDate'=>$dispatchDate,'transMode'=>$transMode,'vehicleNo'=>$vehicleNo,'paymode'=>$paymode,'deliveryTerms' =>$deliveryTerms,'cgst'=>$cgst,'cgstAmt'=>$cgstAmt,'sgst'=>$sgst,'sgstAmt'=>$sgstAmt,'igst'=>$igst,'igstAmt'=>$igstAmt,'total_amount'=>$total_amount,'other_charges'=>$other_charges,'totalGst'=>$totalGst,'net_amount'=>$net_amount,'createdBy'=>LOGIN_ID,'billRegisDate'=>time(),'billSession'=>$billSession,'declaration'=>$declaration,'enterKeyHits'=>$enterKeyHits, 'tcs' => $tcs, 'tcsAmt' => $tcsAmt
							,'supply_type_code' => $supply_type_code, 'igst_on_intra' => $igst_on_intra, 'document_type' => $document_type, 'document_no' => $document_no, 'document_date' => $document_date);					
							$billing_id=$this->Main_model->__callInsert('gst_billing',$datai);	
							
							for($i=0; $i<count($pname); $i++)
							{
								if($pname[$i] != '' && $amount[$i] != '')
								{
									//Calculating TAX of each item
									$cgstTaxAmt = 0; $sgstTaxAmt = 0; $igstTaxAmt = 0;
									if($cgst != '' && $cgst > 0)
										$cgstTaxAmt = ($amount[$i]/100)*$cgst;
									if($sgst != '' && $sgst > 0)
										$sgstTaxAmt = ($amount[$i]/100)*$sgst;
									if($igst != '' && $igst > 0)
										$igstTaxAmt = ($amount[$i]/100)*$igst;

									$data = array('pname' => $pname[$i],'batch' => $batch[$i],'hsn_code' => $hsn_code[$i],'unit_price' => $unit_price[$i],'qty' => $qty[$i],'qtyType' => $qtyType[$i],'cgstTaxAmt'=>$cgstTaxAmt,'sgstTaxAmt'=>$sgstTaxAmt,'igstTaxAmt'=>$igstTaxAmt,'amount' =>$amount[$i],'billing_id' => $billing_id);					
									$last_id=$this->Main_model->__callInsert('gst_billing_product',$data);
								}
							}

							$_SESSION['msg']="<div class='alert alert-success'>
							<i data-dismiss='alert' class='icon-remove close'></i> Bill Created Successfully</div>";
							redirect('call/print_gstbill/'.$billing_id,'location','301');					
						}	
						else
						{
							$_SESSION['msg']="<div class='alert alert-danger'>
							<i data-dismiss='alert' class='icon-remove close'></i> Please select a product</div>";
						}	
					}
				}
				else{
					$_SESSION['msg']="<div class='alert alert-danger'>
							<i data-dismiss='alert' class='icon-remove close'></i> Please Select or Enter the Customer Info</div>";
				}				
			}
			
			//Setting up Finacial Year
			$today = strtotime(date("Y-m-d"));
	        $lastDateOfFincYear = strtotime(date("Y-03-31"));
	        if($today <= $lastDateOfFincYear){
	        	$billSession = (date('y')-1).'-'.date('y') ;
	        }
	        else{
	        	$billSession = date('y').'-'.(date('y')+1);
	        }
	        $data['billSession'] = $billSession; //to show on create bill page

	        //Create an entry of billing session in DB
	        $option = array('where' => array('session' => $billSession));
			$query = $this->Main_model->__callSelect('finacial_session',$option);
			if($query->num_rows() == 0) //If already exist then no need to insert
			{
				$rec = array('session'=>$billSession);					
				$billing_id=$this->Main_model->__callInsert('finacial_session',$rec);
			}

			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			//Call the last bill details for bill number
			$sql = "select * from gst_billing b where b.billSession = '$billSession' order by b.billing_id desc limit 1";
			$last_bill = $this->Main_model->__callMasterquery($sql);
			if($last_bill->num_rows() > 0)
			{
				$rs = $last_bill->row();
				$data['bill_no'] = $rs->bill_no + 1;
			}
			else
				$data['bill_no'] = 1;
			
			$data['page'] = 'create_gstbill';
			$this->load->view('home',$data);
		}			
	}

	// Manage GST Bill Page
	public function manage_gstbill($str = NULL, $record_to_show = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged)
		{
			//Calling the data
			$per_page_limit = 30;
			$sql="select * from gst_billing b inner join customer c on c.cid = b.cid";

			//Search form attchment
			if (isset($_GET['submit'])) {
				extract($_GET);
				$from = strtotime(date($from));
				$to = strtotime(date($to));

				if (isset($cid) && $cid > 0) 
					$sql .= " AND b.cid = $cid";
				
				if($from != '' && $to != '')				
					$sql .= " AND b.billDate >= $from AND b.billDate <= $to";
				else if($from != '' && $to == '')
					$sql .= " AND b.billDate = $from";
				else if($from == '' && $to != '')
					$sql .= " AND b.billDate = $to";

				if (isset($recordsPerPage))
					$per_page_limit = $recordsPerPage;
			}

			//PAGINATION START
			//Calling the listing Record
			//echo $sql;
			$listings = $this->Main_model->__callMasterquery($sql);
			$data['total_rows'] = $listings->num_rows();

			//Pagination working 
			$config['base_url'] = base_url().'call/manage_gstbill/page';
			if(count($_GET) > 0) { $config['suffix'] = '?'. http_build_query($_GET, '', "&"); }
			$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
			
			$config["uri_segment"] = 4;
			$config['total_rows'] = $listings->num_rows();
			$config['per_page'] = $per_page_limit;			
			$this->pagination->initialize($config);
			if($record_to_show != NULL)
				$start_from = $record_to_show;
			else
				$start_from = 0;

			$data['record_msg'] = "<div class='pull-right'>Records are showing from <b>".($start_from+1)."</b> to <b>".($per_page_limit+$start_from)."</b> of <b>".$listings->num_rows()."</b> </div>";
			$data['page_links'] = $this->pagination->create_links();	

			$sql .= " order by b.billing_id DESC limit $start_from,$per_page_limit";
			$data['all_bills']=$this->Main_model->__callMasterquery($sql);
			$data['record_limit'] = $per_page_limit;

			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			$data['page'] = 'manage_gstbill';
			$this->load->view('home',$data);
		}	
	}

	// print GST Bill Page
	public function print_gstbill($billing_id = NULL,$bill_type = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged && $billing_id != NULL)
		{
			if($bill_type == 'performa'){
				$bill_table = "performa_bills";
				$prd_table = "performa_product";
				$data['bill_no_text'] = 'Performa';
				$data['heading'] = "PERFORMA INVOICE";
			}
			else{
				$bill_table = "gst_billing";
				$prd_table = "gst_billing_product";
				$data['heading'] = "GST INVOICE";
			}

			//Calling the data
			$sql="select * from $bill_table b inner join customer c on c.cid = b.cid where b.billing_id = ".$billing_id;
			$data['bill']=$this->Main_model->__callMasterquery($sql);

			$sql="select * from $prd_table b where b.billing_id = ".$billing_id;
			$data['bill_prod']=$this->Main_model->__callMasterquery($sql);

			$data['page'] = 'print_gstbill';
			$this->load->view('home',$data);
		}	
	}
	
	
	// Export Json of GST Bill Page
	public function export_gstbill($billing_id = NULL)
	{
		
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged && $billing_id != NULL)
		{
			$bill_table = "gst_billing";
			$prd_table = "gst_billing_product";
			
			$sql="select * from $bill_table b inner join customer c on c.cid = b.cid where b.billing_id = ".$billing_id;
			$bill_result=$this->Main_model->__callMasterquery($sql);
			$bill_row = $bill_result->row();

			$sql="select * from $prd_table b where b.billing_id = ".$billing_id;
			$bill_prod_result = $this->Main_model->__callMasterquery($sql);

			$bill_no = $bill_row->bill_no;
			if(strlen($bill_no) == 1)
				$bill_no = '000'.$bill_no;
			else if(strlen($bill_no) == 2)
				$bill_no = '00'.$bill_no;
			else if(strlen($bill_no) == 3)
				$bill_no = '0'.$bill_no;
			else
				$bill_no = $bill_no;

			//Start JSON
			$json_meta = array();
			$json_meta['Version'] = '1.1';
			
			$json_meta['TranDtls'] = array(
				"TaxSch"=>"GST",
				"SupTyp"=>$bill_row->supply_type_code,
				"IgstOnIntra"=>(($bill_row->supply_type_code == 'Yes')?'Y':'N'),
				"RegRev"=>null,
				"EcmGstin"=>null
			);
			
			$documentNo =  "LI/".$bill_row->billSession . "/". $bill_no;
			$json_meta['DocDtls'] = array(
				"Typ"	=>	(($bill_row->document_type == 'Tax Invoice')?'INV':$bill_row->document_type),
				"No"	=>	$documentNo,
				"Dt"	=> 	(!empty($bill_row->document_date))?str_replace('-','/',$bill_row->document_date):date("d/m/Y",time())
			);

			$pin = "334001";
			$json_meta['SellerDtls'] = array(
				'Gstin' => '08AACFL2159B1ZP',
				'LglNm' => 'LONGI INDUSTRIES',
				'TrdNm' => 'LONGI INDUSTRIES',
				'Addr1' => 'G1-83, Karni Industrial Area, Pugal Road, Bikaner',
				'Addr2' => 'H1-226-E, Karni Industrial Area, Pugal Road, Bikaner',
				"Loc"	=>	"BIKANER",
				"Pin" 	=> 	(int)$pin,
				"Stcd"	=>	"08",
				"Ph"	=>	"9929093297",
				"Em"	=>	"info@tigerlongi.com"
			);
			
			$pin = ($bill_row->cPincode) ? (int) $bill_row->cPincode : null;
			$phone = explode(",", $bill_row->cphone);
			if(isset($phone[0]))
				$buyerPhone = trim($phone[0]);
			else
				$buyerPhone = trim($bill_row->cphone);

			$json_meta['BuyerDtls'] = array(
				"Gstin"	=>	$bill_row->ctin,
				"LglNm"	=>	$bill_row->cname,
				"TrdNm"	=>	$bill_row->cname,
				"Pos"	=>	(!empty($bill_row->pos)) ? $bill_row->pos : $bill_row->cstateCode,
				"Addr1"	=>	$bill_row->cadd,
				"Addr2"	=>	null,
				"Loc"	=>	($bill_row->cCity) ? $bill_row->cCity : null,
				"Pin"	=>	$pin,
				"Stcd"	=>	strval($bill_row->cstateCode),
				"Ph"	=>	($buyerPhone) ? $buyerPhone : null,
				"Em"	=>	(!empty($bill_row->cemail)) ? $bill_row->cemail : null,
			);
			
			/*$json_meta['ValDtls'] = array(
				"AssVal"=>number_format($bill_row->total_amount,2, '.', ''),
				"IgstVal"=>number_format($bill_row->igstAmt,2, '.', ''),
				"CgstVal"=>number_format($bill_row->cgstAmt,2, '.', ''),
				"SgstVal"=>number_format($bill_row->sgstAmt,2, '.', ''),
				"CesVal"=>number_format(0,2, '.', ''),//$bill_row->cadd,
				"StCesVal"=>number_format(0,2, '.', ''),//$bill_row->cadd,
				"Discount"=>number_format(0,2, '.', ''),//$bill_row->cadd,
				"OthChrg"=>number_format($bill_row->other_charges,2, '.', ''),
				"RndOffAmt"=>number_format(0,2, '.', ''),
				"TotInvVal"=>number_format($bill_row->net_amount,2, '.', ''),
			);*/

			$json_meta['ValDtls'] = array(
				"AssVal" => (float) $bill_row->total_amount,
				"IgstVal"=> (float) $bill_row->igstAmt,
				"CgstVal"=> (float) $bill_row->cgstAmt,
				"SgstVal"=> (float) $bill_row->sgstAmt,
				"CesVal" => 0,
				"StCesVal" => 0,
				"Discount" => 0,
				"OthChrg" => (float) $bill_row->other_charges,
				"RndOffAmt" => 0,
				"TotInvVal" => (float)$bill_row->net_amount,
			);

			//Calculate other charges TAX and add with items
			$totalItems = $bill_prod_result->num_rows();
			$otherCharges = $bill_row->other_charges;
			$otherTax = 0;
			$otherTaxPerItem = 0;
			$otherCgstAmt = 0;
			$otherSgstAmt = 0;
			$otherIgstAmt = 0;

			if($otherCharges > 0) {
				//$totalTaxRate = ($bill_row->cgst + $bill_row->sgst + $bill_row->igst);

				if($bill_row->cgst > 0) {
					$otherCgstAmt = ($otherCharges / 100) * $bill_row->cgst;	
				}

				if($bill_row->sgst > 0) {
					$otherSgstAmt = ($otherCharges / 100) * $bill_row->sgst;	
				}

				if($bill_row->igst > 0) {
					$otherIgstAmt = ($otherCharges / 100) * $bill_row->igst;	
				}				

				$otherTax = $otherCgstAmt + $otherSgstAmt + $otherIgstAmt;
				if($otherTax > 0) {
					$otherTaxPerItem = $otherTax / $totalItems;
				}
			}

			
			if($bill_prod_result->num_rows() > 0)
			{
				$i=0;
				foreach($bill_prod_result->result() as $row)
				{
					$i++;
					$totalAmountWithTax = $row->amount + ($row->igstTaxAmt + $row->cgstTaxAmt + $row->sgstTaxAmt) + $otherTax;

					/*$cgstTaxAmt = ($bill_row->cgst > 0) ? ($row->cgstTaxAmt + $otherTaxPerItem) : $row->cgstTaxAmt;
					$sgstTaxAmt = ($bill_row->sgst > 0) ? ($row->sgstTaxAmt + $otherTaxPerItem) : $row->sgstTaxAmt;
					$igstTaxAmt = ($bill_row->igst > 0) ? ($row->igstTaxAmt + $otherTaxPerItem) : $row->igstTaxAmt;*/

					$cgstTaxAmt = $row->cgstTaxAmt;
					$sgstTaxAmt = $row->sgstTaxAmt;
					$igstTaxAmt = $row->igstTaxAmt;

					$json_meta['ItemList'][] = array(
						"SlNo" => strval($i),
						"PrdDesc" => $row->pname,
						"IsServc" => "N",
						"HsnCd" => $row->hsn_code,
						"Qty" => (float) $row->qty,
						"Unit" => ($row->qtyType == 'kg') ? "KGS" : ucwords($row->qtyType),
						"UnitPrice" => (!empty($row->unit_price)) ? (float) $row->unit_price : 0,
						"TotAmt" => (float) $row->amount,
						"Discount" => 0,
						"PreTaxVal"=> 0,
						"AssAmt" => (float) $row->amount,
						"GstRt" => (float) ($bill_row->cgst + $bill_row->sgst + $bill_row->igst),
						/*"IgstAmt"=> (float) ($bill_row->igst) ? $row->igstTaxAmt + $otherTaxPerItem : $row->igstTaxAmt,
						"CgstAmt"=> (float) ($bill_row->cgst) ? $row->cgstTaxAmt + $otherTaxPerItem : $row->cgstTaxAmt,
						"SgstAmt"=> (float) ($bill_row->sgst) ? $row->sgstTaxAmt + $otherTaxPerItem : $row->sgstTaxAmt,*/
						"IgstAmt"=> (float) $igstTaxAmt,
						"CgstAmt"=> (float) $cgstTaxAmt,
						"SgstAmt"=> (float) $sgstTaxAmt,
						"CesRt"=> 0,
						"CesAmt"=> 0,
						"CesNonAdvlAmt"=> 0,
						"StateCesRt"=> 0,
						"StateCesAmt"=> 0,
						"StateCesNonAdvlAmt"=> 0,
						"OthChrg"=> 0,
						"TotItemVal"=> (float) $totalAmountWithTax
					);
					
					/*$json_meta['ItemList'][] = array(
						"SlNo" => $i,
						"PrdDesc" => $row->pname,
						"IsServc" => "N",
						"HsnCd" => $row->hsn_code,
						"Qty" => $row->qty,
						"Unit" => ($row->qtyType == 'kg') ? "KGS" : ucwords($row->qtyType),
						"UnitPrice" => (!empty($row->unit_price))?number_format($row->unit_price,2, '.', ''):number_format(0,2, '.', ''),
						"TotAmt" => number_format($row->amount,2, '.', ''),
						"Discount" => number_format(0,2, '.', ''),
						"PreTaxVal"=> number_format(0,2, '.', ''),
						"AssAmt" => number_format($row->amount,2, '.', ''),
						"GstRt" => number_format(($row->igstTaxAmt + $row->cgstTaxAmt + $row->sgstTaxAmt),2, '.', ''),
						"IgstAmt"=> number_format($row->igstTaxAmt,2, '.', ''),
						"CgstAmt"=> number_format($row->cgstTaxAmt,2, '.', ''),
						"SgstAmt"=> number_format($row->sgstTaxAmt,2, '.', ''),
						"CesRt"=> number_format(0,2, '.', ''),
						"CesAmt"=> number_format(0,2, '.', ''),
						"CesNonAdvlAmt"=> number_format(0,2, '.', ''),
						"StateCesRt"=> number_format(0,2, '.', ''),
						"StateCesAmt"=> number_format(0,2, '.', ''),
						"StateCesNonAdvlAmt"=> number_format(0,2, '.', ''),
						"OthChrg"=> number_format(0,2, '.', ''),
						"TotItemVal"=> number_format($totalAmountWithTax,2, '.', '')
					);*/
				}
			}

			$finalJson[] = $json_meta;
			$file_name = ucfirst($bill_row->cname).'-'.$bill_row->bill_no;
			
			header('Content-type: application/json');
			//$json = json_encode($finalJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK );
			$json = json_encode($finalJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
			
			header('Content-disposition: attachment; filename='.$file_name.'.json');
			echo $json;
		}
	}

	//GST Billing Edit
	public function edit_gstbill($billing_id = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		
		$data['my_this']=$this;
		if($isLogged)
		{
			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			//Calling the data
			$sql="select * from gst_billing b inner join customer c on c.cid = b.cid where b.billing_id = ".$billing_id;
			$data['bill_details']=$this->Main_model->__callMasterquery($sql);

			$sql="select * from gst_billing_product bp where bp.billing_id = ".$billing_id;
			$data['products']=$this->Main_model->__callMasterquery($sql);
			
			$data['page'] = 'edit_gstbill';
			$this->load->view('home',$data);
		}			
	}	

	//Call the test details on billing printing
	function getBillTests()
	{
		$billing_id = $this->input->post('billing_id');		
		$sql="select * from billing_product b where b.billing_id = ".$billing_id;
		$tbl_prd = $this->Main_model->__callMasterquery($sql);
	
		if($tbl_prd -> num_rows() > 0)
		{
		   $prod_html = '';
		   foreach($tbl_prd->result() as $row)
		   {
		   	    $prod_html .= '<tr><td>'.$row->pname.'</td><td>'.$row->unit_price.'</td><td>'.$row->qty.' '.$row->qtyType.'</td><td>'.$row->amount.'</td></tr>';			   
		   }
		   $result = array('status' => 'ok', 'content' => $prod_html);
		   echo json_encode($result);
		   exit();		   
		}
		else
		{
			 // we don't hve any chat yet
			 $result = array('status' => 'false', 'content' => '');
		     echo json_encode($result);
			 exit();
		}
	}

	//Call the bill items on GST manage bill
	function getGstBillItems()
	{
		$billing_id = $this->input->post('billing_id');		
		$sql="select * from gst_billing_product b where b.billing_id = ".$billing_id;
		$tbl_prd = $this->Main_model->__callMasterquery($sql);
	
		if($tbl_prd -> num_rows() > 0)
		{
		   $prod_html = '';
		   foreach($tbl_prd->result() as $row)
		   {
		   	    $prod_html .= '<tr><td>'.$row->pname.'</td><td>'.$row->unit_price.'</td><td>'.$row->qty.' '.$row->qtyType.'</td><td>'.$row->amount.'</td></tr>';			   
		   }
		   $result = array('status' => 'ok', 'content' => $prod_html);
		   echo json_encode($result);
		   exit();		   
		}
		else
		{
			 // we don't hve any chat yet
			 $result = array('status' => 'false', 'content' => '');
		     echo json_encode($result);
			 exit();
		}
	}

	// Manage Report
	public function manage_report()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged)
		{
			//Call the customers
			$data['customers'] = $this->Main_model->__callSelect('customers');
			$data['users'] = $this->Main_model->__callSelect('users');

			//Creating conditions on filtring
			if(isset($_GET['submit']))
			{
				$sql="select * from billing b";

				extract($_GET);
				$data['c_id'] = $c_id;
				$data['from'] = $from;
				$data['user_id'] = $user_id;
				$data['to'] = $to;

				if($c_id != '' && $user_id != '' && ($from != '' || $to != ''))	//Search on doctors and test base base
					$sql .= " where b.c_id = ".$c_id." AND b.user_id = ".$user_id." AND";
				else if($c_id != '' && $user_id != '' && ($from != '' || $to != ''))	
					$sql .= " where b.c_id = ".$c_id." AND b.user_id = ".$user_id." AND";
				else if($c_id == '' && $user_id != '' && ($from != '' || $to != ''))	
					$sql .= " where b.user_id = ".$user_id." AND";
				else if($c_id != '' && $user_id == '' && ($from != '' || $to != ''))	
					$sql .= " where b.c_id = ".$c_id." AND";
				else if($c_id != '' && $user_id != '')	//Search on doctors and test base base
					$sql .= " where b.c_id = ".$c_id;
				else if($c_id != '' && $user_id != '')	
					$sql .= " where b.c_id = ".$c_id;
				else if($c_id == '' && $user_id != '')	
					$sql .= " where b.user_id = ".$user_id;
				else if($c_id != '' && $user_id == '')	
					$sql .= " where b.c_id = ".$c_id;
				else
					$sql .= " where";

				//Attach the date condition
				if($from != '' || $to != '')
				{
					$from = strtotime($from);
					$to = strtotime($to);
					if($from != '' && $to != '')				
						$sql .= " b.date_regis >= $from AND b.date_regis <= $to";
					else if($from != '' && $to == '')
						$sql .= " b.date_regis >= $from";
					else if($from == '' && $to != '')
						$sql .= " b.date_regis <= $to";
				}
				
				$sql .= " order by b.billing_id DESC";
				$data['all_bills']=$this->Main_model->__callMasterquery($sql);					
			}
			else{
				$data['c_id'] = '';
				$data['from'] = '';
				$data['to'] = '';
				$data['user_id'] = '';
			}
			$data['page'] = 'manage_report';
			$this->load->view('home',$data);
		}	
	}

	//Call the Customer details for create bill
	function getCustomerInfo($cid = NULL)
	{
		if($cid != NULL)
		{
			$option = array('where' => array('cid' => $cid));
			$query=$this->Main_model->__callSelect('customer',$option);
			$userRecord = array();
			if($query->num_rows() > 0)
			{
				
				foreach($query->result() as $row)
				{
					$userRecord[] = json_decode(json_encode($row), True);
				}
			} 
			echo json_encode($userRecord);
			exit;
		}
	}

	//Create Performa Bill
	public function create_performa()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		
		$data['my_this']=$this;
		if($isLogged)
		{
			if(isset($_POST['submit']))
			{
				extract($_POST,EXTR_OVERWRITE);	
				//echo "<pre>";print_r($_POST);exit;
				//First insert the customer info in DB
				if($cid == 0 && $newgname != '')
				{
					$datai = array('cname' => $newgname,'cphone'=>$mobile,'ctin' => $gstin,'cadd' => $address,'cemail'=>'','cstate' => $cstate,'cstateCode'=>$cstateCode,'receiverName' => $receiverName,'recMobile' => $recMobile,'recGstin'=>$recGstin,'recAddress' => $recAddress,'recState' => $recState,'recStateCode'=>$recStateCode,'cregisDate'=>time(),'createdBy'=>LOGIN_ID,'createdFrom'=>'performa');									
					$cid = $this->Main_model->__callInsert('customer',$datai);	
				}
				else{
					if(!empty($cid)){
						$custData = explode("_",$cid);
						$cid = $custData[1];
						$where = array('cid' => $cid);
						$record = array('receiverName' => $receiverName,'recMobile' => $recMobile,'recGstin'=>$recGstin,'recAddress' => $recAddress,'recState' => $recState,'recStateCode'=>$recStateCode);
						$update=$this->Main_model->__callUpdate('customer',$where,$record);
					}
				}

				if($cid)
				{
					$billDate = strtotime($billDate);
					if($dispatchDate != '')
						$dispatchDate = strtotime($dispatchDate);
					else
						$dispatchDate = 0;

					if($cgst == '') $cgst = 0;
					if($sgst == '') $sgst = 0;
					if($igst == '') $igst = 0;
					if($other_charges == '') $other_charges = 0;
					$totalGst = ($cgstAmt+$sgstAmt+$igstAmt);
		
					if(isset($pname) && $pname[0] != '' && isset($amount) && $amount[0] != '')
					{
						$datai = array('bill_no'=>$bill_no,'cid' => $cid,'billDate' =>$billDate,'reverseCharges'=>'','pono'=>$pono,'way_billno'=>$way_billno,'dispathThrough'=>$dispathThrough,'bilttyNo'=>$bilttyNo,'dispatchDate'=>$dispatchDate,'transMode'=>$transMode,'vehicleNo'=>$vehicleNo,'paymode'=>$paymode,'deliveryTerms' =>$deliveryTerms,'cgst'=>$cgst,'cgstAmt'=>$cgstAmt,'sgst'=>$sgst,'sgstAmt'=>$sgstAmt,'igst'=>$igst,'igstAmt'=>$igstAmt,'total_amount'=>$total_amount,'other_charges'=>$other_charges,'totalGst'=>$totalGst,'net_amount'=>$net_amount,'createdBy'=>LOGIN_ID,'billRegisDate'=>time(),'billSession'=>$billSession,'declaration'=>$declaration,'enterKeyHits'=>$enterKeyHits);					
						$billing_id=$this->Main_model->__callInsert('performa_bills',$datai);	
						
						for($i=0; $i<count($pname); $i++)
						{
							if($pname[$i] != '' && $amount[$i] != '')
							{
								//Calculating TAX of each item
								$cgstTaxAmt = 0; $sgstTaxAmt = 0; $igstTaxAmt = 0;
								if($cgst != '' && $cgst > 0)
									$cgstTaxAmt = ($amount[$i]/100)*$cgst;
								if($sgst != '' && $sgst > 0)
									$sgstTaxAmt = ($amount[$i]/100)*$sgst;
								if($igst != '' && $igst > 0)
									$igstTaxAmt = ($amount[$i]/100)*$igst;

								$data = array('pname' => $pname[$i],'batch' => $batch[$i],'hsn_code' => $hsn_code[$i],'unit_price' => $unit_price[$i],'qty' => $qty[$i],'qtyType' => $qtyType[$i],'cgstTaxAmt'=>$cgstTaxAmt,'sgstTaxAmt'=>$sgstTaxAmt,'igstTaxAmt'=>$igstTaxAmt,'amount' =>$amount[$i],'billing_id' => $billing_id);					
								$last_id=$this->Main_model->__callInsert('performa_product',$data);
							}
						}

						$_SESSION['msg']="<div class='alert alert-success'>
						<i data-dismiss='alert' class='icon-remove close'></i> Bill Created Successfully</div>";
						redirect('call/print_gstbill/'.$billing_id.'/performa','location','301');					
					}	
					else
					{
						$_SESSION['msg']="<div class='alert alert-danger'>
						<i data-dismiss='alert' class='icon-remove close'></i> Please select a product</div>";
					}	
				}
				else{
					$_SESSION['msg']="<div class='alert alert-danger'>
							<i data-dismiss='alert' class='icon-remove close'></i> Please Select or Enter the Customer Info</div>";
				}				
			}
			
			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			$data['bill_no'] = 'performa';
			
			$data['page'] = 'create_performa';
			$this->load->view('home',$data);
		}			
	}
	
	//Manage Performa Bill Page
	public function manage_performa($str = NULL, $record_to_show = NULL)
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		$data['my_this']=$this;
		if($isLogged)
		{
			//Calling the data
			$per_page_limit = 30;
			$sql="select * from performa_bills b inner join customer c on c.cid = b.cid";

			//Search form attchment
			if (isset($_GET['submit'])) {
				extract($_GET);
				$from = strtotime(date($from));
				$to = strtotime(date($to));

				if (isset($cid) && $cid > 0) 
					$sql .= " AND b.cid = $cid";
				
				if($from != '' && $to != '')				
					$sql .= " AND b.billDate >= $from AND b.billDate <= $to";
				else if($from != '' && $to == '')
					$sql .= " AND b.billDate = $from";
				else if($from == '' && $to != '')
					$sql .= " AND b.billDate = $to";

				if (isset($recordsPerPage))
					$per_page_limit = $recordsPerPage;
			}

			//PAGINATION START
			//Calling the listing Record
			//echo $sql;
			$listings = $this->Main_model->__callMasterquery($sql);
			$data['total_rows'] = $listings->num_rows();

			//Pagination working 
			$config['base_url'] = base_url().'call/manage_performa/page';
			if(count($_GET) > 0) { $config['suffix'] = '?'. http_build_query($_GET, '', "&"); }
			$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
			
			$config["uri_segment"] = 4;
			$config['total_rows'] = $listings->num_rows();
			$config['per_page'] = $per_page_limit;			
			$this->pagination->initialize($config);
			if($record_to_show != NULL)
				$start_from = $record_to_show;
			else
				$start_from = 0;

			$data['record_msg'] = "<div class='pull-right'>Records are showing from <b>".($start_from+1)."</b> to <b>".($per_page_limit+$start_from)."</b> of <b>".$listings->num_rows()."</b> </div>";
			$data['page_links'] = $this->pagination->create_links();	

			$sql .= " order by b.billing_id DESC limit $start_from,$per_page_limit";
			$data['all_bills']=$this->Main_model->__callMasterquery($sql);
			$data['record_limit'] = $per_page_limit;

			//Call the Customers
			$sql = "select * from customer c where c.createdBy = ".LOGIN_ID." order by c.cname";
			$data['clients'] = $this->Main_model->__callMasterquery($sql); 

			$data['page'] = 'manage_performa';
			$this->load->view('home',$data);
		}	
	}

	public function change_password()
	{
		$data['subThis']=$this;
		$isLogged = $this->is_logged_in();
		$data=$this->uri_check();
		if($isLogged)
		{
			if(isset($_POST['submit']))
			{
				extract($_POST,EXTR_OVERWRITE);
				$this->form_validation->set_error_delimiters('<div class="alert alert-block alert-danger fade in">', '</div>');
				$this->form_validation->set_rules('currentpass','Current Password','required|callback_matchPass');
				$this->form_validation->set_rules('newpass', 'New Password', 'required|matches[confpass]');
				$this->form_validation->set_rules('confpass', 'Confirm Password', 'required');
				if($this->form_validation->run() != FALSE)
				{
					
					$password = $this->Encrypt_pass($newpass);
					
					$where=array('user_id' => $_SESSION['user_id']);					
					$record=array('user_pass'=>$password);
				
					$update=$this->Main_model->__callUpdate('users',$where,$record);
					$_SESSION['message'] = '<div class="alert alert-success alert-block fade in">
                                <h4><i class="icon-ok-sign"></i>Success!</h4><p>Your Password is changed successfully</p></div>';
					redirect('call/change_password','location','301');					
				}
			}
			$data['page'] = 'change_pass';
			$this->load->view('home',$data);
		}	
	}

	public function logout()
	{
		session_destroy();
		redirect('../','location', 301);
	}

	//Status set	
	public function status()
	{
		extract($_POST, EXTR_OVERWRITE);
		$ch_status = $status;	
		$type = $table;	
		switch($type)
		{
			case 'users':
			$tbl='users';
			$record_id = 'user_id';
			$sts='userStatus';
			break;	

			case 'billing':
			$tbl='billing';
			$record_id = 'billing_id';
			$sts='billStatus';
			break;	

			case 'gst_billing':
			$tbl='gst_billing';
			$record_id = 'billing_id';
			$sts='billStatus';
			break;

			case 'performa_bills':
			$tbl='performa_bills';
			$record_id = 'billing_id';
			$sts='billStatus';
			break;	
		}
		//$c_id = $this->Decrypt_Id($_GET['c_id']);
		$where = array("$record_id" => $id);
		$record = array("$sts" =>"$ch_status");
		$update=$this->Main_model->__callUpdate($tbl,$where,$record);
		
		if($update)
			echo "true";
		else
			echo "false";				
	}

	public function delete()
	{	
		//print_r($str);exit;
		//$isLogged = $this->is_emp_logged_in();
		extract($_POST, EXTR_OVERWRITE);
		if($table == NULL && $id == NULL)
		{
			redirect(base_url());
		}	
		$type = $table;
		//$link_id = $this->Decrypt_Id($id);
		$link_id = $id;
			
		switch($type)
		{
			case 'users':
			$tbl='users';
			$record_id = 'user_id';
			break;	
			
			case 'billing':
			$tbl='billing';
			$record_id = 'billing_id';
			break;

			case 'customer':
			$tbl='customer';
			$record_id = 'cid';
			break;

			case 'billing_product':
			$tbl='billing_product';
			$record_id = 'bill_pr_id';
			break;

			case 'gst_billing_product':
			$tbl='gst_billing_product';
			$record_id = 'bill_pr_id';
			break;
		}
		$where = array("$record_id" => $link_id);
		//Check Existing of record with other record
		$check_exsitence = false;
		if($tbl == 'category')
		{
			$table_record = array('table'=>"category",'checking_tbl'=>"products",'field'=>"cat_id",'link_id'=>$link_id,'url'=>'manage_category');
			$check_exsitence = $this->checking_existing($table_record);													
		}
		if($check_exsitence)
		{
			echo "exist";exit; //Will not run ahead	
		}
		else
		{
			$delete = $this->Main_model->__callDelete($tbl ,$where);
			if($tbl == 'billing')	//Delete the billing Item if table is billing
			{
				$where = array("$record_id" => $link_id);
				$delete = $this->Main_model->__callDelete('billing_product' ,$where);

				//Update the bill no of previous and after record of this bill
				//$sql = "update billing set bill_no = bill_no - 1 where billing_id > $link_id";	
				//$this->Main_model->__callMasterquery($sql);
			}

			if($delete)
				echo  "true";		
			else
				echo "false";
		}		
	}

	// Checking of Record Existing in another table 
	public function checking_existing($tables_record = array())
	{	
		$counter = 0;
		$tbl = $tables_record['table'];
		$checking_tbl[] = $tables_record['checking_tbl'];
		$field = $tables_record['field'];
		$link_id =  $tables_record['link_id'];
		$url =  $tables_record['url'];
		if(isset($tables_record['checking_tbl2']))
		{
			$checking_tbl[] = $tables_record['checking_tbl2'];
		}
		
		foreach($checking_tbl as $tbl)
		{			
			$sql="select * from $tbl where $tbl.$field = $link_id";
			$data['tbl_data']=$this->Main_model->__callMasterquery($sql);			
			if($data['tbl_data']->num_rows() > 0)
			{
				$counter = $counter+1;
			}
		}		
		if($counter > 0)
			return true; 								
		else
			return false;					
	}
	
	public function uri_check()
	{		
		$str=uri_string();
		$strs=explode("/",$str);
		$data['class']='main';
		if( isset($strs[1])) 
		{  
			$data['func']=$strs[1]; 
			switch ($strs[1])
			{	
				case 'add_client': case 'manage_clients': case 'customerProfile':
				$data['class']='clients';break;

				case 'create_bill': case 'view_bill': case 'manage_bill':case 'edit_full_bill':
				$data['class']='billing';break;

                case 'setting': case 'change_password': case 'myprofile':
				$data['class']='setting';break;
			}
			
		}
		else $data['func']='home';

		return $data;
	}

	public function get_uniqe_code($param)
	{		
		$temp = substr(md5(uniqid($param, true)), 0, 8);
		$option = array('where' => array('user_code' => $temp));
		$query=$this->Main_model->__callSelect('users',$option);
		
		if($query->num_rows() > 0)
		{
			return $this->substr(md5(uniqid($param, true)), 0, 8);
		}
		
		return $temp;
	}
	
	public function get_reset_code($param)
	{
		$temp = substr(md5(uniqid($param, true)), 0, 8);
		$option = array('where' => array('user_reset_code' => $temp));
		$query=$this->Main_model->__callSelect('users',$option);
		
		if($query->num_rows() > 0)
		{
			return $this->substr(md5(uniqid($param, true)), 0, 8);
		}
		
		return $temp;
	}

	/***** call_back function  *****/	
	function check_default($post_string)
	{
	  return $post_string == '-1' ? FALSE : TRUE;
	}
	
	public function matchPass($str)
	{		
		$this->form_validation->set_message('matchPass', 'Your %s is wrong.'); 
		$password = $this->Encrypt_pass($str);
		$option = array('where' => array('user_id' => $_SESSION['user_id'],'user_pass'=>$password));
		$query=$this->Main_model->__callSelect('users',$option);
		if($query->num_rows() > 0)
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
    }
	
	public function Encrypt_It($data,$cryptKey)
	{
		//return substr(md5($data), 0, 6).dechex($data);
		return base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $data, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
	}
	
	public function Encrypt_Id($id)
	{
		return substr(md5($id), 0, 6).dechex($id);
	}

	public function Decrypt_Id($id)
	{
		$md5_8 = substr($id, 0, 6);
		$real_id = hexdec(substr($id, 6));
		return ($md5_8==substr(md5($real_id), 0, 6)) ? $real_id : 0;
	}

	public function Encrypt_pass($password)
	{
		return base64_encode($password);
	}
	public function Dycrypt_pass($password)
	{
		return base64_decode($password);
	}
	
/***** close call_back function  *****/		
}

/* End of file call.php */
/* Location: ./application/controllers/call.php */
