<?php
/** A dark page where a soft light follows the pointer and shows your picture underneath. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Spotlight', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A dark page where a soft light follows the mouse and shows your picture', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'neon' ), // its quick styles (Plugin::looks)
);
