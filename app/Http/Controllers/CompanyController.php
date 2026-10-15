<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    /**
     * Display a listing of companies.
     */
    public function index(Request $request): View
    {
        $query = Company::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('trading_name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('kra_pin', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('county', 'like', "%{$search}%");
            });
        }

        if ($request->filled('business_type')) {
            $query->where('business_type', $request->input('business_type'));
        }

        if ($request->filled('status')) {
            match ($request->input('status')) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                default => null,
            };
        }

        $companies = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $businessTypes = Company::query()
            ->whereNotNull('business_type')
            ->where('business_type', '!=', '')
            ->distinct()
            ->orderBy('business_type')
            ->pluck('business_type');

        $stats = [
            'total' => Company::count(),
            'active' => Company::where('is_active', true)->count(),
            'inactive' => Company::where('is_active', false)->count(),
        ];

        return view('companies.index', compact(
            'companies',
            'businessTypes',
            'stats'
        ));
    }

    /**
     * Show the form for creating a new company.
     */
    public function create(): View
    {
        return view('companies.create');
    }

    /**
     * Store a newly created company, including its optional logo.
     */
    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // The uploaded file is stored separately from the other company fields.
        $logo = $request->file('logo');
        unset($data['logo']);

        if ($logo) {
            $data['logo_path'] = $logo->store('company-logos', 'public');
        }

        $company = Company::create($data);

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified company.
     */
    public function show(Company $company): View
    {
        $employeeCount = method_exists($company, 'employees')
            ? $company->employees()->count()
            : 0;

        $departmentCount = method_exists($company, 'departments')
            ? $company->departments()->count()
            : 0;

        $positionCount = method_exists($company, 'positions')
            ? $company->positions()->count()
            : 0;

        $payrollPeriodCount = method_exists($company, 'payrollPeriods')
            ? $company->payrollPeriods()->count()
            : 0;

        return view('companies.show', compact(
            'company',
            'employeeCount',
            'departmentCount',
            'positionCount',
            'payrollPeriodCount'
        ));
    }

    /**
     * Show the form for editing the specified company.
     */
    public function edit(Company $company): View
    {
        return view('companies.edit', compact('company'));
    }

    /**
     * Update company details and optionally replace its logo.
     */
    public function update(
        UpdateCompanyRequest $request,
        Company $company
    ): RedirectResponse {
        $data = $request->validated();

        $logo = $request->file('logo');
        unset($data['logo']);

        $oldLogoPath = $company->logo_path;
        $newLogoPath = null;

        if ($logo) {
            $newLogoPath = $logo->store('company-logos', 'public');
            $data['logo_path'] = $newLogoPath;
        }

        try {
            $company->update($data);
        } catch (\Throwable $exception) {
            // Avoid leaving a newly uploaded file behind if the update fails.
            if ($newLogoPath) {
                Storage::disk('public')->delete($newLogoPath);
            }

            throw $exception;
        }

        // Delete the old file only after the company has been updated.
        if (
            $newLogoPath &&
            $oldLogoPath &&
            $oldLogoPath !== $newLogoPath
        ) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Company details updated successfully.');
    }

    /**
     * Remove the specified company from storage.
     */
    public function destroy(Company $company): RedirectResponse
    {
        $hasEmployees = method_exists($company, 'employees')
            && $company->employees()->exists();

        $hasPayrollPeriods = method_exists($company, 'payrollPeriods')
            && $company->payrollPeriods()->exists();

        $hasPayrolls = method_exists($company, 'payrolls')
            && $company->payrolls()->exists();

        if ($hasEmployees || $hasPayrollPeriods || $hasPayrolls) {
            return redirect()
                ->route('companies.show', $company)
                ->with(
                    'error',
                    'This company cannot be deleted because it has associated payroll data. Deactivate it instead.'
                );
        }

        $logoPath = $company->logo_path;

        $company->delete();

        if ($logoPath) {
            Storage::disk('public')->delete($logoPath);
        }

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company moved to the recycle bin successfully.');
    }

    /**
     * Activate a company.
     */
    public function activate(Company $company): RedirectResponse
    {
        $company->update(['is_active' => true]);

        return redirect()
            ->back()
            ->with(
                'success',
                "{$company->display_name} has been activated successfully."
            );
    }

    /**
     * Deactivate a company.
     */
    public function deactivate(Company $company): RedirectResponse
    {
        $company->update(['is_active' => false]);

        return redirect()
            ->back()
            ->with(
                'success',
                "{$company->display_name} has been deactivated successfully."
            );
    }
}