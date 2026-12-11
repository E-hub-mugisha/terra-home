<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $partners = Partner::query()
            ->when($request->string('q')->trim()->value(), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.partners.form', ['partner' => new Partner([
            'is_active' => true,
            'sort_order' => (int) Partner::max('sort_order') + 1,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $partner = Partner::create($this->validated($request));

        return redirect()->route('admin.partners.index')->with('status', "Partner \"{$partner->name}\" added.");
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', compact('partner'));
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $partner->update($this->validated($request, $partner));

        return redirect()->route('admin.partners.index')->with('status', "Partner \"{$partner->name}\" updated.");
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        Media::delete($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('status', "Partner \"{$partner->name}\" deleted.");
    }

    private function validated(Request $request, ?Partner $partner = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            // SVG is excluded on purpose: an uploaded SVG opened directly can run scripts.
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] ??= 0;
        unset($data['remove_logo']);

        if ($request->hasFile('logo')) {
            Media::delete($partner?->logo);
            $data['logo'] = Media::store($request->file('logo'), 'partners');
        } elseif ($request->boolean('remove_logo')) {
            Media::delete($partner?->logo);
            $data['logo'] = null;
        } else {
            unset($data['logo']);
        }

        return $data;
    }
}
