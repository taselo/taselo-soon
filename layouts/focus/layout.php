<?php
/** Your picture comes slowly into focus like a camera, with the marks of the viewfinder around it. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Into focus', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your picture comes slowly into focus, with the marks of a camera around it', 'taselo-soon' ),
	'looks'  => array( 'night', 'paper', 'gold' ), // its quick styles (Plugin::looks)
);
