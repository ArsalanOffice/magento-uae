<?php
namespace Magenest\GiftCard\Block\Product\GiftCard;

/**
 * Interceptor class for @see \Magenest\GiftCard\Block\Product\GiftCard
 */
class Interceptor extends \Magenest\GiftCard\Block\Product\GiftCard implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Catalog\Block\Product\Context $context, \Magenest\GiftCard\Model\TemplateFactory $templateFactory, \Magento\Catalog\Model\ProductFactory $productFactory, \Magento\Catalog\Model\ProductRepository $productRepository, \Magento\Directory\Model\Currency $currency, \Magenest\GiftCard\Helper\Cart $cartHelper, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $templateFactory, $productFactory, $productRepository, $currency, $cartHelper, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getImage($product, $imageId, $attributes = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getImage');
        return $pluginInfo ? $this->___callPlugins('getImage', func_get_args(), $pluginInfo) : parent::getImage($product, $imageId, $attributes);
    }
}
