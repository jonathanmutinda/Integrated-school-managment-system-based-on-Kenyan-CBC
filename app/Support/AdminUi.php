<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Small view helpers shared by the admin layout and dashboard.
 * Request-scoped values live in $request->attributes (safe for Octane too).
 */
class AdminUi
{
    public static function exists(?string $name): bool
    {
        return filled($name) && Route::has($name);
    }

    /** Named route URL, or "#" when the route is not registered yet. */
    public static function url(?string $name, array $params = []): string
    {
        return self::exists($name) ? route($name, $params) : '#';
    }

    public static function initials(?string $name, int $max = 2): string
    {
        return collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()
            ->take($max)
            ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');
    }

    /** First non-empty scalar attribute from a list of candidate column names. */
    public static function pick(?Model $model, array $columns): ?string
    {
        if (! $model) {
            return null;
        }

        foreach ($columns as $column) {
            $value = $model->getAttribute($column);

            if (is_scalar($value) && filled($value)) {
                return (string) $value;
            }
        }

        return null;
    }

    /** The signed-in user's school (or null). One query per request. */
    public static function school(): ?Model
    {
        $attributes = request()->attributes;

        if ($attributes->has('admin_school')) {
            return $attributes->get('admin_school');
        }

        $class    = config('admin_dashboard.models.school');
        $schoolId = auth()->user()?->school_id;
        $school   = null;

        if ($class && class_exists($class) && filled($schoolId)) {
            $school = $class::query()->find($schoolId);
        }

        $attributes->set('admin_school', $school);

        return $school;
    }

    public static function schoolName(): string
    {
        return self::pick(self::school(), ['name', 'school_name']) ?? config('app.name', 'School');
    }

    public static function schoolIsActive(): bool
    {
        $school = self::school();

        if (! $school) {
            return false;
        }

        $flag = $school->getAttribute('is_active');

        if ($flag !== null) {
            return (bool) $flag;
        }

        return Str::lower((string) $school->getAttribute('status')) === 'active';
    }

    /**
     * Unread notifications for the bell. Uses Laravel's built-in `notifications`
     * table when it exists; otherwise returns an empty list.
     *
     * @return array{count:int, items:array<int, array{icon:string, tone:string, text:string}>}
     */
    public static function notifications(int $limit = 5): array
    {
        if (config('admin_dashboard.demo')) {
            return DashboardDemo::notifications();
        }

        $attributes = request()->attributes;

        if ($attributes->has('admin_notifications')) {
            return $attributes->get('admin_notifications');
        }

        $result = ['count' => 0, 'items' => []];
        $user   = auth()->user();

        if ($user && method_exists($user, 'unreadNotifications') && Schema::hasTable('notifications')) {
            $result['count'] = $user->unreadNotifications()->count();
            $result['items'] = $user->unreadNotifications()->latest()->limit($limit)->get()
                ->map(fn ($n) => [
                    'icon' => 'bell',
                    'tone' => 'orange',
                    'text' => (string) ($n->data['message'] ?? $n->data['title'] ?? 'You have a new notification'),
                ])->all();
        }

        $attributes->set('admin_notifications', $result);

        return $result;
    }

    /** There is no messaging module yet, so only demo mode shows a counter. */
    public static function messageCount(): int
    {
        return config('admin_dashboard.demo') ? 3 : 0;
    }
}
