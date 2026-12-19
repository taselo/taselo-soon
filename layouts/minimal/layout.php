<?php
/** No picture: the logo, a few words, a thin line and the contacts, with a lot of air. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Minimal', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your logo, a few words and how to reach you: no picture', 'taselo-soon' ),
	'looks'  => array( 'paper', 'lime', 'steel' ), // its quick styles (Plugin::looks)
);
