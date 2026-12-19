<?php
/** A luggage tag on its string: gone on holiday, back on the day you choose. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Luggage tag', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A luggage tag on its string: gone on holiday, back on the day you choose', 'taselo-soon' ),
	'looks'  => array( 'sea', 'ocean', 'kraft' ), // its quick styles (Plugin::looks)
);
