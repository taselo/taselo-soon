<?php
/** Moving band: two bands of words slide across the picture and stop. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Moving band', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Two bands of words slide across your picture, then stop', 'taselo-soon' ),
	'looks'  => array( 'lime', 'night', 'gold' ), // its quick styles (Plugin::looks)
);
