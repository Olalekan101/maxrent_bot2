<?php

namespace App\Services;

use App\Data\Properties;
use App\Data\StatesData;
use App\Data\PropertyTypes;
use Illuminate\Support\Facades\Log;
use Exception;

class TelegramBotService
{
    private $botToken;

    public function __construct()
    {
        $this->botToken = env('TELEGRAM_BOT_TOKEN');
    }

    public function handleStartCommand($chatId, $firstName)
    {
        $welcomeMessage = "🎉 Welcome to MaxRent Bot, {$firstName}!\n\n";
        $welcomeMessage .= "🏠 Your trusted property rental assistant in Nigeria.\n";
        $welcomeMessage .= "Find your perfect home with just a few clicks!\n\n";
        $welcomeMessage .= "What would you like to do today?";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🏠 Rent a House', 'callback_data' => 'rent_house']
                ],
                [
                    ['text' => '📞 Contact Support', 'callback_data' => 'contact_support'],
                    ['text' => '❓ Help', 'callback_data' => 'help']
                ]
            ]
        ];

        $this->sendMessage($chatId, $welcomeMessage, $keyboard);
    }



    private function showStates($chatId, $messageId = null)
    {
        $message = "🗺️ **Select Your State**\n\nChoose the state where you want to rent a property:";
        
        $states = StatesData::getStatesList();
        $keyboard = ['inline_keyboard' => []];
        
        // Create rows of 2 states each
        $row = [];
        foreach ($states as $state) {
            $row[] = ['text' => $state, 'callback_data' => "state:{$state}"];
            
            if (count($row) == 2) {
                $keyboard['inline_keyboard'][] = $row;
                $row = [];
            }
        }
        
        // Add remaining state if odd number
        if (!empty($row)) {
            $keyboard['inline_keyboard'][] = $row;
        }

        if ($messageId) {
            $this->editMessage($chatId, $messageId, $message, $keyboard);
        } else {
            $this->sendMessage($chatId, $message, $keyboard);
        }
    }

    private function showLGAs($chatId, $state, $messageId = null)
    {
        if (!StatesData::hasLGAs($state)) {
            $message = "🚧 **Coming Soon!**\n\n";
            $message .= "Properties in **{$state}** will be available soon.\n";
            $message .= "For now, try **Lagos** or **Akwa Ibom** states.";
            
            $keyboard = [
                'inline_keyboard' => [
                    [['text' => '🔙 Back to States', 'callback_data' => 'back_to_states']]
                ]
            ];
        } else {
            $lgas = StatesData::getLGAs($state);
            $message = "🏘️ **Select LGA in {$state}**\n\nChoose your preferred Local Government Area:";
            
            $keyboard = ['inline_keyboard' => []];
            
            // Create rows of 2 LGAs each
            $row = [];
            foreach ($lgas as $lga) {
                $row[] = ['text' => $lga, 'callback_data' => "lga:{$state}:{$lga}"];
                
                if (count($row) == 2) {
                    $keyboard['inline_keyboard'][] = $row;
                    $row = [];
                }
            }
            
            // Add remaining LGA if odd number
            if (!empty($row)) {
                $keyboard['inline_keyboard'][] = $row;
            }
            
            // Add back button
            $keyboard['inline_keyboard'][] = [
                ['text' => '🔙 Back to States', 'callback_data' => 'back_to_states']
            ];
        }

        if ($messageId) {
            $this->editMessage($chatId, $messageId, $message, $keyboard);
        } else {
            $this->sendMessage($chatId, $message, $keyboard);
        }
    }

    private function showAreas($chatId, $state, $lga, $messageId = null)
{
    $areas = StatesData::getAreas($state, $lga);

    if (empty($areas)) {
        $message = "🚧 **Coming Soon!**\n\n";
        $message .= "Areas in **{$lga}, {$state}** will be available soon.\n";
        $keyboard = [
            'inline_keyboard' => [
                [['text' => "🔙 Back to LGAs", 'callback_data' => "back_to_lgas:{$state}"]]
            ]
        ];
    } else {
        $message = "📍 **Select Area in {$lga}, {$state}**\n\nChoose your preferred area:";
        $keyboard = ['inline_keyboard' => []];

        $row = [];
        foreach ($areas as $area) {
            $row[] = ['text' => $area, 'callback_data' => "area:{$state}:{$lga}:{$area}"];
            
            if (count($row) == 2) {
                $keyboard['inline_keyboard'][] = $row;
                $row = [];
            }
        }
        if (!empty($row)) {
            $keyboard['inline_keyboard'][] = $row;
        }

        // back button
        $keyboard['inline_keyboard'][] = [
            ['text' => "🔙 Back to LGAs", 'callback_data' => "back_to_lgas:{$state}"]
        ];
    }

    if ($messageId) {
        $this->editMessage($chatId, $messageId, $message, $keyboard);
    } else {
        $this->sendMessage($chatId, $message, $keyboard);
    }
}



