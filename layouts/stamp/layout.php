<?php
/** Sold out: the picture of the product with a big crooked stamp, and the day it comes back. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Sold out', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your product with a big stamp on it, and the day it is back', 'taselo-soon' ),
	'looks'  => array( 'paper', 'lime', 'night' ), // its quick styles (Plugin::looks)
);
