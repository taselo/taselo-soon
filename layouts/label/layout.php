<?php
/** Shipping label: the page is the label of a parcel on its way, with a bar code. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shipping label', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A parcel label with a bar code: your site is on its way', 'taselo-soon' ),
	'looks'  => array( 'kraft', 'paper', 'steel' ), // its quick styles (Plugin::looks)
);
