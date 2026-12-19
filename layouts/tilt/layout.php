<?php
/** A thick card that leans in 3D towards the pointer, its parts at different depths, with a glare on it. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( '3D card', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A thick card that leans towards the mouse in 3D, its parts at different depths', 'taselo-soon' ),
	'looks'  => array( 'night', 'ocean', 'neon' ), // its quick styles (Plugin::looks)
);
