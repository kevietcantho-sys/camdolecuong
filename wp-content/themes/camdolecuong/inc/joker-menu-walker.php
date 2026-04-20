<?php
class Joker_Menu_Walker extends Walker_Nav_Menu {
	function start_lvl(&$output, $depth = 0, $args = array()) {
		$output .= '<ul class="submenu">';
	}

	function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
		$classes = implode(' ', $item->classes);
		$output .= '<li class="menu-wrapper ' . $classes . '">';
		$output .= '<a href="' . $item->url . '" class="inline-block px-4 py-2 text-sm text-black hover:text-red-600">';
		$output .= $item->title;
		$output .= '</a>';
	}

	function end_el(&$output, $item, $depth = 0, $args = array()) {
		$output .= '</li>';
	}

	function end_lvl(&$output, $depth = 0, $args = array()) {
		$output .= '</ul>';
	}
}

class Joker_Menu_Footer_Walker extends Walker_Nav_Menu {
	function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
		$classes = implode(' ', $item->classes);
		$output .= '<li class="py-1' . $classes . '">';
		$output .= '<a href="' . $item->url . '" class="text-sm text-black hover:text-primary">';
		$output .= $item->title;
		$output .= '</a>';
	}
}
