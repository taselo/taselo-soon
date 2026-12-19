<?php
/** Closed for the holidays: a string of lights above and below, a greeting card, the special hours. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Festive lights', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Closed for the holidays: lights that twinkle, then rest, and your special hours', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'blush' ), // its quick styles (Plugin::looks)
);
