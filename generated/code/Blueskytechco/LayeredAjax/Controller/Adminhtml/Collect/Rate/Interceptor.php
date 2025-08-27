<?php
namespace Blueskytechco\LayeredAjax\Controller\Adminhtml\Collect\Rate;

/**
 * Interceptor class for @see \Blueskytechco\LayeredAjax\Controller\Adminhtml\Collect\Rate
 */
class Interceptor extends \Blueskytechco\LayeredAjax\Controller\Adminhtml\Collect\Rate implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Blueskytechco\LayeredAjax\Cron\Collect\Rate $object)
    {
        $this->___init();
        parent::__construct($context, $object);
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
