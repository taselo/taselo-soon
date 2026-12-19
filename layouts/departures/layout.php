<?php
/** Departures board: the day and the time of the opening on the flaps of a station board. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Departures board', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The board of the station: the day and the time turn on their flaps', 'taselo-soon' ),
	'looks'  => array( 'night', 'steel', 'gold' ), // its quick styles (Plugin::looks)
);