public function handleCallbackQuery($chatId, $callbackData, $messageId = null)
    {
        $parts = explode(':', $callbackData);
        $action = $parts[0];

        switch ($action) {
            case 'rent_house':
                $this->showStates($chatId, $messageId);
                break;
            
            case 'state':
                $state = $parts[1] ?? '';
                $this->showLGAs($chatId, $state, $messageId);
                break;
            
            case 'lga':
                $state = $parts[1] ?? '';
                $lga = $parts[2] ?? '';
                $this->showAreas($chatId, $state, $lga, $messageId);
                break;

            case 'area':
                $state = $parts[1] ?? '';
                $lga = $parts[2] ?? '';
                $area = $parts[3] ?? '';
                $this->showPropertyTypes($chatId, $state, $lga, $area, $messageId);
                break;

            case 'property':
                $state = $parts[1] ?? '';
                $lga = $parts[2] ?? '';
                $area = $parts[3] ?? '';
                $propertyType = $parts[4] ?? '';
                $this->showProperties($chatId, $state, $lga, $area, $propertyType, $messageId);
                break;
            
            case 'nav_property':
                $state = $parts[1] ?? '';
                $lga = $parts[2] ?? '';
                $area = $parts[3] ?? '';
                $propertyType = $parts[4] ?? '';
                $index = intval($parts[5] ?? 0);
                // For navigation, we need to send a new message instead of editing
                $this->showProperties($chatId, $state, $lga, $area, $propertyType, null, $index);
                break;
            
            case 'inquire_property':
                $propertyId = $parts[1] ?? '';
                $this->handlePropertyInquiry($chatId, $propertyId, $messageId);
                break;
            
            case 'back_to_states':
                $this->showStates($chatId, $messageId);
                break;
            
            case 'back_to_lgas':
                $state = $parts[1] ?? '';
                $this->showLGAs($chatId, $state, $messageId);
                break;

            case 'back_to_areas':
                $state = $parts[1] ?? '';
                $lga = $parts[2] ?? '';
                $this->showAreas($chatId, $state, $lga, $messageId);
                break;

            case 'back_to_property_types':
                $state = $parts[1] ?? '';
                $lga = $parts[2] ?? '';
                $area = $parts[3] ?? '';
                $this->showPropertyTypes($chatId, $state, $lga, $area, $messageId);
                break;
            
            case 'contact_support':
                $this->showContactSupport($chatId, $messageId);
                break;
            
            case 'help':
                $this->showHelp($chatId, $messageId);
                break;
                
            default:
                $this->sendMessage($chatId, "⚠️ Sorry, I didn't understand that command.");
                break;
        }
    }
    
    private function handlePropertyInquiry($chatId, $propertyId, $messageId = null)
    {
        $message = "📩 **Property Inquiry**\n\n";
        $message .= "Thank you for your interest in Property ID: {$propertyId}\n\n";
        $message .= "🏢 Our agent will contact you shortly to:\n";
        $message .= "• Schedule a property viewing\n";
        $message .= "• Answer any questions\n";
        $message .= "• Discuss payment options\n\n";
        $message .= "📞 Or call us directly for immediate assistance!";
        
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '📞 Call Now', 'callback_data' => 'contact_support'],
                    ['text' => '🔙 Back to Properties', 'callback_data' => 'rent_house']
                ]
            ]
        ];

        if ($messageId) {
            $this->editMessage($chatId, $messageId, $message, $keyboard);
        } else {
            $this->sendMessage($chatId, $message, $keyboard);
        }
    }


    private function showPropertyTypes($chatId, $state, $lga, $area, $messageId = null)
{
    $message = "🏠 **Property Types in {$area}, {$lga}, {$state}**\n\nWhat type of property are you looking for?";
    
    $propertyTypes = PropertyTypes::getPropertyTypes();
    $keyboard = ['inline_keyboard' => []];
    
    // Create rows of 2 property types each
    $row = [];
    foreach ($propertyTypes as $key => $property) {
        $row[] = [
            'text' => $property['icon'] . ' ' . $property['name'], 
            'callback_data' => "property:{$state}:{$lga}:{$area}:{$key}"
        ];
        
        if (count($row) == 2) {
            $keyboard['inline_keyboard'][] = $row;
            $row = [];
        }
    }
    
    // Add remaining property type if odd number
    if (!empty($row)) {
        $keyboard['inline_keyboard'][] = $row;
    }
    
    // Add back button (go back to Areas, not LGAs)
    $keyboard['inline_keyboard'][] = [
        ['text' => '🔙 Back to Areas', 'callback_data' => "back_to_areas:{$state}:{$lga}"]
    ];

    if ($messageId) {
        $this->editMessage($chatId, $messageId, $message, $keyboard);
    } else {
        $this->sendMessage($chatId, $message, $keyboard);
    }
}



