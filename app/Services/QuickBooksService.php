<?php

namespace App\Services;

use QuickBooksOnline\API\DataService\DataService;
use Illuminate\Support\Facades\Session;

class QuickBooksService
{
    public static function getDataService()
    {
        $config = [
            'auth_mode' => 'oauth2',
            'ClientID' => config('quickbooks.client_id'),
            'ClientSecret' => config('quickbooks.client_secret'),
            'RedirectURI' => config('quickbooks.redirect_uri'),
            'scope' => 'com.intuit.quickbooks.accounting',
            'baseUrl' => config('quickbooks.environment'),
        ];

        $dataService = DataService::Configure($config);

        // if session has token .... update it
        if (Session::has('access_token')) {
            $dataService->updateOAuth2Token(unserialize(Session::get('token_obj')));
        }

        return $dataService;
    }
}
