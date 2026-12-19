<?php
/** Instant photos: your pictures as instant photos, scattered on the table. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Instant photos', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your pictures as instant photos on the table', 'taselo-soon' ),
	'looks'  => array( 'paper', 'kraft', 'blush' ), // its quick styles (Plugin::looks)
);