// private function showProperties($chatId, $state, $lga, $area, $propertyType, $messageId = null, $currentIndex = 0)
//     {
//         // Get all properties from Properties.php
//         $allProperties = Properties::getProperties();
        
//         // Filter properties based on location and type
//         $filteredProperties = array_filter($allProperties, function($property) use ($state, $lga, $area, $propertyType) {
//             return $property['state'] === $state && 
//                    $property['lga'] === $lga && 
//                    $property['area'] === $area && 
//                    $property['propertyType'] === $propertyType &&
//                    $property['available'] === true;
//         });
        
//         // Reset array keys to have sequential indices
//         $filteredProperties = array_values($filteredProperties);
        
//         if (empty($filteredProperties)) {
//             $property = PropertyTypes::getPropertyType($propertyType);
//             $propertyName = $property['name'] ?? $propertyType;
//             $propertyIcon = $property['icon'] ?? '🏠';
            
//             $message = "😕 **No {$propertyName} Available**\n\n";
//             $message .= "Sorry, there are currently no available {$propertyName} properties in {$area}, {$lga}, {$state}.\n\n";
//             $message .= "Try checking other areas or property types, or contact us for future availability!";
            
//             $keyboard = [
//                 'inline_keyboard' => [
//                     [
//                         ['text' => '🔙 Back to Property Types', 'callback_data' => "back_to_property_types:{$state}:{$lga}:{$area}"]
//                     ],
//                     [
//                         ['text' => '📞 Contact Agent', 'callback_data' => 'contact_support']
//                     ]
//                 ]
//             ];
//         } else {
//             // Ensure current index is within bounds
//             $currentIndex = max(0, min($currentIndex, count($filteredProperties) - 1));
//             $currentProperty = $filteredProperties[$currentIndex];
            
//             $property = PropertyTypes::getPropertyType($propertyType);
//             $propertyName = $property['name'] ?? $propertyType;
//             $propertyIcon = $property['icon'] ?? '🏠';
            
//             // Build the message for current property
//             $message = "{$propertyIcon} **{$propertyName} Available**\n";
//             $message .= "📍 {$area}, {$lga}, {$state}\n\n";

//             $message .= "📝 **DESCRIPTION**\n";
//             $message .= "💬 {$currentProperty['description']}\n";
            
//             $message .= "\n\n";
            
//             // $message .= "🆔 **Property ID:** #{$currentProperty['id']}\n";
//             // $message .= "👨‍💼 **Agent ID:** #{$currentProperty['agentID']}\n\n";
            
//             $message .= "💰 **PRICING BREAKDOWN**\n";
//             $message .= "\n";
//             $message .= " Agent Fee: ₦{$currentProperty['price']['agent_fee']}     \n";
//             $message .= " Caution Fee: ₦{$currentProperty['price']['caution_fee']}   \n";
//             $message .= " Annual Rent: ₦{$currentProperty['price']['rent']}  \n";
//             $message .= " Agreement: ₦{$currentProperty['price']['agreement_fee']}    \n";
//             $message .= "\n";
//             $message .= "💵 **TOTAL: ₦{$currentProperty['price']['total ']}** ({$currentProperty['price']['upfront']})\n\n";
            
            
//             // $message .= "📱 **Message Agent on WhatsApp:** {$currentProperty['contact']}\n\n";
            
