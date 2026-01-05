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
JHtml::_('behavior.tooltip');
JHtml::_('behavior.formvalidation');
JHtml::_('formbehavior.chosen', 'select');
JHtml::_('behavior.keepalive');

// Pasta da Galeria
if(!is_dir(JPATH_SITE.'/images/s7dgallery/')){
				mkdir(JPATH_SITE.'/images/s7dgallery',0777, true);
                chmod(JPATH_SITE.'/images/s7dgallery', 0777);
                }

// Import CSS
$document = JFactory::getDocument();
$document->addStyleSheet('components/com_s7dgallery/assets/css/s7dgallery.css');
?>
<script type="text/javascript">
    js = jQuery.noConflict();
    js(document).ready(function() {
        
    });

    Joomla.submitbutton = function(task)
    {
        if (task == 'galeria.cancel') {
            Joomla.submitform(task, document.getElementById('galeria-form'));
        }
        else {
            
				js = jQuery.noConflict();
				if(js('#jform_images').val() != ''){
					js('#jform_images_hidden').val(js('#jform_images').val());
				}
				if (js('#jform_images').val() == '' && js('#jform_images_hidden').val() == '') {
					alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED')); ?>');
					return;
				}
            if (task != 'galeria.cancel' && document.formvalidator.isValid(document.id('galeria-form'))) {
                
                Joomla.submitform(task, document.getElementById('galeria-form'));
            }
            else {
                alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED')); ?>');
            }
        }
    }
</script>

<form action="<?php echo JRoute::_('index.php?option=com_s7dgallery&layout=edit&id=' . (int) $this->item->id); ?>" method="post" enctype="multipart/form-data" name="adminForm" id="galeria-form" class="form-validate">

    <div class="form-horizontal">
        <?php echo JHtml::_('bootstrap.startTabSet', 'myTab', array('active' => 'general')); ?>

        <?php echo JHtml::_('bootstrap.addTab', 'myTab', 'general', JText::_('COM_S7DGALLERY_TITLE_GALERIA', true)); ?>
        <div class="row-fluid">
            <div class="span10 form-horizontal">
                <fieldset class="adminform">

			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('titulo'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('titulo'); ?></div>
			</div>
			<?php if (!empty($this->item->titulo)) :
		function replace($string) {

    // matriz de entrada
    $what = array( 'ä','ã','à','á','â','ê','ë','è','é','ï','ì','í','ö','õ','ò','ó','ô','ü','ù','ú','û','À','Á','É','Í','Ó','Ú','ñ','Ñ','ç','Ç',' ','-','(',')',',',';',':','|','!','"','#','$','%','&','/','=','?','~','^','>','<','ª','º' );

    // matriz de saída
    $by   = array( 'a','a','a','a','a','e','e','e','e','i','i','i','o','o','o','o','o','u','u','u','u','A','A','E','I','O','U','n','n','c','C','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_' );

    // devolver a string
    return str_replace($what, $by, $string);
}
			  $titulo = replace($this->item->titulo);
			  if (empty($this->item->images)) :
				if(!is_dir(JPATH_SITE.'/images/s7dgallery/'.$titulo)){
                mkdir(JPATH_SITE.'/images/s7dgallery/'.$titulo,0777, true);
                chmod(JPATH_SITE.'/images/s7dgallery/'.$titulo, 0777);
                }
				endif;
				?>
				<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('capa'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('capa'); ?></div>
			</div>
				

            <?php echo $this->form->getInput('images'); ?>
            <input type="hidden" name="jform[images]" id="jform_images_hidden" value="<?php echo $titulo; ?>" />	


						
				<?php 
				endif;
				?>
						<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('catid'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('catid'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('state'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('state'); ?></div>
			</div>
				<input type="hidden" name="jform[checked_out_time]" value="<?php echo $this->item->checked_out_time; ?>" />
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('acesso'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('acesso'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('created_by'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('created_by'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('idioma'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('idioma'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('data'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('data'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('revisado'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('revisado'); ?></div>
			</div>
		
			
                    			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('id'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('id'); ?></div>
			</div>

                </fieldset>
            </div>
        </div>
        <?php echo JHtml::_('bootstrap.endTab'); ?>
        
        <?php if (JFactory::getUser()->authorise('core.admin','s7dgallery')) : ?>
	<?php echo JHtml::_('bootstrap.addTab', 'myTab', 'permissions', JText::_('JGLOBAL_ACTION_PERMISSIONS_LABEL', true)); ?>
		<?php echo $this->form->getInput('rules'); ?>
	<?php echo JHtml::_('bootstrap.endTab'); ?>
<?php endif; ?>

        <?php echo JHtml::_('bootstrap.endTabSet'); ?>

        <input type="hidden" name="task" value="" />
        <?php echo JHtml::_('form.token'); ?>

    </div>
</form>