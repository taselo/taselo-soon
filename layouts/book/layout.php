<?php
/** An open book: your picture on the left page, the words on the right, like the start of a new chapter. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'A new chapter', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'An open book: your picture on the left page, the words on the right', 'taselo-soon' ),
	'looks'  => array( 'paper', 'cafe', 'blush' ), // its quick styles (Plugin::looks)
);
