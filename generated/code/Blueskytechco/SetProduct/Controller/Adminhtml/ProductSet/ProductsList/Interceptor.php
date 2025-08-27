<?php
namespace Blueskytechco\SetProduct\Controller\Adminhtml\ProductSet\ProductsList;

/**
 * Interceptor class for @see \Blueskytechco\SetProduct\Controller\Adminhtml\ProductSet\ProductsList
 */
class Interceptor extends \Blueskytechco\SetProduct\Controller\Adminhtml\ProductSet\ProductsList implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory, \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility, \Magento\Catalog\Helper\Image $imageHelper, \Magento\Store\Model\StoreManagerInterface $storeManager, \Magento\Backend\App\Action\Context $context)
    {
        $this->___init();
        parent::__construct($productCollectionFactory, $catalogProductVisibility, $imageHelper, $storeManager, $context);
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
