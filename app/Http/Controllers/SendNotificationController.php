<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SendNotification;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class SendNotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        return view('pages.setting.send_notification.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'notification_type' => 'required',
            'app_type' => 'required',
            'title' => 'required|string|max:255',
            'discription' => 'required|string|max:1000',
        ]);

        $sendNotification = new SendNotification([
            'notification_type' => $request->input('notification_type'),
            'app_type' => $request->input('app_type'),
            'title' => $request->input('title'),
            'discription' => $request->input('discription'),
        ]);

        $sendNotification->save();

        // Retrieve all user emails
        $users = User::all();

        foreach ($users as $user) {
            try {
                Mail::send([], [], function ($message) use ($user, $sendNotification) {
                    $message->to($user->email)
                        ->subject('News Admin Notification')
                        ->html('<h1>' . $sendNotification->title . '</h1><p>' . $sendNotification->discription . '</p>');
                });

                // Optional: Log successful email sending
                \Log::info("Notification sent to {$user->email}");
            } catch (\Exception $e) {
                // Optional: Log any error that occurs during email sending
                \Log::error("Failed to send notification to {$user->email}: " . $e->getMessage());
            }
        }

        Session::flash('success', 'Notification sent successfully!');

        return redirect()->route('send_notification.index');
    }



}

