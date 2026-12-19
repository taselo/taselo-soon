<?php
/** Record sleeve: the picture is the sleeve of a record, the disc slides out of it and turns once. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Record sleeve', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your picture as a record sleeve, the disc sliding out', 'taselo-soon' ),
	'looks'  => array( 'night', 'blush', 'cafe' ), // its quick styles (Plugin::looks)
);
