<?php
class Expense_models extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }
        
    function saveExpInDB($post=[]) {
        $expend_date = _db_date($post['add_date']);
        
        $sql = "SELECT * FROM daily_expenses WHERE `expnese_month` = '{$post['exp_month']}'";
        $sql .= " AND `exp_add_date` = '$expend_date'";
        $row = $this->common_model->selectTableRow( $sql );
        
        if( !empty($row['id']) ) {
            $this->db->query( "DELETE FROM `daily_expenses_detail` WHERE `expense_id` = '{$row['id']}'" );
            $expense_id = $row['id'];
        } else {
            $expData = array(
                'expnese_month' => $post['exp_month'],
                'exp_add_date' => _db_date($post['add_date'])
            );

            $this->db->insert('daily_expenses', $expData);
            $expense_id = $this->db->insert_id();
        }
        
        
        $exp_detail = $post['exp_detail'];
        $total_amount = 0;
        
        if( !empty($exp_detail) ) {
            $i = 0;
            foreach( $exp_detail as $rowfield ) {
                if( !empty($rowfield) ) {
                $data_list = array(
                        'expense_id' => $expense_id,
                        'expense_detail' => $rowfield,
                        'total_amount' => $post['exp_amount'][$i],
                        'paid_date' => $post['paid_date'][$i],
                        'expense_comments' => $post['exp_comments'][$i],
                        'add_date' => date('Y-m-d')
                    );
                
                    $this->db->insert('daily_expenses_detail', $data_list);
                    $total_amount = $total_amount + $post['exp_amount'][$i];
                $i++;
                }
            }
        }
        
        $this->db->query( "UPDATE `daily_expenses` SET `total_expense` = '{$total_amount}' WHERE `id` = '{$expense_id}'" );
    }
    
    function getExpenseResults($id=0, $post=[]) {
         $sql = "SELECT * FROM daily_expenses de INNER JOIN daily_expenses_detail exde ON de.id = exde.expense_id";
         $expense_month = $this->session->userdata('expense_month');
         $expense_date = $this->session->userdata('expense_date');
         
         if( $id > 0 ) {
             $sql .= " AND de.`id` = '{$id}'";
         } else {
             if( !empty($expense_month) ) {
                $sql .= " AND `expnese_month` = '{$expense_month}'";
            }
            if( !empty($expense_date) ) {
                $sql .= " AND `exp_add_date` = '"._db_date($expense_date)."'";
            }
         }
         
         
         //$sql .= " ORDER BY exde.`expense_detail`";
         //$sql .= " ORDER BY exde.`expense_detail`"; //echo $sql;
         $query = $this->db->query( $sql );
         
         return $query->result_array();
    }
    
    function getExpenseResultsRows($post=[]) {
        
         $expense_month = $post['expnese_month'];
         $date_from = $post['date_from'];
         $date_to = $post['date_to'];
         
         $sql = "SELECT * FROM daily_expenses WHERE 1 = 1";
                  
         if( !empty($expense_month) ) {
             $sql .= " AND `expnese_month` = '{$expense_month}'";
         }
         if( !empty($date_from) ) {
             $sql .= " AND `exp_add_date` >= '"._db_date($date_from)."'";
         }
         if( !empty($date_to) ) {
             $sql .= " AND `exp_add_date` <= '"._db_date($date_to)."'";
         }
         
         $sql .= " ORDER BY exp_add_date DESC";
         
         $query = $this->db->query( $sql );
         
         return $query->result_array();
    }

    public function getCurrentMonthTotalExpense()
    {
        $sql = "SELECT sum(total_expense) total_expense FROM daily_expenses WHERE 1 = 1";
        $current_month = date('Y-m');
        $sql .= " AND exp_add_date LIKE '%{$current_month}%'";
        $row = $this->common_model->selectTableRow($sql);
        $total_expense_amount = (!empty($row) ? $row['total_expense'] : 0);
         
         return $total_expense_amount;
    }
}