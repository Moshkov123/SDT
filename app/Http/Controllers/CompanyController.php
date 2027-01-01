<?php

namespace App\Http\Controllers;

use App\Exceptions\CompanyHasRoutesException;
use App\Exceptions\NotFoundException;
use App\Http\Resources\BaseResource;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompanyController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $companies = Company::orderBy('id')->paginate(15);

        return CompanyResource::collection($companies);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', 'unique:companies,email'],
            'phone'   => ['required', 'string', 'max:50', 'unique:companies,phone'],
        ]);

        $company = Company::create($validated);

        return (new CompanyResource($company))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Company $company): CompanyResource
    {
        $company->load('tourRoutes');

        return new CompanyResource($company);
    }

    public function update(Request $request, Company $company): CompanyResource
    {
        $validated = $request->validate([
            'name'    => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'email'   => ['sometimes', 'required', 'email', 'max:255', 'unique:companies,email,' . $company->id],
            'phone'   => ['sometimes', 'required', 'string', 'max:50', 'unique:companies,phone,' . $company->id],
        ]);

        $company->update($validated);

        return new CompanyResource($company->fresh());
    }

    public function destroy(Company $company): JsonResponse
    {
        if ($company->tourRoutes()->exists()) {
            throw new CompanyHasRoutesException();
        }

        $company->delete();

         return BaseResource::message('Компания удалена.');
    }
}