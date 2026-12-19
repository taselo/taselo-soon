<?php
/** A sheet of paper taped to the glass of the shop door, written by hand: the days, and why. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Note on the door', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A note taped to the glass of the door, signed by you', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'night', 'sea' ), // its quick styles (Plugin::looks)
);
