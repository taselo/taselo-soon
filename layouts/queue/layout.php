<?php
/** Take a number: the ticket of the counter, with the real number of who waits. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Take a number', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The ticket of the counter: the number of who signs up next, and how many wait', 'taselo-soon' ),
	'looks'  => array( 'paper', 'night', 'blush' ), // its quick styles (Plugin::looks)
);
