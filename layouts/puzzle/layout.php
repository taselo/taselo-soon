<?php
/** A puzzle of six pieces in your colours, the last piece still on its way: almost done. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Puzzle', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A six-piece puzzle in your colours, the last piece on its way', 'taselo-soon' ),
	'looks'  => array( 'lime', 'blush', 'sea' ), // its quick styles (Plugin::looks)
);
