<?php
namespace Blueskytechco\SizeChart\Block\Adminhtml\SizeChart\Guide\Edit\Tab\Main;

/**
 * Interceptor class for @see \Blueskytechco\SizeChart\Block\Adminhtml\SizeChart\Guide\Edit\Tab\Main
 */
class Interceptor extends \Blueskytechco\SizeChart\Block\Adminhtml\SizeChart\Guide\Edit\Tab\Main implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Store\Model\System\Store $store, \Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Cms\Model\Wysiwyg\Config $wysiwygConfig, \Magento\Framework\Data\FormFactory $formFactory, array $data = [])
    {
        $this->___init();
        parent::__construct($store, $context, $registry, $wysiwygConfig, $formFactory, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getForm()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getForm');
        return $pluginInfo ? $this->___callPlugins('getForm', func_get_args(), $pluginInfo) : parent::getForm();
    }
}
