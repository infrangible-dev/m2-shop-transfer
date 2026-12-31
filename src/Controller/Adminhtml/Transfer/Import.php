<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ShopTransfer\Controller\Adminhtml\Transfer;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\ShopTransfer\Model\Importer;
use Infrangible\ShopTransfer\Model\OptionsFactory;
use Infrangible\ShopTransfer\Model\Result;
use Infrangible\ShopTransfer\Model\StoreCodes;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem\Driver\File;
use Magento\MediaStorage\Model\File\UploaderFactory;

/**
 * Imports an uploaded file. The file is only read, not saved.
 */
class Import extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Infrangible_ShopTransfer::infrangible_shoptransfer';

    /** More failures are only counted. */
    private const MAXIMUM_MESSAGES = 20;

    /**
     * @param Context $context
     * @param UploaderFactory $uploaderFactory
     * @param File $file
     * @param Importer $importer
     * @param OptionsFactory $optionsFactory
     * @param StoreCodes $storeCodes
     * @param Variables $variables
     */
    public function __construct(
        Context $context,
        protected UploaderFactory $uploaderFactory,
        protected File $file,
        protected Importer $importer,
        protected OptionsFactory $optionsFactory,
        protected StoreCodes $storeCodes,
        protected Variables $variables
    ) {
        parent::__construct($context);
    }

    /**
     * Imports the file and returns to the page with the results.
     *
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $request = $this->getRequest();
        $isTest = (bool)$request->getParam('test');

        try {
            $results = $this->importer->import(
                $this->readFile(),
                $this->getTypeCodes(),
                $this->optionsFactory->create(
                    [
                        'isOverwriting' => (bool)$request->getParam('overwrite'),
                        'isTest'        => $isTest,
                        'storeMap'      => $this->storeCodes->parseMap(
                            $this->variables->stringValueOrDefault($request->getParam('stores'))
                        )
                    ]
                )
            );

            $this->addMessages($results, $isTest);
        } catch (Exception $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());
        }

        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }

    /**
     * Returns the content of the uploaded file.
     *
     * @return string
     * @throws Exception
     */
    private function readFile(): string
    {
        $uploader = $this->uploaderFactory->create(['fileId' => 'file']);

        $uploader->setAllowedExtensions(['json']);

        if (! $uploader->checkAllowedExtension($uploader->getFileExtension())) {
            throw new LocalizedException(__('Please select a JSON file.'));
        }

        $file = $uploader->validateFile();

        return $this->file->fileGetContents($this->variables->stringValueOrDefault($file[ 'tmp_name' ] ?? null));
    }

    /**
     * Shows the numbers of the results and the failures.
     *
     * @param Result[] $results
     * @param bool $isTest
     *
     * @return void
     */
    private function addMessages(array $results, bool $isTest): void
    {
        $counts = array_count_values(array_map(static fn (Result $result): string => $result->status, $results));

        $summary = __(
            '%1 created, %2 updated, %3 kept, %4 failed.',
            $counts[ Result::CREATED ] ?? 0,
            $counts[ Result::UPDATED ] ?? 0,
            $counts[ Result::SKIPPED ] ?? 0,
            $counts[ Result::FAILED ] ?? 0
        )->render();

        if ($isTest) {
            $this->messageManager->addNoticeMessage(__('Test, nothing was saved:')->render() . ' ' . $summary);
        } else {
            $this->messageManager->addSuccessMessage($summary);
        }

        $failures = array_filter($results, static fn (Result $result): bool => $result->status === Result::FAILED);

        foreach (array_slice($failures, 0, self::MAXIMUM_MESSAGES) as $failure) {
            $this->messageManager->addErrorMessage(sprintf('%s: %s', $failure->name, $failure->message));
        }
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
