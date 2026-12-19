<?php
/** Raw grid: thick lines, huge black words and one strong colour. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Raw grid', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Thick lines, huge words, one strong colour', 'taselo-soon' ),
	'looks'  => array( 'paper', 'lime', 'night' ), // its quick styles (Plugin::looks)
);
