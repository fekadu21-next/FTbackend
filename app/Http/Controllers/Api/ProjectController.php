<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // List all projects
    public function index()
    {
        $projects = Project::with('team', 'creator')->get();
        return response()->json($projects);
    }
public function indexx() {
    $user = Auth::user(); 
    // Ensure only team leaders see their team projects 
    if ($user->role_id === 2 && $user->team_id) { 
        $projects = Project::with(['team', 'creator']) 
            ->where('team_id', $user->team_id) 
            ->get(); 
    } else { 
        // Optionally, admins or other roles can see all projects 
        $projects = Project::with(['team', 'creator'])->get(); 
    } 
    return response()->json([ 
        'success' => true, 
        'projects' => $projects 
    ]); 
}


public function updatee(Request $request, $id)
{
    // Validate incoming request
$request->validate([
    'progress' => 'required|integer|min:0|max:100',
    'status' => 'required|string|in:Pending,In Progress,Completed',
]);

    $project = Project::findOrFail($id);

    // Update only the fields sent
    $project->progress = $request->progress;
    $project->status = $request->status;
    $project->save();

    return response()->json([
        'success' => true,
        'project' => $project
    ]);
}


    // Store a new project
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'team_id' => 'nullable|exists:teams,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'progress' => 'nullable|integer|min:0|max:100',
            'status' => 'nullable|in:Pending,In Progress,Completed'
        ]);

        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'team_id' => $request->team_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'progress' => $request->progress ?? 0,
            'status' => $request->status ?? 'Pending',
            'created_by' => Auth::id(), // current logged in user
        ]);

        return response()->json($project, 201);
    }

    // Show a single project
    public function show(Project $project)
    {
        $project->load('team', 'creator');
        return response()->json($project);
    }

    // Update a project
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'team_id' => 'nullable|exists:teams,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'progress' => 'nullable|integer|min:0|max:100',
            'status' => 'nullable|in:Pending,In Progress,Completed'
        ]);

        $project->update($request->all());

        return response()->json($project);
    }

    // Delete a project
    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json(['message' => 'Project deleted successfully']);
    }
}
