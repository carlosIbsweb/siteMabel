<?php
/**
 * @version     1.0.0
 * @package     com_s7dgallery
 * @copyright   Copyright (C) 2015. Todos os direitos reservados.
 * @license     GNU General Public License versão 2 ou posterior; consulte o arquivo License. txt
 * @author      Carlos <carlosnaluta@gmail.com> - http://site7dias.com.br
 */
// no direct access
defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers/html');
JHtml::_('bootstrap.tooltip');
JHtml::_('behavior.multiselect');
JHtml::_('formbehavior.chosen', 'select');
JHtml::stylesheet(JUri::base() . 'components/com_s7dgallery/assets/css/style.css', true);
JHtml::stylesheet(JUri::base() . 'components/com_s7dgallery/assets/fonts/css/font-awesome.min.css', true);

$user = JFactory::getUser();
$userId = $user->get('id');
$listOrder = $this->state->get('list.ordering');
$listDirn = $this->state->get('list.direction');
$canCreate = $user->authorise('core.create', 'com_s7dgallery');
$canEdit = $user->authorise('core.edit', 'com_s7dgallery');
$canCheckin = $user->authorise('core.manage', 'com_s7dgallery');
$canChange = $user->authorise('core.edit.state', 'com_s7dgallery');
$canDelete = $user->authorise('core.delete', 'com_s7dgallery');
$doc = JFactory::getDocument(); //title página
$page_title = $doc->getTitle();
require_once dirname(__FILE__) . '/crop/WideImage.php';

?>
<?php 
//thumbs
foreach(S7dgalleryViewGalerias::getItems(JRequest::getVar('vai')) as $item):

	$thumbSize = explode('.',basename($item->capa));
	$dirSize  = dirname($item->capa);
	$sizeImg = explode('.',basename($item->capa)); // nome das imagens
    $size = @getimagesize($dirSize.'/capa.'.$thumbSize[1]); // tamanho das imagens
 	$image = wideImage::load($item->capa); // Carrega a imagem a ser manipulada
	$image = $image->resize(200);
	$image = $image->crop('center', 'middle',200,130); // Redimensiona a imagem
	$thumb = explode('.',basename($item->capa));
	$dir   = dirname($item->capa);
	$image->saveToFile($dir.'/capa.'.$thumb[1],80, 80); // Salva a imagem em um arquivo (novo ou não)
 endforeach;

?>
<div id="s7dGallery">
<h2><?php echo $page_title; ?></h2>
<ul>
<?php foreach(S7dgalleryViewGalerias::getItems(JRequest::getVar('vai')) as $item): 
    $dir   = dirname($item->capa);
	$thumb = explode('.',basename($item->capa));
?>
<li>
 
 <div class="s7dImg"><a href="<?php echo JRoute::_('index.php?option=com_s7dgallery&view=galeria&id='.(int) $item->id); ?>">
 <?php echo '<img src="'.$dir.'/capa.'.$thumb[1].'">'; ?>
 </a></div>
 <p><?php echo $item->titulo; ?></p>
				
</li>
	
	<?php endforeach;?>
</ul>
</div>
   