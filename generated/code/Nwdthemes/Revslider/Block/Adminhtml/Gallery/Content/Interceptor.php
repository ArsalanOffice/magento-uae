<?php
namespace Nwdthemes\Revslider\Block\Adminhtml\Gallery\Content;

/**
 * Interceptor class for @see \Nwdthemes\Revslider\Block\Adminhtml\Gallery\Content
 */
class Interceptor extends \Nwdthemes\Revslider\Block\Adminhtml\Gallery\Content implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Widget\Context $context, \Magento\Framework\Json\EncoderInterface $jsonEncoder, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $jsonEncoder, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getFilebrowserSetupObject()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getFilebrowserSetupObject');
        return $pluginInfo ? $this->___callPlugins('getFilebrowserSetupObject', func_get_args(), $pluginInfo) : parent::getFilebrowserSetupObject();
    }

    /**
     * {@inheritdoc}
     */
    public function setLayout(\Magento\Framework\View\LayoutInterface $layout)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setLayout');
        return $pluginInfo ? $this->___callPlugins('setLayout', func_get_args(), $pluginInfo) : parent::setLayout($layout);
    }
}
