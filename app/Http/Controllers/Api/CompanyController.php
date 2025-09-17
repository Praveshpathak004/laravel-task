<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $activeCompanyId = $request->attributes->get('active_company_id');
        $activeCompany = Auth::user()->companies()->find($activeCompanyId);

        if (!$activeCompany) {
            return response()->json(['error' => 'Active company not found'], 404);
        }

        return response()->json([$activeCompany]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
        ]);

        $company = Auth::user()->companies()->create($request->only('name', 'address', 'industry'));

        // Set the newly created company as active
        $user = Auth::user();
        $user->active_company_id = $company->id;
        $user->save();

        // Update or create UserActiveCompany record
        \App\Models\UserActiveCompany::updateOrCreate(
            ['user_id' => $user->id],
            ['company_id' => $company->id]
        );

        return response()->json($company, 201);
    }

    public function show(Request $request, Company $company)
    {
        $this->authorizeCompany($company, $request);
        return response()->json($company);
    }

    public function update(Request $request, Company $company)
    {
        $this->authorizeCompany($company, $request);

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
        ]);

        $company->update($request->only('name', 'address', 'industry'));

        return response()->json($company);
    }

    public function destroy(Request $request, Company $company)
    {
        $this->authorizeCompany($company, $request);
        $company->delete();

        return response()->json(['message' => 'Company deleted successfully']);
    }

    public function setActive(Company $company)
    {
        $this->authorizeCompany($company);
        $user = Auth::user();
        $user->active_company_id = $company->id;
        $user->save();

        // Update or create UserActiveCompany record
        \App\Models\UserActiveCompany::updateOrCreate(
            ['user_id' => $user->id],
            ['company_id' => $company->id]
        );

        return response()->json(['message' => "Active company switched to {$company->name}"]);
    }

    protected function authorizeCompany(Company $company, Request $request = null)
    {
        if ($company->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($request) {
            $activeCompanyId = $request->attributes->get('active_company_id');
            if ($company->id !== $activeCompanyId) {
                abort(403, 'Operation not allowed for this company.');
            }
        }
    }
}
