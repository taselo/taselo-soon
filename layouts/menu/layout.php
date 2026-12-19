<?php
/** A printed menu card standing on a checked tablecloth, the news written as the dish of the day. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Menu card', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A printed menu card on a checked tablecloth, the news as the dish of the day', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'paper', 'gold' ), // its quick styles (Plugin::looks)
);
