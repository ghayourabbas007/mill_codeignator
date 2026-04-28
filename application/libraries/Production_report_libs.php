<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_report_libs {
    private $CI;
    
    function __construct() {
        $this->CI = & get_instance();
        $this->CI->load->model('production_model', 'prmodel');
    }
    
    public function dailyProdReport($post=[])
    {
        $results = $this->CI->prmodel->getTotalProductionRecord( $post );
        $table_rows = '';
            
        if( count($results) > 0 ) {
            $i = 1;
            
            foreach( $results as $rows ) {
                $print_link = SITE_LINK . 'production_reports/print_daily_production/' . $rows['date_id'];
                $table_rows .= '
                                  <tr>
                                    <td>'.$i.'</td>
                                    <td>'.set_date($rows['add_date'], 'd-M-Y').'</td>
                                    <td>'.$rows['wheat_weight'].'</td>
                                    <td>'.$rows['flour_20'].'</td>
                                    <td>'.$rows['super_20'].'</td>
                                    <td>'.$rows['fine_20'].'</td>
                                    <td>'.$rows['suji_20'].'</td>
                                    <td>'.$rows['suji_40'].'</td>
                                    <td class="action_icons">
                                         <a href="'.$print_link.'" target="_blank" title="Print Report"><img src="'.PRINT_ICON.'" alt="Print" class="del_icon" /></a>
                                    </td>
                                </tr>';
                $i++;
            }
            
        } else {
            $table_rows .= '<tr><td colspan="10">No Production Record Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
    public function dailyProdPrintRows($date_id=0)
    {
        $results = $this->CI->prmodel->getDailyProductionDetail( $date_id );
        $table_rows = '';
            
        if( count($results) > 0 ) {
            $i = 1;
            
            foreach( $results as $rows ) {
                $table_rows .= '
                                  <tr>
                                    <td>'.$i.'</td>
                                    <td>'.$rows['process_time'] . ' ' . $rows['time_status'] .'</td>
                                    <td>'.$rows['wheat_weight'].'</td>
                                    <td>'.$rows['flour_20'].'</td>
                                    <td>'.$rows['super_20'].'</td>
                                    <td>'.$rows['fine_20'].'</td>
                                    <td>'.$rows['suji_20'].'</td>
                                    <td>'.$rows['suji_40'].'</td>
                                </tr>';
                $i++;
            }
            $rowdetail = $this->CI->common_model->select_table_row('total_daily_production', 'date_id', $date_id);
            
            $table_rows .= '<tr>
                                <th colspan="2">Total:</th>
                                <th>'.$rowdetail['wheat_weight'].'</th>
                                <th>'.$rowdetail['flour_20'].'</th>
                                <th>'.$rowdetail['super_20'].'</th>
                                <th>'.$rowdetail['fine_20'].'</th>
                                <th>'.$rowdetail['suji_20'].'</th>
                                <th>'.$rowdetail['suji_40'].'</th>
                            </tr>';
            
        } else {
            $table_rows .= '<tr><td colspan="10">No Production Record Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
    public function printReportSummary($post=[])
    {
        $results = $this->CI->prmodel->getTotalProductionRecord( $post, 'summary' );
        $table_rows = '';
        $total_wheat = 0;
        $total_flour = 0;
        $total_super = 0;
        $total_fine = 0;
        $total_suji = 0;
        $total_meda = 0;
            
        if( count($results) > 0 ) {
            $i = 1;
            
            foreach( $results as $rows ) {
                $table_rows .= '
                                  <tr>
                                    <td>'.$i.'</td>
                                    <td>'.set_date($rows['add_date'], 'd-M-Y').'</td>
                                    <td>'.$rows['wheat_weight'].'</td>
                                    <td>'.$rows['flour_20'].'</td>
                                    <td>'.$rows['super_20'].'</td>
                                    <td>'.$rows['fine_20'].'</td>
                                    <td>'.$rows['suji_20'].'</td>
                                    <td>'.$rows['suji_40'].'</td>
                                </tr>';
                
                $total_wheat = $total_wheat + $rows['wheat_weight'];
                $total_flour = $total_flour + $rows['flour_20'];
                $total_super = $total_super + $rows['super_20'];
                $total_fine = $total_fine + $rows['fine_20'];
                $total_suji = $total_suji + $rows['suji_20'];
                $total_meda = $total_meda + $rows['suji_40'];
                
                $i++;
            }
            $table_rows .= '<tr>
                                <th colspan="2">Total:</th>
                                <th>'.$total_wheat.'</th>
                                <th>'.$total_flour.'</th>
                                <th>'.$total_super.'</th>
                                <th>'.$total_fine.'</th>
                                <th>'.$total_suji.'</th>
                                <th>'.$total_meda.'</th>
                            </tr>';
        } else {
            $table_rows .= '<tr><td colspan="9">No Production Record Found yet!</td></tr>';
        }
        
        return $table_rows;
    }
    
}