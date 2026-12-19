<?php
/** A video game screen of the eighties: blocky letters, scan lines, and a level loading. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Press start', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'An old video game screen: blocky letters, scan lines and a level loading', 'taselo-soon' ),
	'looks'  => array( 'neon', 'night', 'lime' ), // its quick styles (Plugin::looks)
);
