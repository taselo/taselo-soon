<?php
/** A letter folded in three that opens out in depth, its creases still showing. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Folded letter', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A letter folded in three opens out towards you, its creases still showing', 'taselo-soon' ),
	'looks'  => array( 'paper', 'cafe', 'blush' ), // its quick styles (Plugin::looks)
);
