<?php
/** Your picture in a frame on the wall of a gallery, and the words on the little plate beside it. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Gallery frame', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your picture framed on a gallery wall, the words on the plate beside it', 'taselo-soon' ),
	'looks'  => array( 'gold', 'paper', 'night' ), // its quick styles (Plugin::looks)
);
