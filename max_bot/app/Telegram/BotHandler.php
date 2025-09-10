<?php

namespace App\Telegram;

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Keyboard\ReplyKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\Keyboard\KeyboardButton;

class BotHandler
{
    public static function register(Nutgram $bot): void
    {
        // Handle /start command
        $bot->onCommand('start', function (Nutgram $bot) {
            $user = $bot->user();
            $firstName = $user->first_name ?? 'User';
            
            $welcomeMessage = "🎉 Welcome to our bot, {$firstName}!\n\n";
            $welcomeMessage .= "I'm here to help you. Here are some things you can do:\n";
            $welcomeMessage .= "• Send me any message and I'll respond\n";
            $welcomeMessage .= "• Use /help to see available commands\n";
            $welcomeMessage .= "• Use /info to get information about this bot\n\n";
            $welcomeMessage .= "What would you like to do today?";

            // Optional: Create a keyboard with quick actions
            $keyboard = ReplyKeyboardMarkup::make(resize_keyboard: true)
                ->addRow(
                    KeyboardButton::make('📋 Help'),
                    KeyboardButton::make('ℹ️ Info')
                )
                ->addRow(
                    KeyboardButton::make('🔄 Restart'),
                );

            $bot->sendMessage(
                text: $welcomeMessage,
                reply_markup: $keyboard
            );
        });

        // Handle /help command
        $bot->onCommand('help', function (Nutgram $bot) {
            $helpMessage = "🆘 **Available Commands:**\n\n";
            $helpMessage .= "/start - Start the bot and see welcome message\n";
            $helpMessage .= "/help - Show this help message\n";
            $helpMessage .= "/info - Get information about this bot\n\n";
            $helpMessage .= "You can also send me any text message and I'll respond!";

            $bot->sendMessage(text: $helpMessage, parse_mode: 'Markdown');
        });

        // Handle /info command
        $bot->onCommand('info', function (Nutgram $bot) {
            $infoMessage = "🤖 **Bot Information:**\n\n";
            $infoMessage .= "• Name: Your Awesome Bot\n";
            $infoMessage .= "• Version: 1.0.0\n";
            $infoMessage .= "• Framework: Laravel + Nutgram\n";
            $infoMessage .= "• Status: Active and ready to help!\n\n";
            $infoMessage .= "Built with ❤️ using Laravel and Nutgram";

            $bot->sendMessage(text: $infoMessage, parse_mode: 'Markdown');
        });

        // Handle text messages (fallback)
        $bot->onText('📋 Help', function (Nutgram $bot) {
            $bot->run('help');
        });

        $bot->onText('ℹ️ Info', function (Nutgram $bot) {
            $bot->run('info');
        });

        $bot->onText('🔄 Restart', function (Nutgram $bot) {
            $bot->run('start');
        });

        // Handle any other text message
        $bot->onMessage(function (Nutgram $bot) {
            if ($bot->message()->text && !str_starts_with($bot->message()->text, '/')) {
                $userMessage = $bot->message()->text;
                $response = "You said: \"{$userMessage}\"\n\n";
                $response .= "I received your message! This is an echo bot. ";
                $response .= "Use /help to see available commands.";
                
                $bot->sendMessage(text: $response);
            }
        });

        // Handle callback queries (for inline keyboards if you add them later)
        $bot->onCallbackQuery(function (Nutgram $bot) {
            $bot->answerCallbackQuery();
        });
    }
}