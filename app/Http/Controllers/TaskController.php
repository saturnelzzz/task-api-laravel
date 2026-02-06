<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;


class TaskController extends Controller
{
/**
 * @OA\Get(
 *   path="/api/tasks",
 *   summary="List tasks",
 *   tags={"Tasks"},
 *   @OA\Parameter(
 *     name="status",
 *     in="query",
 *     required=false,
 *     description="Filter by status: pending, in_progress, done",
 *     @OA\Schema(type="string", enum={"pending","in_progress","done"})
 *   ),
 *   @OA\Parameter(
 *     name="per_page",
 *     in="query",
 *     required=false,
 *     description="Items per page (1-100)",
 *     @OA\Schema(type="integer", minimum=1, maximum=100)
 *   ),
 *   @OA\Response(response=200, description="OK")
 * )
 */
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'done'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = $request->integer('per_page', 10);

        $query = Task::query()->select(['id', 'title', 'status', 'created_at']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderByDesc('id')->paginate($perPage);

        return response()->json($tasks);
    }

/**
 * @OA\Post(
 *   path="/api/tasks",
 *   summary="Create task",
 *   tags={"Tasks"},
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"title","status"},
 *       @OA\Property(property="title", type="string", example="Buy milk"),
 *       @OA\Property(property="status", type="string", enum={"pending","in_progress","done"}, example="pending")
 *     )
 *   ),
 *   @OA\Response(response=201, description="Created"),
 *   @OA\Response(response=422, description="Validation error")
 * )
 */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'regex:/\S/'],
            'status' => ['required', Rule::in(['pending','in_progress','done'])],
        ], [
            'title.required' => 'title harus diisi',
            'title.regex' => 'title tidak boleh kosong',
            'status.required' => 'status harus diisi',
            'status.in' => 'status harus pending, in_progress, atau done',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'data' => $task->only(['id','title','status','created_at'])
        ], 201);
    }

/**
 * @OA\Get(
 *   path="/api/tasks/{id}",
 *   summary="Get task by id",
 *   tags={"Tasks"},
 *   @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     @OA\Schema(type="integer")
 *   ),
 *   @OA\Response(response=200, description="OK"),
 *   @OA\Response(response=404, description="Not found")
 * )
 */
    public function show(int $id)
    {
        $task = Task::query()
            ->select(['id', 'title', 'status', 'created_at'])
            ->findOrFail($id);

        return response()->json(['data' => $task]);
    }

/**
 * @OA\Put(
 *   path="/api/tasks/{id}",
 *   summary="Update task",
 *   tags={"Tasks"},
 *   @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     @OA\Schema(type="integer")
 *   ),
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"title","status"},
 *       @OA\Property(property="title", type="string", example="Buy milk"),
 *       @OA\Property(property="status", type="string", enum={"pending","in_progress","done"}, example="done")
 *     )
 *   ),
 *   @OA\Response(response=200, description="OK"),
 *   @OA\Response(response=404, description="Not found"),
 *   @OA\Response(response=422, description="Validation error")
 * )
 */
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:1'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'done'])],
        ]);

        $task = Task::findOrFail($id);
        $task->update($data);

        $result = $task->only(['id', 'title', 'status', 'created_at']);
        return response()->json(['data' => $result]);
    }

/**
 * @OA\Delete(
 *   path="/api/tasks/{id}",
 *   summary="Delete task",
 *   tags={"Tasks"},
 *   @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     @OA\Schema(type="integer")
 *   ),
 *   @OA\Response(response=200, description="Deleted"),
 *   @OA\Response(response=404, description="Not found")
 * )
 */
    public function destroy(int $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json(['message' => 'deleted']);
    }
}
