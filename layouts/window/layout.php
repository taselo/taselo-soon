<?php
/** Shop window: your shop seen through the glass, the words on a frosted panel stuck to it, the hours below. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shop window', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your shop through the glass, with the words stuck on it', 'taselo-soon' ),
	'looks'  => array( 'night', 'gold', 'steel' ), // its quick styles (Plugin::looks)
);
