<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    //
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create($request->validated());
        return response()->json($task,201);
    }

    public function index(IndexTaskRequest $request): JsonResponse
    {
        $tasks = Task::query()->when(
            $request->validated('status'),
            fn($query, $status) =>$query->where('status',$status)
        )->latest('id')
        ->get();
        return response()->json($tasks);
    }
}
