<?php
/** The glass door of an oven glowing warm, with your picture baking inside: something good is coming. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'In the oven', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The glowing glass door of an oven, your picture baking inside', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'night', 'kraft' ), // its quick styles (Plugin::looks)
);
