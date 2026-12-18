<?php

declare(strict_types=1);

/*
 * UnivapayClientSdk
 *
 * This file was automatically generated for Univapay by APIMATIC v3.0 ( https://www.apimatic.io ).
 */

namespace UnivaPay\Tests\Apis;

use Core\TestCase\BodyMatchers\KeysBodyMatcher;
use Core\TestCase\TestParam;
use UnivaPay\Apis\CheckoutApi;

class CheckoutApiTest extends BaseTestController
{
    /**
     * @var CheckoutApi CheckoutApi instance
     */
    protected static $controller;

    /**
     * Setup test class
     */
    public static function setUpBeforeClass(): void
    {
        self::$controller = parent::getClient()->getCheckoutApi();
    }

    public function testGetCheckoutInfo()
    {
        // Perform API call
        $result = self::$controller->getCheckoutInfo()->getResult();

        $headers = [];
        $headers['Content-Type'] = ['application/json', true];

        // Assert result with expected response
        $this->newTestCase($result)
            ->expectStatus(200)
            ->allowExtraHeaders()
            ->expectHeaders($headers)
            ->bodyMatcher(KeysBodyMatcher::init(TestParam::object(
                '{"mode":"test","recurring_token_privilege":"none","name":"Test store","card_co' .
                'nfiguration":{"enabled":true,"debit_enabled":true,"prepaid_enabled":true,"debit' .
                '_authorization_enabled":false,"prepaid_authorization_enabled":false,"only_direc' .
                't_currency":false,"forbidden_card_brands":null,"allowed_countries_by_ip":null,"' .
                'foreign_cards_allowed":true,"fail_on_new_email":null,"card_limit":null,"allow_e' .
                'mpty_cvv":null,"allow_direct_token_creation":true,"three_ds_required":false,"th' .
                'ree_ds_address_required":false,"three_ds_phone_number_required":true},"subscrip' .
                'tion_configuration":{"enabled":true},"installments_configuration":{"enabled":tr' .
                'ue,"card_processor":{"revolving":true,"fixed_cycle":true},"supported_payment_ty' .
                'pes":["card"],"min_charge_amount":{"amount":1000,"amount_formatted":1000,"curre' .
                'ncy":"JPY"},"max_payout_period":"P2Y","only_with_processor":true},"subscription' .
                '_plan_configuration":{"enabled":true,"fixed_cycle":true,"fixed_cycle_amount":tr' .
                'ue,"supported_payment_types":["card"],"min_charge_amount":null,"max_payout_peri' .
                'od":null},"checkout_configuration":{"ec_email":{"enabled":false},"ec_products":' .
                '{"enabled":false}},"convenience_configuration":{"enabled":true,"expiration":"PT' .
                '720H","expiration_time_shift":{"enabled":false}},"paidy_configuration":{"enable' .
                'd":true},"paidy_public_key":null,"logo_image":null,"theme":{"colors":{"main_bac' .
                'kground":"#FFFFFF","secondary_background":"#F5F8FC","main_color":"#4C5F85","mai' .
                'n_text":"#FFFFFF","primary_text":"#4C5F85","secondary_text":"#4C5F85","base_tex' .
                't":"#4C5F85","body_background":"#FFFFFF"}},"recurring_card_charge_cvv_confirmat' .
                'ion":{"enabled":false,"threshold":null},"online_configuration":{"enabled":true}' .
                ',"bank_transfer_configuration":{"enabled":true,"match_amount":"disabled","expir' .
                'ation":"PT72H","expiration_time_shift":{"enabled":false},"virtual_bank_accounts' .
                '_threshold":5,"virtual_bank_accounts_fetch_count":10,"default_extension_period"' .
                ':"PT168H","maximum_extension_period":"PT168H","automatic_extension_enabled":fal' .
                'se,"charge_request_notification_enabled":false,"charge_request_canceled_notific' .
                'ation_enabled":false,"charge_expired_notification_enabled":false,"deposit_recei' .
                'ved_notification_enabled":false,"deposit_insufficient_notification_enabled":fal' .
                'se,"deposit_exceeded_notification_enabled":false,"extension_notification_enable' .
                'd":false,"remind_notification_period":"PT168H","remind_notification_enabled":fa' .
                'lse},"supported_brands":[{"payment_type":"card","brand":"visa","card_brand":"vi' .
                'sa","dynamic_info":false,"support_auth_capture":true,"requires_full_name":false' .
                ',"requires_cvv":true,"countries_allowed":null,"supported_currencies":null,"cvv_' .
                'auth":false,"installment_capable":true,"mcp_capable":false,"mcp_only":false}]}'
            )))
            ->assert();
    }
}
