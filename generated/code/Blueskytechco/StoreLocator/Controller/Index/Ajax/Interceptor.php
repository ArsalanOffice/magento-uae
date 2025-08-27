<?php
namespace Blueskytechco\StoreLocator\Controller\Index\Ajax;

/**
 * Interceptor class for @see \Blueskytechco\StoreLocator\Controller\Index\Ajax
 */
class Interceptor extends \Blueskytechco\StoreLocator\Controller\Index\Ajax implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Magento\Framework\App\Request\Http $request, \Magento\Framework\Json\EncoderInterface $jsonEncoder, \Magento\Framework\View\Asset\Repository $assetRepo, \Magento\Store\Model\StoreManagerInterface $storeManager, \Blueskytechco\StoreLocator\Helper\Config $configHelper, \Blueskytechco\StoreLocator\Model\ResourceModel\Store\CollectionFactory $storeCollectionFactory)
    {
        $this->___init();
        parent::__construct($context, $request, $jsonEncoder, $assetRepo, $storeManager, $configHelper, $storeCollectionFactory);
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
