<?php
namespace Magenest\GiftCard\Block\Adminhtml\Template\Edit\Tab\General;

/**
 * Interceptor class for @see \Magenest\GiftCard\Block\Adminhtml\Template\Edit\Tab\General
 */
class Interceptor extends \Magenest\GiftCard\Block\Adminhtml\Template\Edit\Tab\General implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Framework\Data\FormFactory $formFactory, \Magenest\GiftCard\Model\Status $status, array $data)
    {
        $this->___init();
        parent::__construct($context, $registry, $formFactory, $status, $data);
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
