<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = "call";
$route['^(login|forgotpass|userprofile|employers|employer_details|careers|contact|subscription|registration|employer_school_registration|emailvarify|studprofile|logout|edit_studprofile|upload_cv|changepass|findState|findCity|empprofile|schoolprofile|edit_empprofile|postjob|managejobs|view_job|status|delete|editjob|jobs|job_details|edit_schoolprofile|findSubject|add_subject|manage_subjects|edit_subject|jobs_courses|findCourse|editemp_profile|postproject|ajaxImageUpload|ajax_delete_files|UploadImage)(/:any)?$'] = "call/$0";  
$route['404_override'] = '';

/*$route['index'] = 'call/index';
$route['stores'] = 'call/stores';
$route['about'] = 'call/about';
$route['service'] = 'call/service';
$route['news'] = 'call/news';
$route['contact'] = 'call/contact';*/

/* End of file routes.php */
/* Location: ./application/config/routes.php */