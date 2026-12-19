<?php
/** Folk frame: a painted folk border and your picture in an arch. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Folk frame', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A painted folk border, your picture in an arch', 'taselo-soon' ),
	'looks'  => array( 'paper', 'blush', 'gold' ), // its quick styles (Plugin::looks)
);
