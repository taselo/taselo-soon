<?php
/** Your pictures on a strip of film across the screen, the words below. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Film strip', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your pictures on a strip of film across the screen, the words below', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'paper' ), // its quick styles (Plugin::looks)
);
