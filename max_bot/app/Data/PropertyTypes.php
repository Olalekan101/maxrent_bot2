<?php

namespace App\Data;

class PropertyTypes
{
    public static function getPropertyTypes()
    {
        return [
            '1_bedroom' => [
                'name' => '1 Bedroom',
                'icon' => '🏠',
                'description' => 'One bedroom apartment'
            ],
            '2_bedroom' => [
                'name' => '2 Bedroom',
                'icon' => '🏘️',
                'description' => 'Two bedroom apartment'
            ],
            '3_bedroom' => [
                'name' => '3 Bedroom',
                'icon' => '🏡',
                'description' => 'Three bedroom apartment'
            ],
            'self_con' => [
                'name' => 'Self Con',
                'icon' => '🏢',
                'description' => 'Self contained apartment'
            ],
            'single_room' => [
                'name' => 'Single Room',
                'icon' => '🚪',
                'description' => 'Single room accommodation'
            ],
            'shop' => [
                'name' => 'Shop',
                'icon' => '🏪',
                'description' => 'Commercial shop space'
            ],
            'office' => [
                'name' => 'Office',
                'icon' => '🏢',
                'description' => 'Office space'
            ]
        ];
    }

    public static function getPropertyType($key)
    {
        $types = self::getPropertyTypes();
        return $types[$key] ?? null;
    }

    public static function getPropertyTypesList()
    {
        return array_keys(self::getPropertyTypes());
    }
}