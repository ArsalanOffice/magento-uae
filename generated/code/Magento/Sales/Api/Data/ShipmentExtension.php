<?php
namespace Magento\Sales\Api\Data;

/**
 * Extension class for @see \Magento\Sales\Api\Data\ShipmentInterface
 */
class ShipmentExtension extends \Magento\Framework\Api\AbstractSimpleObject implements ShipmentExtensionInterface
{
    /**
     * @return string|null
     */
    public function getSourceCode()
    {
        return $this->_get('source_code');
    }

    /**
     * @param string $sourceCode
     * @return $this
     */
    public function setSourceCode($sourceCode)
    {
        $this->setData('source_code', $sourceCode);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCustomerShippingDate()
    {
        return $this->_get('customer_shipping_date');
    }

    /**
     * @param string $customerShippingDate
     * @return $this
     */
    public function setCustomerShippingDate($customerShippingDate)
    {
        $this->setData('customer_shipping_date', $customerShippingDate);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCustomerShippingComments()
    {
        return $this->_get('customer_shipping_comments');
    }

    /**
     * @param string $customerShippingComments
     * @return $this
     */
    public function setCustomerShippingComments($customerShippingComments)
    {
        $this->setData('customer_shipping_comments', $customerShippingComments);
        return $this;
    }
}
