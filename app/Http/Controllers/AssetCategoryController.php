<?php

namespace App\Http\Controllers;

use App\Models\AssetCategory;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssetCategoryController extends Controller
{
    /**
     * Display categories accessible to the current administrator.
     */
    public function index(Request $request): View
    {
        $this->ensureAdministrator();

        $query = AssetCategory::query()
            ->with('company');

        $this->scopeToAccessibleCompanies($query);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if (in_array($request->status, ['active', 'inactive'], true)) {
                $query->where(
                    'is_active',
                    $request->status === 'active'
                );
            }
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $totalCategories = (clone $query)->count();

        $activeCategories = (clone $query)
            ->where('is_active', true)
            ->count();

        $inactiveCategories = (clone $query)
            ->where('is_active', false)
            ->count();

        return view('asset-categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories',
        ));
    }

    /**
     * Show category creation form.
     */
    public function create(): View
    {
        $this->ensureAdministrator();

        $companies = $this->availableCompanies();

        $companyId = old(
            'company_id',
            auth()->user()->isCompanyAdmin()
                ? auth()->user()->company_id
                : null
        );

        return view('asset-categories.create', compact(
            'companies',
            'companyId',
        ));
    }

    /**
     * Store a new category.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdministrator();

        $companyId = $this->resolveCompanyId($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('asset_categories', 'name')
                    ->where('company_id', $companyId),
            ],
            'code' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('asset_categories', 'code')
                    ->where('company_id', $companyId),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($validated, $companyId) {
            AssetCategory::create([
                'company_id' => $companyId,
                'name' => trim($validated['name']),
                'code' => filled($validated['code'] ?? null)
                    ? trim($validated['code'])
                    : null,
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);
        });

        return redirect()
            ->route('asset-categories.index')
            ->with('success', 'Asset category created successfully.');
    }

    /**
     * Display a category.
     */
    public function show(AssetCategory $assetCategory): View
    {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $assetCategory->company_id
        );

        $assetCategory->load('company');

        // Pass both names for compatibility with the Blade view.
        $category = $assetCategory;

        return view('asset-categories.show', compact(
            'category',
            'assetCategory',
        ));
    }

    /**
     * Show category edit form.
     */
    public function edit(AssetCategory $assetCategory): View
{
    $this->ensureAdministrator();

    $this->ensureCompanyAccess(
        (int) $assetCategory->company_id
    );

    $category = $assetCategory;

    $companies = $this->availableCompanies();

    return view('asset-categories.edit', compact(
        'category',
        'assetCategory',
        'companies'
    ));
}

    /**
     * Update a category.
     */
    public function update(
        Request $request,
        AssetCategory $assetCategory
    ): RedirectResponse {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $assetCategory->company_id
        );

        // A category cannot be moved to another company.
        $companyId = (int) $assetCategory->company_id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('asset_categories', 'name')
                    ->where('company_id', $companyId)
                    ->ignore($assetCategory->id),
            ],
            'code' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('asset_categories', 'code')
                    ->where('company_id', $companyId)
                    ->ignore($assetCategory->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        DB::transaction(function () use (
            $assetCategory,
            $validated
        ) {
            $assetCategory->update([
                'name' => trim($validated['name']),
                'code' => filled($validated['code'] ?? null)
                    ? trim($validated['code'])
                    : null,
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);
        });

        return redirect()
            ->route('asset-categories.index')
            ->with('success', 'Asset category updated successfully.');
    }

    /**
     * Soft-delete a category that is not currently in use.
     */
    public function destroy(
        AssetCategory $assetCategory
    ): RedirectResponse {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $assetCategory->company_id
        );

        if ($assetCategory->assets()->exists()) {
            return back()->with(
                'error',
                'This category cannot be deleted because assets are assigned to it.'
            );
        }

        DB::transaction(function () use ($assetCategory) {
            $assetCategory->delete();
        });

        return redirect()
            ->route('asset-categories.index')
            ->with('success', 'Asset category deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Company Helpers
    |--------------------------------------------------------------------------
    */

    protected function availableCompanies()
    {
        $query = Company::query()->active();

        if (auth()->user()->isCompanyAdmin()) {
            $query->where(
                'id',
                auth()->user()->company_id
            );
        }

        return $query
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);
    }

    protected function resolveCompanyId(Request $request): int
    {
        $user = auth()->user();

        if ($user->isCompanyAdmin()) {
            $companyId = (int) $user->company_id;

            $this->ensureCompanyAccess($companyId);

            return $companyId;
        }

        $validated = $request->validate([
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],
        ]);

        $companyId = (int) $validated['company_id'];

        $this->ensureCompanyAccess($companyId);

        return $companyId;
    }

    protected function scopeToAccessibleCompanies($query): void
    {
        $user = auth()->user();

        if ($user->isCompanyAdmin()) {
            $query->where('company_id', $user->company_id);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Security Helpers
    |--------------------------------------------------------------------------
    */

    protected function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdministrator(),
            403,
            'You are not authorized to manage asset categories.'
        );
    }

    protected function ensureCompanyAccess(int $companyId): void
    {
        $user = auth()->user();

        abort_unless($user, 403);

        if ($user->isSuperAdmin()) {
            return;
        }

        abort_unless(
            $user->isCompanyAdmin()
            && $user->company_id
            && (int) $user->company_id === $companyId,
            403,
            'You are not authorized to manage asset categories for this company.'
        );
    }
}
