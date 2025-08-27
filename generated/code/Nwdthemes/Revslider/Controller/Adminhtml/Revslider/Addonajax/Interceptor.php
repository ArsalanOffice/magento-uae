<?php
namespace Nwdthemes\Revslider\Controller\Adminhtml\Revslider\Addonajax;

/**
 * Interceptor class for @see \Nwdthemes\Revslider\Controller\Adminhtml\Revslider\Addonajax
 */
class Interceptor extends \Nwdthemes\Revslider\Controller\Adminhtml\Revslider\Addonajax implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\View\Result\LayoutFactory $resultLayoutFactory, \Nwdthemes\Revslider\Helper\Framework $frameworkHelper, \Nwdthemes\Revslider\Helper\Plugin $pluginHelper)
    {
        $this->___init();
        parent::__construct($context, $resultLayoutFactory, $frameworkHelper, $pluginHelper);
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
