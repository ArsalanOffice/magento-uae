<?php
namespace Blueskytechco\SizeChart\Controller\Adminhtml\Guide\MassDelete;

/**
 * Interceptor class for @see \Blueskytechco\SizeChart\Controller\Adminhtml\Guide\MassDelete
 */
class Interceptor extends \Blueskytechco\SizeChart\Controller\Adminhtml\Guide\MassDelete implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Blueskytechco\SizeChart\Model\SizeChartFactory $sizeChartFactory, \Blueskytechco\SizeChart\Model\ResourceModel\SizeChart\CollectionFactory $collectionSizeChartFactory, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Framework\Controller\Result\RawFactory $resultRawFactory, \Psr\Log\LoggerInterface $logger, \Magento\Framework\Json\Helper\Data $jsonHelper, \Magento\Framework\Registry $registry, \Magento\Framework\Stdlib\DateTime $dateTime, \Magento\Ui\Component\MassAction\Filter $filter, \Blueskytechco\SizeChart\Api\RepositoryInterface $dataRepository, \Magento\Framework\Component\ComponentRegistrar $componentRegistrar, \Magento\Framework\UrlInterface $urlInterface, \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory)
    {
        $this->___init();
        parent::__construct($context, $sizeChartFactory, $collectionSizeChartFactory, $resultPageFactory, $resultRawFactory, $logger, $jsonHelper, $registry, $dateTime, $filter, $dataRepository, $componentRegistrar, $urlInterface, $resultJsonFactory);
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
