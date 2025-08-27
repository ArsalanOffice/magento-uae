<?php
namespace Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\MassDisable;

/**
 * Interceptor class for @see \Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\MassDisable
 */
class Interceptor extends \Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\MassDisable implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Ui\Component\MassAction\Filter $filter, \Blueskytechco\StoreLocator\Model\ResourceModel\Store\CollectionFactory $storeCollectionFactory, \Blueskytechco\StoreLocator\Api\StoreRepositoryInterface $storeRepository)
    {
        $this->___init();
        parent::__construct($context, $filter, $storeCollectionFactory, $storeRepository);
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
