<?php
namespace Magento\Sales\Api\Data;

/**
 * ExtensionInterface class for @see \Magento\Sales\Api\Data\CreditmemoInterface
 */
interface CreditmemoExtensionInterface extends \Magento\Framework\Api\ExtensionAttributesInterface
{
    /**
     * @return string|null
     */
    public function getCustomerShippingDate();

    /**
     * @param string $customerShippingDate
     * @return $this
     */
    public function setCustomerShippingDate($customerShippingDate);

    /**
     * @return string|null
     */
    public function getCustomerShippingComments();

    /**
     * @param string $customerShippingComments
     * @return $this
     */
    public function setCustomerShippingComments($customerShippingComments);
}
