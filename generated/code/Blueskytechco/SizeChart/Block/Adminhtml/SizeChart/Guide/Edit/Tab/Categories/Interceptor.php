<?php
namespace Blueskytechco\SizeChart\Block\Adminhtml\SizeChart\Guide\Edit\Tab\Categories;

/**
 * Interceptor class for @see \Blueskytechco\SizeChart\Block\Adminhtml\SizeChart\Guide\Edit\Tab\Categories
 */
class Interceptor extends \Blueskytechco\SizeChart\Block\Adminhtml\SizeChart\Guide\Edit\Tab\Categories implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Framework\Data\FormFactory $formFactory, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $registry, $formFactory, $data);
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
