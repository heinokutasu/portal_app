<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>404 - Page Not Found</title>
        <!-- Tailwind CSS CDN with plugins -->
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <style data-purpose="typography">
            @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap');
            body {
            font-family: 'DM Sans', sans-serif;
            }
            .serif-heading {
            font-family: 'Playfair Display', serif;
            }
        </style>
        <style data-purpose="layout-styles">
            /* Maintain consistency with the minimalist light gray/white aesthetic */
            .bg-app-sidebar {
            background-color: #f9fafb;
            }
            .text-app-muted {
            color: #6b7280;
            }
            .sidebar-active {
            background-color: #ffffff;
            border-radius: 0.375rem;
            }
        </style>
    </head>
    <body class="bg-white text-gray-900 flex h-screen overflow-hidden">
   
        <!-- BEGIN: Main Error Content -->
        <main class="flex-1 flex flex-col justify-center items-center px-10 relative" data-purpose="error-page-content">
            <!-- This container holds the centered error message -->
            <div class="max-w-xl text-center">
                <p class="text-sm font-semibold tracking-widest text-gray-400 uppercase mb-4">Error</p>
                <h2 class="serif-heading text-8xl md:text-9xl font-medium text-gray-900 mb-6">404</h2>
                <h3 class="serif-heading text-3xl font-medium text-gray-800 mb-4">Page Not Found</h3>
                <p class="text-lg text-app-muted mb-10 leading-relaxed">
                    Sorry, the page you're looking for doesn't exist or has been moved.
                </p>
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <!-- Primary Action -->
                    <a class="px-8 py-3 bg-gray-900 text-white font-medium rounded-md hover:bg-gray-800 transition-colors w-full sm:w-auto" data-purpose="home-button" href="{{ route('dashboard') }}">
                    Dashboard
                    </a>
                </div>
            </div>
            <!-- Decorative visual element to match the app's clean UI pattern -->
            <div class="absolute bottom-12 text-center w-full text-xs text-gray-300 pointer-events-none">
                Portal
            </div>
        </main>
        <!-- END: Main Error Content -->
    </body>
</html>
