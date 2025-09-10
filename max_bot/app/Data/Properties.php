<?php
// app/Data/Properties.php

namespace App\Data;

use App\Models\House;
use Illuminate\Database\Eloquent\Collection;

class Properties
{
    /**
     * Get all available properties
     * 
     * @return array
     */
    public static function getProperties(): array
    {
        // Fetch houses from database with approved and available filters
        $houses = House::where('approved', true)
                      ->where('available', true)
                      ->get();
        
        return self::transformHousesToProperties($houses);
    }
    
    /**
     * Get properties by specific criteria
     * 
     * @param array $filters
     * @return array
     */
    public static function getPropertiesWhere(array $filters = []): array
    {
        $query = House::where('approved', true)
                     ->where('available', true);
        
        // Apply filters
        if (isset($filters['property_type'])) {
            $query->where('property_type', $filters['property_type']);
        }
        
        if (isset($filters['state'])) {
            $query->where('state', $filters['state']);
        }
        
        if (isset($filters['lga'])) {
            $query->where('lga', $filters['lga']);
        }
        
        if (isset($filters['area'])) {
            $query->where('area', $filters['area']);
        }
        
        if (isset($filters['agent_id'])) {
            $query->where('agent_id', $filters['agent_id']);
        }
        
        $houses = $query->get();
        
        return self::transformHousesToProperties($houses);
    }
    
    /**
     * Get a single property by ID
     * 
     * @param int $id
     * @return array|null
     */
    public static function getProperty(int $id): ?array
    {
        $house = House::where('id', $id)
                     ->where('approved', true)
                     ->where('available', true)
                     ->first();
        
        if (!$house) {
            return null;
        }
        
        return self::transformHouseToProperty($house);
    }
    
    /**
     * Transform a collection of House models to the expected properties format
     * 
     * @param Collection $houses
     * @return array
     */
    private static function transformHousesToProperties(Collection $houses): array
    {
        return $houses->map(function ($house) {
            return self::transformHouseToProperty($house);
        })->toArray();
    }
    
    /**
     * Transform a single House model to the expected property format
     * 
     * @param House $house
     * @return array
     */
    private static function transformHouseToProperty(House $house): array
    {
        return [
            'id' => $house->id,
            'agentID' => $house->agent_id, // Note: keeping original camelCase for compatibility
            'propertyType' => $house->property_type,
            'price' => is_string($house->price) ? json_decode($house->price, true) : $house->price,
            'description' => $house->description,
            'images' => is_string($house->images) ? json_decode($house->images, true) : $house->images,
            'state' => $house->state,
            'lga' => $house->lga,
            'area' => $house->area,
            'available' => $house->available,
            'contact' => $house->contact,
            // Optional: include additional fields if needed
            'approved' => $house->approved,
            'created_at' => $house->created_at?->toISOString(),
            'updated_at' => $house->updated_at?->toISOString(),
        ];
    }
    
    /**
     * Get properties count by filters
     * 
     * @param array $filters
     * @return int
     */
    public static function getPropertiesCount(array $filters = []): int
    {
        $query = House::where('approved', true)
                     ->where('available', true);
        
        // Apply same filters as getPropertiesWhere
        if (isset($filters['property_type'])) {
            $query->where('property_type', $filters['property_type']);
        }
        
        if (isset($filters['state'])) {
            $query->where('state', $filters['state']);
        }
        
        if (isset($filters['lga'])) {
            $query->where('lga', $filters['lga']);
        }
        
        if (isset($filters['area'])) {
            $query->where('area', $filters['area']);
        }
        
        if (isset($filters['agent_id'])) {
            $query->where('agent_id', $filters['agent_id']);
        }
        
        return $query->count();
    }
    
    /**
     * Get paginated properties
     * 
     * @param int $perPage
     * @param int $page
     * @param array $filters
     * @return array
     */
    public static function getPaginatedProperties(int $perPage = 10, int $page = 1, array $filters = []): array
    {
        $query = House::where('approved', true)
                     ->where('available', true);
        
        // Apply filters
        if (isset($filters['property_type'])) {
            $query->where('property_type', $filters['property_type']);
        }
        
        if (isset($filters['state'])) {
            $query->where('state', $filters['state']);
        }
        
        if (isset($filters['lga'])) {
            $query->where('lga', $filters['lga']);
        }
        
        if (isset($filters['area'])) {
            $query->where('area', $filters['area']);
        }
        
        if (isset($filters['agent_id'])) {
            $query->where('agent_id', $filters['agent_id']);
        }
        
        $houses = $query->paginate($perPage, ['*'], 'page', $page);
        
        return [
            'data' => self::transformHousesToProperties($houses->items()),
            'pagination' => [
                'current_page' => $houses->currentPage(),
                'per_page' => $houses->perPage(),
                'total' => $houses->total(),
                'last_page' => $houses->lastPage(),
                'from' => $houses->firstItem(),
                'to' => $houses->lastItem(),
            ]
        ];
    }
}