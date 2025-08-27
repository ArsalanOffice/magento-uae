<?php
namespace Blueskytechco\Themeoption\Controller\Fakeorder\Getitem;

/**
 * Interceptor class for @see \Blueskytechco\Themeoption\Controller\Fakeorder\Getitem
 */
class Interceptor extends \Blueskytechco\Themeoption\Controller\Fakeorder\Getitem implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory, \Magento\Framework\App\Request\Http $request, \Magento\Framework\App\Action\Context $context, \Blueskytechco\Themeoption\Helper\Themeconfig $helper, \Magento\Framework\View\Result\PageFactory $pageFactory)
    {
        $this->___init();
        parent::__construct($productCollectionFactory, $request, $context, $helper, $pageFactory);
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
