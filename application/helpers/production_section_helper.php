<?php

function setAddStockMainHeader($bagresults)
{
	$prod_col_row = '<tr><th width="11%">Product</th>';
	if ( !empty($bagresults) ) {
		foreach ($bagresults as $rowbag) {
			$prod_col_row .= '<th width="">'.$rowbag['bags_weight'].' Kg</th>';
		}
	}
	$prod_col_row .= '</tr>';
	return $prod_col_row;
}

function setProductionTimeList($selected_time='')
{
	$time_list = '';
    for ($i=5; $i < 24; $i++) {
      $time_to = $i + 1;
      $start_time = ($i < 10 ? '0'.$i : $i);
      $end_time   = ($time_to < 10 ? '0'.$time_to : $time_to);
      $prod_time = $start_time.' - '.$end_time;
      $time_list .= '<option value="'.$prod_time.'" '.isSelected($selected_time, $prod_time).'>'.$prod_time.'</option>';
    }

    return $time_list;
}