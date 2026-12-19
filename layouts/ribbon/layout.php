<?php
/** Ribbon: the ribbon across the door, cut when the clock reaches the day. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Ribbon', 'taselo-soon' ),
	'family' => __( 'Openings and parties', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A red ribbon with a bow, cut on the day you open', 'taselo-soon' ),
	'looks'  => array( 'paper', 'blush', 'night' ), // its quick styles (Plugin::looks)
);
