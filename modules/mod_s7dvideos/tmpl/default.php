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
$list=explode('\n',str_replace(array('https://www.youtube.com/','https://vimeo'),'\n',$lVideo));

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="modules/mod_s7dvideos/css/style.css" rel="stylesheet" type="text/css" />
<?php if($jquery ==1): ?>
<script type="text/javascript" src="modules/mod_s7dvideos/js/jquery.min.js"></script>
<?php endif; ?>
<script type="text/javascript" src="modules/mod_s7dvideos/js/jquery-ui-1.8.2.custom.min.js"></script>
<script type="text/javascript" src="modules/mod_s7dvideos/js/pirobox_extended.js"></script>
<script type="text/javascript">
jQuery(function($){
jQuery.noConflict();
	$().piroBox_ext({
	piro_speed : 700,
		bg_alpha : 0.5,
		piro_scroll : true // 
	});
});
</script>
<style>
<?php if($exTitle!=1): ?>
#s7dVideos  ul li{margin-bottom:0px}
<?php endif; ?>
</style>
</head>
<body>
<div id="s7dVideos">
<ul>
<?php foreach(array_filter(array_unique($list)) as $codigo):
if(preg_match('/watc/', $codigo)):
$dados = get_meta_tags('https://www.youtube.com/'.$codigo); ?>
<li>
<a href="http://www.youtube-nocookie.com/v/<?php echo $codigo; ?>&amp;hl=it_IT&amp;fs=1?rel=0" rel="iframe-640-505"  class="pirobox_gall1" title="<?php echo $dados['title']; ?>"><img style="width:<?php echo $width; ?>px" src="http://i1.ytimg.com/vi/<?php echo str_replace("watch?v=",'',$codigo); ?>/mqdefault.jpg"/>
</a>
<!--Título dos Vídeos-->
<?php if($exTitle == 1): ?>
<p class="s7dTitle" style="width:<?php echo $width; ?>px">
<?php if(strlen($dados['title']) > $limite): echo strip_tags(substr($dados['title'],0,strrpos(substr($dados['title'], 0, $limite), ' '))).'...'; else: echo $dados['title']; endif;?></p>
<?php endif; ?>
<!--End Título dos Vídeos-->
</li>
<?php endif; ?>

<?php
//Vimeo
if(preg_match('/.com/', $codigo)):
// O Curl irá fazer uma requisição para a API do Vimeo
// e irá receber o JSON com as informações do vídeo.
$curl = curl_init("http://vimeo.com/api/oembed.json?url=http://vimeo.com".trim(str_replace('.com','',$codigo)));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
$json = curl_exec($curl);
curl_close($curl);
$encoded = json_decode($json);
?>
<li>
<a href="http://player.vimeo.com/video<?php echo str_replace('.com','',$codigo); ?>" rel="iframe-640-505"  class="pirobox_gall1" title="<?php echo $dados['title']; ?>"><img style="width:<?php echo $width; ?>px" src="<?php echo $encoded->{'thumbnail_url'}; ?>"
</a>
<!--Título dos Vídeos-->
<?php if($exTitle == 1): ?>
<p class="s7dTitle" style="width:<?php echo $width; ?>px">
<?php if(strlen($encoded->{'title'}) > $limite): echo strip_tags(substr($encoded->{'title'},0,strrpos(substr($encoded->{'title'}, 0, $limite), ' '))).'...'; else: echo $encoded->{'title'}; endif;?></p>
<?php endif; ?>
<!--End Título dos Vídeos-->
</li>
<?php endif; ?>
<?php endforeach; ?>
</ul>
</div>