//             if (count($filteredProperties) > 1) {
//                 $message .= "📋 **Showing Property " . ($currentIndex + 1) . " of " . count($filteredProperties) . "**";
//             }
            
//             // Build navigation keyboard
//             $keyboard = ['inline_keyboard' => []];
            
//             // Navigation row
//             $navRow = [];
//             if (count($filteredProperties) > 1) {
//                 if ($currentIndex > 0) {
//                     $navRow[] = ['text' => '⬅️ Previous', 'callback_data' => "nav_property:{$state}:{$lga}:{$area}:{$propertyType}:" . ($currentIndex - 1)];
//                 }
//                 if ($currentIndex < count($filteredProperties) - 1) {
//                     $navRow[] = ['text' => 'Next ➡️', 'callback_data' => "nav_property:{$state}:{$lga}:{$area}:{$propertyType}:" . ($currentIndex + 1)];
//                 }
//             }
//             if (!empty($navRow)) {
//                 $keyboard['inline_keyboard'][] = $navRow;
//             }
            
//             // Action buttons
//             $whatsappMessage = $this->generateWhatsAppMessage($currentProperty, $propertyName, $area, $lga, $state);
//             $whatsappUrl = "https://wa.me/{$currentProperty['contact']}?text=" . urlencode($whatsappMessage);
            
//             $keyboard['inline_keyboard'][] = [
//                 ['text' => '💬 Contact Agent', 'url' => $whatsappUrl],
//                 // ['text' => '💬 Inquire', 'callback_data' => "inquire_property:{$currentProperty['id']}"]
//             ];
            
//             // $keyboard['inline_keyboard'][] = [
//             //     ['text' => '📞 Contact Support', 'callback_data' => 'contact_support']
//             // ];
            
//             // Back buttons
//             $keyboard['inline_keyboard'][] = [
//                 ['text' => '🔙 Back to Property Types', 'callback_data' => "back_to_property_types:{$state}:{$lga}:{$area}"]
//             ];
            
//             $keyboard['inline_keyboard'][] = [
//                 ['text' => '🏠 Start Over', 'callback_data' => 'rent_house']
//             ];
            
//             // Send property with images as a single message
//             if (!empty($currentProperty['images']) ) {
//                 // For new messages, send with photo
//                 $this->sendPropertyWithImage($chatId, $message, $currentProperty['images'], $keyboard);
//             } else {
//                 // For edited messages or no images, send text only
                
//                     $this->sendMessage($chatId, $message, $keyboard);
                
//             }
//         }

//         // Handle case when no properties found
//         if (empty($filteredProperties)) {
//             if ($messageId) {
//                 $this->editMessage($chatId, $messageId, $message, $keyboard);
//             } else {
//                 $this->sendMessage($chatId, $message, $keyboard);
//             }
//         }
//     }


