<?php
namespace Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\Save;

/**
 * Interceptor class for @see \Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\Save
 */
class Interceptor extends \Blueskytechco\StoreLocator\Controller\Adminhtml\Stores\Save implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Directory\Model\CountryFactory $countryFactory, \Blueskytechco\StoreLocator\Api\StoreRepositoryInterface $storeRepository, \Blueskytechco\StoreLocator\Api\Data\StoreInterfaceFactory $storeFactory, \Blueskytechco\StoreLocator\Helper\Config $configHelper, \Magento\PageCache\Model\Config $config, \Magento\Framework\App\Cache\TypeListInterface $typeList)
    {
        $this->___init();
        parent::__construct($context, $resultPageFactory, $countryFactory, $storeRepository, $storeFactory, $configHelper, $config, $typeList);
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
