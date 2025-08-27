<?php

namespace Blueskytechco\Themeoption\Helper;

class Verifypurchasecode extends \Magento\Framework\App\Helper\AbstractHelper
{
    protected $_configFactory;
    protected $_remoteAddress;

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress $remoteAddress,
        \Magento\Framework\App\Config\ConfigResource\ConfigInterface $configFactory
    ) {
        $this->_configFactory = $configFactory;
        $this->_remoteAddress = $remoteAddress;
        parent::__construct($context);
    }

    public function checkEnvatoPurchaseCode() {
        return true;
    }

    public function verifyEnvatoPurchaseCode() {
        // Always return success
        return ['result' => 'success'];
    }

    public function removeEnvatoPurchaseCode() {
        // Also return success for removal
        return ['result' => 'success'];
    }

    public function checkPurchaseCode($purchasecode, $get_domain, $action) {
        // Stubbed out to always return success
        return ['result' => 'success'];
    }

    public function checkLocalHost() {
        $locallist = ['127.0.0.1', '::1', 'localhost'];
        $ip = $this->_remoteAddress->getRemoteAddress();

        return in_array($ip, $locallist);
    }
}
