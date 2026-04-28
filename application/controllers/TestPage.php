<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestPage extends CI_Controller {
    
    function __construct() {
        
    }
	
    public function index()
    {
        die('You are not allowed to access this page directly!');
    }
}
