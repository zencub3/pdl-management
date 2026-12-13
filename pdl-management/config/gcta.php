<?php

return [

    'rules_version' => 'RA10592-ART97',

    'rules_reference' => 'Republic Act No. 10592, Article 97',

    'gcta_rates' => [

        [
            'minimum_year' => 1,
            'maximum_year' => 2,
            'days_per_month' => 20,
        ],

        [
            'minimum_year' => 3,
            'maximum_year' => 5,
            'days_per_month' => 23,
        ],

        [
            'minimum_year' => 6,
            'maximum_year' => 10,
            'days_per_month' => 25,
        ],

        [
            'minimum_year' => 11,
            'maximum_year' => null,
            'days_per_month' => 30,
        ],

    ],

    'tastm_days_per_month' => 15,

    'prototype_only' => true,

];
