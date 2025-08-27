<?php
namespace Blueskytechco\PageBuilderCustom\Model;

/**
 * Factory class for @see \Blueskytechco\PageBuilderCustom\Model\BlueskytechcoPageBuilderCache
 */
class BlueskytechcoPageBuilderCacheFactory
{
    /**
     * Object Manager instance
     *
     * @var \Magento\Framework\ObjectManagerInterface
     */
    protected $_objectManager = null;

    /**
     * Instance name to create
     *
     * @var string
     */
    protected $_instanceName = null;

    /**
     * Factory constructor
     *
     * @param \Magento\Framework\ObjectManagerInterface $objectManager
     * @param string $instanceName
     */
    public function __construct(\Magento\Framework\ObjectManagerInterface $objectManager, $instanceName = '\\Blueskytechco\\PageBuilderCustom\\Model\\BlueskytechcoPageBuilderCache')
    {
        $this->_objectManager = $objectManager;
        $this->_instanceName = $instanceName;
    }

    /**
     * Create class instance with specified parameters
     *
     * @param array $data
     * @return \Blueskytechco\PageBuilderCustom\Model\BlueskytechcoPageBuilderCache
     */
    public function create(array $data = [])
    {
        return $this->_objectManager->create($this->_instanceName, $data);
    }
}
