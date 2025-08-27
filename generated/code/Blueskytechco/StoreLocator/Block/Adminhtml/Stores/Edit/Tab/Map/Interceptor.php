<?php
namespace Blueskytechco\StoreLocator\Block\Adminhtml\Stores\Edit\Tab\Map;

/**
 * Interceptor class for @see \Blueskytechco\StoreLocator\Block\Adminhtml\Stores\Edit\Tab\Map
 */
class Interceptor extends \Blueskytechco\StoreLocator\Block\Adminhtml\Stores\Edit\Tab\Map implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Framework\Data\FormFactory $formFactory, \Blueskytechco\StoreLocator\Model\Config\Source\Country $country, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $registry, $formFactory, $country, $data);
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
