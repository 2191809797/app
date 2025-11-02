<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreProfileRequest;
use Illuminate\Http\Request;
use App\Models\Profile;
class ProfileController extends Controller
{
    //
    public function show($id)
    {
        $profile=profile::where('user_id',$id)->firstorfail();
        return response()->json($profile,200);
    }
    public function store(StoreProfileRequest $request)
    {
        $profile=profile::create($request->validated());
      return response()->json($profile,201);
    }
}
