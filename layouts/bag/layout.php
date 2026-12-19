<?php
/** The words printed on a paper shopping bag, with its rope handle, in front of your shop. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shopping bag', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your words printed on a paper shopping bag, your shop behind', 'taselo-soon' ),
	'looks'  => array( 'kraft', 'blush', 'night' ), // its quick styles (Plugin::looks)
);
