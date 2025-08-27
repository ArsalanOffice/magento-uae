<?php
namespace Magento\Sales\Api\Data;

/**
 * ExtensionInterface class for @see \Magento\Sales\Api\Data\ShipmentInterface
 */
interface ShipmentExtensionInterface extends \Magento\Framework\Api\ExtensionAttributesInterface
{
    /**
     * @return string|null
     */
    public function getSourceCode();

    /**
     * @param string $sourceCode
     * @return $this
     */
    public function setSourceCode($sourceCode);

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
