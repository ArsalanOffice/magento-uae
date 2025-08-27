<?php
namespace Magento\Sales\Api\Data;

/**
 * Extension class for @see \Magento\Sales\Api\Data\CreditmemoInterface
 */
class CreditmemoExtension extends \Magento\Framework\Api\AbstractSimpleObject implements CreditmemoExtensionInterface
{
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
