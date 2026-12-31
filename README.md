# Infrangible Shop Transfer

Transfers contents from one shop to another, for example from a staging to a production system: CMS pages, CMS blocks,
widgets, email templates and newsletter templates. The contents are exported to a JSON file and imported from it.

## Admin area

Infrangible Solutions > Shop Transfer:

- **Export:** downloads a file with the selected contents.
- **Import:** reads a file. By default, it is only tested: a message shows how many contents would be created,
  updated or kept, and which ones would fail. Existing contents are only replaced with "Replace existing contents".

## Console

```bash
bin/magento shop:transfer:export --file shop-transfer.json
bin/magento shop:transfer:export --file blocks.json --types cms_block,cms_page

bin/magento shop:transfer:import --file shop-transfer.json --test
bin/magento shop:transfer:import --file shop-transfer.json --overwrite --stores german=de,english=en
```

The contents are `cms_block`, `cms_page`, `widget`, `email_template` and `newsletter_template`. The import shows the
result of every content and ends with 1 if one failed.

## How contents are matched

| Content             | Existing content with the same      |
|---------------------|-------------------------------------|
| CMS page, CMS block | identifier and the same store views |
| Widget              | title, type and theme               |
| Template            | name                                |

The IDs differ between shops, so the file contains other values:

- **Store views** are found by their code. If the codes differ, they can be assigned for the import. A content whose
  store view does not exist is not imported.
- **Themes** are found by their path, for example `frontend/Magento/luma`.
- **CMS blocks** in contents and widgets are used by their identifier instead of their ID.

## Not transferred

- Images and other files: copy the media directory.
- Settings, for example which email template is used.
- IDs of products and categories in contents and widgets stay the same, so they only fit if both shops have the same
  catalog.

## For module developers

Further contents can be added to the argument `types` of `Infrangible\ShopTransfer\Model\TypePool` with a class that
implements `Infrangible\ShopTransfer\Model\Type\TypeInterface`.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-shop-transfer
bin/magento module:enable Infrangible_ShopTransfer
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Shop Transfer is licensed under the MIT License - see the LICENSE file for details.
