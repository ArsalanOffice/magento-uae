<?php
namespace Magenest\GiftCard\Controller\Adminhtml\Design\Upload;

/**
 * Interceptor class for @see \Magenest\GiftCard\Controller\Adminhtml\Design\Upload
 */
class Interceptor extends \Magenest\GiftCard\Controller\Adminhtml\Design\Upload implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Psr\Log\LoggerInterface $logger, \Magento\Backend\App\Action\Context $context, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Backend\Model\View\Result\ForwardFactory $resultForwardFactory, \Magento\Framework\Image\AdapterFactory $adapterFactory, \Magento\Framework\File\UploaderFactory $uploader, \Magento\Framework\Filesystem $filesystem, \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory)
    {
        $this->___init();
        parent::__construct($logger, $context, $resultPageFactory, $resultForwardFactory, $adapterFactory, $uploader, $filesystem, $resultJsonFactory);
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
