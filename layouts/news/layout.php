<?php
/** The front page of a newspaper: your name as the masthead, the news as the headline, your picture in a column. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Front page', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The front page of a newspaper: your name on top, the news as the headline', 'taselo-soon' ),
	'looks'  => array( 'paper', 'cafe', 'steel' ), // its quick styles (Plugin::looks)
);
