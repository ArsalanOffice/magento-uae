<?php
namespace Magento\Framework\View\Design\FileResolution\Fallback\TemplateFile;

/**
 * Interceptor class for @see \Magento\Framework\View\Design\FileResolution\Fallback\TemplateFile
 */
class Interceptor extends \Magento\Framework\View\Design\FileResolution\Fallback\TemplateFile implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\View\Design\FileResolution\Fallback\ResolverInterface $resolver, \Magento\Framework\View\Template\Html\MinifierInterface $templateMinifier, \Magento\Framework\App\State $appState, \Magento\Framework\View\Asset\ConfigInterface $assetConfig, ?\Magento\Framework\App\DeploymentConfig $deploymentConfig = null)
    {
        $this->___init();
        parent::__construct($resolver, $templateMinifier, $appState, $assetConfig, $deploymentConfig);
    }

    /**
     * {@inheritdoc}
     */
    public function getFile($area, \Magento\Framework\View\Design\ThemeInterface $themeModel, $file, $module = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getFile');
        return $pluginInfo ? $this->___callPlugins('getFile', func_get_args(), $pluginInfo) : parent::getFile($area, $themeModel, $file, $module);
    }
}
