<?php
namespace Blueskytechco\Instagram\Controller\Adminhtml\Fetchposts\Submitapi;

/**
 * Interceptor class for @see \Blueskytechco\Instagram\Controller\Adminhtml\Fetchposts\Submitapi
 */
class Interceptor extends \Blueskytechco\Instagram\Controller\Adminhtml\Fetchposts\Submitapi implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Blueskytechco\Instagram\Model\InstagrampostFactory $instagrampostFactory, \Magento\Framework\App\ResourceConnection $resourceConnection, \Blueskytechco\Instagram\Helper\Data $indata, \Magento\Framework\Filesystem $filesystem, \Magento\Backend\App\Action\Context $context)
    {
        $this->___init();
        parent::__construct($instagrampostFactory, $resourceConnection, $indata, $filesystem, $context);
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
