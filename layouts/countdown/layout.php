<?php
/** The countdown is the star: large numbers to the opening day, the heading above. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Countdown', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The days to the opening, large: the heading above them', 'taselo-soon' ),
	'looks'  => array( 'night', 'neon', 'ocean' ), // its quick styles (Plugin::looks)
);
