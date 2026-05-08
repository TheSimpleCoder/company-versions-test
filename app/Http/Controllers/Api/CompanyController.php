<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCompanyRequest;
use App\Http\Resources\Api\CompanyResource;
use App\Models\Company;
use App\Services\VersioningService;

class CompanyController extends Controller
{
    public function store(StoreCompanyRequest $request, VersioningService $versioningService) {
        $data = $request->validated();

        $company = Company::where('edrpou', $data['edrpou'])->first();

        if (!$company) {
            $company = Company::create($data);

            $versioningService->create($company);

            return response()->json([
                'status' => 'created',
                'company_id' => $company->id,
                'version' => 1,
            ]);
        }

        $status = $versioningService->update($company, $data);

        return response()->json([
            'status' => $status,
            'company_id' => $company->id,
            'version' => $company->versions()->max('version'),
        ]);
    }

    public function versions(string $edrpou)
    {
        $company = Company::where('edrpou', $edrpou)
            ->with('versions')
            ->firstOrFail();

        return new CompanyResource($company);
    }
}
