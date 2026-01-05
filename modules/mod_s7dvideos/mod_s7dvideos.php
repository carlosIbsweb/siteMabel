<?php
/**
 * @version		mod_s7dvideos
 * @package		S7d.Modulos
 * @subpackage	mod_s7dvideos
 * @copyright	Copyright (C) 2006 - 2015 Site 7 Dias, Todos os direitos reservados.
 * @license		S7D. Uso exclusivo por Site 7 Dias;
 */

// Acesso
defined('_JEXEC') or die;

// funções
require_once dirname(__FILE__).'/helper.php';

$lVideo    = $params->get('lVideo', '');
$width     = $params->get('width', '');
$limite    = $params->get('limite', '');
$exTitle   = $params->get('exTitle', '');
$jquery    = $params->get('jquery', '');

$link = modS7dMenu::getS7d($params);
$moduleclass_sfx = htmlspecialchars($params->get('moduleclass_sfx'));
require JModuleHelper::getLayoutPath('mod_s7dvideos', $params->get('layout', 'default'));
