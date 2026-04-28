<?php
class Login_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function login_verify() {
        $user_name = $this->db->escape_str( $this->input->post('user_name') );
        $login_pass = $this->db->escape_str( $this->input->post('login_pass') );
        
        $sql = "SELECT * FROM `admin_user` WHERE `user_name` = '{$user_name}' AND `login_pass` = '".md5($login_pass)."'";
        $sql .= " AND account_status = 'Enable'";
        $query = $this->db->query($sql);
        
        return $query->row();
    }
}