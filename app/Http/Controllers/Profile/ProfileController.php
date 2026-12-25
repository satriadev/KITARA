<?php

declare(strict_types=1);

namespace App\Http\Controllers\Profile;

use App\Data\Profile\ProfileData;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\DeleteAccountRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\Profile\AccountDeletionService;
use App\Services\Profile\ProfileService;
use App\Services\Profile\SkillChecklistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, SkillChecklistService $checklist): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $isApplicant = $user->role === Role::Applicant;

        return view('profile.edit')
            ->with('user', $user)
            ->with('isApplicant', $isApplicant)
            ->with('skillOptionGroups', $isApplicant ? $checklist->groupedOptions() : [])
            ->with('selectedSkillIds', $isApplicant ? $checklist->selectedIds($user) : []);
    }

    public function update(
        UpdateProfileRequest $request,
        ProfileService $profiles,
        SkillChecklistService $checklist,
    ): RedirectResponse {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        $validated = $request->validated();

        $profiles->update($user, new ProfileData(
            name: $validated['name'],
            phone: $validated['phone'] ?? null,
            bio: $validated['bio'] ?? null,
        ));

        if ($user->role === Role::Applicant) {
            $checklist->sync($user, $this->skillIds($validated['skills'] ?? []));
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(
        DeleteAccountRequest $request,
        AccountDeletionService $accounts,
    ): RedirectResponse {
        $user = $request->user();
        abort_if($user === null, 401);

        $accounts->delete($user);
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Akun Anda berhasil dihapus.');
    }

    /**
     * @return list<int>
     */
    private function skillIds(mixed $skills): array
    {
        if (! is_array($skills)) {
            return [];
        }

        return array_values(array_map(
            static fn (mixed $id): int => (int) $id,
            $skills,
        ));
    }
}
