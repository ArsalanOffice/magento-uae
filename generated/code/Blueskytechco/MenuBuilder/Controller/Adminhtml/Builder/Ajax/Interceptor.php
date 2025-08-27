<?php
namespace Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\Ajax;

/**
 * Interceptor class for @see \Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\Ajax
 */
class Interceptor extends \Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\Ajax implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\Json\EncoderInterface $jsonEncoder, \Magento\Framework\DataObjectFactory $dataObjectFactory, \Magento\Store\Api\StoreRepositoryInterface $storeRepository, \Magento\Store\Model\StoreManagerInterface $storeManager, \Magento\Customer\Model\Session $customerSession, \Magento\Framework\Json\Helper\Data $dataHelper, \Blueskytechco\MenuBuilder\Helper\Admin $menuHelper, \Magento\Cms\Model\PageFactory $pageFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemFactory $menuBuilderItemFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemMetaFactory $menuBuilderItemMetaFactory, \Magento\Catalog\Model\CategoryRepository $categoryRepository)
    {
        $this->___init();
        parent::__construct($context, $jsonEncoder, $dataObjectFactory, $storeRepository, $storeManager, $customerSession, $dataHelper, $menuHelper, $pageFactory, $menuBuilderItemFactory, $menuBuilderItemMetaFactory, $categoryRepository);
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
