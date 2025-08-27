<?php
namespace Blueskytechco\Themeoption\Controller\Adminhtml\Fetchgooglefonts\Submitapi;

/**
 * Interceptor class for @see \Blueskytechco\Themeoption\Controller\Adminhtml\Fetchgooglefonts\Submitapi
 */
class Interceptor extends \Blueskytechco\Themeoption\Controller\Adminhtml\Fetchgooglefonts\Submitapi implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Blueskytechco\Themeoption\Model\GooglefontsFactory $googlefontsFactory, \Magento\Backend\App\Action\Context $context)
    {
        $this->___init();
        parent::__construct($googlefontsFactory, $context);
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
