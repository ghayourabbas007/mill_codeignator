<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Banks_libs {

    protected $CI;

    public function __construct()
    {
            // Assign the CodeIgniter super-object
            $this->CI =& get_instance();
            $this->CI->load->model('banks_model', 'bank_model');
    }

    public function banks_list_rows()
    {
        $results = $this->CI->bank_model->banks_results();
        $table_rows = '<tbody>';
        $i = 1;

        if ( count($results) ) {
        	foreach ( $results as $rows ) {
        		$edit_link = SITE_LINK . 'banks/lists/'.$rows['id'].'/edit';
        		$delete_link = SITE_LINK . 'banks/lists/'.$rows['id'].'/delete';

        		$table_rows .= '<tr>
			                      <td>'.$i.'</td>
			                      <td>'.$rows['full_name'].'</td>
			                      <td>'.$rows['account_no'].'</td>
                                  <td>'.$rows['contact_no'].'</td>
			                      <td>'.$rows['branch_address'].'</td>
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
        	$table_rows .= '';
        }
        $table_rows .= '</tbody>';

        return $table_rows;
    }

}