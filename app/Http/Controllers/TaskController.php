<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Services\TaskPriorityService;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ReorderTaskRequest;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(
        private TaskPriorityService $priorityService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $projects = Project::query()
                    ->orderBy('name', 'asc')
                    ->get();

        $selectedProjectId = $request->integer('project_id');

        $tasks = Task::query()
                ->with('project')
                ->when($selectedProjectId, function ($q) use ($selectedProjectId) {
                    $q->where('project_id', $selectedProjectId);
                })
                ->orderBy('priority')
                ->get();

        return View('tasks.index', [
            'tasks' => $tasks,
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $projects = Project::query()
                    ->orderBy('name', 'asc')
                    ->get();
        
        return View('tasks.create', compact('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $priority = $this->priorityService->getPriority($validated['project_id']);

        Task::create([
            'project_id' => $validated['project_id'],
            'name' => $validated['name'],
            'priority' => $priority
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task): View
    {
        $projects = Project::query()
                    ->orderBy('name', 'asc')
                    ->get();
        
        return View('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function() use ($validated, $task) {
            $oldProjectId = $task->project_id;
            $newProjectId = $validated['project_id'];
            
            if($oldProjectId !== $newProjectId) {
                // Remove task from old project.
                $newPriority = $this->priorityService->getPriority($newProjectId);

                $task->update([
                    'project_id' => $newProjectId,
                    'name' => $validated['name'],
                    'priority' => $newPriority
                ]);

                //Re-normalize old project's priorities.
                $this->priorityService->normalize($oldProjectId);
            }else {
                $task->update([
                    'name' => $validated['name']
                ]);
            }
        });

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $projectId = $task->project_id;

        DB::transaction(function() use ($projectId, $task) {
            $task->delete();

            $this->priorityService->normalize($projectId);
        });

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    public function reorder(ReorderTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function() use ($validated) {
            $this->priorityService->reorder($validated['project_id'], $validated['task_ids']);
        });

        return redirect()->route('tasks.index', [
            'project_id' => $validated['project_id']
        ])->with('success', 'Task reorder updated successfully.');
    }
}
