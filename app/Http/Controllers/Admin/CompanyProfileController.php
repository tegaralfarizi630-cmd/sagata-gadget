<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profiles = CompanyProfile::latest()->get();

        return view('admin.company-profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.company-profiles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('company', 'public');
        }

        CompanyProfile::create($validated);

        return redirect()->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $companyProfile)
    {
        return view('admin.company-profiles.edit', compact('companyProfile'));
    }

    public function update(Request $request, CompanyProfile $companyProfile)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($companyProfile->logo) {
                Storage::disk('public')->delete($companyProfile->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('company', 'public');
        }

        $companyProfile->update($validated);

        return redirect()->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $companyProfile)
    {
        if ($companyProfile->logo) {
            Storage::disk('public')->delete($companyProfile->logo);
        }

        $companyProfile->delete();

        return redirect()->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
