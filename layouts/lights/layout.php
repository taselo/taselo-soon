<?php
/** Lights on: the shop in the dark, its lamps coming on one after the other, then the picture in full. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Lights on', 'taselo-soon' ),
	'family' => __( 'Openings and parties', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your shop in the dark, and the lamps that come on one by one', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'neon' ), // its quick styles (Plugin::looks)
);
