<?php
namespace Blueskytechco\MenuBuilder\Block\Widget\Menus;

/**
 * Interceptor class for @see \Blueskytechco\MenuBuilder\Block\Widget\Menus
 */
class Interceptor extends \Blueskytechco\MenuBuilder\Block\Widget\Menus implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\View\Element\Template\Context $context, \Blueskytechco\MenuBuilder\Model\MenuBuilderFactory $menuBuilderFactory, \Blueskytechco\MenuBuilder\ViewModel\MenuBuilder $viewModel, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $menuBuilderFactory, $viewModel, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function toHtml()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'toHtml');
        return $pluginInfo ? $this->___callPlugins('toHtml', func_get_args(), $pluginInfo) : parent::toHtml();
    }
}
