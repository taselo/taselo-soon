<?php
/** A striped beach umbrella on the sand by the sea: closed for the summer, back on the day you choose. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Beach', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A striped umbrella on the sand by the sea: closed for the summer', 'taselo-soon' ),
	'looks'  => array( 'sea', 'blush', 'paper' ), // its quick styles (Plugin::looks)
);
