<?php
/** A folded card standing on a laid table, written "reserved": the table is kept for your guests. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Reserved', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A folded card standing on a laid table: a place kept for your guests', 'taselo-soon' ),
	'looks'  => array( 'paper', 'cafe', 'blush' ), // its quick styles (Plugin::looks)
);
