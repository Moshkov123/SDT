<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(): JsonResponse
    {
        $companies = Company::orderBy('id')->paginate(15);
        return response()->json($companies);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', 'unique:companies,email'],
            'phone'   => ['required', 'string', 'max:50', 'unique:companies,phone'],
        ]);

        $company = Company::create($validated);

        return response()->json($company, 201);
    }

    /**
     * Display the specified resource.
     */
  // GET /api/companies/{company}
    public function show(Company $company): JsonResponse
    {
        $company->load('tourRoutes');
        return response()->json($company);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, Company $company): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'email'   => ['sometimes', 'required', 'email', 'max:255', 'unique:companies,email,' . $company->id],
            'phone'   => ['sometimes', 'required', 'string', 'max:50', 'unique:companies,phone,' . $company->id],
        ]);

        $company->update($validated);

        return response()->json($company->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    // DELETE /api/companies/{company}
    public function destroy(Company $company): JsonResponse
    {
        if ($company->tourRoutes()->exists()) {
            return response()->json([
                'message' => 'Нельзя удалить компанию, у которой есть маршруты.',
            ], 409);
        }

        $company->delete();

        return response()->json(null, 204);
    }
}
