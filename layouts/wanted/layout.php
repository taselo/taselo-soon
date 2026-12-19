<?php
/** An old wanted poster nailed to the wall: your picture in it, the words in big letters. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Wanted poster', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'An old poster nailed to the wall, your picture and big printed words', 'taselo-soon' ),
	'looks'  => array( 'kraft', 'cafe', 'gold' ), // its quick styles (Plugin::looks)
);