private function showProperties($chatId, $state, $lga, $area, $propertyType, $messageId = null, $currentIndex = 0)
{
    // Get filtered properties directly from DB
    $filteredProperties = Properties::getPropertiesWhere([
        'state' => $state,
        'lga' => $lga,
        'area' => $area,
        'property_type' => $propertyType,
    ]);

    // Reset array keys
    $filteredProperties = array_values($filteredProperties);

    // If no properties found
    if (empty($filteredProperties)) {
        $property = PropertyTypes::getPropertyType($propertyType);
        $propertyName = $property['name'] ?? $propertyType;
        $propertyIcon = $property['icon'] ?? '🏠';

        $message = "😕 **No {$propertyName} Available**\n\n";
        $message .= "Sorry, there are currently no available {$propertyName} properties in {$area}, {$lga}, {$state}.\n\n";
        $message .= "Try checking other areas or property types, or contact us for future availability!";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🔙 Back to Property Types', 'callback_data' => "back_to_property_types:{$state}:{$lga}:{$area}"]
                ],
                [
                    ['text' => '📞 Contact Agent', 'callback_data' => 'contact_support']
                ]
            ]
        ];

        if ($messageId) {
            $this->editMessage($chatId, $messageId, $message, $keyboard);
        } else {
            $this->sendMessage($chatId, $message, $keyboard);
        }

        return;
    }

    // Ensure index is within bounds
    $currentIndex = max(0, min($currentIndex, count($filteredProperties) - 1));
    $currentProperty = $filteredProperties[$currentIndex];

    // Get property type details
    $property = PropertyTypes::getPropertyType($propertyType);
    $propertyName = $property['name'] ?? $propertyType;
    $propertyIcon = $property['icon'] ?? '🏠';

    // Build the message
    $message = "{$propertyIcon} **{$propertyName} Available**\n";
    $message .= "📍 {$area}, {$lga}, {$state}\n\n";

    $message .= "📝 **DESCRIPTION**\n";
    $message .= "💬 {$currentProperty['description']}\n\n";

    $price = $currentProperty['price'] ?? [];

    $message .= "💰 **PRICING BREAKDOWN**\n\n";
    $message .= " Agent Fee: ₦" . ($price['agent fee'] ?? '-') . "\n";
    $message .= " Caution Fee: ₦" . ($price['cution fee'] ?? '-') . "\n";
    $message .= " Annual Rent: ₦" . ($price['rent'] ?? '-') . "\n";
    $message .= " Agreement: ₦" . ($price['agreement fee'] ?? '-') . "\n\n";
    $message .= "💵 **TOTAL: ₦" . ($price['total'] ?? '-') . "** (" . ($price['upfront'] ?? '') . ")\n\n";

    if (count($filteredProperties) > 1) {
        $message .= "📋 **Showing Property " . ($currentIndex + 1) . " of " . count($filteredProperties) . "**";
    }

    // Keyboard
    $keyboard = ['inline_keyboard' => []];

    // Navigation row
    $navRow = [];
    if (count($filteredProperties) > 1) {
        if ($currentIndex > 0) {
            $navRow[] = ['text' => '⬅️ Previous', 'callback_data' => "nav_property:{$state}:{$lga}:{$area}:{$propertyType}:" . ($currentIndex - 1)];
        }
        if ($currentIndex < count($filteredProperties) - 1) {
            $navRow[] = ['text' => 'Next ➡️', 'callback_data' => "nav_property:{$state}:{$lga}:{$area}:{$propertyType}:" . ($currentIndex + 1)];
        }
    }
    if (!empty($navRow)) {
        $keyboard['inline_keyboard'][] = $navRow;
    }

    // Contact agent
    $whatsappMessage = $this->generateWhatsAppMessage($currentProperty, $propertyName, $area, $lga, $state);
    $whatsappUrl = "https://wa.me/{$currentProperty['contact']}?text=" . urlencode($whatsappMessage);

    $keyboard['inline_keyboard'][] = [
        ['text' => '💬 Contact Agent', 'url' => $whatsappUrl]
    ];

    // Back & restart
    $keyboard['inline_keyboard'][] = [
        ['text' => '🔙 Back to Property Types', 'callback_data' => "back_to_property_types:{$state}:{$lga}:{$area}"]
    ];
    $keyboard['inline_keyboard'][] = [
        ['text' => '🏠 Start Over', 'callback_data' => 'rent_house']
    ];

    // FIXED: Validate images before trying to send with media
    $hasValidImages = false;
    if (!empty($currentProperty['images']) && is_array($currentProperty['images'])) {
        foreach ($currentProperty['images'] as $imageUrl) {
            // Check if URL is valid and accessible
            if ($this->isValidImageUrl($imageUrl)) {
                $hasValidImages = true;
                break;
            }
        }
    }

    // Send property with images only if valid images exist
    if ($hasValidImages) {
        try {
            $this->sendPropertyWithImage($chatId, $message, $currentProperty['images'], $keyboard);
        } catch (Exception $e) {
            // Fallback to text message if image sending fails
            $this->sendMessage($chatId, $message, $keyboard);
        }
    } else {
        // Send as text message if no valid images
        $this->sendMessage($chatId, $message, $keyboard);
    }
}

