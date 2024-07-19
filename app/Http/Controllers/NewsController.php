<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Models\News;
use App\Http\Requests\StoreParameterMasterRequest;
use App\Http\Requests\UpdateParameterMasterRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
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
        return view('master_data.news_post._create');
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        //dd($request->all());
        $requestData = $request->all();
        $requestData['created_by'] = Auth::user()->name;
        News::create($requestData);

        return redirect()->route('news.index')
            ->with('success', 'News created successfully.');
    }

    public function edit(News $id): View
    {
        $news = News::select()->where('id', $id->id)->first();
        return view('master_data.news_post._update', compact('id', 'news'));
    }
}
