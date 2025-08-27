<?php
namespace Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\NewAction;

/**
 * Interceptor class for @see \Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\NewAction
 */
class Interceptor extends \Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\NewAction implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Blueskytechco\StoreLocator\Api\StoreRepositoryInterface $storeRepository, \Blueskytechco\StoreLocator\Api\Data\StoreInterfaceFactory $storeFactory, \Blueskytechco\StoreLocator\Helper\Config $configHelper, \Magento\Backend\Model\View\Result\ForwardFactory $resultForwardFactory)
    {
        $this->___init();
        parent::__construct($context, $resultPageFactory, $storeRepository, $storeFactory, $configHelper, $resultForwardFactory);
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
