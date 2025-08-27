<?php
namespace Magenest\GiftCard\Controller\Cart\AddRedirect;

/**
 * Interceptor class for @see \Magenest\GiftCard\Controller\Cart\AddRedirect
 */
class Interceptor extends \Magenest\GiftCard\Controller\Cart\AddRedirect implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Magenest\GiftCard\Model\GiftCard $giftCard, \Magento\Checkout\Model\Cart $cart, \Magento\Checkout\Helper\Cart $cartHelper)
    {
        $this->___init();
        parent::__construct($context, $giftCard, $cart, $cartHelper);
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
