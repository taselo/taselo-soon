<?php
/** A dark wall and the heading in neon tubes, that flickers on when the page opens. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Neon', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The heading lights up as a neon sign on a dark wall', 'taselo-soon' ),
	'looks'  => array( 'neon', 'night', 'ocean' ), // its quick styles (Plugin::looks)
);
