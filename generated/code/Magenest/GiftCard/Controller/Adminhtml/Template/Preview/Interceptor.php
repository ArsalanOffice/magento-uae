<?php
namespace Magenest\GiftCard\Controller\Adminhtml\Template\Preview;

/**
 * Interceptor class for @see \Magenest\GiftCard\Controller\Adminhtml\Template\Preview
 */
class Interceptor extends \Magenest\GiftCard\Controller\Adminhtml\Template\Preview implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magenest\GiftCard\Logger\Logger $logger, \Magenest\GiftCard\Model\TemplateFactory $templateFactory, \Magento\Framework\Filesystem $filesystem, \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory, \Magento\Framework\Registry $registry)
    {
        $this->___init();
        parent::__construct($context, $logger, $templateFactory, $filesystem, $resultJsonFactory, $registry);
    }

    /**
     * {@inheritdoc}
     */
    public function execute()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'execute');
        return $pluginInfo ? $this->___callPlugins('execute', func_get_args(), $pluginInfo) : parent::execute();
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'dispatch');
        return $pluginInfo ? $this->___callPlugins('dispatch', func_get_args(), $pluginInfo) : parent::dispatch($request);
    }
}
