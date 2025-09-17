<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    // Apply auth middleware
    public function __construct()
    {
        $this->middleware('auth');
    }

    // List all companies of logged-in user
    public function index()
    {
        $companies = Auth::user()->companies;
        return view('companies.index', compact('companies'));
    }

    // Show create form
    public function create()
    {
        return view('companies.create');
    }

    // Store new company
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
        ]);

        Auth::user()->companies()->create($request->only('name','address','industry'));

        return redirect()->route('companies.index');
    }

    // Show edit form
    public function edit(Company $company)
    {
        $this->authorizeCompany($company);
        return view('companies.edit', compact('company'));
    }

    // Update company
    public function update(Request $request, Company $company)
    {
        $this->authorizeCompany($company);

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
        ]);

        $company->update($request->only('name','address','industry'));

        return redirect()->route('companies.index');
    }

    // Delete company
    public function destroy(Company $company)
    {
        $this->authorizeCompany($company);
        $company->delete();

        return redirect()->route('companies.index');
    }

    // Switch active company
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

        return redirect()->route('companies.index');
    }

    // Helper: ensure logged-in user can only access own companies
    protected function authorizeCompany(Company $company)
    {
        if ($company->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
