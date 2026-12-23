<<<<<<< HEAD

=======
>>>>>>> origin/main
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
<<<<<<< HEAD
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                'resources/css/adminlte.css',
                'resources/js/adminlte.js',

                'resources/css/admin-dashboard.css',
                'resources/js/admin-dashboard.js',

                'resources/css/admin-classes.css',
                'resources/css/admin-subjects.css',

                'resources/css/teacher-dashboard.css',
                'resources/js/teacher-dashboard.js',

                // Academic Years
                'resources/css/admin-academic-years.css',

                // Admissions
                'resources/css/admin-admissions.css',
                'resources/js/admin-admissions.js',
            ],
=======
            input: ['resources/css/app.css', 'resources/js/app.js'],
>>>>>>> origin/main
            refresh: true,
        }),
    ],
});
