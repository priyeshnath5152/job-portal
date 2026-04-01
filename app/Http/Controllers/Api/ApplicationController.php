<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function apply(Request $request, Job $job){
        if($request->user()->role !== 'candidate'){
            return response()->json(['message' => 'Only candidates can apply'], 403);
        }

        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|string',
        ]);

        $application = Application::create([
            'job_id' => $job->id,
            'user_id' => $request->user()->id,
            'covver_letter' => $request->cover_letter,
            'resume' => $request->resume
        ]);

        return response()->json([
            'message' => 'Applied successfully',
            'application' => $application
        ], 200);

    }


    public function myApplications(Request $request){
        $application = Application::with('job')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get();

        return response()->json([
            'message' => 'My applications retrieved successfully',
            'applications' => $application
        ], 200);
    }
}
