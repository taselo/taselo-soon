<?php
/** A felt letter board in a wooden frame, the words set in white plastic letters, as in cafés. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Letter board', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A felt letter board in a wooden frame, the words in white plastic letters', 'taselo-soon' ),
	'looks'  => array( 'night', 'cafe', 'steel' ), // its quick styles (Plugin::looks)
);
