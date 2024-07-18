<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Models\SendNotification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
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

        Session::flash('success', 'Notification sent successfully!');

        return redirect()->route('send_notification.index');
    }

}
