<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class SchoolUserController extends Controller
{
    /**
     * Roles managed through School Users.
     * Teacher accounts remain managed through the Teachers module.
     */
    private const ROLES = [
        'accountant',
        'librarian',
        'receptionist',
        'staff',
    ];

    /**
     * Get the authenticated administrator's school.
     */
    private function schoolId(): int
    {
        $schoolId = Auth::user()->school_id;

        abort_unless($schoolId, 403, 'Your account is not assigned to a school.');

        return (int) $schoolId;
    }

    /**
     * Only retrieve manageable users belonging to this school.
     */
    private function schoolUsers()
    {
        return User::where('school_id', $this->schoolId())
            ->whereIn('role', self::ROLES);
    }

    /**
     * Display school users.
     */
    public function index(Request $request)
    {
        $query = $this->schoolUsers();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') &&
            in_array($request->role, self::ROLES, true)) {
            $query->where('role', $request->role);
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $base = $this->schoolUsers();

        $totalUsers = (clone $base)->count();
        $activeUsers = (clone $base)->where('is_active', true)->count();
        $inactiveUsers = (clone $base)->where('is_active', false)->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'inactiveUsers'
        ));
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        $roles = self::ROLES;

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Save a new school user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'school_id' => $this->schoolId(),
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$user->name} has been added successfully.");
    }

    /**
     * Show edit user form.
     */
    public function edit(User $user)
    {
        $user = $this->findSchoolUser($user);
        $roles = self::ROLES;

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update school user details.
     */
    public function update(Request $request, User $user)
    {
        $user = $this->findSchoolUser($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = $validated['is_active'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$user->name} has been updated successfully.");
    }

    /**
     * Activate or deactivate an account.
     */
    public function updateStatus(User $user)
    {
        $user = $this->findSchoolUser($user);

        abort_if(
            $user->id === Auth::id(),
            403,
            'You cannot deactivate your own account.'
        );

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with(
            'success',
            "{$user->name}'s account has been {$status}."
        );
    }

    /**
     * Delete a school user.
     */
    public function destroy(User $user)
    {
        $user = $this->findSchoolUser($user);

        abort_if(
            $user->id === Auth::id(),
            403,
            'You cannot delete your own account.'
        );

        $name = $user->name;

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$name}'s account has been deleted.");
    }

    /**
     * Ensure the user belongs to this school and is manageable.
     */
    private function findSchoolUser(User $user): User
    {
        abort_unless(
            $user->school_id === $this->schoolId()
            && in_array($user->role, self::ROLES, true),
            404
        );

        return $user;
    }
}
