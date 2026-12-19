<?php
/** The sign of the shop door, on its string from a nail: it swings when the page opens, and stops. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Door sign', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A sign hanging on the shop door, that swings and stops', 'taselo-soon' ),
	'looks'  => array( 'kraft', 'cafe', 'night' ), // its quick styles (Plugin::looks)
);