/**
 * Validate if an image URL is accessible
 */


    
    private function generateWhatsAppMessage($property, $propertyName, $area, $lga, $state)
    {
        $message = "🏠 *Property Inquiry from MaxRent Bot*\n\n";
        $message .= "Hello! I'm interested in this property:\n\n";
        $message .= "🏷️ *Property:* {$propertyName}\n";
        $message .= "🆔 *Property ID:* #{$property['id']}\n";
        $message .= "📍 *Location:* {$area}, {$lga}, {$state}\n";
        $message .= "💰 *Total Cost:* ₦{$property['price']['total ']}\n";
        $message .= "📞 *Agent ID:* #{$property['agentID']}\n\n";
        $message .= "Could you please provide more details and schedule a viewing?\n\n";
        $message .= "Thank you! 😊";
        
        return $message;
    }


    
    // private function convertToDirectImageUrls($images)
    // {
    //     $directImages = [];
    //     foreach ($images as $imageUrl) {
    //         if (strpos($imageUrl, 'unsplash.com/photos/') !== false) {
    //             // Extract photo ID from the URL
    //             $urlParts = explode('/', $imageUrl);
    //             $photoIdPart = end($urlParts);
                
    //             // Extract just the photo ID (remove any query parameters)
    //             $photoId = explode('?', $photoIdPart)[0];
                
    //             // Remove any additional text after the photo ID
    //             if (strpos($photoId, '-') !== false) {
    //                 $idParts = explode('-', $photoId);
    //                 $photoId = end($idParts);
    //             }
                
    //             // Create direct image URL using Unsplash Source API
    //             $directImages[] = "https://source.unsplash.com/{$photoId}/800x600";
    //         } else {
    //             $directImages[] = $imageUrl;
    //         }
    //     }
    //     return $directImages;
    // }
    
    
      

    // public function sendPhotoWithCaption($chatId, $photoUrl, $caption, $keyboard = null)
    // {
    //     $url = "https://api.telegram.org/bot{$this->botToken}/sendPhoto";
        
    //     $data = [
    //         'chat_id' => $chatId,
    //         'photo' => $photoUrl,
    //         'caption' => $caption,
    //         'parse_mode' => 'Markdown'
    //     ];
        
    //     if ($keyboard) {
    //         $data['reply_markup'] = json_encode($keyboard);
    //     }
        
    //     return $this->makeRequest($url, $data);
    // }
    
    // public function sendMediaGroupWithCaption($chatId, $images, $caption, $keyboard = null)
    // {
    //     try {
    //         // First, send the media group
    //         $media = [];
    //         foreach ($images as $index => $imageUrl) {
    //             $mediaItem = [
    //                 'type' => 'photo',
    //                 'media' => $imageUrl
    //             ];
                
    //             // Add caption to the first image only
    //             if ($index === 0) {
    //                 $mediaItem['caption'] = $caption;
    //                 $mediaItem['parse_mode'] = 'Markdown';
    //             }
                
    //             $media[] = $mediaItem;
    //         }
            
    //         $url = "https://api.telegram.org/bot{$this->botToken}/sendMediaGroup";
    //         $data = [
    //             'chat_id' => $chatId,
    //             'media' => json_encode($media)
    //         ];
            
    //         $response = $this->makeRequest($url, $data);
            
    //         // Send keyboard buttons as a separate message since media group doesn't support inline keyboards
    //         if ($keyboard) {
    //             $this->sendMessage($chatId, "🔽 *Choose an option:*", $keyboard);
    //         }
            
    //         return $response;
    //     } catch (\Exception $e) {
    //         Log::warning('Failed to send media group with caption: ' . $e->getMessage());
    //         // Fallback: send first image with caption and keyboard
    //         $this->sendPhotoWithCaption($chatId, $images[0], $caption, $keyboard);
    //     }
    // }
    
    // public function sendPhoto($chatId, $photoUrl)
    // {
    //     $url = "https://api.telegram.org/bot{$this->botToken}/sendPhoto";
        
    //     $data = [
    //         'chat_id' => $chatId,
    //         'photo' => $photoUrl
    //     ];
        
    //     return $this->makeRequest($url, $data);
    // }
    
    // public function sendMediaGroup($chatId, $images)
    // {
    //     $url = "https://api.telegram.org/bot{$this->botToken}/sendMediaGroup";
        
    //     $media = [];
    //     foreach ($images as $index => $imageUrl) {
    //         $media[] = [
    //             'type' => 'photo',
    //             'media' => $imageUrl
    //         ];
    //     }
        
    //     $data = [
    //         'chat_id' => $chatId,
    //         'media' => json_encode($media)
    //     ];
        
    //     return $this->makeRequest($url, $data);
    // }



 private function sendPropertyWithImage($chatId, $message, $images, $keyboard)
{
    try {
        // Images are now direct ImgBB URLs - no conversion needed!
        $validImages = [];
        
        if (is_array($images)) {
            foreach ($images as $imageUrl) {
                // Basic validation for ImgBB URLs
                if (!empty($imageUrl) && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                    $validImages[] = $imageUrl;
                }
            }
        }
        
        Log::info('Processing property images for Telegram', [
            'total_images' => count($images ?? []),
            'valid_images' => count($validImages),
            'images' => $validImages
        ]);
        
        if (count($validImages) == 1) {
            $this->sendPhotoWithCaption($chatId, $validImages[0], $message, $keyboard);
        } elseif (count($validImages) > 1) {
            $this->sendMediaGroupWithCaption($chatId, $validImages, $message, $keyboard);
        } else {
            // No valid images, send text only
            Log::warning('No valid images found, sending text-only message');
            $this->sendMessage($chatId, $message, $keyboard);
        }
        
    } catch (\Exception $e) {
        Log::error('Failed to send property with images', [
            'error' => $e->getMessage(),
            'images_count' => count($images ?? [])
        ]);
        $this->sendMessage($chatId, $message, $keyboard);
    }
}

