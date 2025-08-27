<?php
namespace Nwdthemes\Revslider\Block\Adminhtml\Gallery\Tree;

/**
 * Interceptor class for @see \Nwdthemes\Revslider\Block\Adminhtml\Gallery\Tree
 */
class Interceptor extends \Nwdthemes\Revslider\Block\Adminhtml\Gallery\Tree implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Nwdthemes\Revslider\Helper\Gallery\Images $cmsWysiwygImages, \Magento\Framework\Registry $registry, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $cmsWysiwygImages, $registry, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getTreeLoaderUrl()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getTreeLoaderUrl');
        return $pluginInfo ? $this->___callPlugins('getTreeLoaderUrl', func_get_args(), $pluginInfo) : parent::getTreeLoaderUrl();
    }

    /**
     * {@inheritdoc}
     */
    public function getRootNodeName()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getRootNodeName');
        return $pluginInfo ? $this->___callPlugins('getRootNodeName', func_get_args(), $pluginInfo) : parent::getRootNodeName();
    }
}
