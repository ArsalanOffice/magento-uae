<?php
namespace Blueskytechco\ProductWidgetAdvanced\Block\Widget\ProductAdvanced;

/**
 * Interceptor class for @see \Blueskytechco\ProductWidgetAdvanced\Block\Widget\ProductAdvanced
 */
class Interceptor extends \Blueskytechco\ProductWidgetAdvanced\Block\Widget\ProductAdvanced implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Cms\Model\Template\FilterProvider $filterProvider, ?\Magento\Framework\Url\EncoderInterface $urlEncoder, \Magento\Catalog\Block\Product\Context $context, \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory, \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility, \Magento\Framework\App\Http\Context $httpContext, ?\Magento\Framework\View\LayoutFactory $layoutFactory, \Magento\Framework\Stdlib\DateTime\DateTime $date, \Blueskytechco\ProductWidgetAdvanced\Helper\Data $helper, array $data = [], ?\Magento\Framework\Serialize\Serializer\Json $json = null, ?\Magento\Catalog\Api\CategoryRepositoryInterface $categoryRepository = null)
    {
        $this->___init();
        parent::__construct($filterProvider, $urlEncoder, $context, $productCollectionFactory, $catalogProductVisibility, $httpContext, $layoutFactory, $date, $helper, $data, $json, $categoryRepository);
    }

    /**
     * {@inheritdoc}
     */
    public function getCacheKeyInfo()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCacheKeyInfo');
        return $pluginInfo ? $this->___callPlugins('getCacheKeyInfo', func_get_args(), $pluginInfo) : parent::getCacheKeyInfo();
    }

    /**
     * {@inheritdoc}
     */
    public function createCollection()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'createCollection');
        return $pluginInfo ? $this->___callPlugins('createCollection', func_get_args(), $pluginInfo) : parent::createCollection();
    }

    /**
     * {@inheritdoc}
     */
    public function getIdentities()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getIdentities');
        return $pluginInfo ? $this->___callPlugins('getIdentities', func_get_args(), $pluginInfo) : parent::getIdentities();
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
