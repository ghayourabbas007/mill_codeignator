<?php

function main_left_menu_links($page_link='') {
    $CI = & get_instance();
    
    $parent_menu = $CI->users_model->getLeftMenuRowResults();
    $menu_view = '';
    
    if( count($parent_menu) > 0 ) {
        foreach( $parent_menu as $rowparent ) {
            $menu = set_tree_menu( $rowparent['id'] );
            
            $menu_view .= '<li class="treeview '.$menu['main'].$rowparent['id'].'">
                            <a href="#">
                              <i class="fa fa-folder"></i> <span>'.$rowparent['menu_title'].'</span>
                              <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                              </span>
                            </a>';
            
            $menu_view .= setInnerSubMenu($rowparent['id'], $menu['sub']); /// same file
            
            $menu_view .= '</li>';
        }
    }
    return $menu_view;
}

    function setInnerSubMenu($menu_id=0, $active_class='') {
        $CI = & get_instance();
        $menu_results = $CI->users_model->getLeftMenuRowResults($menu_id, 'parent_id');
        $menu_view = '';
        
        $menu_view .= subMenuList($menu_results, $active_class); // same file
        
        return $menu_view;
    }
    
    function setInnerChildMenu($id=0, $active_class='') {
        $CI = & get_instance();
        $rowChild = $CI->users_model->getLeftMenuRowResults($id, 'child_id', 'child_id');
        $menu_view = '';
        $active_tree = '';
        $arrow_view = '';
        $class_name = $CI->router->fetch_class();
        $class_list = checkMenuBlock($id, 'child_id', 'child_id');
        
        if( count($rowChild) > 0 ) {
            if( in_array($class_name, $class_list) ) {
                $active_class = 'style="display: block;"';
                $active_tree .= 'class="treeview menu-open"';
            } else {
                //$active_tree .= ( !empty($active_class) ? 'class="treeview menu-open "' : 'class="treeview"' );
                $active_tree .= 'class="treeview"';
                $active_class = '';
            }
            $menu_view .= subMenuList($rowChild, $active_class); // same file
            
            $arrow_view .= '<span class="pull-right-container">
                               <i class="fa fa-angle-left pull-right"></i>
                            </span>';
        }
        
        $data['menu'] = $menu_view;
        $data['tree'] = $active_tree;
        $data['arrow'] = $arrow_view;
        
        return $data;
    }
    
    function subMenuList($menu_results=[], $active_class='') {
        $CI = & get_instance();
        $class_name = $CI->router->fetch_class();
        $method_name = $CI->router->fetch_method();
        
        if( count($menu_results) > 0 ) {
            $menu_view .= '<ul class="treeview-menu" '.$active_class.'>';
            foreach( $menu_results as $rowsub ) {
                $child_menu = setInnerChildMenu( $rowsub['id'], $active_class );
                $menu_link = SITE_LINK . $rowsub['menu_link'];
                $link_method = explode('/', $rowsub['menu_link']);
                $active_link = '';
                if( $link_method[0] == $class_name && $link_method[1] == $method_name ) {
                    $active_link = ' class="active_link"';
                }
                
            $menu_view .= '<li '.$child_menu['tree'].'><a href="'.$menu_link.'"'.$active_link.'><i class="fa fa-circle-o"></i> '.$rowsub['menu_title'];
                $menu_view .=  $child_menu['arrow'] . '</a>';
                
                $menu_view .= $child_menu['menu'];
                $menu_view .= '</li>';
            }
            $menu_view .= '</ul>';
        }
        return $menu_view;
    }
    
    function checkMenuBlock($menu_id=0, $field_id='parent_id', $child_class='') {
        $CI = & get_instance();
        $menu_results = $CI->users_model->getLeftMenuRowResults($menu_id, $field_id, $child_class);
        
        foreach( $menu_results as $rowsub ) {
            $link_class = explode('/', $rowsub['menu_link']);
            $menu[] = $link_class[0];
        }
        
        return $menu;
    }
    
    function set_tree_menu($menu_id=0) {
        $CI = & get_instance();
        $class_name = $CI->router->fetch_class();
        $class_list = checkMenuBlock( $menu_id ); // same file
        //$child_list = checkMenuBlock( $menu_id, 'child_id', 'child_id' ); //echo v_dump($child_list);
        $report_class = array('sales_reports', 'employee_reports', 'production_reports', 'final_summary');
        
        if( in_array($class_name, $class_list) || ( in_array($class_name, $report_class) && $menu_id == 10 ) ) {
            $data['main'] = 'menu-open';
            $data['sub'] = 'style="display: block;"';
        } else {
            $data['main'] = '';
            $data['sub'] = '';
        }
        return $data;
    }