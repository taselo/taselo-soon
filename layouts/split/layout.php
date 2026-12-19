<?php
/** Half picture, half words; on a phone, the picture above. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Split', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The picture on one side, the words on the other', 'taselo-soon' ),
	'looks'  => array( 'paper', 'lime', 'blush' ), // its quick styles (Plugin::looks)
);
