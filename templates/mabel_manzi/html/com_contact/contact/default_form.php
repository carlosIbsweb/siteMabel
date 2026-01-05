<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_contact
 *
 * @copyright   Copyright (C) 2005 - 2015 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JHtml::_('behavior.keepalive');
JHtml::_('behavior.formvalidator');

$doc = JFactory::getDocument();

$doc->addStyleSheet(JURI::base().'templates/mabel_manzi/html/com_contact/css/style.css');


if (isset($this->error)) : ?>
	<div class="contact-error">
		<?php echo $this->error; ?>
	</div>
<?php endif; ?>

<div class="contact-form">
	<form id="contact-form" action="<?php echo JRoute::_('index.php'); ?>" method="post" class="form-validate form-horizontal">
		<fieldset>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_name'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_name'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_email'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_email'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_subject'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_subject'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_message'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_message'); ?></div>
			</div>
			<?php if ($this->params->get('show_email_copy')) : ?>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('contact_email_copy'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('contact_email_copy'); ?></div>
				</div>
			<?php endif; ?>
			<?php // Dynamically load any additional fields from plugins. ?>
			<?php foreach ($this->form->getFieldsets() as $fieldset) : ?>
				<?php if ($fieldset->name != 'contact') : ?>
					<?php $fields = $this->form->getFieldset($fieldset->name); ?>
					<?php foreach ($fields as $field) : ?>
						<div class="control-group">
							<?php if ($field->hidden) : ?>
								<div class="controls">
									<?php echo $field->input; ?>
								</div>
							<?php else: ?>
								<div class="control-label">
									<?php echo $field->label; ?>
									<?php if (!$field->required && $field->type != "Spacer") : ?>
										<span class="optional"><?php echo JText::_('COM_CONTACT_OPTIONAL'); ?></span>
									<?php endif; ?>
								</div>
								<div class="controls"><?php echo $field->input; ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			<?php endforeach; ?>
			<div class="form-actions">
				<button class="btn btn-primary validate" type="submit"><?php echo JText::_('COM_CONTACT_CONTACT_SEND'); ?></button>
				<input type="hidden" name="option" value="com_contact" />
				<input type="hidden" name="task" value="contact.submit" />
				<input type="hidden" name="return" value="<?php echo $this->return_page; ?>" />
				<input type="hidden" name="id" value="<?php echo $this->contact->slug; ?>" />
				<?php echo JHtml::_('form.token'); ?>
			</div>
		</fieldset>
		<div class="lenContato">
		<div class="lenCentro">
		<h3>Horário de funcionamento</h3>
		<p>De 2º a 5º Feira das 9h às 19h</br>
		As 6º feiras das 8h às 17h</p>
		</div>
		<div class="lenEnd">
		<p><strong>Telefone:</strong> <a href="tel:6133263196">(61) 3326-3196</a><br>
		<strong>Telefone:</strong> <a href="tel:998219024">(61) 99821-9024</a></p>
		<strong>E-mail:</strong> <a href="mailto:comercial@mabelmanzieventos.com.br">comercial@mabelmanzieventos.com.br</a><br>

		<strong>Endereço:</strong> CLN Q. 402 Bloco E Lojas 8/12, Asa Norte,<br>
		Brasília-DF
		</div>
		<div class="redes">
			<div class="mabel">
				<h4>Mabel</h4>
				<a href="https://www.instagram.com/mabelmanzieventos/?hl=pt-br" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a>
				<a href="https://pt-br.facebook.com/mabelmanzieventos/" target="_blank"><i class="fa fa-facebook-square" aria-hidden="true"></i></a>
			</div>
			<div class="splash">
				<h4>Splash</h4>
				<a href="https://www.instagram.com/splashpartyexpress/?hl=pt-br" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a>
				<a href="https://pt-br.facebook.com/splashpartyexpress/" target="_blank"><i class="fa fa-facebook-square" aria-hidden="true"></i></a>
			</div>
		</div>
		</div>
	</form>
</div>
