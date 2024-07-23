<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SendNotification;
use App\Models\User;
use App\Models\Upload;
use Illuminate\View\View;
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
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $sendNotifications = SendNotification::paginate($perPage);
        return view('pages.setting.send_notification.index', compact('sendNotifications', 'perPage'));
    }

    public function create(): View
    {
        return view('pages.setting.send_notification.create');
    }

    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'notification_type' => 'required',
            'app_type' => 'required',
            'title' => 'required|string|max:255',
            'discription' => 'required|string|max:1000', // Corrected spelling
        ]);

        // Create and save the SendNotification model
        $sendNotification = new SendNotification([
            'notification_type' => $request->input('notification_type'),
            'app_type' => $request->input('app_type'),
            'title' => $request->input('title'),
            'discription' => $request->input('discription'), // Corrected spelling
        ]);

        $sendNotification->save();

        // If there is an icon file in the request, process it
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = 'uploads/icons/' . $filename;

            // Get the file size before moving it
            $fileSize = $file->getSize();

            // Move the file to the public directory
            $file->move(public_path('uploads/icons'), $filename);




            // Save the upload details in the Upload model
            $upload = new Upload();
            $upload->name = $filename;
            $upload->size = $fileSize;
            $upload->type = $file->getClientMimeType();
            $upload->path = $filePath;
            $upload->ref_id = $sendNotification->id;
            $upload->module = 'Send Notification';
            $upload->save();
        }

        // Retrieve all user emails
        $users = User::all();

        foreach ($users as $user) {
            try {
                Mail::send([], [], function ($message) use ($user, $sendNotification) {
                    $message->to($user->email)
                        ->subject('News Admin Notification')
                        ->html('<h1>' . $sendNotification->title . '</h1><p>' . $sendNotification->discription . '</p>');
                });

                \Log::info("Notification sent to {$user->email}");
            } catch (\Exception $e) {
                \Log::error("Failed to send notification to {$user->email}: " . $e->getMessage());
            }
        }

        // Flash a success message and redirect to the send_notification index route
        Session::flash('success', 'Notification sent successfully!');

        return redirect()->route('send_notification.index');
    }


    public function destroy($id)
    {
        $sendNotification = SendNotification::find($id);
        if ($sendNotification) {
            $sendNotification->delete();
            return redirect()->route('send_notification.index')->with('success', 'Notification deleted successfully');
        } else {
            return redirect()->route('send_notification.index')->with('error', 'Notification not found');
        }
    }
}


