<?php

namespace esign\craftformiewhiseintegration\integrations\crm;

use Craft;
use craft\helpers\App;
use GuzzleHttp\Client;
use Throwable;

use verbb\formie\base\Crm;
use verbb\formie\base\Integration;
use verbb\formie\elements\Submission;
use verbb\formie\models\IntegrationField;
use verbb\formie\models\IntegrationFormSettings;

class Whise extends Crm
{
    // Static Methods
    // =========================================================================

    public static function displayName(): string
    {
        return Craft::t('formie', 'Whise Real Estate');
    }

    // Public Methods
    // =========================================================================

    public const ENDPOINT = 'v1/contacts/create';
    public ?array $contactFieldMapping = null;
    public bool $mapToContact = false;
    public ?string $bearerToken = null;

    public function getIconUrl(): string
    {
        return Craft::$app->getAssetManager()->getPublishedUrl("@esign/craftformiewhiseintegration/icon.svg", true);
    }

    public function getDescription(): string
    {
        return Craft::t('formie', 'This is an example email marketing integration.');
    }

    public function getSettingsHtml(): string
    {
        $variables = $this->getSettingsHtmlVariables();

        return Craft::$app->getView()->renderTemplate('formie-whise/integrations/crm/whise/_plugin-settings', $variables);
    }

    public function getFormSettingsHtml($form): string
    {
        $variables = $this->getFormSettingsHtmlVariables($form);

        return Craft::$app->getView()->renderTemplate('formie-whise/integrations/crm/whise/_form-settings', $variables);
    }

    public function fetchFormSettings()
    {
        $settings = [];

        try {
            if ($this->mapToContact) {
                $settings['contact'] = [
                        new IntegrationField([
                            'handle' => 'address1',
                            'name' => Craft::t('formie', 'Address 1'),
                        ]),
                        new IntegrationField([
                            'handle' => 'address2',
                            'name' => Craft::t('formie', 'Address 2'),
                        ]),
                        new IntegrationField([
                            'handle' => 'agreementEmail',
                            'name' => Craft::t('formie', 'Agreement Email'),
                        ]),
                        new IntegrationField([
                            'handle' => 'agreementMailingCampaign',
                            'name' => Craft::t('formie', 'Agreement Mailing Campaign'),
                        ]),
                        new IntegrationField([
                            'handle' => 'agreementSms',
                            'name' => Craft::t('formie', 'Agreement SMS'),
                        ]),
                        new IntegrationField([
                            'handle' => 'agreementSmsCampaign',
                            'name' => Craft::t('formie', 'Agreement SMS Campaign'),
                        ]),
                        new IntegrationField([
                            'handle' => 'baseContactTitleId',
                            'name' => Craft::t('formie', 'Base Contact Title ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'baseContactTypeId',
                            'name' => Craft::t('formie', 'Base Contact Type ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'box',
                            'name' => Craft::t('formie', 'Box'),
                        ]),
                        new IntegrationField([
                            'handle' => 'city',
                            'name' => Craft::t('formie', 'City'),
                        ]),
                        new IntegrationField([
                            'handle' => 'comments',
                            'name' => Craft::t('formie', 'Comments'),
                        ]),
                        new IntegrationField([
                            'handle' => 'contactOriginId',
                            'name' => Craft::t('formie', 'Contact Origin ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'contactTitleId',
                            'name' => Craft::t('formie', 'Contact Title ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'contactTypeIds',
                            'name' => Craft::t('formie', 'Contact Type IDs'),
                        ]),
                        new IntegrationField([
                            'handle' => 'countryId',
                            'name' => Craft::t('formie', 'Country ID'),
                            'required' => true,
                        ]),
                        new IntegrationField([
                            'handle' => 'drivingLicense',
                            'name' => Craft::t('formie', 'Driving License'),
                        ]),
                        new IntegrationField([
                            'handle' => 'estateIds',
                            'name' => Craft::t('formie', 'Estate IDs'),
                        ]),
                        new IntegrationField([
                            'handle' => 'firstName',
                            'name' => Craft::t('formie', 'First Name'),
                        ]),
                        new IntegrationField([
                            'handle' => 'funnelStatusId',
                            'name' => Craft::t('formie', 'Funnel Status ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'languageId',
                            'name' => Craft::t('formie', 'Language ID'),
                            'required' => true,
                        ]),
                        new IntegrationField([
                            'handle' => 'mandateNumber',
                            'name' => Craft::t('formie', 'Mandate Number'),
                        ]),
                        new IntegrationField([
                            'handle' => 'message',
                            'name' => Craft::t('formie', 'Message'),
                        ]),
                        new IntegrationField([
                            'handle' => 'name',
                            'name' => Craft::t('formie', 'Name'),
                            'required' => true,
                        ]),
                        new IntegrationField([
                            'handle' => 'nationalId',
                            'name' => Craft::t('formie', 'National ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'nationality',
                            'name' => Craft::t('formie', 'Nationality'),
                        ]),
                        new IntegrationField([
                            'handle' => 'number',
                            'name' => Craft::t('formie', 'Number'),
                        ]),
                        new IntegrationField([
                            'handle' => 'officeIds',
                            'name' => Craft::t('formie', 'Office IDs'),
                            'required' => true,
                        ]),
                        new IntegrationField([
                            'handle' => 'passportId',
                            'name' => Craft::t('formie', 'Passport ID'),
                        ]),
                        new IntegrationField([
                            'handle' => 'privateEmail',
                            'name' => Craft::t('formie', 'Private Email'),
                        ]),
                        new IntegrationField([
                            'handle' => 'privateMobile',
                            'name' => Craft::t('formie', 'Private Mobile'),
                        ]),
                        new IntegrationField([
                            'handle' => 'privateTel',
                            'name' => Craft::t('formie', 'Private Tel'),
                        ]),
                        new IntegrationField([
                            'handle' => 'representativeIds',
                            'name' => Craft::t('formie', 'Representative IDs'),
                        ]),
                        new IntegrationField([
                            'handle' => 'zip',
                            'name' => Craft::t('formie', 'ZIP'),
                        ]),
                    ];
            }
        } catch (Throwable $e) {
            Integration::apiError($this, $e);
        }

        return new IntegrationFormSettings($settings);
    }

    public function sendPayload(Submission $submission): bool
    {
        try {
            $contactPayload = $this->getFieldMappingValues($submission, $this->contactFieldMapping, 'contact');

            $response = $this->deliverPayload($submission, self::ENDPOINT, $contactPayload);

            if ($response === false) {
                return true;
            }
        } catch (Throwable $e) {
            Integration::apiError($this, $e);

            return false;
        }

        return true;
    }

    public function fetchConnection(): bool
    {
        try {
            $response = $this->request('POST', self::ENDPOINT);
        } catch (Throwable $e) {
            Integration::apiError($this, $e);

            return false;
        }

        return true;
    }

    public function getClient(): Client
    {
        if ($this->_client) {
            return $this->_client;
        }

        return $this->_client = Craft::createGuzzleClient([
            'base_uri' => 'https://api.whise.eu/',
            'headers' => [
                'Authorization' => 'Bearer ' . App::parseEnv($this->bearerToken),
            ],
        ]);
    }

    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();

        $rules[] = [['bearerToken'], 'required'];

        $contact = $this->getFormSettingValue('contact');

        // Validate the following when saving form settings
        $rules[] = [
            ['contactFieldMapping'], 'validateFieldMapping', 'params' => $contact, 'when' => function($model) {
                return $model->enabled && $model->mapToContact;
            }, 'on' => [Integration::SCENARIO_FORM],
        ];

        return $rules;
    }
}
