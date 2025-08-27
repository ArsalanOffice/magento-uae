<?php
namespace Blueskytechco\Themeoption\Controller\Adminhtml\Demoimporter\Runimport;

/**
 * Interceptor class for @see \Blueskytechco\Themeoption\Controller\Adminhtml\Demoimporter\Runimport
 */
class Interceptor extends \Blueskytechco\Themeoption\Controller\Adminhtml\Demoimporter\Runimport implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Nwdthemes\Revslider\Helper\Framework $framework, \Nwdthemes\Revslider\Model\Revslider\RevSliderFunctions $revSliderFunctions, \Nwdthemes\Revslider\Model\Revslider\Admin\RevSliderAdmin $revSliderAdmin, \Magento\Framework\Filesystem\Driver\File $fileDriver, \Magento\Framework\App\Response\Http\FileFactory $fileFactory, \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory, \Magento\Framework\App\Config\ConfigResource\ConfigInterface $config, \Magento\Indexer\Model\IndexerFactory $indexFactory, \Magento\Indexer\Model\Indexer\CollectionFactory $indexCollection, \Magento\Framework\Filesystem $file, \Blueskytechco\Themeoption\Model\Custom\Generator $css, \Blueskytechco\Themeoption\Model\ThemeoptionversionFactory $themeoptionversion, \Blueskytechco\Themeoption\Helper\Verifypurchasecode $verifypurchasecode, \Blueskytechco\SetProduct\Model\ProductSetFactory $productSetFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderFactory $menuBuilderFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemFactory $menuBuilderItemFactory, \Blueskytechco\MenuBuilder\Model\MenuBuilderItemMetaFactory $menuBuilderItemMetaFactory, \Blueskytechco\MenuBuilder\Model\ResourceModel\MenuBuilder\CollectionFactory $collectionMenuBuilderFactory, \Magento\Framework\App\Cache\TypeListInterface $cacheTypeList, \Magento\Framework\App\Cache\Frontend\Pool $cacheFrontendPool)
    {
        $this->___init();
        parent::__construct($context, $framework, $revSliderFunctions, $revSliderAdmin, $fileDriver, $fileFactory, $resultJsonFactory, $config, $indexFactory, $indexCollection, $file, $css, $themeoptionversion, $verifypurchasecode, $productSetFactory, $menuBuilderFactory, $menuBuilderItemFactory, $menuBuilderItemMetaFactory, $collectionMenuBuilderFactory, $cacheTypeList, $cacheFrontendPool);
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
