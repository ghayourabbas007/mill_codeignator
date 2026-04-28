<?php
class Users_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
    
    function manipulate_user_record($post=[], $id=0, $action='') {
        
        $data_list = array(
            'full_name' => $post['full_name'],
            'type_id' => $post['user_type_id'],
            'email_address' => $post['email_address'],
            'contact_no' => $post['contact_no'],
            'user_name' => $post['user_name'],
            'account_status' => $post['account_status']
        );
        
        if( !empty($post['login_pass']) ) {
            $data_list_ar = array_merge( $data_list, array( 'login_pass' => md5($post['login_pass']) ) );
        } else {
            $data_list_ar = $data_list;
        }
        
        $return = $this->common_model->insert_update_detele('admin_user', $data_list_ar, $id, $action, 'id');
        
        return $return;
    }
    
    function manipulate_menu_record($post=[], $id=0, $action='') {
        
        $data_list = array(
            'parent_id ' => $post['parent_id'],
            'child_id' => $post['child_id'],
            'menu_title' => $post['menu_title'],
            'menu_link' => $post['menu_link']
        );
                
        $return = $this->common_model->insert_update_detele('menu_pages_links', $data_list, $id, $action, 'id');
        
        return $return;
    }
    
    function saveUserMenuPermissionRecord($user_id=0, $cb_menu_field=[]) {
        
        if( $user_id > 0 ) {
            $this->db->query("DELETE FROM menu_permission WHERE `user_id` = '{$user_id}'");
            foreach ( $cb_menu_field as $menu_id ) {
                if( !empty($menu_id) ) {
                    $data_list = array(
                            'user_id ' => $user_id,
                            'menu_id' => $menu_id
                        );
                    $this->db->insert('menu_permission', $data_list);
                }
            }
        }
        
        return true;
    }
    
    function checkMenuRow($u_id=0, $menu_id=0) {
        $sql = "SELECT menu_id FROM menu_permission WHERE user_id = '{$u_id}' AND menu_id = '{$menu_id}'";
        $row = $this->common_model->selectTableRow($sql);
        
        return ( $row['menu_id'] > 0 ? $row['menu_id'] : 0 );
    }
    
    function user_results($sort_by='') {
        $sql = "SELECT * FROM admin_user";
        //$sql .= " WHERE id != '1'";
        
        if( empty($sort_by) ) {
            $sql .= ' ORDER BY id DESC';
        } else {
            $sql .= ' ORDER BY full_name ASC';
        }        
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function main_menu_results() {
        $sql = "SELECT * FROM menu_pages_links WHERE 1 = 1";
		
        $sql .= " ORDER BY id DESC";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function getMenuNameById($id=0) {
            $row = $this->common_model->select_table_row('menu_pages_links', 'id', $id);

            return ( !empty($row['menu_title']) ? $row['menu_title'] : '' );
    }
    
    function parentMenuResults($parent_id=0) {
        $sql = "SELECT * FROM menu_pages_links WHERE 1 = 1";
        
        if( $parent_id == 0 ) {
			$sql .= " AND parent_id = '0'";
		} else {
			$sql .= " AND parent_id = '{$parent_id}' AND child_id = 0";
		}
		
        $sql .= " ORDER BY id";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function getLeftMenuRowResults($parent_id=0, $id_field='', $child_menu='') {
        $user_id = $this->session->userdata('user_id');
        
        $sql = "SELECT * FROM menu_pages_links ml INNER JOIN menu_permission mp ON ml.id = mp.menu_id";
        $sql .= " WHERE mp.user_id = '{$user_id}'";
        
        if( !empty($child_menu) ) {
            $sql .= " AND ml.$id_field = '{$parent_id}'";
        } 
        elseif( !empty($id_field) && $parent_id > 0 ) {
            $sql .= " AND ml.$id_field = '{$parent_id}' AND child_id = 0";
        } 
        else {
            $sql .= " AND ml.parent_id = '0'";
        }
		
    $sql .= " ORDER BY ml.id"; //if($parent_id == 10) { echo $sql; exit; }
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    }
    
    function getParentMenuResults($parent_id=0, $id_field='', $child_menu='') {
        $sql = "SELECT * FROM menu_pages_links WHERE 1 = 1";
        
        if( !empty($child_menu) ) {
            $sql .= " AND $id_field = '{$parent_id}'";
        } 
        elseif( !empty($id_field) && $parent_id > 0 ) {
            $sql .= " AND $id_field = '{$parent_id}' AND child_id = 0";
        } 
        else {
            $sql .= " AND parent_id = '0'";
        }
		
        $sql .= " ORDER BY id";
        
        $query = $this->db->query( $sql );
        return $query->result_array();
    } 
}