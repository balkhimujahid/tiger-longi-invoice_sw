<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
        $this->load->model('Main_model');
        $this->load->helper(array('form', 'url','email'));	
        date_default_timezone_set('Asia/Kolkata'); 	
		//$this->load->library('session');
            // Your own constructor code		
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
			redirect('/call/create_gstbill', 'location', 301);			
		}
	}
	
	public function userLogin()
	{
		//$this->load->library('session');		
		if(isset($_SESSION['isBillingAdminLoginIn']) && $_SESSION['isBillingAdminLoginIn'] == True)
		{
			redirect('/call/create_gstbill', 'location', 301);
		}
		else
		{
			$data=array();
			
			if(isset($_POST['username']))
			{				
				$this->load->model('Main_model');
				extract($_POST);
				$password = $this->Encrypt_Password($password);
				
				$sql = "select * from users u where (u.username = '$username' OR u.email = '$username') AND u.user_pass = '$password'";

				//$option = array('where' => array('username' => $username, 'user_pass' => $password));
				$query=$this->Main_model->__callMasterquery($sql);
				$user_rec = $query->row();
				if($query->num_rows() > 0 )
				{
					$user_rec = $query->row();
					$acStartDate = $user_rec->accountStartDate;
					$acExpDate = $user_rec->accountExpireDate;
					$today = strtotime(date("Y-m-d"));

					//Calculate days difference b/w today and expiry date
					$date1=date_create(date("d-m-Y"));
					$date2=date_create(date("d-m-Y", $acExpDate));
					$diff=date_diff($date1,$date2);
					$diff = $diff->format("%R%a");

					if($user_rec->userStatus == '1')
					{
						//Check account validity
						if($user_rec->user_type_id != 1 && $diff < 0)
						{
							$_SESSION['msg']='<div class="alert alert-danger"><button class="close" data-close="alert"></button><span><b>Sorry!!</b> Your license key is expired now. You can not login. Please contact to your service provider</span></div>';
							redirect('/login/', 'location', 301);			
						}
						//exit;
						$data = array(
							'user_id' => $user_rec->user_id,
							'created_by' => $user_rec->user_id,
							'username' => $user_rec->username,
							'full_name' => $user_rec->full_name,
							'firm' => $user_rec->firm,
							'contact_no' => $user_rec->contact_no,
							'address' => $user_rec->address,
							'user_type_id' => $user_rec->user_type_id,						
							'accountExpireDate' => $user_rec->accountExpireDate,
							'isBillingAdminLoginIn' => true      
						);
						foreach($data as $k=>$v)
						{
							$_SESSION[$k] = $v;
						}
						if($user_rec->user_type_id == 1)
							redirect('/call/dashboard', 'location', 301);						
						else
							redirect('/call/create_gstbill', 'location', 301);
					}
					else{
						$_SESSION['msg']='<div class="alert alert-danger">
											<button class="close" data-close="alert"></button>
											<span><b>Sorry!!</b> Your account is deactivated now. You can not login</span>
										</div>';
					}
				}
				else
				{
					$_SESSION['msg']='<div class="alert alert-danger">
											<button class="close" data-close="alert"></button>
											<span>Login Credentials are wrong</span>
										</div>';
				}
			}
			$this->load->view('login',$data);
		}		
	}
	
	public function logout()
	{
		session_destroy();
		redirect('/login','location', 301);
	}
	
	public function forgot_pass()
	{
		//$this->load->library('session');
		if(isset($_SESSION['isBillingAdminLoginIn']) && $_SESSION['isBillingAdminLoginIn'] == True)
		{
			redirect('/call/create_gstbill', 'location', 301);
		}
		else
		{
			$data[] = "";
			if(isset($_POST['submit']))
			{
				$this->load->library('form_validation');
				$validEmail = $this->Isregistered($_POST['email']);				
				if($validEmail)
				{
					$email = $_POST['email'];
					$new_pass = $this->get_uniqe_pass($email);

					//Update new password in DB
					$where = array("email" => $email);
					$record = array("user_pass" => $this->Encrypt_Password($new_pass));
					$update=$this->Main_model->__callUpdate('users',$where,$record);
					
					$msgDiv = '<div>
								<p>Hi there...<b></b></p>
								<p>Your new login details are as following</p>								  
								  <p><b>Login Details:</b></p>
								  <p><b>Email: </b>'.$email.'</p>
								  <p><b>Password: </b>'.$new_pass.'</p>
								  <p style="margin-top:20px;">Thank you</p>								  
							   </div>';									  	
					
					$mail_data = array('to' => $email,'msg' => $msgDiv,'subject'=> "Password Reset");	
					$m = send_email($mail_data);

					$_SESSION['msg'] = '<div class="alert alert-success">
											<button class="close" data-close="alert"></button>
											<span>Check Your mail for new password</span>
										</div>';
					//redirect('/login', 'location', 301);					
				}
				else
				{
					$_SESSION['msg'] = '<div class="alert alert-danger">
											<button class="close" data-close="alert"></button>
											<span>This Email is not registered</span>
										</div>';
				}
			}
			$this->load->view('login',$data);
		}
	}
	
	public function get_uniqe_pass($param)
	{
		$option = array('where' => array('email' => $param));
		$query=$this->Main_model->__callSelect('users',$option);
		
		if($query->num_rows() > 0)
		{
			return substr(md5(uniqid($param, true)), 0, 8);
		}
		
		return $temp;
	}
	
	// Send Eamil Function
	public function sendEmail($mail_data)
	{
		$subject = $mail_data['subject'];
		$to = $mail_data['to'];
		//$from_email =  $mail_data['from'];
		$msg = $mail_data['msg'];
		
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
		$headers.= 'From: <wahmed821@gmail.com>' . "\r\n";
			
		$sendMail =	mail($to,$subject,$msg,$headers);
		
		if($sendMail)
			return true;
		else
			return false;
	}
	
	/****call back function*******/
	public function Isregistered($str)
	{
		$option = array('where' => array('email' => $str));
		$query=$this->Main_model->__callSelect('users',$option);
		if($query->num_rows() > 0)
			return TRUE;
		else
			return FALSE;		  
	}
	
	public function Encrypt_Password($password)
	{
		return base64_encode($password);
	}
	
	public function Decrypt_Password($password)
	{
		return base64_decode($password);
	}
	/****close call back function*******/
	
	
	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */