<?php
/**
 * @version		$Id: default.php 21020 2011-03-27 06:52:01Z infograf768 $
 * @package		Joomla.Site
 * @subpackage	mod_syndicate
 * @copyright	Copyright (C) 2005 - 2011 Open Source Matters, Inc. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die;
?>
	<head>
		<link rel="stylesheet" href="modules/mod_mabeldestaques/css/basic.css" type="text/css" />
	</head>
	
	
	
	<!--Destaques-->
	<ul class="destaquesMabel">
	<?php foreach(modMabelDestaques::getContent($catid) as $itens): ?>
	<li>
	<?php if(json_decode($itens->urls)->{'urla'} != ''): ?><a href="<?php echo json_decode($itens->urls)->{'urla'} ; ?>" ><?php endif;?>
	<img src="<?php echo json_decode($itens->images)->{'image_intro'}?>" />
	<?php if(json_decode($itens->urls)->{'urla'} != ''): ?> </a> <?php endif;?>
	<p><?php echo $itens->title; ?></p>
	</li>
	<?php endforeach; ?>
	</ul>
