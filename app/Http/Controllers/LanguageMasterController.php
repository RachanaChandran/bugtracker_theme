<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LanguageMaster;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Spatie\Permission\Middlewares\PermissionMiddleware;
use Illuminate\Support\Facades\Mail;

class LanguageMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //  function __construct()
    //  {
    //     $this->middleware(PermissionMiddleware::class.':parameter_list|parameter_create|parameter_edit', ['only' => ['index']]);
    //     $this->middleware(PermissionMiddleware::class.':parameter_create', ['only' => ['create', 'store']]);
    //     $this->middleware(PermissionMiddleware::class.':parameter_edit', ['only' => ['edit', 'update_user']]);

    //  }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $languages = LanguageMaster::paginate($perPage);
        return view('master_data.language_master.index', compact('languages', 'perPage'));
    }

    public function create()
    {
        return view('master_data.language_master.create');
    }
    public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'language' => 'required|unique:language_master,language',
        ]);

        // Create a new push notification setting
        $languages = new LanguageMaster();
        $languages->language = $validatedData['language'];
        $languages->save();

        // Redirect to the index page with a success message
        return redirect()->route('language_master.index')->with('success', 'language save successfully!');
    }

    public function show(): View
    {
        return view('master_data.language_master.index', compact('parameter_master'));
    }
    /**
     * Show the form for editing the specified resource.
     */

    public function destroy($id)
    {
        $languages = LanguageMaster::find($id);
        if ($languages) {
            $languages->delete();
            return redirect()->route('language_master.index')->with('success', 'Language deleted successfully');
        } else {
            return redirect()->route('language_master.index')->with('error', 'Language not found');
        }
    }
}
