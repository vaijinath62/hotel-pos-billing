<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/userguide3/general/hooks.html
|
*/

/*
| -------------------------------------------------------------------------
| Security Hooks
| -------------------------------------------------------------------------
| HTTPS enforcement (handled in index.php directly for better reliability)
| JSON CSRF handling is done in controllers for excluded endpoints
*/
// Hook disabled - using config exclusions and manual verification in controllers
// $hook['pre_system'] = array(
//     'class'    => '',
//     'function' => '',
//     'filename' => 'Security_hooks.php',
//     'filepath' => 'hooks'
// );
