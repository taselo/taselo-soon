<?php
/** A dressing-room mirror ringed with bulbs that light up one after the other, your picture in the glass. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Mirror lights', 'taselo-soon' ),
	'family' => __( 'Beauty and wellbeing', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A dressing-room mirror ringed with bulbs, your picture in the glass', 'taselo-soon' ),
	'looks'  => array( 'blush', 'gold', 'night' ), // its quick styles (Plugin::looks)
);
