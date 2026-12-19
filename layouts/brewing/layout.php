<?php
/** A big cup with its saucer and the steam rising from it: something good is brewing. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Brewing', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A big cup with steam rising from it: something good is brewing', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'kraft', 'night' ), // its quick styles (Plugin::looks)
);
