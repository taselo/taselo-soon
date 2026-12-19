<?php
/** An hourglass in which the sand runs down for a few seconds and rests, beside the words. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Hourglass', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'An hourglass where the sand runs down once, beside the words', 'taselo-soon' ),
	'looks'  => array( 'paper', 'sea', 'night' ), // its quick styles (Plugin::looks)
);
