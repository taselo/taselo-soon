<?php
/** Season: the twelve months in a ring, the closed ones shaded, and the month you are back. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Seasons', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The months in a ring: closed until your month', 'taselo-soon' ),
	'looks'  => array( 'sea', 'paper', 'ocean' ), // its quick styles (Plugin::looks)
);
