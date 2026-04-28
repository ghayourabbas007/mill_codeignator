<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logins extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('login_model');
    }
	
    public function index()
    {
        $data = array();
        $data['title'] = 'Login';
        $user_name = $this->input->post('user_name');
        $logout_msg = $this->input->get('msg');
        $data['error'] = ( !empty($logout_msg) ? 'Logout Successfully!' : '' );
        
        if( !empty($user_name) ) {
            $login_verify = $this->login_model->login_verify();
            if( !empty($login_verify->id) ) {
                $this->session->set_userdata('user_id', $login_verify->id);
                $this->session->set_userdata('full_name', $login_verify->full_name);
                $this->session->set_userdata('type_id', $login_verify->type_id);
                redirect("/dashboard", "refresh");
            } else {
                $data['error'] = 'Plz entered the correct login details!';
            }
        }
        $this->load->view('login_page', $data, $this);  /// common_function helper
    }
    
    public function registration()
    {
        $data = array();
        $data['title'] = 'Registration';
        $this->load->view('registraiont_page_view', $data, $this);  /// common_function helper
    }
    
    public function logout()
    {
        $data = array();
        $data['title'] = 'Login';
        session_destroy();
        redirect("/logins?msg=logout");
    }
}
