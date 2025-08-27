<?php
namespace Blueskytechco\TrackOrder\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Sales\Model\OrderFactory;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\ManagerInterface;

class View extends Action
{
    protected $orderFactory;
    protected $resultPageFactory;
    protected $redirectFactory;
    protected $messageManager;

    public function __construct(
        Context $context,
        OrderFactory $orderFactory,
        PageFactory $resultPageFactory,
        RedirectFactory $redirectFactory,
        ManagerInterface $messageManager
    ) {
        parent::__construct($context);
        $this->orderFactory = $orderFactory;
        $this->resultPageFactory = $resultPageFactory;
        $this->redirectFactory = $redirectFactory;
        $this->messageManager = $messageManager;
    }

    public function execute()
    {
        $orderId = $this->getRequest()->getParam('oar_order_id');

        if (!$orderId) {
            $this->messageManager->addErrorMessage(__('Order ID is required.'));
            return $this->redirectFactory->create()->setPath('trackorder/index/form');
        }

        $order = $this->orderFactory->create()->loadByIncrementId($orderId);

        if (!$order || !$order->getId()) {
            $this->messageManager->addErrorMessage(__('Order not found.'));
            return $this->redirectFactory->create()->setPath('trackorder/index/form');
        }

        $this->_view->loadLayout();
        $this->_view->getLayout()->getBlock('page.main.title')->setPageTitle(__('Order View'));
        $this->_view->getLayout()->getBlock('order.view.custom')->setData('order', $order);
        $this->_view->renderLayout();
    }
}
