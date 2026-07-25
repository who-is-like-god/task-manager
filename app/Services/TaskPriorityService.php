<?php

namespace App\Services;

use App\Models\Task;

class TaskPriorityService
{
    public function getPriority(int $projectId): int
    {
        $maxPriority = Task::query()
                    ->where('project_id', $projectId)
                    ->max('priority');
        return ($maxPriority ?? 0) + 1;
    }

    public function normalize(int $projectId): void
    {
        $tasks = Task::query()
                ->where('project_id', $projectId)
                ->orderBy('priority')
                ->orderBy('id')
                ->get();

        foreach($tasks as $index => $task)
        {
            $task->update([
                'priority' => $index + 1
            ]);
        }
    }

    public function reorder(int $projectId, array $taskIds): void
    {
        $tasks = Task::query()
                    ->where('project_id', $projectId)
                    ->whereIn('id', $taskIds)
                    ->get()
                    ->keyBy('id');
        
        if($tasks->count() != count($taskIds)) {
            throw new \InvalidArgumentException(
                'One or more tasks do not belong to the selected project.'
            );
        }
        
        foreach ($taskIds as $index => $taskId) {
            $tasks[$taskId]->update([
                'priority' => $index + 1
            ]);
        }
    }
}