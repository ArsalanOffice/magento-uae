<?php
namespace Blueskytechco\ProductWidgetAdvanced\Controller\Product\Mostviewed;

/**
 * Interceptor class for @see \Blueskytechco\ProductWidgetAdvanced\Controller\Product\Mostviewed
 */
class Interceptor extends \Blueskytechco\ProductWidgetAdvanced\Controller\Product\Mostviewed implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory, \Magento\Framework\App\Action\Context $context, \Blueskytechco\ProductWidgetAdvanced\Model\MostViewedFactory $modelMostViewed, \Magento\Store\Model\StoreManagerInterface $storeManager)
    {
        $this->___init();
        parent::__construct($resultJsonFactory, $context, $modelMostViewed, $storeManager);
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
