<?php
namespace Magenest\GiftCard\Controller\Design\Index;

/**
 * Interceptor class for @see \Magenest\GiftCard\Controller\Design\Index
 */
class Interceptor extends \Magenest\GiftCard\Controller\Design\Index implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Magenest\GiftCard\Model\BackgroundFactory $backgroundFactory, \Magenest\GiftCard\Model\ArtFactory $artFactory, \Magento\Store\Model\StoreManagerInterface $storeManagerInterface, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magenest\GiftCard\Page\PageFactory $gcresultPageFactory)
    {
        $this->___init();
        parent::__construct($context, $backgroundFactory, $artFactory, $storeManagerInterface, $resultPageFactory, $gcresultPageFactory);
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
