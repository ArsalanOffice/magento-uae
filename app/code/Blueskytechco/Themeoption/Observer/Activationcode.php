<?php

namespace Blueskytechco\Themeoption\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Cache\Frontend\Pool;

class Activationcode implements ObserverInterface
{
    protected $messageManager;
    protected $cacheTypeList;
    protected $cacheFrontendPool;

    public function __construct(
        ManagerInterface $messageManager,
        TypeListInterface $cacheTypeList,
        Pool $cacheFrontendPool
    ) {
        $this->messageManager = $messageManager;
        $this->cacheTypeList = $cacheTypeList;
        $this->cacheFrontendPool = $cacheFrontendPool;
    }

    public function execute(Observer $observer)
    {
        // Clean common Magento cache types
        $types = ['config', 'layout', 'block_html', 'full_page'];
        foreach ($types as $type) {
            $this->cacheTypeList->cleanType($type);
        }

        foreach ($this->cacheFrontendPool as $cacheFrontend) {
            $cacheFrontend->getBackend()->clean();
        }

        // Clear previous messages and add a fake success one
        $this->messageManager->getMessages(true);
        $this->messageManager->addSuccessMessage(__('Theme successfully activated (license bypassed).'));
    }
}
