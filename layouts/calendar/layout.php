<?php
/** Wall calendar: the month of the opening, the days gone crossed out, the day circled in marker. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Wall calendar', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The month on the wall, the days gone crossed out and the opening day circled', 'taselo-soon' ),
	'looks'  => array( 'paper', 'lime', 'blush' ), // its quick styles (Plugin::looks)
);
