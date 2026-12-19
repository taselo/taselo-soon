<?php
/** A barber pole beside the words, its stripes turning for a few seconds and then still. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Barber pole', 'taselo-soon' ),
	'family' => __( 'Beauty and wellbeing', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A barber pole beside the words, its stripes turning for a moment', 'taselo-soon' ),
	'looks'  => array( 'steel', 'paper', 'night' ), // its quick styles (Plugin::looks)
);
