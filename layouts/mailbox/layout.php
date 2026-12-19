<?php
/** A painted shop door with a brass letterbox: your email goes through the slot. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Letterbox', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A painted shop door with a brass letterbox: the email goes in the slot', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'ocean', 'gold' ), // its quick styles (Plugin::looks)
);
