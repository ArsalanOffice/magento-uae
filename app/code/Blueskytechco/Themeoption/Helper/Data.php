<?php
/**
 * Copyright © 2016 tonypham.web.developer@gmail.com
 */

namespace Blueskytechco\Themeoption\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Store\Model\StoreManagerInterface;

class Data extends AbstractHelper
{
    protected $customerSession;
    protected $storeManager;

    public function __construct(
        Context $context,
        CustomerSession $customerSession,
        StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
        $this->customerSession = $customerSession;
        $this->storeManager = $storeManager;
    }

    /**
     * Check if customer is logged in
     *
     * @return bool
     */
    public function isLoggedIn()
    {
        return $this->customerSession->isLoggedIn();
    }

    /**
     * Get full base URL with suffix
     *
     * @param string $url
     * @return string
     */
    public function getBaseUrl($url = '')
    {
        return $this->storeManager->getStore()->getBaseUrl() . ltrim($url, '/');
    }

    /**
     * Remove id attributes from HTML tags
     *
     * @param string $html
     * @return string
     */
    public function getPriceDisplayCustom($html)
    {
        return preg_replace('/(<[^>]+) id=".*?"/i', '$1', $html);
    }
}
