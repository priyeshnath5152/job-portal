<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    public function index(){
        return response()->json(Job::latest()->paginate(10));
    }

    public function show(Job $job){
        return response()->json($job);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'employer') {
            return response()->json(['message' => 'Only employers can post jobs'], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'nullable|numeric',
            'job_type' => 'nullable|string|max:100',
            'description' => 'required|string',
        ]);

        $job = Job::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'company_name' => $request->company_name,
            'location' => $request->location,
            'salary' => $request->salary,
            'job_type' => $request->job_type,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Job created successfully',
            'job' => $job,
        ], 201);
    }

    public function update(Request $request, Job $job)
    {
        if($request->user()->id !== $job->user_id){
            return response()->json(['message'=>'Unauthorized'], 403);
        }

        $job->update($request->only('title', 'company_name', 'location', 'salary', 'job_type', 'description'));

        return response()->json([
            'message' => 'Job updated successfully',
            'job' => $job,
        ]);
    }

    public function destroy(Request $request, Job $job){
        if($request->user()->id !== $job->user_id){
            return response()->json(['message'=>'Unauthorized'], 403);
        }
        $job->delete();

        return response()->json(['message' => 'Job deleted successfully']);
    }

}
