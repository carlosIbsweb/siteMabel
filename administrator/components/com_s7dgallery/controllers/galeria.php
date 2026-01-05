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

jimport('joomla.application.component.controllerform');

/**
 * Galeria controller class.
 */
class S7dgalleryControllerGaleria extends JControllerForm
{

    function __construct() {
        $this->view_list = 'galerias';
        parent::__construct();
    }

}