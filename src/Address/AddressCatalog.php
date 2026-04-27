<?php

declare(strict_types=1);

namespace App\Address;

final class AddressCatalog
{
    private const PROVINCES = [
        'mazowieckie' => [
            'label' => 'Mazowieckie',
            'cities' => [
                'mazowieckie:warszawa' => 'Warszawa',
                'mazowieckie:radom' => 'Radom',
                'mazowieckie:plock' => 'Płock',
            ],
        ],
        'malopolskie' => [
            'label' => 'Małopolskie',
            'cities' => [
                'malopolskie:krakow' => 'Kraków',
                'malopolskie:tarnow' => 'Tarnów',
                'malopolskie:nowy-sacz' => 'Nowy Sącz',
            ],
        ],
        'pomorskie' => [
            'label' => 'Pomorskie',
            'cities' => [
                'pomorskie:gdansk' => 'Gdańsk',
                'pomorskie:gdynia' => 'Gdynia',
                'pomorskie:slupsk' => 'Słupsk',
            ],
        ],
        'dolnoslaskie' => [
            'label' => 'Dolnośląskie',
            'cities' => [
                'dolnoslaskie:wroclaw' => 'Wrocław',
                'dolnoslaskie:legnica' => 'Legnica',
                'dolnoslaskie:jelenia-gora' => 'Jelenia Góra',
            ],
        ],
    ];

    /**
     * @return array<string, string>
     */
    public function provinceChoices(): array
    {
        $choices = [];

        foreach (self::PROVINCES as $code => $province) {
            $choices[$province['label']] = $code;
        }

        return $choices;
    }

    /**
     * @return array<string, array<string, string>>
     */
    public function cityChoicesByProvince(): array
    {
        $choices = [];

        foreach (self::PROVINCES as $province) {
            $choices[$province['label']] = array_flip($province['cities']);
        }

        return $choices;
    }

    public function provinceForCityValue(string $cityValue): ?string
    {
        if (!str_contains($cityValue, ':')) {
            return null;
        }

        [$province] = explode(':', $cityValue, 2);

        return array_key_exists($province, self::PROVINCES) ? $province : null;
    }
}
