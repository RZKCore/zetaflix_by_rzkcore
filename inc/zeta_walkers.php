<?php 
/**
 * @since 1.2.9
 * @version 1.0
 */

 class Zeta_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $submenu_class = $depth > 0 ? 'sub-sub-menu' : 'sub-menu';
        
        // Add your custom class here.

        $visibility = (zeta_is_true('permits', 'mcol') == true) ? 'hide' : 'show';
        $output .= "\n$indent<ul class=\"$submenu_class $visibility\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        
        // Check if this item has children by looking for the 'menu-item-has-children' class.
        $has_children = in_array('menu-item-has-children', $classes);
        
        // Add custom class if the item has children.
        if ($has_children) {
            $visibility = (zeta_is_true('permits', 'mcol') == true) ? 'hide' : 'show';
            $classes[] = $visibility;
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = ' class="' . esc_attr($class_names) . '"';
        
        $output .= $indent . '<li' . $class_names . '>';
        
        $attributes  = !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';
        $attributes .= ' class="menu-link"';
        
        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;

        // Add custom toggle span if the item has children
        $item_output .= '</a>';
        if ($has_children) {
            $visibility = (zeta_is_true('permits', 'mcol') == true) ? 'plus' : 'minus';
            $item_output .= '<span class="toggle-subm"><i class="fa-sharp fa-solid fa-square-'.$visibility.'"></i></span>';
        }
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}