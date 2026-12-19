<?php
/** A cover: the name of the site huge across the top, the heading at the foot, and a barcode. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Magazine', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A magazine cover: your name across the top, the words at the foot', 'taselo-soon' ),
	'looks'  => array( 'paper', 'gold', 'blush' ), // its quick styles (Plugin::looks)
);
