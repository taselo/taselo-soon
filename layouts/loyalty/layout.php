<?php
/** A coffee stamp card with its row of circles: the first stamps are in, the last is the opening day. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Stamp card', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A coffee stamp card: the first stamps are in, the last is the opening day', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'blush', 'sea' ), // its quick styles (Plugin::looks)
);
