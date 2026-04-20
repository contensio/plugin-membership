<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Http\Controllers\Admin;

use Contensio\Membership\Models\MembershipTier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TierController extends Controller
{
    public function index()
    {
        $tiers = MembershipTier::orderBy('sort_order')->orderBy('price_cents')->get();

        return view('contensio-membership::admin.tiers.index', compact('tiers'));
    }

    public function create()
    {
        $tier = new MembershipTier(['interval' => 'month', 'is_active' => true]);

        return view('contensio-membership::admin.tiers.form', compact('tier'));
    }

    public function store(Request $request)
    {
        $data = $this->validateTier($request);
        $data = $this->sanitize($data);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $data['features'] = $this->parseFeatures($request->input('features_raw', ''));

        MembershipTier::create($data);

        return redirect()
            ->route('contensio-membership.tiers.index')
            ->with('success', 'Plan created.');
    }

    public function edit(int $id)
    {
        $tier = MembershipTier::findOrFail($id);

        return view('contensio-membership::admin.tiers.form', compact('tier'));
    }

    public function update(Request $request, int $id)
    {
        $tier = MembershipTier::findOrFail($id);
        $data = $this->validateTier($request, $id);
        $data = $this->sanitize($data);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $data['features'] = $this->parseFeatures($request->input('features_raw', ''));

        $tier->update($data);

        return redirect()
            ->route('contensio-membership.tiers.edit', $id)
            ->with('success', 'Plan saved.');
    }

    public function destroy(int $id)
    {
        MembershipTier::findOrFail($id)->delete();

        return redirect()
            ->route('contensio-membership.tiers.index')
            ->with('success', 'Plan deleted.');
    }

    // ── Private ────────────────────────────────────────────────────────────

    private function validateTier(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'            => 'required|string|max:200',
            'slug'            => [
                'nullable', 'string', 'max:100', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('contensio_membership_tiers', 'slug')->ignore($ignoreId),
            ],
            'description'     => 'nullable|string',
            'price'           => 'nullable|numeric|min:0',
            'currency'        => 'nullable|string|max:3',
            'interval'        => 'required|in:month,year,lifetime,free',
            'stripe_price_id' => 'nullable|string|max:255',
            'is_active'       => 'nullable|boolean',
            'is_featured'     => 'nullable|boolean',
            'sort_order'      => 'nullable|integer|min:0',
        ]);
    }

    private function sanitize(array $data): array
    {
        foreach (['name', 'slug', 'currency', 'stripe_price_id'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = strip_tags(trim((string) $data[$field]));
            }
        }

        $data['price_cents'] = (int) round((float) ($data['price'] ?? 0) * 100);
        unset($data['price']);

        $data['is_active']   = ! empty($data['is_active']);
        $data['is_featured'] = ! empty($data['is_featured']);

        return $data;
    }

    private function parseFeatures(string $raw): array
    {
        return array_values(array_filter(
            array_map('trim', explode("\n", $raw))
        ));
    }
}
