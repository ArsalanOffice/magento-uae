<?php
namespace Magenest\GiftCard\Controller\Design\Save;

/**
 * Interceptor class for @see \Magenest\GiftCard\Controller\Design\Save
 */
class Interceptor extends \Magenest\GiftCard\Controller\Design\Save implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Magento\Framework\Filesystem $filesystem, \Magento\Framework\Filesystem\Io\File $ioFile, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Framework\Image\AdapterFactory $adapterFactory, \Magento\Framework\File\UploaderFactory $uploader, \Magento\Quote\Model\Quote\ItemFactory $quoteItemFactory, \Magento\Checkout\Model\Session $checkoutSession, \Magenest\GiftCard\Logger\Logger $logger, \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory)
    {
        $this->___init();
        parent::__construct($context, $filesystem, $ioFile, $resultPageFactory, $adapterFactory, $uploader, $quoteItemFactory, $checkoutSession, $logger, $resultJsonFactory);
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
