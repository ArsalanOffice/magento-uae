<?php
namespace Blueskytechco\GiftCard\Block\Card;

/**
 * Interceptor class for @see \Blueskytechco\GiftCard\Block\Card
 */
class Interceptor extends \Blueskytechco\GiftCard\Block\Card implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Catalog\Block\Product\Context $context, \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory, array $data)
    {
        $this->___init();
        parent::__construct($context, $productCollectionFactory, $data);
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
