<?php
namespace Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\Export;

/**
 * Interceptor class for @see \Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\Export
 */
class Interceptor extends \Blueskytechco\MenuBuilder\Controller\Adminhtml\Builder\Export implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\Filesystem $filesystem, \Blueskytechco\MenuBuilder\Model\MenuBuilderFactory $menuBuilderFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemFactory $menuBuilderItemFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemMetaFactory $menuBuilderItemMetaFactory, \Magento\Framework\App\Response\Http\FileFactory $fileFactory, \Magento\PageCache\Model\Config $config)
    {
        $this->___init();
        parent::__construct($context, $filesystem, $menuBuilderFactory, $menuBuilderItemFactory, $menuBuilderItemMetaFactory, $fileFactory, $config);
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
