<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Models\News;
use App\Http\Requests\UpdateNewsRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\LanguageMaster;
use App\Models\Upload;
use Spatie\Permission\Middlewares\PermissionMiddleware;
use Illuminate\Support\Facades\Mail;

class NewsController extends Controller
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
        $newses = News::paginate($perPage);
        return view('master_data.news_post.index', compact('newses', 'perPage'));
    }

    public function create(): View
    {
          // Fetch all languages from LanguageMaster
          $languages = LanguageMaster::all();
        return view('master_data.news_post._create', compact('languages'));
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $requestData = $request->all();
        \Log::info($requestData); // Log the request data for debugging
        $requestData['created_by'] = Auth::user()->name;
        $news = News::create($requestData);

        // Handle multiple file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                // Ensure the file was uploaded correctly
                if ($file->isValid()) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $filePath = 'uploads/icons/' . $filename;
                    $file->move(public_path('uploads/icons'), $filename);  // Save file in 'public/uploads/icons' directory
                    
                    // Get the file size after moving it
                    $fileSize = filesize(public_path('uploads/icons/' . $filename));
                    
                    $upload = new Upload();
                    $upload->name = $filename;
                    $upload->size = $fileSize; // Use the previously obtained file size
                    $upload->type = $file->getClientMimeType();
                    $upload->path = $filePath;
                    $upload->ref_id = $news->id;
                    $upload->module = 'News';
                    $upload->save();
                } else {
                    return redirect()->back()->withErrors(['images' => 'File upload failed. Please try again.']);
                }
            }
        }

        return redirect()->route('news.index')
            ->with('success', 'News created successfully.');
    }

    public function edit(News $id): View
    {
        $news = News::select()->where('id', $id->id)->first();
        return view('master_data.news_post._update', compact('id', 'news'));
    }

    public function update(UpdateNewsRequest $request, $id): RedirectResponse
    {
        $requestData = $request->all();
        $requestData['updated_by'] = Auth::user()->name;

        // Find the record by its ID
        $news = News::find($id);
        if ($news) {
            // Update the record
            $news->update($requestData);

            return redirect()->route('news.index')
                ->with('success', 'News updated successfully.');
        }

        return redirect()->route('news.index')
            ->with('error', 'News not found.');
    }

    public function destroy($id)
    {
        $news = News::find($id);
    
        if($news) {
            $news->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }
}
