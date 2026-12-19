<?php
/** A picture as large as the screen, a little darker so the words on it read well. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Poster', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A picture as large as the screen, and the words on it', 'taselo-soon' ),
	'looks'  => array( 'night', 'paper', 'ocean' ), // its quick styles (Plugin::looks)
);
