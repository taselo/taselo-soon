<?php
/** The board of the counter in a wooden frame, on a light wall: the words written in chalk. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Chalkboard', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The board of the counter, written in chalk, in a wooden frame', 'taselo-soon' ),
	'looks'  => array( 'chalk', 'cafe', 'kraft' ), // its quick styles (Plugin::looks)
);
