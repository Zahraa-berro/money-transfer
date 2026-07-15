<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Transfer;
use App\Notifications\MoneyCollectedNotification;
use App\Notifications\WalletReceivedNotification;
use App\Notifications\TransferSentNotification;

class NotificationController extends Controller
{
    // Show notification settings page
    public function settings()
    {
        $user = auth()->user();

        // If no settings exist, create defaults
        $settings = $user->settings ?? Setting::create([
            'user_id' => $user->id,
            'email_notifications' => true,
            'sms_notifications' => false,
            'app_notifications' => true,
        ]);

        return view('user.notifications', compact('settings'));
    }

    // Save notification preferences
    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $settings = $user->settings ?? new Setting(['user_id' => $user->id]);

        $settings->email_notifications = $request->has('email_notifications');
        $settings->sms_notifications   = $request->has('sms_notifications');
        $settings->app_notifications   = $request->has('app_notifications');

        $settings->save();

        return back()->with('success', 'Notification preferences updated.');
    }

    // 🔥 Trigger: Money collected by agent
    public function notifyMoneyCollected(Transfer $transfer)
    {
        $sender = $transfer->sender;

        $sender->notify(new MoneyCollectedNotification($transfer));

        return response()->json(['status' => 'notification sent']);
    }

    // 🔥 Trigger: Wallet-to-wallet transfer received
    public function notifyWalletReceived(Transfer $transfer)
    {
        $receiver = $transfer->beneficiary->user;

        $receiver->notify(new WalletReceivedNotification($transfer));

        return response()->json(['status' => 'notification sent']);
    }

    // 🔥 Trigger: Transfer sent successfully
    public function notifyTransferSent(Transfer $transfer)
    {
        $sender = $transfer->sender;

        $sender->notify(new TransferSentNotification($transfer));

        return response()->json(['status' => 'notification sent']);
    }
}
