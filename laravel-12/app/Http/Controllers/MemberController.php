<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('members.index');
    }

    /**
     * Return members data as JSON for Tabulator.
     */
    public function apiData(): JsonResponse
    {
        $members = Member::query()
            ->latest()
            ->get();

        return response()->json($members);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'member_code' => ['nullable', 'string', 'max:50', 'unique:members,member_code'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'points' => ['nullable', 'integer', 'min:0'],
        ]);

        if (empty($validated['member_code'])) {
            $nextNumber = ((int) Member::query()->max('id')) + 1;
            $code = 'MBR-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            while (Member::query()->where('member_code', $code)->exists()) {
                $nextNumber++;
                $code = 'MBR-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            }

            $validated['member_code'] = $code;
        }

        $validated['points'] = $validated['points'] ?? 0;

        $member = Member::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Member created successfully.',
                'data' => $member,
            ], 201);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member): JsonResponse
    {
        return response()->json([
            'data' => $member,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'member_code' => ['required', 'string', 'max:50', Rule::unique('members', 'member_code')->ignore($member->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member->id)],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'points' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['points'] = $validated['points'] ?? 0;

        $member->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Member updated successfully.',
                'data' => $member->fresh(),
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Member $member): RedirectResponse|JsonResponse
    {
        $member->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Member deleted successfully.',
            ]);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil dihapus.');
    }
}
