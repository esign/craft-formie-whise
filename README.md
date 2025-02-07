# Formie Whise Integration

Whise integration that extends Formie Craft CMS plugin.

## Requirements

This plugin requires Craft CMS 5.0.0 or later, and PHP 8.2 or later.
It also requires [Formie](https://github.com/verbb/formie) 3.0 or later.

You also need an account at [Whise](https://www.whise.eu/en/)

## Installation

You can install this plugin from the Plugin Store or with Composer.

#### From the Plugin Store

Go to the Plugin Store in your project’s Control Panel and search for “Formie Whise Integration”. Then press “Install”.

#### With Composer

Open your terminal and run the following commands:

```bash
# go to the project directory
cd /path/to/my-project.test

# tell Composer to load the plugin
composer require esign/craft-formie-whise-integration

# tell Craft to install the plugin
./craft plugin/install formie-whise-integration
```

## Usage

### Add an integration in the Formie settings

1. Open the Formie settings in a local environment
2. Go to 'CRM' under 'Integrations'
3. Click the 'New integration' button.
4. Select 'Whise Real Estate' as the integration provider.
5. Fill in all the fields and follow instructions to create an Bearer token
5. Click the 'refresh' button to check for a successful API connection

### Send form submissions to Whise

1. Open the 'Forms' overview in Formie
2. Select the form you need
3. In the tab integrations select 'Whise Real Estate'
4. Map each field carefully, be sure to configure your form fields to match the accepted [content types](https://api.whise.eu/WebsiteDesigner.html#tag/Contacts/operation/Contacts_CreateContact)

### Screenshot
![Screenshot](resources/img/integration-settings.png)
