<?php
/** The front of a shop: a striped awning with a scalloped edge, your name on the sign board below it. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Shop front', 'taselo-soon' ),
	'family' => __( 'Shop signs', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A shop front: a striped awning, your name on the sign board below', 'taselo-soon' ),
	'looks'  => array( 'cafe', 'sea', 'blush' ), // its quick styles (Plugin::looks)
);
