<?php

/**
 * @version     1.0.0
 * @package     com_s7dgallery
 * @copyright   Copyright (C) 2015. Todos os direitos reservados.
 * @license     GNU General Public License versão 2 ou posterior; consulte o arquivo License. txt
 * @author      Carlos <carlosnaluta@gmail.com> - http://site7dias.com.br
 */
// No direct access
defined('_JEXEC') or die;

/**
 * S7dgallery helper.
 */
class S7dgalleryHelper {

    /**
     * Configure the Linkbar.
     */
    public static function addSubmenu($vName = '') {
        		JHtmlSidebar::addEntry(
			JText::_('COM_S7DGALLERY_TITLE_GALERIAS'),
			'index.php?option=com_s7dgallery&view=galerias',
			$vName == 'galerias'
		);
		JHtmlSidebar::addEntry(
			JText::_('JCATEGORIES') . ' (' . JText::_('COM_S7DGALLERY_TITLE_GALERIAS') . ')',
			"index.php?option=com_categories&extension=com_s7dgallery",
			$vName == 'categories'
		);
		if ($vName=='categories') {
			JToolBarHelper::title('S7d Gallery: JCATEGORIES (COM_S7DGALLERY_TITLE_GALERIAS)');
		}

    }

    /**
     * Gets a list of the actions that can be performed.
     *
     * @return	JObject
     * @since	1.6
     */
    public static function getActions() {
        $user = JFactory::getUser();
        $result = new JObject;

        $assetName = 'com_s7dgallery';

        $actions = array(
            'core.admin', 'core.manage', 'core.create', 'core.edit', 'core.edit.own', 'core.edit.state', 'core.delete'
        );

        foreach ($actions as $action) {
            $result->set($action, $user->authorise($action, $assetName));
        }

        return $result;
    }


}
