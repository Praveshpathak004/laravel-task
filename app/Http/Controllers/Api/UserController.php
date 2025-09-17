<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function activeCompany()
    {
        $user = Auth::user();

        if (!$user->active_company_id) {
            return response()->json(['error' => 'No active company set'], 404);
        }

        $activeCompany = $user->companies()->find($user->active_company_id);

        if (!$activeCompany) {
            return response()->json(['error' => 'Active company not found'], 404);
        }

        return response()->json($activeCompany);
    }
}
