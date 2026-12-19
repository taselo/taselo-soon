<?php
/** Bento: tiles in a grid, the picture in the biggest one. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Bento grid', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Tiles in a grid: the picture, the day, the sign-up', 'taselo-soon' ),
	'looks'  => array( 'paper', 'night', 'lime' ), // its quick styles (Plugin::looks)
);
