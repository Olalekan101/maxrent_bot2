<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\TelegramBotService;

class TelegramController extends Controller
{
    private $botService;

    public function __construct()
    {
        $this->botService = new TelegramBotService();
    }

    public function webhook(Request $request)
    {
        try {
            $update = $request->all();
            Log::info('Telegram Update:', $update);
            
            // Store update in database
            $this->storeUpdate($update);
            
            // Handle regular messages
            if (isset($update['message'])) {
                $this->handleMessage($update['message']);
            }
            
            // Handle callback queries (inline keyboard buttons)
            if (isset($update['callback_query'])) {
                $this->handleCallbackQuery($update['callback_query']);
            }
            
            return response('OK', 200);
            
        } catch (\Exception $e) {
            Log::error('Telegram Webhook Error: ' . $e->getMessage());
            return response('Error', 500);
        }
    }

    private function handleMessage($message)
    {
        if (!isset($message['text']) || !isset($message['chat']['id'])) {
            return;
        }

        $chatId = $message['chat']['id'];
        $text = $message['text'];
        $firstName = $message['from']['first_name'] ?? 'User';
        $username = $message['from']['username'] ?? null;
        
        // Store/update user information
        $this->storeOrUpdateUser([
            'telegram_id' => $chatId,
            'first_name' => $firstName,
            'username' => $username,
            'last_interaction' => now()
        ]);
        
        // Handle commands
        if ($text === '/start') {
            $this->botService->handleStartCommand($chatId, $firstName);
        } elseif ($text === '/help') {
            $this->botService->handleCallbackQuery($chatId, 'help');
        } elseif ($text === '/contact') {
            $this->botService->handleCallbackQuery($chatId, 'contact_support');
        } else {
            // Handle regular text messages
            $responseText = "Hi {$firstName}! 👋\n\n";
            $responseText .= "I help you find rental properties in Nigeria. ";
            $responseText .= "Use the menu below to start your search!\n\n";
            $responseText .= "💡 Tip: Click the buttons instead of typing commands.";
            
            // Show main menu
            $this->botService->handleStartCommand($chatId, $firstName);
        }
        
        // Log the interaction
        $this->logMessage($chatId, $text, 'Menu displayed');
    }

    private function handleCallbackQuery($callbackQuery)
    {
        $callbackData = $callbackQuery['data'];
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $callbackQueryId = $callbackQuery['id'];
        
        // Answer the callback query to remove loading indicator
        $this->botService->answerCallbackQuery($callbackQueryId);
        
        // Handle the callback data
        $this->botService->handleCallbackQuery($chatId, $callbackData, $messageId);
        
        // Log the callback
        Log::info('Callback Query:', [
            'chat_id' => $chatId,
            'callback_data' => $callbackData
        ]);
    }

    private function storeUpdate($update)
    {
        try {
            DB::table('bot_updates')->insert([
                'update_id' => $update['update_id'] ?? null,
                'update_data' => json_encode($update),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to store update: ' . $e->getMessage());
        }
    }

    private function storeOrUpdateUser($userData)
    {
        try {
            DB::table('bot_users')->updateOrInsert(
                ['telegram_id' => $userData['telegram_id']],
                [
                    'first_name' => $userData['first_name'],
                    'username' => $userData['username'],
                    'last_interaction' => $userData['last_interaction'],
                    'updated_at' => now()
                ]
            );
        } catch (\Exception $e) {
            Log::warning('Failed to store user: ' . $e->getMessage());
        }
    }

    private function logMessage($chatId, $userMessage, $botResponse)
    {
        try {
            DB::table('bot_messages')->insert([
                'chat_id' => $chatId,
                'user_message' => $userMessage,
                'bot_response' => $botResponse,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to log message: ' . $e->getMessage());
        }
    }
    
    public function setWebhook(Request $request)
    {
        try {
            $botToken = env('TELEGRAM_BOT_TOKEN');
            $webhookUrl = $request->input('url');
            
            if (!$webhookUrl) {
                return response()->json(['error' => 'URL parameter is required'], 400);
            }
            
            $url = "https://api.telegram.org/bot{$botToken}/setWebhook";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['url' => $webhookUrl]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            $response = curl_exec($ch);
            $result = json_decode($response, true);
            curl_close($ch);
            
            if ($result['ok']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Webhook set successfully',
                    'url' => $webhookUrl
                ]);
            } else {
                return response()->json(['error' => 'Failed to set webhook'], 500);
            }
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getWebhookInfo()
    {
        try {
            $botToken = env('TELEGRAM_BOT_TOKEN');
            $url = "https://api.telegram.org/bot{$botToken}/getWebhookInfo";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            $response = curl_exec($ch);
            $result = json_decode($response, true);
            curl_close($ch);
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}