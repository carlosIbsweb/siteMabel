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
JHtml::script(JUri::base() 		. 'components/com_s7dgallery/assets/js/highslide-full.js', true);
JHtml::stylesheet(JUri::base() 	. 'components/com_s7dgallery/assets/css/highslide.css', true);
JHtml::stylesheet(JUri::base() 	. 'components/com_s7dgallery/assets/css/style.css', true);
JHtml::stylesheet(JUri::base() 	. 'components/com_s7dgallery/assets/fonts/css/font-awesome.min.css', true);

require_once(JPATH_ROOT.'/components/com_s7dgallery/views/galerias/tmpl/crop/WideImage.php');
  $pasta = 'images/s7dgallery/'.$this->item->images.'/';
  $list = glob("$pasta{*.jpg,*.JPG,*.jpeg,*.JPEG,*.png,*.PNG,*.gif,*.GIF,*.bmp,*.BMP}", GLOB_BRACE);
  $dir  = $pasta.'/thumbs';
  if(!is_dir($dir)){
  mkdir($pasta.'/thumbs',0777, true);
  chmod($pasta.'/thumbs', 0777);
  
}
 foreach($list as $img){
 $sizeImg = explode('.',basename($img)); // nome das imagens
 $size = @getimagesize($pasta.'thumbs/'.$sizeImg[0].'.'.$sizeImg[1]); // tamanho das imagens
 $type = $sizeImg[1]; //extensão das imagens
 /*$ifErro = // verificar se as imagens estão completamente carregada no servidor
 ($type == 'jpeg') ? imagecreatefromjpeg($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'JPEG') ? imagecreatefromJPEG($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'jpg' ) ? imagecreatefromjpeg($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'JPG' ) ? imagecreatefromJPEG($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'png' ) ? imagecreatefrompng ($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'PNG' ) ? imagecreatefromPNG ($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'gif' ) ? imagecreatefromgif ($pasta.$sizeImg[0].'.'.$sizeImg[1]) : (
 ($type == 'GIF' ) ? imagecreatefromGIF ($pasta.$sizeImg[0].'.'.$sizeImg[1]) : 
 'Erro! Imagem corrompida ou extensão não suportada'
 )))))));*/
 if($size <=200):
 	$image = wideImage::load($img); // Carrega a imagem a ser manipulada
	$image = $image->resize(300);
	$image = $image->crop('center', 'middle', 200,150); // Redimensiona a imagem
	$mega = explode('.',basename($img));
	
	$image->saveToFile($pasta.'thumbs/'.$mega[0].'.'.$mega[1]); // Salva a imagem em um arquivo (novo ou não)
	$imgBig .= $img;
	
	//qualidade das imagens bigs
	$imageBig = wideImage::load($img); // Carrega a imagem a ser manipulada
	$imageBig = $imageBig->resize(700,700);

// Salva a imagem em um arquivo com 80% de qualidade
$imageBig->saveToFile($pasta.$mega[0].'.'.$mega[1], 80, 80); 
 endif;
 }

?>

<script type="text/javascript">
hs.graphicsDir = '/components/com_s7dgallery/assets/js/graphics/';
hs.align = 'center';
hs.transitions = ['expand', 'crossfade'];
hs.fadeInOut = true;
hs.dimmingOpacity = 0.8;
hs.outlineType = 'rounded-white';
hs.captionEval = 'this.thumb.alt';
hs.marginBottom = 105; // make room for the thumbstrip and the controls
hs.numberPosition = 'caption';

// Add the slideshow providing the controlbar and the thumbstrip
hs.addSlideshow({
	//slideshowGroup: 'group1',
	interval: 5000,
	repeat: false,
	useControls: true,
	overlayOptions: {
		className: 'text-controls',
		position: 'bottom center',
		relativeTo: 'viewport',
		offsetY: -60
	},
	thumbstrip: {
		position: 'bottom center',
		mode: 'horizontal',
		relativeTo: 'viewport'
	}
});
</script>
<?php if ($this->item or $this->state == '1') : ?>
<div id="s7dGalleryPopup">
<h2><?php echo $this->item->titulo; ?></h2>	
<ul>
		<?php
  $pastathumbs = 'images/s7dgallery/'.$this->item->images.'/thumbs/';
  $lista = glob("$pastathumbs{*.jpg,*.JPG,*.jpeg,*.JPEG,*.png,*.PNG,*.gif,*.GIF,*.bmp,*.BMP}", GLOB_BRACE);
 foreach(array_filter(array_unique($lista)) as $codigo ): ?>

<?php if(!preg_match("/capa/i",$codigo)):?>
<li>
<a class='highslide' href="<?php echo $pasta.basename($codigo); ?>" onclick="return hs.expand(this)">
<img src="<?php echo  $codigo; ?>" alt=''/></a>
<?php endif; ?>
</li>
<?php endforeach;?>


</ul>
</div>
    <?php
else:
    echo JText::_('Álbum não encontrado');
endif;
?>

