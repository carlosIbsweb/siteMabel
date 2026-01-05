<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.protostar
 *
 * @copyright   Copyright (C) 2005 - 2014 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

$app             = JFactory::getApplication();
$doc             = JFactory::getDocument();
$user            = JFactory::getUser();
$this->language  = $doc->language;
$this->direction = $doc->direction;

// Getting params from template
$params = $app->getTemplate(true)->params;

// Detecting Active Variables
$option   = $app->input->getCmd('option', '');
$view     = $app->input->getCmd('view', '');
$layout   = $app->input->getCmd('layout', '');
$task     = $app->input->getCmd('task', '');
$itemid   = $app->input->getCmd('Itemid', '');
$sitename = $app->get('sitename');

if($task == "edit" || $layout == "form" )
{
	$fullWidth = 1;
}
else
{
	$fullWidth = 0;
}

// Add JavaScript Frameworks
JHtml::_('bootstrap.framework');
$doc->addScript('templates/' . $this->template . '/js/template.js');

// Add Stylesheets
$doc->addStyleSheet('templates/' . $this->template . '/css/template.css');
$doc->addStyleSheet('templates/' . $this->template . '/fonts/font-awesome/css/font-awesome.min.css');

// Load optional RTL Bootstrap CSS
JHtml::_('bootstrap.loadCss', false, $this->direction);

// Adjusting content width
if ($this->countModules('position-7') && $this->countModules('position-8'))
{
	$span = "span6";
}
elseif ($this->countModules('position-7') && !$this->countModules('position-8'))
{
	$span = "span9";
}
elseif (!$this->countModules('position-7') && $this->countModules('position-8'))
{
	$span = "span9";
}
else
{
	$span = "span12";
}

// Logo file or site title param
if ($this->params->get('logoFile'))
{
	$logo = '<img src="' . JUri::root() . $this->params->get('logoFile') . '" alt="' . $sitename . '" />';
}
elseif ($this->params->get('sitetitle'))
{
	$logo = '<span class="site-title" title="' . $sitename . '">' . htmlspecialchars($this->params->get('sitetitle')) . '</span>';
}
else
{
	$logo = '<span class="site-title" title="' . $sitename . '">' . $sitename . '</span>';
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $this->language; ?>" lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
<!--Código Google Analytics - Implementado em 02/07/2015-->
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-54200575-33', 'auto');
  ga('send', 'pageview');

</script>

<!-- Fim do código do Google Analtyics -->


	<!--meta name="viewport" content="width=device-width, initial-scale=1.0" /-->
	<jdoc:include type="head" />
	
	</style>
	<!--[if lt IE 9]>
		<script src="<?php echo $this->baseurl; ?>/media/jui/js/html5.js"></script>
	<![endif]-->
</head>

<body>

	<!-- Body -->
			<!-- Header -->
			<header class="header">
			<div class="mainmabel topMabel">
			<!--logo-->
			<a href="index.php" class="logoMabel"></a>
			<!--banner e redes-->
			<div class="leftHeader">
			<div class="bannerMabel"></div>
			<jdoc:include type="modules" name="redesMabel" style="none" />
			</div>
			</div>
			<!--end banner e redes-->
	
						
					<!--menu-->
					
					<nav class="navMabel" ><jdoc:include type="modules" name="navMabel" style="none" /></nav>
			</header>
			<?php if ($this->countModules('sliderMabel')) : ?>
				<div class="sliderMabel mainmabel">
					<jdoc:include type="modules" name="sliderMabel" style="none" />
				</div>
			<?php endif; ?>
				<div class="mainContent mainmabel">
				
			<?php if ($this->countModules('destaquesMabel')) : ?>
			<!--Destaques-->
				<jdoc:include type="modules" name="destaquesMabel" style="xhtml" />	
			<?php else: ?>
					<jdoc:include type="message" />
			<?php if ($this->countModules('mabelVideos')) : ?>
					<jdoc:include type="modules" name="mabelVideos" style="xhtml"/>
			<?php else: ?>
			<jdoc:include type="component" />
			<?php endif; endif; ?>
				
				</div>
			<!--BottomMabel-->
			<?php if ($this->countModules('faceMabel')) : ?>
			<div id="bottomMabel" class="mainmabel">
			<div class="depMabel">
			<jdoc:include type="modules" name="depoMabel" style="xhtml"/>
			
			</div>
			<div class="faceMabel">
			<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/lv_LV/sdk.js#xfbml=1&version=v2.3";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>
<jdoc:include type="modules" name="faceMabel" style="xhtml"/>
			
			</div>
			
			</div>
		<?php endif; ?>
			<!--footerMabel-->
			<footer>
			<div class="mainmabel">
			<div class="f1">
			<jdoc:include type="modules" name="navF1" style="xhtml"/>
			</div>
			<!--logoFooter-->
			<div class="fFooter">
			</div>
			<div class="f2">
			<jdoc:include type="modules" name="navF2" style="xhtml"/>
			</div>
			</div>
			</footer>
			<!--copy-->
			<div class="copy">
			<div id="cS7D">
<a href="http://sitesetedias.com.br" target="_blank"></a>
</div>
			
			</div>
			
</body>
</html>
