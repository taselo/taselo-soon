<?php
/** A sheet in a typewriter: the heading is typed out letter by letter, the cursor blinks and stops. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Typewriter', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A sheet in a typewriter: the heading is typed out, then the cursor rests', 'taselo-soon' ),
	'looks'  => array( 'paper', 'cafe', 'kraft' ), // its quick styles (Plugin::looks)
);
