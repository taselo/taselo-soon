<?php
/** Shiny balloons in shades of your colour float up around the words and stay, for an opening party. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Balloons', 'taselo-soon' ),
	'family' => __( 'Openings and parties', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Shiny balloons in your colours float up around the words, for a party', 'taselo-soon' ),
	'looks'  => array( 'blush', 'lime', 'sea' ), // its quick styles (Plugin::looks)
);
