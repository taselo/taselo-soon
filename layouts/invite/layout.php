<?php
/** Invitation: a card come out of its envelope, with a seal, for an opening or an evening. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Invitation', 'taselo-soon' ),
	'family' => __( 'Openings and parties', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A card out of its envelope, to invite people to the opening', 'taselo-soon' ),
	'looks'  => array( 'paper', 'blush', 'gold' ), // its quick styles (Plugin::looks)
);
