<?php
/** Hills cut from paper in shades of your colour, layer on layer, that rise one after the other. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Paper layers', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Hills cut from paper in shades of your colour, rising layer after layer', 'taselo-soon' ),
	'looks'  => array( 'sea', 'cafe', 'night' ), // its quick styles (Plugin::looks)
);
