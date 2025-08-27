<?php
namespace Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\SaveImport;

/**
 * Interceptor class for @see \Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\SaveImport
 */
class Interceptor extends \Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\SaveImport implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Blueskytechco\MenuBuilder\Model\MenuBuilderFactory $menuBuilderFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemFactory $menuBuilderItemFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemMetaFactory $menuBuilderItemMetaFactory, \Blueskytechco\MenuBuilder\Model\ResourceModel\MenuBuilder\CollectionFactory $collectionMenuBuilderFactory, \Blueskytechco\MenuBuilder\Model\ResourceModel\MenuBuilderItemMeta\CollectionFactory $collectionBuilderItemMetaFactory, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Framework\Controller\Result\RawFactory $resultRawFactory, \Psr\Log\LoggerInterface $logger, \Magento\Framework\Json\Helper\Data $jsonHelper, \Blueskytechco\MenuBuilder\Helper\Admin $menuHelper, \Magento\Framework\Registry $registry, \Magento\Framework\Stdlib\DateTime $dateTime, \Magento\Ui\Component\MassAction\Filter $filter, \Magento\Framework\Filesystem $filesystem, \Magento\Framework\Component\ComponentRegistrar $componentRegistrar, \Magento\Framework\UrlInterface $urlInterface, \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory)
    {
        $this->___init();
        parent::__construct($context, $menuBuilderFactory, $menuBuilderItemFactory, $menuBuilderItemMetaFactory, $collectionMenuBuilderFactory, $collectionBuilderItemMetaFactory, $resultPageFactory, $resultRawFactory, $logger, $jsonHelper, $menuHelper, $registry, $dateTime, $filter, $filesystem, $componentRegistrar, $urlInterface, $resultJsonFactory);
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
