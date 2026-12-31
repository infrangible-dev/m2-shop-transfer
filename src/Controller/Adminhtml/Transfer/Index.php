<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Controller\Adminhtml\Transfer;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * The page with the export and the import.
 */
class Index extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Infrangible_ShopTransfer::infrangible_shoptransfer';

    /**
     * @param Context $context
     * @param PageFactory $pageFactory
     */
    public function __construct(Context $context, protected PageFactory $pageFactory)
    {
        parent::__construct($context);
    }

    /**
     * Shows the page.
     *
     * @return Page
     */
    public function execute(): Page
    {
        $page = $this->pageFactory->create();

        if ($page instanceof \Magento\Backend\Model\View\Result\Page) {
            $page->setActiveMenu(self::ADMIN_RESOURCE);
        }

        $page->getConfig()->getTitle()->prepend(__('Shop Transfer')->render());

        return $page;
    }
}
