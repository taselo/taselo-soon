<?php
/** Scratch card: the small line is under silver foil that the visitor scratches away; a button shows it at once. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Scratch card', 'taselo-soon' ),
	'family' => __( 'Openings and parties', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A card to scratch: under the silver, the day or the offer', 'taselo-soon' ),
	'looks'  => array( 'gold', 'lime', 'night' ), // its quick styles (Plugin::looks)
);
