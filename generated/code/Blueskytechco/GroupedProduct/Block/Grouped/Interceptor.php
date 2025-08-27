<?php
namespace Blueskytechco\GroupedProduct\Block\Grouped;

/**
 * Interceptor class for @see \Blueskytechco\GroupedProduct\Block\Grouped
 */
class Interceptor extends \Blueskytechco\GroupedProduct\Block\Grouped implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Catalog\Block\Product\Context $context, ?\Magento\Framework\Url\EncoderInterface $urlEncoder, \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency, \Magento\Catalog\Model\ProductFactory $_productloader, \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory, array $data)
    {
        $this->___init();
        parent::__construct($context, $urlEncoder, $priceCurrency, $_productloader, $productCollectionFactory, $data);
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
