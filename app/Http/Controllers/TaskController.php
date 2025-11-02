<?php

namespace App\Http\Controllers;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function addCategoriesToTask(Request $request,$taskid)
    {
       $task=Task::findorfail($taskid);
       $task->categories()->attach($request->category_id);
       return response()->json('category add seccusfuly',200);

    }

    public function getTaskCategories($taskid)
    {
        $categories=Task::findorfail($taskid)->categories;
        return response()->json($categories,200);
    }
    

    public function getCategorytasks($categoryid)
    {
        $tasks=Category::findorfail($categoryid)->tasks;
        return response()->json($tasks,200);
    }





    public function getTaskUser($id)
    {
        $user=Task::findorfail($id)->user;
        return response()->json($user,200);
    }
    
  
    public function index()
    {
        $Task=Task::all();
        return response()->json($Task,200);
    }


    public function store(StoreTaskRequest $request)
    {
        
        $Task=Task::create($request->validated());
      return response()->json($Task,201);
    }
    

    public function update(UpdateTaskRequest $request,$id)//updatetask
    {
        $Task=Task::findorfail($id);

        $Task->update( $request->validated());
        return response()->json($Task,200);
    }

    public function show($id)
    {
      $Task=Task::find($id);
      return response()->json($Task,200);
    }

    public function destroy($id)
    {
      $Task=Task::findorfail($id);
      $Task->delete();
    return response()->json(null,204);
    }

}
