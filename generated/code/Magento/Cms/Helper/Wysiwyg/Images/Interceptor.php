<?php
namespace Magento\Cms\Helper\Wysiwyg\Images;

/**
 * Interceptor class for @see \Magento\Cms\Helper\Wysiwyg\Images
 */
class Interceptor extends \Magento\Cms\Helper\Wysiwyg\Images implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Helper\Context $context, \Magento\Backend\Helper\Data $backendData, \Magento\Framework\Filesystem $filesystem, \Magento\Store\Model\StoreManagerInterface $storeManager, \Magento\Framework\Escaper $escaper)
    {
        $this->___init();
        parent::__construct($context, $backendData, $filesystem, $storeManager, $escaper);
    }

    /**
     * {@inheritdoc}
     */
    public function getStorageRoot()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getStorageRoot');
        return $pluginInfo ? $this->___callPlugins('getStorageRoot', func_get_args(), $pluginInfo) : parent::getStorageRoot();
    }

    /**
     * {@inheritdoc}
     */
    public function getStorageRootSubpath()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getStorageRootSubpath');
        return $pluginInfo ? $this->___callPlugins('getStorageRootSubpath', func_get_args(), $pluginInfo) : parent::getStorageRootSubpath();
    }

    /**
     * {@inheritdoc}
     */
    public function isUsingStaticUrlsAllowed()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isUsingStaticUrlsAllowed');
        return $pluginInfo ? $this->___callPlugins('isUsingStaticUrlsAllowed', func_get_args(), $pluginInfo) : parent::isUsingStaticUrlsAllowed();
    }

    /**
     * {@inheritdoc}
     */
    public function getCurrentPath()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCurrentPath');
        return $pluginInfo ? $this->___callPlugins('getCurrentPath', func_get_args(), $pluginInfo) : parent::getCurrentPath();
    }
}
