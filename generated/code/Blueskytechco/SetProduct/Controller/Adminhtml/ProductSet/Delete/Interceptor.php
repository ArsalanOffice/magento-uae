<?php
namespace Blueskytechco\SetProduct\Controller\Adminhtml\ProductSet\Delete;

/**
 * Interceptor class for @see \Blueskytechco\SetProduct\Controller\Adminhtml\ProductSet\Delete
 */
class Interceptor extends \Blueskytechco\SetProduct\Controller\Adminhtml\ProductSet\Delete implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Blueskytechco\SetProduct\Model\ProductSetFactory $lookbookFactory, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Framework\Stdlib\DateTime\DateTime $date, \Magento\Framework\Registry $coreRegistry, \Magento\Backend\App\Action\Context $context)
    {
        $this->___init();
        parent::__construct($lookbookFactory, $resultPageFactory, $date, $coreRegistry, $context);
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
