<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_view_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('expense_models');
    }
    
    public function expense_details_rows($id=0, $post=[])
    {
        $results = $this->CI->expense_models->getExpenseResults( $id, $post );
        $table_rows = '';
        
        if( count($results) > 0 ) {
            $i = 1;
            foreach( $results as $rows ) {
                
                $table_rows .= '<tr>
                <td><input type="text" class="form-control" value="'.$rows['expense_detail'].'" placeholder="Expense Detail" tabindex="" name="exp_detail[]"></td>
                <td><input type="number" class="form-control" value="'.$rows['total_amount'].'" tabindex="" placeholder="Expense Amount" name="exp_amount[]" onkeyup=""></td>
                <td><input type="text" class="form-control" value="'.$rows['paid_date'].'" tabindex="" placeholder="Paid Daid" value="" name="paid_date[]"></td>
                <td><input type="text" class="form-control" value="'.$rows['expense_comments'].'" tabindex="" placeholder="Expense Comments" value="" name="exp_comments[]"></td>
                <td><a href="#javascript" class="addExpRow setBgRed">x</a></td>
              </tr>';
                
                $i++;
            }
        } else {
            $table_rows .= '';
        }
        $returns['table_rows'] = $table_rows;
        $returns['expense_id'] = $results[0]['expense_id'];
        
        return $returns;
    }
    
    public function expense_lists_rows($post=[])
    {
        $results = $this->CI->expense_models->getExpenseResultsRows( $post );
        $table_rows = '';
        
        if( count($results) ) {
            $i = 1;
            foreach( $results as $rows ) {
                $detail_link = SITE_LINK . 'expense_sections/add_expenses/' . $rows['id'] . '/edit';
                $delete_link = SITE_LINK . 'expense_sections/expense_lists/' . $rows['id'] . '/' . 'delete';
                $active_row = ($i == 1 ? ' class="exp_active_row"' : '');
                
                $table_rows .= '<tr'.$active_row.'>
                                <td>'.$i.'</td>
                                <td>'.$rows['expnese_month'].'</td>
                                <td>'.set_date($rows['exp_add_date'], 'F j, Y').'</td>
                                <td>'._nf($rows['total_expense']).'</td>
                                <td class="text-center">
                                    <a href="#javascript" onclick="confirm_delete(\''.$delete_link.'\')" title="Delete Row">
                                        <img src="'.DELETE_ICON.'" alt="Delete Row" class="" />
                                    </a> <span class="set_line">|</span> 
                                    <a href="'.$detail_link.'" title="View Detail"><img src="'.VIEW_DETAIL_IC.'" class="edit_icon" alt="View Detail" /></a>    
                                </td>
                              </tr>';
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="5">No Expense Record Found!</td></tr>';
        }
        $returns['table_rows'] = $table_rows;
        
        return $returns;
    }
    
    public function expense_report_rows($post=[])
    {
        $results = $this->CI->expense_models->getExpenseResultsRows( $post );
        $table_rows = '';
        $totalExp = 0;
        
        if( count($results) ) {
            $i = 1;
            foreach( $results as $rows ) {
                $detail_link = SITE_LINK . 'expense_sections/add_expenses/' . $rows['id'] . '/edit';
                $delete_link = SITE_LINK . 'expense_sections/expense_lists/' . $rows['id'] . '/' . 'delete';
                
                $table_rows .= '<tr>
                                <td>'.$i.'</td>
                                <td>'.$rows['expnese_month'].'</td>
                                <td>'.set_date($rows['exp_add_date'], 'F j, Y').'</td>
                                <td>'._nf($rows['total_expense']).'</td>
                              </tr>';
                
                $totalExp = $totalExp + $rows['total_expense'];
                $i++;
            }
        } else {
            $table_rows .= '<tr><td colspan="4">No Expense Record Found!</td></tr>';
        }
        $returns['table_rows'] = $table_rows;
        $returns['total_expense'] = $totalExp;
        
        return $returns;
    }
}