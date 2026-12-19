<?php
/** The roller shutter of the shop, with the words painted on it: it rises a little and the shop shows below. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shutter', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The shop shutter rises a little, and the shop shows below', 'taselo-soon' ),
	'looks'  => array( 'steel', 'night', 'cafe' ), // its quick styles (Plugin::looks)
);
