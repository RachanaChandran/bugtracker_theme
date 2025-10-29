<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Issue;
use App\Models\StatusLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    public function index()
    {
        $issue_count = Issue::count();
        $status_count = Issue::where('status','!=','closed')->count();
        $closed = Issue::where('status','closed')->count();
        $percent = ($closed/$issue_count)*100;
        $priorityCount = Issue::select('priority',DB::raw('COUNT(*) as total'))->groupBy('priority')->pluck('total','priority');

        $dev = User::select('id')->where('name','developer')->first();
        $devIssueCount = Issue::where('assigned_to',$dev->id)->count();
        $devClosedIssueCount = Issue::where('assigned_to',$dev->id)->where('status','closed')->count();
        $devPending = Issue::where('assigned_to',$dev->id)->where('status','!=','closed')->count();
        $devpercent = ($devClosedIssueCount/$devIssueCount)*100;

        return view('pages.index',compact('issue_count','status_count','closed','percent','priorityCount','devIssueCount','devClosedIssueCount','devPending','devpercent'));
    }
    public function login(Request $request)
    {
        $inputs = $request->only('email', 'password');
        if (auth()->guard('web')->attempt($inputs)) {
            return redirect()->intended('dashboard');
        }
        return redirect()->back()->withErrors([
            'email' => 'Invalid credentials, please try again.',
        ])->withInput($request->except('password'));
    }
    public function dashboard()
    {
        // dd(Gate::allows('isAdmin', auth()->user()));
        $issues = Issue::get()->all();
        return view('dashboard',compact('issues'));
    }
    public function getUser(){
        $users = User::get();
        return view('users',compact('users'));
    }
    public function getData()
    {
        $user = Auth::user();
        if($user->name === 'admin'){
            $issues = Issue::with('assignedUser')->get();
        }
        else{
            $issues = Issue::with('assignedUser')->where('assigned_to',$user->id)->get();
        }
        // return DataTables::of($issues)
        // ->addColumn('assigned_user',function($issue){
        //     return $issue->assignedUser->name;
        // })->with([
        //     'data'=>$issues,
        // ])
        // ->make(true);
        return response()->json([
            'data' => $issues
        ]);
    }
    public function add()
    {
        $users = User::all();
        return view('addissue', compact('users'));
    }
    public function create(Request $request)
    {
        $inputs = $request->all();
        // dd($inputs);
        $validated = $request->validate(
            [
                'bug' => 'required',
                'comment' => 'required',
                'status' => 'required',
                'hours'=>'required',
                'start_date'=>'required',
            ],
            [
                'bug.required' => 'please add bugs/issues',
                'comment.required' => 'please add a comment',
                'status.required' => 'please include status',
                'hours.required'=>'please include hours',
                'start_date.required'=>'startin date required'
            ]
        );
       if($request->hasFile('file')){
            $file = $request->file('file');
            $extension = $file->extension();
            $filename = "Image".time().".".$extension;
            $path = $request->file('file')->storeAs('uploads',$filename,'public');
            $inputs['file'] = $filename;
        }
        $inputs['user_id'] = auth()->user()->id;
        // dd($inputs);
        Issue::create($inputs);
        $issue = Issue::latest()->first();
        // dd($issue->assigned_to);
        StatusLog::create([
            'issue_id'=>$issue->id,
            'user_id'=>auth()->user()->id,
            'assigned_to'=>$issue->assigned_to,
            'old_status'=>$request->status,
            'new_status'=>$request->status,
            ]);
        
            $data = [
            'issue_id'=>$issue->id,
            'user_id'=>auth()->user()->id,
            'comment'=>$request->comment
            ];
        
            if($request->hasFile('file')){
                $file = $request->file('file');
                $extension = $file->extension();
                $filename = "Image".time().".".$extension;
                $path = $request->file('file')->storeAs('uploads',$filename,'public');
                $data['image'] = $filename;
            }
        
            Comment::create($data);
        
        
        return redirect()->route('issues')->with('message', 'issue added successfully');
    }
    public function view($id){
        $issue = Issue::find($id);
        return view('view',compact('issue'));
    }
    public function edit($id)
    {
        $issue = Issue::find($id);
        $users = User::all();
        return view('editissue', compact('issue','users'));
    }
    public function update(Request $request,$id)
    {
        $issue = Issue::find($id);
        // $inputs = $request->only(['bug','comment','file','status','assigned_to']);
        $inputs = $request->all();
        // dd($inputs);
        $validated = $request->validate(
            [
                'bug' => 'required',
                'status' => 'required',
                'hours'=>'required',
                'start_date'=>'required',
            ],
            [
                'bug.required' => 'please add bugs/issues',
                'status.required' => 'please include status',
                'hours.required'=>'please include hours',
                'start_date.required'=>'startin date required'
            ]
        );
        // dd($validated);
        if($request->hasFile('file')){
            $file = $request->file('file');
            $extension = $file->extension();
            $filename = "Image".time().".".$extension;
            $path = $request->file('file')->storeAs('uploads',$filename,'public');
            $inputs['file'] = $filename;
        }
        $inputs['user_id'] = auth()->user()->id;
        $issue->update($inputs);
        $statuslog = StatusLog::where('issue_id',$issue->id)->latest()->first();
            if($statuslog === null){
                StatusLog::create([
                'issue_id'=>$issue->id,
                'user_id'=> auth()->user()->id,
                'assigned_to'=>$request->assigned_to,
                'old_status'=>$request->status,
                'new_status'=> $request->status,
            ]);
            }
            elseif($statuslog->new_status != $request->status){
                StatusLog::create([
                'issue_id'=>$issue->id,
                'user_id'=> auth()->user()->id,
                'assigned_to'=>$request->assigned_to,
                'old_status'=>$statuslog->new_status,
                'new_status'=> $request->status,
            ]);
            }
            $data = [
                'issue_id'=>$issue->id,
                'user_id'=>auth()->user()->id,
                'comment'=>$issue->comment
            ];
        
            if($request->hasFile('file')){
                $file = $request->file('file');
                $extension = $file->extension();
                $filename = "Image".time().".".$extension;
                $path = $request->file('file')->storeAs('uploads',$filename,'public');
                $data['image'] = $filename;
            }
        $comment = Comment::where('issue_id',$issue->id)->where('user_id',$issue->user_id)->update($data);
         
        
        return redirect()->route('issues')->with('message', 'issue updated successfully');
    }
    public function delete($id){
        $issue = Issue::find(id: $id);
        $issue->delete();
        $statuslogs = StatusLog::where('issue_id',$id)->delete();
        return redirect()->route('issues')->with('delete','issue deleted successfully');
    }
    public function statusLog(){
        return view('statuslogs');
    }
    public function statusGetData(){
        $statuslogs = StatusLog::with('issue','user','assignedTo')->get()->map(function($statuslogs){
            return [
                'issue'=> optional($statuslogs->issue)->bug,
                'user'=> optional($statuslogs->user)->name,
                'assignedto'=>optional($statuslogs->assignedTo)->name,
                'old_status'=> $statuslogs->old_status,
                'new_status'=>$statuslogs->new_status
            ];
        });
        // dd($statuslogs);
        return response()->json([
            'data'=>$statuslogs
        ]);
    }
    public function comment($id){
        $comments = Comment::where('issue_id',$id)->with('issue','user')->get();
        return view('comments',compact('comments','id'));
    }
    public function addComment(Request $request,$id){
        $comments = Comment::where('issue_id',$id)->with('issue','user')->get();
        $inputs = $request->all();
        $request->validate([
            'comment'=>'required',
        ]);
       
        $data = [
            'issue_id'=>$id,
            'user_id'=>auth()->user()->id,
            'comment'=>$request->comment,
        ];
        if($request->hasFile('file')){
            $file = $request->file('file');
            $extension = $file->extension();
            $filename = "Image".time().".".$extension;
            $path = $request->file('file')->storeAs('uploads',$filename,'public');
            $data['image'] = $filename;
        }
        Comment::create($data);
        return redirect()->route('comment',compact('id','comments'));
    }
    public function updateComment(Request $request){
        $comments = Comment::where('issue_id',$request->issue_id)->with('issue','user')->get();
        $inputs = $request->all();
        $comment = Comment::find($request->id);
        $comment->update([
            'comment'=>$request->comment,
        ]);
        $id = $request->issue_id;
        return redirect()->route('comment',compact('comments','id'));
    }
    public function deleteUsers($id){
        $user = User::find($id);
        $user->delete();
        return redirect()->route('users.get')->with('success','user deleted successfully');
        
    }
    public function addUser(Request $request){
        return view('adduser');
    }
    public function storeUser(Request $request){

        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>['required',Password::min(8)->letters()->mixedCase()->numbers()]
        ]);
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);
        return redirect()->route('users.get')->with('success','user added successfully');
    }
    public function logout(){
        Auth::logout();
        return redirect()->view('auth.login');
    }
}
