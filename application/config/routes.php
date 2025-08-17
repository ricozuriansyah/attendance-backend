<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';

// Departments
$route['api/departments']['GET']      = 'api/departments/index';
$route['api/departments']['POST']     = 'api/departments/index';
$route['api/departments/(:num)']['GET']    = 'api/departments/show/$1';
$route['api/departments/(:num)']['PUT']    = 'api/departments/update/$1';
$route['api/departments/(:num)']['DELETE'] = 'api/departments/delete/$1';

// Employees
$route['api/employees']['GET']      = 'api/employees/index';
$route['api/employees']['POST']     = 'api/employees/index';
$route['api/employees/(:num)']['GET']    = 'api/employees/show/$1';
$route['api/employees/(:num)']['PUT']    = 'api/employees/update/$1';
$route['api/employees/(:num)']['DELETE'] = 'api/employees/delete/$1';

// Attendance
$route['api/attendances/clock-in']['POST'] = 'api/attendances/clock_in';
$route['api/attendances/clock-out']['PUT'] = 'api/attendances/clock_out';
$route['api/attendances/logs']['GET']      = 'api/attendances/logs';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
