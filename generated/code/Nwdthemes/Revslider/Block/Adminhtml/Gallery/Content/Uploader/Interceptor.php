<?php
namespace Nwdthemes\Revslider\Block\Adminhtml\Gallery\Content\Uploader;

/**
 * Interceptor class for @see \Nwdthemes\Revslider\Block\Adminhtml\Gallery\Content\Uploader
 */
class Interceptor extends \Nwdthemes\Revslider\Block\Adminhtml\Gallery\Content\Uploader implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\File\Size $fileSize, \Magento\Cms\Model\Wysiwyg\Images\Storage $imagesStorage, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $fileSize, $imagesStorage, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getConfig()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getConfig');
        return $pluginInfo ? $this->___callPlugins('getConfig', func_get_args(), $pluginInfo) : parent::getConfig();
    }
}
