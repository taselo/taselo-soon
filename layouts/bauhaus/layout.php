<?php
/** Big plain shapes, a circle, a half circle, a square and a triangle, in your colours, beside bold words. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shapes', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Big plain shapes in your colours beside bold words, like a modern poster', 'taselo-soon' ),
	'looks'  => array( 'steel', 'paper', 'lime' ), // its quick styles (Plugin::looks)
);
