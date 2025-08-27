<?php
namespace Magento\Cms\Block\Adminhtml\Wysiwyg\Images\Tree;

/**
 * Interceptor class for @see \Magento\Cms\Block\Adminhtml\Wysiwyg\Images\Tree
 */
class Interceptor extends \Magento\Cms\Block\Adminhtml\Wysiwyg\Images\Tree implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Cms\Helper\Wysiwyg\Images $cmsWysiwygImages, \Magento\Framework\Registry $registry, array $data = [], ?\Magento\Framework\Serialize\Serializer\Json $serializer = null)
    {
        $this->___init();
        parent::__construct($context, $cmsWysiwygImages, $registry, $data, $serializer);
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
