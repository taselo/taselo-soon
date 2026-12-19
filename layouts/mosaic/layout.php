<?php
/** Photo mosaic: many small pictures, the words in a box in the middle. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Photo mosaic', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Many of your pictures, the words in the middle', 'taselo-soon' ),
	'looks'  => array( 'night', 'paper', 'cafe' ), // its quick styles (Plugin::looks)
);
