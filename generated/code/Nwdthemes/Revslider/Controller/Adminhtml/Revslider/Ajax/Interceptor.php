<?php
namespace Nwdthemes\Revslider\Controller\Adminhtml\Revslider\Ajax;

/**
 * Interceptor class for @see \Nwdthemes\Revslider\Controller\Adminhtml\Revslider\Ajax
 */
class Interceptor extends \Nwdthemes\Revslider\Controller\Adminhtml\Revslider\Ajax implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Nwdthemes\Revslider\Helper\Framework $frameworkHelper, \Nwdthemes\Revslider\Helper\Plugin $pluginHelper)
    {
        $this->___init();
        parent::__construct($context, $frameworkHelper, $pluginHelper);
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
