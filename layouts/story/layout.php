<?php
/** Your pictures as a story on a phone, one after the other, and the words beside it. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Phone story', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your pictures as a story on a phone, one after the other, the words beside it', 'taselo-soon' ),
	'looks'  => array( 'neon', 'blush', 'night' ), // its quick styles (Plugin::looks)
);
