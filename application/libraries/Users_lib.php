<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_lib {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('users_model');
    }
    
    public function user_lists_views()
    {
        $cust_result = $this->CI->users_model->user_results();
        $customer_view = '';
        
        if( count($cust_result) > 0 ) {
            $i = 1;
            foreach( $cust_result as $rows ) {
                $edit_link = SITE_LINK . 'users_mgmt/add_user/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'users_mgmt/lists/' . $rows['id'] . '/' . 'delete';
                $customer_view .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['full_name'].'</td>
                                    <td>'.$rows['contact_no'].'</td>
                                    <td>'.$rows['email_address'].'</td>
                                    <td>'.$rows['account_status'].'</td>
                                    <td>'.date('F j, Y', strtotime($rows['add_date'])).'</td>
                                    <td class="action_icons">
                                        <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="" />
                                        </a> <span class="set_line">|</span> 
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $customer_view .= '<tr><td colspan="7">No User List Found!</td></tr>';
        }
        
        return $customer_view;
    }
    
    public function main_menu_rows()
    {
        $results = $this->CI->users_model->main_menu_results();
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                $edit_link = SITE_LINK . 'users_mgmt/add_menu_links/' . $rows['id'] . '/' . 'edit';
                $delete_link = SITE_LINK . 'users_mgmt/add_menu_links/' . $rows['id'] . '/' . 'delete';
                $parent_menu = $this->CI->users_model->getMenuNameById( $rows['parent_id'] );
                $child_menu = $this->CI->users_model->getMenuNameById( $rows['child_id'] );
                
                $table_rows .= '<tr>
                                    <td>'.$i.'</td>
                                    <td>'.$parent_menu.'</td>
                                    <td>'.$child_menu.'</td>
                                    <td>'.$rows['menu_title'].'</td>
                                    <td>'.$rows['menu_link'].'</td>
                                    <td class="action_icons">
                                      <!--  <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                            <img src="'.DELETE_ICON.'" alt="Delete" class="del_icon" />
                                        </a> <span class="set_line">|</span> -->
                                        <a href="'.$edit_link.'" title="Edit Row"><img src="'.EDIT_ICON.'" class="edit_icon" alt="Edit" /></a>
                                    </td>
                                  </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="6">No Menu List Found!</td></tr>';
        }
        
        return $table_rows;
    }
    
    function parent_menu_options($menu_id=0, $parent=0) {
		 $results = $this->CI->users_model->parentMenuResults($parent);
		 $viewOptions = '';
		 
		 if( count($results) > 0 ) {
		 	foreach( $results as $rows ) {
				$viewOptions .= '<option value="'.$rows['id'].'" '.isSelected($rows['id'], $menu_id).'>'.$rows['menu_title'].'</option>';
			}
		 }
		 
		 return $viewOptions;
	}
        
    function viewMenuLinks($user_id=0) {
        $results = $this->CI->users_model->getParentMenuResults();
        $menu_links = '';
        $i = 1;
        if( count($results) > 0 ) {
            foreach( $results as $rows ) {
                $menu_id = $this->CI->users_model->checkMenuRow($user_id, $rows['id']);
                $menuID = 'menu_id_' . $i;
                $menu_links .= '<li>
                         <input name="cb_menu_field[]" id="'.$menuID.'" '.cb_checked($rows['id'], $menu_id).' type="checkbox" value="'.$rows['id'].'" />
                         <label for="'.$menuID.'">'.$rows['menu_title'].'</label>';
                $menu_links .= $this->leftInnerMenuLinks( $rows['id'], $i, $user_id );
                $menu_links .= '</li>';
                $menu_links .= '';
                $menu_links .= '';
                $i++;
            }
         }

         return $menu_links;
    }
    
    function leftInnerMenuLinks($menu_id=0, $row_no=0, $user_id=0) {
        $rowParent = $this->CI->users_model->getParentMenuResults($menu_id, 'parent_id');
        $menu_links = '';
        $i = 1;
        
        if( count($rowParent) > 0 ) {
            $menu_links .= '<ul>';
            foreach( $rowParent as $rowsub ) {
                $menuID = $this->CI->users_model->checkMenuRow($user_id, $rowsub['id']);
                $cbChecked = cb_checked($rowsub['id'], $menuID);
                $menu_id = 'menu_id_' . $row_no . '_' . $i;
                $menu_links .= '<li>';
                $menu_links .= '<input name="cb_menu_field[]" id="'.$menu_id.'" '.$cbChecked.' type="checkbox" value="'.$rowsub['id'].'" />
                                <label for="'.$menu_id.'">'.$rowsub['menu_title'].'</label>';
                $rowChild = $this->CI->users_model->getParentMenuResults($rowsub['id'], 'child_id', 'child_id');
                if( count($rowChild) > 0 ){
                    $j = 1;
                    $menu_links .= '<ul>';
                    foreach( $rowChild as $rowchild ) {
                        $menu_id2 = $this->CI->users_model->checkMenuRow($user_id, $rowchild['id']);
                        $cbChecked2 = cb_checked($rowchild['id'], $menu_id2);
                        $sub_menu_id = 'sub_id_' . $row_no . '_' . $i . '_' . $j;
                        $menu_links .= '<li>';
                        $menu_links .= '<input name="cb_menu_field[]" id="'.$sub_menu_id.'" '.$cbChecked2.' type="checkbox" value="'.$rowchild['id'].'" />
                                        <label for="'.$sub_menu_id.'">'.$rowchild['menu_title'].'</label>';
                        $menu_links .= '</li>';
                        
                        $j++;
                    }
                    $menu_links .= '</ul>';
                }
                $menu_links .= '</li>';
                $i++;
            }

            $menu_links .= '</ul>';
        }
        return $menu_links;
    }
    
    function userOptionList($user_id=0) {
        $results = $this->CI->users_model->user_results('sort_by_name');
        $viewOptions = getOptionListResult($results, $user_id); // common_function helper

        return $viewOptions;
    }
}