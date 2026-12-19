<?php
/** We have moved: a map drawn by hand with a pin, the new address, and the way there. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'We have moved', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A map with a pin, the new address and the way there; for a move, or for a while', 'taselo-soon' ),
	'looks'  => array( 'lime', 'cafe', 'ocean' ), // its quick styles (Plugin::looks)
);
