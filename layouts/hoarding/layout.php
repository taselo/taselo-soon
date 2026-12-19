<?php
/** Hoarding: the boards around a shop being made, with the picture printed on them and the day painted. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Hoarding', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The boards around the works, printed with your picture, and tickets to tear off', 'taselo-soon' ),
	'looks'  => array( 'lime', 'kraft', 'night' ), // its quick styles (Plugin::looks)
);