public function sendPhotoWithCaption($chatId, $photoUrl, $caption, $keyboard = null)
{
    $url = "https://api.telegram.org/bot{$this->botToken}/sendPhoto";

    $data = [
        'chat_id' => $chatId,
        'photo' => $photoUrl, // Direct ImgBB URL
        'caption' => $caption,
        'parse_mode' => 'Markdown'
    ];

    if ($keyboard) {
        $data['reply_markup'] = json_encode($keyboard);
    }

    Log::info('Sending photo to Telegram', [
        'chat_id' => $chatId,
        'photo_url' => $photoUrl
    ]);

    return $this->makeRequest($url, $data);
}

public function sendMediaGroupWithCaption($chatId, $images, $caption, $keyboard = null)
{
    try {
        $media = [];
        foreach ($images as $index => $imageUrl) {
            $mediaItem = [
                'type' => 'photo',
                'media' => $imageUrl // Direct ImgBB URL
            ];

            if ($index === 0) {
                $mediaItem['caption'] = $caption;
                $mediaItem['parse_mode'] = 'Markdown';
            }

            $media[] = $mediaItem;
        }

        $url = "https://api.telegram.org/bot{$this->botToken}/sendMediaGroup";
        $data = [
            'chat_id' => $chatId,
            'media' => json_encode($media)
        ];

        Log::info('Sending media group to Telegram', [
            'chat_id' => $chatId,
            'images_count' => count($images)
        ]);

        $response = $this->makeRequest($url, $data);

        if ($keyboard) {
            $this->sendMessage($chatId, "🔽 *Choose an option:*", $keyboard);
        }

        return $response;
        
    } catch (\Exception $e) {
        Log::error('Failed to send media group', [
            'error' => $e->getMessage(),
            'images_count' => count($images ?? [])
        ]);
        
        if (!empty($images)) {
            return $this->sendPhotoWithCaption($chatId, $images[0], $caption, $keyboard);
        }
        
        return $this->sendMessage($chatId, $caption, $keyboard);
    }
}
private function convertToDirectImageUrls($images)
{
    $directImages = [];
    
    // Log the input for debugging
    Log::info('Converting images to URLs:', ['input_images' => $images]);

    if (!is_array($images)) {
        Log::warning('Images is not an array:', ['images' => $images]);
        return [];
    }

    foreach ($images as $image) {
        if (empty($image)) {
            Log::warning('Empty image path found');
            continue;
        }

        // Clean the image path
        $cleanPath = ltrim($image, '/');
        
        // Generate the full URL
        $imageUrl = asset('storage/' . $cleanPath);
        
        // Log each URL generation
        Log::info('Generated image URL:', [
            'original_path' => $image,
            'clean_path' => $cleanPath,
            'full_url' => $imageUrl
        ]);
        
        // Check if file exists on disk
        $storagePath = storage_path('app/public/' . $cleanPath);
        $fileExists = file_exists($storagePath);
        
        Log::info('File existence check:', [
            'storage_path' => $storagePath,
            'exists' => $fileExists
        ]);
        
        if (!$fileExists) {
            Log::warning('Image file does not exist on disk:', [
                'path' => $storagePath,
                'url' => $imageUrl
            ]);
            continue; // Skip non-existent files
        }
        
        // Additional URL validation
        if ($this->isValidImageUrl($imageUrl)) {
            $directImages[] = $imageUrl;
        } else {
            Log::warning('URL validation failed for:', ['url' => $imageUrl]);
        }
    }
    
    Log::info('Final converted URLs:', ['urls' => $directImages]);
    return $directImages;
}

/**
 * Enhanced URL validation
 */
