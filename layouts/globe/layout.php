<?php
/** Your picture inside a snow globe, the snow falling once and settling, and the words beside it. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Snow globe', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your picture inside a snow globe, the snow falls once and settles', 'taselo-soon' ),
	'looks'  => array( 'ocean', 'night', 'blush' ), // its quick styles (Plugin::looks)
);
