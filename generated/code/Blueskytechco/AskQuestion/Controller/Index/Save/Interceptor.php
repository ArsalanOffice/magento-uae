<?php
namespace Blueskytechco\AskQuestion\Controller\Index\Save;

/**
 * Interceptor class for @see \Blueskytechco\AskQuestion\Controller\Index\Save
 */
class Interceptor extends \Blueskytechco\AskQuestion\Controller\Index\Save implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Blueskytechco\AskQuestion\Model\QuestionFactory $questionfactory, \Magento\Catalog\Model\ProductFactory $_productloader, \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig, \Magento\Framework\Controller\Result\JsonFactory $resultPageFactory, \Blueskytechco\AskQuestion\Helper\Email $emailSender)
    {
        $this->___init();
        parent::__construct($context, $questionfactory, $_productloader, $scopeConfig, $resultPageFactory, $emailSender);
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
