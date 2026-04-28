<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_mgmt extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('users_model');
		$this->load->library('users_lib');

		check_login_session($this);  /// common_function helper
	}

	function index()
	{
		die('You are not allowed to access this page directly'); exit;
	}

	public function lists($id = 0, $action = '')
	{
		$data = array();
		$data['title'] = 'Admin Users Management';
		$data['header_files'] = '';
		$data['admin_user_lists'] = $this->users_lib->user_lists_views();

		if( $action == 'delete' && $id > 0 ){
			$this->common_model->delete_table_row('admin_user', 'id', $id);
			redirect('users_mgmt/lists/0/deleted');
		}
		$data['message'] = $action;
		detail_page_view('users_admin_mgmt_view', $data, $this);  /// common_function helper
	}

    public function user_permissions($id = 0, $action = '')
    {
        $data = array();
        $data['title'] = 'Users Permissions';
        $data['header_files'] = '';
        $userID = $this->input->post('user_id', TRUE);
        $user_id = ( $userID > 0 ? $userID : $id );
        $cb_menu_field = $this->input->post('cb_menu_field', TRUE);
        $data['admin_user_lists'] = $this->users_lib->user_lists_views();
        $data['menu_links'] = $this->users_lib->viewMenuLinks( $user_id );
        $data['user_options'] = $this->users_lib->userOptionList($user_id);

        if( isset($cb_menu_field) && !empty($cb_menu_field) ) {
            $this->users_model->saveUserMenuPermissionRecord($user_id, $cb_menu_field);
            redirect('users_mgmt/user_permissions/'.$user_id.'/saved');
        }
        $data['message'] = $action;
        detail_page_view('user_permission_set_view', $data, $this);  /// common_function helper
    }
	
    function getChildOptions($id=0, $opiton='', $childID='NA') {
        $child_list = $this->users_lib->parent_menu_options( $childID, $id );

        if( empty($opiton) ) {
            echo $child_list;
        } else {
            return $child_list;
        }

    }
	
    public function add_menu_links($id = 0, $action = '')
    {
        $data = array();
        $data['title'] = 'Add Left Men Links';
        $data['header_files'] = '';
        $data['menu_rows'] = $this->users_lib->main_menu_rows();
        $submit_btn = $this->input->post('submit_btn', TRUE);
        $menu_id = $this->input->post('menu_id', TRUE);
        $data['menu_id'] = ( $id > 0 ? $id : $menu_id );

        if( $id > 0 ) {
                $rowmenu = $this->common_model->select_table_row('menu_pages_links', 'id', $id);
                $parent_id = $rowmenu['parent_id'];
                $child_id = $rowmenu['child_id'];
                $data['menu_title'] = $rowmenu['menu_title'];
                $data['menu_link']  = $rowmenu['menu_link'];
                $child_cate_options = '<option value="">Select Child Menu</option>';
                $child_cate_options .= $this->getChildOptions( $rowmenu['parent_id'], 'option', $rowmenu['child_id'] );
                $data['child_cate_options']  = $child_cate_options;
        } else {
                $parent_id = 0;
                $child_id = 0;
                $data['menu_title'] = '';
                $data['menu_link']  = '';
                $data['child_cate_options'] = '<option value="">Select Child Menu</option>';
        }

        $data['parent_menu'] = $this->users_lib->parent_menu_options( $parent_id );

        if( ( isset($submit_btn) && !empty($submit_btn) ) || $user_id > 0 ){
                $data['message'] = $this->users_model->manipulate_menu_record($_POST, $data['menu_id'], $action);
                if( $user_id == 0 ){
                        redirect('users_mgmt/add_menu_links/0/added');
                }
                else
                {
                        redirect('users_mgmt/add_menu_links/0/edited');
                }
        }
        $data['message'] = $action;

        if( $action == 'delete' && $id > 0 ){
                $this->common_model->delete_table_row('menu_pages_links', 'id', $id);
                redirect('users_mgmt/add_menu_links/0/deleted');
        }
        $data['message'] = $action;
        detail_page_view('add_menu_links_view', $data, $this);  /// common_function helper
    }

	public function add_user($id = 0, $action = '')
	{
		$data = array();
		$data['title'] = 'Add User';
		$data['header_files'] = '';
		$submit_btn = $this->input->post('submit_btn', TRUE);
		$user_id = $this->input->post('user_id', TRUE);
		$data['user_id'] = ( $user_id > 0 ? $user_id : $id );
		if( $id > 0 ){
			$row = $this->common_model->select_table_row('admin_user', 'id', $id);
			$data['full_name'] = $row['full_name'];
			$data['users_type'] = $row['user_type'];
			$data['email_address'] = $row['email_address'];
			$data['contact_no'] = $row['contact_no'];
			$data['user_name'] = $row['user_name'];
			$data['acc_status'] = $row['account_status'];
			$data['action_title'] = 'Edit';
			$type_id = $row['type_id'];
		}
		else
		{
			$data['full_name'] = '';
			$data['users_type'] = '';
			$data['email_address'] = '';
			$data['contact_no'] = '';
			$data['user_name'] = '';
			$data['acc_status'] = '';
			$data['type_id'] = '';
			$data['action_title'] = 'Add';
			$type_id = '';
		}

		$data['user_types'] = $this->common_model->options_list('emp_designation', 'id', 'designation_title', 'ASC', $type_id);
		$data['message'] = '';
		if( ( isset($submit_btn) && !empty($submit_btn) ) || $user_id > 0 ){
			$data['message'] = $this->users_model->manipulate_user_record($_POST, $data['user_id'], $action);
			if( $user_id == 0 ){
				redirect('users_mgmt/add_user/0/added');
			}
			else
			{
				redirect('users_mgmt/lists/0/edited');
			}
		}
		$data['message'] = $action;

		detail_page_view('users_admin_add_page', $data, $this);  /// common_function helper
	}
}
