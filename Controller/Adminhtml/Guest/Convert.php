<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 *
 * Glory to Ukraine! Glory to the heroes!
 */

namespace Magefan\LoginAsCustomer\Controller\Adminhtml\Guest;

use Magento\Framework\App\Action\HttpGetActionInterface;

class Convert extends \Magento\Backend\App\Action implements HttpGetActionInterface
{
    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * Constructor
     *
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\Module\Manager $moduleManager
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->moduleManager = $moduleManager;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface|\Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        if ($this->moduleManager->isEnabled('Magefan_GuestToCustomer')) {
            /* Guest To Customer converts orders by POST only, so open the order where its button is available */
            $orderId = (int)$this->getRequest()->getParam('order_id');
            $this->messageManager->addNoticeMessage(
                __('Use the "Convert Guest to Customer" button on the order page to convert the guest.')
            );
            if ($orderId) {
                $this->_redirect('sales/order/view', ['order_id' => $orderId]);
            } else {
                $this->_redirect('sales/order/index');
            }
        } else {
            return  $resultPage = $this->resultPageFactory->create();
        }
    }
}
