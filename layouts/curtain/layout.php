<?php
/** Stage curtains open once on your picture, and the words stand in the spotlight. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Curtain up', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Stage curtains open on your picture, the words in the spotlight', 'taselo-soon' ),
	'looks'  => array( 'gold', 'night', 'neon' ), // its quick styles (Plugin::looks)
);
