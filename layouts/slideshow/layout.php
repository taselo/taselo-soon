<?php
/** The pictures of the shop take turns slowly; the words wait in the lower corner. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Slideshow', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your pictures take turns, slowly, behind the words', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'sea' ), // its quick styles (Plugin::looks)
);
