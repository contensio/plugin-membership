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
use Contensio\Membership\Support\AccessChecker;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ContentAccessController extends Controller
{
    public function index(Request $request)
    {
        // List all content that has membership restrictions
        $restricted = DB::table('contensio_meta as m')
            ->join('contents as c', function ($join) {
                $join->on('m.metable_id', '=', 'c.id')
                     ->where('m.metable_type', '=', 'content');
            })
            ->where('m.meta_key', 'membership_required')
            ->select('c.id', 'c.title', 'c.type', 'm.meta_value as required')
            ->orderBy('c.title')
            ->paginate(30);

        $tiers = MembershipTier::active()->ordered()->get();

        // For the "add restriction" form - search content
        $searchResults = collect();
        if ($search = $request->query('search')) {
            $searchResults = DB::table('contents')
                ->where('title', 'like', '%' . $search . '%')
                ->whereNotExists(function ($q) {
                    $q->from('contensio_meta')
                      ->whereColumn('contensio_meta.metable_id', 'contents.id')
                      ->where('contensio_meta.metable_type', 'content')
                      ->where('contensio_meta.meta_key', 'membership_required');
                })
                ->select('id', 'title', 'type')
                ->limit(20)
                ->get();
        }

        return view('contensio-membership::admin.content-access.index',
            compact('restricted', 'tiers', 'searchResults'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content_id'         => 'required|integer|exists:contents,id',
            'required'           => 'required|string|max:200',
            'preview_paragraphs' => 'nullable|integer|min:0|max:20',
        ]);

        AccessChecker::setRestriction(
            (int) $request->input('content_id'),
            trim($request->input('required')),
            (int) $request->input('preview_paragraphs', 3)
        );

        return redirect()
            ->route('contensio-membership.content-access.index')
            ->with('success', 'Restriction added.');
    }

    public function destroy(int $contentId)
    {
        AccessChecker::removeRestriction($contentId);

        return redirect()
            ->route('contensio-membership.content-access.index')
            ->with('success', 'Restriction removed.');
    }
}
