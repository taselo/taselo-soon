<?php
/** Keyhole: your picture seen through a keyhole; who has the password comes in. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Keyhole', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your picture through a keyhole; who has the password comes in. Make it in Preview links', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'steel' ), // its quick styles (Plugin::looks)
);
