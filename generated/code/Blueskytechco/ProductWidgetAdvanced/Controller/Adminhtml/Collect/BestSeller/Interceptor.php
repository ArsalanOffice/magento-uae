<?php
namespace Blueskytechco\ProductWidgetAdvanced\Controller\Adminhtml\Collect\BestSeller;

/**
 * Interceptor class for @see \Blueskytechco\ProductWidgetAdvanced\Controller\Adminhtml\Collect\BestSeller
 */
class Interceptor extends \Blueskytechco\ProductWidgetAdvanced\Controller\Adminhtml\Collect\BestSeller implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Blueskytechco\ProductWidgetAdvanced\Cron\Collect\BestSeller $bestSeller)
    {
        $this->___init();
        parent::__construct($context, $bestSeller);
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
