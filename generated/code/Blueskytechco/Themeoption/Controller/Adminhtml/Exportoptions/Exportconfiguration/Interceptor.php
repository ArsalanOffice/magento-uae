<?php
namespace Blueskytechco\Themeoption\Controller\Adminhtml\Exportoptions\Exportconfiguration;

/**
 * Interceptor class for @see \Blueskytechco\Themeoption\Controller\Adminhtml\Exportoptions\Exportconfiguration
 */
class Interceptor extends \Blueskytechco\Themeoption\Controller\Adminhtml\Exportoptions\Exportconfiguration implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\App\Response\Http\FileFactory $fileFactory, \Magento\Store\Api\StoreRepositoryInterface $storeRepository, \Blueskytechco\Themeoption\Helper\Themeconfig $themeconfig, \Magento\PageCache\Model\Config $config)
    {
        $this->___init();
        parent::__construct($context, $fileFactory, $storeRepository, $themeconfig, $config);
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
