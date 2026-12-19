# phpBB-Collapse-Quote

## Description
The quoted text field is reduced in size for very long quots. To display the entire quote, click on the button below the quote field.

[![Tests](https://github.com/IMC-GER/phpBB-Collapse-Quote/actions/workflows/tests.yml/badge.svg)](https://github.com/IMC-GER/phpBB-Collapse-Quote/actions/workflows/tests.yml)

#### Settings in User Control Panel > Board preferences > Edit display options
- Collapse Quote enable/disable.
- Number of visible lines.
- Text alignment in quotebox.

#### Settings in Administration Control Panel
- Settings for guests and new user.
  - Collapse Quote enable/disable. 
  - Number of visible lines.
  - Text alignment in quotebox.
- expand/collapse button colours.
- Settings from the UCP are available in the user administration

## Screenshots
- [ACP](https://raw.githubusercontent.com/IMC-GER/images/main/screenshots/collapsequote/en/screenshot_collapse_quote_acp.png)
- [UCP](https://raw.githubusercontent.com/IMC-GER/images/main/screenshots/collapsequote/en/screenshot_collapse_quote_ucp.png)
- [Post Quote is collapse](https://raw.githubusercontent.com/IMC-GER/images/main/screenshots/collapsequote/en/screenshot_collapse_quote_collaps.png)
- [Post Quote is expand](https://raw.githubusercontent.com/IMC-GER/images/main/screenshots/collapsequote/en/screenshot_collapse_quote_expand.png)

## Requirements
- php 8.0.0 or higher
- phpBB 3.3.1 or higher

## Installation
- Copy the extension to `phpBB3/ext/imcger/collapsequote`.
- Go to "ACP" > "Customise" > "Manage extensions" and enable the "Collapse Quote" extension.

## Update
- Navigate in the ACP to `Customise -> Manage extensions`.
- Click the `Disable` link for "Collapse Quote".
- Delete the `collapsequote` folder from `phpBB3/ext/imcger/`.
- Copy the extension to `phpBB3/ext/imcger/collapsequote`.
- Go to "ACP" > "Customise" > "Manage extensions" and enable the "Collapse Quote" extension.

## Uninstallation
- Navigate in the ACP to `Customise -> Manage extensions`.
- Click the `Disable` link for "Collapse Quote".
- To permanently uninstall, click `Delete Data`, then delete the `collapsequote` folder from `phpBB3/ext/imcger/`.

## License
[GPLv2](https://www.gnu.org/licenses/old-licenses/gpl-2.0.en.html)
