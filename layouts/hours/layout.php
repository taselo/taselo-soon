<?php
/** The hours plate of the shop door, with a sticker for the day that is different. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Hours plate', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The plate with your hours, and a sticker for the day you are closed', 'taselo-soon' ),
	'looks'  => array( 'paper', 'steel', 'gold' ), // its quick styles (Plugin::looks)
);
