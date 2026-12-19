<?php
/** The "back at" sign of a shop window: a clock with its hands on the time you are back, and the time written out. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Back at', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The sign with a clock: its hands show the time you are back', 'taselo-soon' ),
	'looks'  => array( 'steel', 'paper', 'night' ), // its quick styles (Plugin::looks)
);
