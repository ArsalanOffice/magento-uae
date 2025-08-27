<?php
namespace Blueskytechco\Testimonial\Block\Adminhtml\Testimonial\Edit\Tab\Form;

/**
 * Interceptor class for @see \Blueskytechco\Testimonial\Block\Adminhtml\Testimonial\Edit\Tab\Form
 */
class Interceptor extends \Blueskytechco\Testimonial\Block\Adminhtml\Testimonial\Edit\Tab\Form implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Framework\Data\FormFactory $formFactory, \Magento\Framework\DataObjectFactory $objectFactory, \Magento\Store\Model\System\Store $systemStore, \Magento\Cms\Model\Wysiwyg\Config $wysiwygConfig, \Magento\Review\Helper\Data $reviewData, \Blueskytechco\Testimonial\Model\Testimonial $testimonial, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $registry, $formFactory, $objectFactory, $systemStore, $wysiwygConfig, $reviewData, $testimonial, $data);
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
