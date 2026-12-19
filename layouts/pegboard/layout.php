<?php
/** Workshop wall: tools hung on a pegboard and a sign, for maintenance. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Workshop wall', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Tools on a workshop wall and a sign: back soon', 'taselo-soon' ),
	'looks'  => array( 'kraft', 'steel', 'gold' ), // its quick styles (Plugin::looks)
);
