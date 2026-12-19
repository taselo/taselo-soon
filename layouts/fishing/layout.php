<?php
/** Gone fishing: a line drops from above into calm water, the float bobs and rests. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Gone fishing', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Gone fishing: a line drops into calm water, the float bobs and rests', 'taselo-soon' ),
	'looks'  => array( 'sea', 'ocean', 'paper' ), // its quick styles (Plugin::looks)
);
