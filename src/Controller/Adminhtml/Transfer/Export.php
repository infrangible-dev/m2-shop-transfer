<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Controller\Adminhtml\Transfer;

use Exception;
use Infrangible\ShopTransfer\Model\Exporter;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Downloads the export.
 */
class Export extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Infrangible_ShopTransfer::infrangible_shoptransfer';

    /**
     * @param Context $context
     * @param RawFactory $rawFactory
     * @param Exporter $exporter
     */
    public function __construct(
        Context $context,
        protected RawFactory $rawFactory,
        protected Exporter $exporter
    ) {
        parent::__construct($context);
    }

    /**
     * Returns the file, or to the page with the reason of a failure.
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        try {
            $content = $this->exporter->export($this->getTypeCodes());
        } catch (Exception $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());

            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        }

        $result = $this->rawFactory->create();

        $result->setHeader('Content-Type', 'application/json; charset=UTF-8', true);
        $result->setHeader('Content-Disposition', 'attachment; filename="shop-transfer.json"', true);
        $result->setContents($content);

        return $result;
    }

    /**
     * Returns the selected contents.
     *
     * @return string[]
     * @throws LocalizedException if nothing is selected
     */
    private function getTypeCodes(): array
    {
        $types = $this->getRequest()->getParam('types');

        $codes = array_values(array_filter(is_array($types) ? $types : [], is_string(...)));

        if ($codes === []) {
            throw new LocalizedException(__('Please select the contents.'));
        }

        return $codes;
    }
}