private function isValidImageUrl($url)
{
    if (empty($url) || !is_string($url)) {
        Log::warning('Invalid URL format:', ['url' => $url]);
        return false;
    }
    
    // Basic URL validation
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        Log::warning('URL failed filter_var validation:', ['url' => $url]);
        return false;
    }
    
    // Check if URL starts with http/https
    if (!preg_match('/^https?:\/\//', $url)) {
        Log::warning('URL does not start with http/https:', ['url' => $url]);
        return false;
    }
    
    // In development, allow localhost
    if (app()->environment(['local', 'development'])) {
        return true; // Skip external accessibility check in development
    }
    
    // In production, check accessibility
    try {
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'method' => 'HEAD',
                'user_agent' => 'Mozilla/5.0 (compatible; TelegramBot/1.0)'
            ]
        ]);
        
        $headers = @get_headers($url, 1, $context);
        
        if ($headers === false) {
            Log::warning('Could not get headers for URL:', ['url' => $url]);
            return false;
        }
        
        $statusLine = is_array($headers) ? $headers[0] : '';
        $isSuccess = preg_match('/200|301|302/', $statusLine);
        
        Log::info('URL accessibility check:', [
            'url' => $url,
            'status' => $statusLine,
            'accessible' => $isSuccess
        ]);
        
        return $isSuccess;
        
    } catch (\Exception $e) {
        Log::warning('Exception checking URL accessibility:', [
            'url' => $url,
            'error' => $e->getMessage()
        ]);
        return false;
    }
}




    private function showContactSupport($chatId, $messageId = null)
    {
        $message = "📞 **Contact Support**\n\n";
        $message .= "🏢 **MaxRent Properties**\n";
        $message .= "📱 Phone: +234 XXX XXX XXXX\n";
        $message .= "📧 Email: info@maxrent.com\n";
        $message .= "🌐 Website: www.maxrent.com\n\n";
        $message .= "💬 You can also send us a message here and we'll get back to you!";
        
        $keyboard = [
            'inline_keyboard' => [
                [['text' => '🔙 Back to Menu', 'callback_data' => 'rent_house']]
            ]
        ];

        if ($messageId) {
            $this->editMessage($chatId, $messageId, $message, $keyboard);
        } else {
            $this->sendMessage($chatId, $message, $keyboard);
        }
    }

    private function showHelp($chatId, $messageId = null)
    {
        $message = "❓ **How to Use MaxRent Bot**\n\n";
        $message .= "1️⃣ Click **'Rent a House'** to start\n";
        $message .= "2️⃣ Select your **State**\n";
        $message .= "3️⃣ Choose your **LGA**\n";
        $message .= "4️⃣ Pick **Property Type**\n";
        $message .= "5️⃣ Browse available properties\n";
        $message .= "6️⃣ Contact us to schedule viewing\n\n";
        $message .= "🎯 It's that simple! Start your property search now.";
        
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🏠 Start Search', 'callback_data' => 'rent_house'],
                    ['text' => '📞 Contact Us', 'callback_data' => 'contact_support']
                ]
            ]
        ];

        if ($messageId) {
            $this->editMessage($chatId, $messageId, $message, $keyboard);
        } else {
            $this->sendMessage($chatId, $message, $keyboard);
        }
    }

    public function sendMessage($chatId, $text, $keyboard = null)
    {
        $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
        
        $data = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'Markdown'
        ];
        
        if ($keyboard) {
            $data['reply_markup'] = json_encode($keyboard);
        }
        
        return $this->makeRequest($url, $data);
    }

    public function editMessage($chatId, $messageId, $text, $keyboard = null)
    {
        $url = "https://api.telegram.org/bot{$this->botToken}/editMessageText";
        
        $data = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'Markdown'
        ];
        
        if ($keyboard) {
            $data['reply_markup'] = json_encode($keyboard);
        }
        
        return $this->makeRequest($url, $data);
    }

    public function answerCallbackQuery($callbackQueryId, $text = null)
    {
        $url = "https://api.telegram.org/bot{$this->botToken}/answerCallbackQuery";
        
        $data = ['callback_query_id' => $callbackQueryId];
        
        if ($text) {
            $data['text'] = $text;
        }
        
        return $this->makeRequest($url, $data);
    }

    private function makeRequest($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        Log::info('Telegram API Response:', ['response' => $response]);
        
        return $response;
    }
    
}