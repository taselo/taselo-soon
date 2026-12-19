<?php
/** Shop cat: a drawn cat holds up the sign with your words. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shop cat', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A drawn cat holds up the sign with your words', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'paper', 'kraft' ), // its quick styles (Plugin::looks)
);
