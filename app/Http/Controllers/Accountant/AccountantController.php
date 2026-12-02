<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Base controller for every Accountant screen.
 *
 * It injects the data the layout needs on every page (signed-in user,
 * school header card, sidebar badges) so child controllers only pass
 * page-specific data.
 */
abstract class AccountantController extends Controller
{

/**
 * Get the school ID belonging to the signed-in accountant.
 */
protected function schoolId(): int
{
    $schoolId = auth()->user()?->school_id;

    abort_if(
        !$schoolId,
        403,
        'Your account is not assigned to a school.'
    );

    return (int) $schoolId;
}
    protected function render(string $view, array $data = []): View
    {
        $user = auth()->user();
        $name = $user->name ?? 'School Accountant';

        return view($view, array_merge([
            'accountantUser' => [
                'name'     => $name,
                'role'     => 'School Accountant',
                'initials' => collect(preg_split('/\s+/', trim($name)))
                    ->filter()->take(2)
                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                    ->implode(''),
            ],

            // TODO: pull from your school/settings table.
            'school' => [
                'name'     => config('app.name', 'Elimu Academy'),
                'campus'   => 'Nairobi Campus',
                'initials' => 'EA',
            ],

            // TODO: replace with live counts, e.g.
            // Payment::where('status', 'pending')->count()
            'navBadges' => [
                'payment_verification' => 8,
            ],
        ], $data));
    }

    /**
     * Temporary "coming soon" screen so every sidebar link resolves while the
     * remaining modules are built. Replace calls to this with real views.
     */
    protected function placeholder(string $title, string $description, string $icon = 'bi-journal-text'): View
    {
        return $this->render('accountant.pages.placeholder', [
            'pageTitle'       => $title,
            'pageDescription' => $description,
            'pageIcon'        => $icon,
        ]);
    }
}
