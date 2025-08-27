<?php
namespace Magenest\GiftCard\Block\Adminhtml\Template\Edit\Tab\Background;

/**
 * Interceptor class for @see \Magenest\GiftCard\Block\Adminhtml\Template\Edit\Tab\Background
 */
class Interceptor extends \Magenest\GiftCard\Block\Adminhtml\Template\Edit\Tab\Background implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magenest\GiftCard\Model\TemplateFactory $templateFactory, \Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Framework\Data\FormFactory $formFactory, array $data)
    {
        $this->___init();
        parent::__construct($templateFactory, $context, $registry, $formFactory, $data);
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
