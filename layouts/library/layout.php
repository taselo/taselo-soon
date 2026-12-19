<?php
/** The card of a library book, with the return date stamped in ink: we are back on that day. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Library card', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A library card with the return date stamped in ink: back on that day', 'taselo-soon' ),
	'looks'  => array( 'paper', 'kraft', 'cafe' ), // its quick styles (Plugin::looks)
);
