<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Maintenance - Home Page Workspace</title>
        <!-- Tailwind CSS CDN with plugins -->
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <!-- BEGIN: Tailwind Configuration -->
        <script>
            tailwind.config = {
              theme: {
                extend: {
                  colors: {
                    'workspace-bg': '#F9F9F9',
                    'workspace-text-main': '#1A1A1A',
                    'workspace-text-secondary': '#6B7280',
                    'workspace-accent': '#000000',
                    'workspace-card-bg': '#FFFFFF',
                    'workspace-border': '#E5E7EB',
                  },
                  fontFamily: {
                    'serif': ['Georgia', 'serif'],
                    'sans': ['Inter', 'system-ui', 'sans-serif'],
                  }
                }
              }
            }
        </script>
        <!-- END: Tailwind Configuration -->
        <!-- BEGIN: Custom Typography Styles -->
        <style data-purpose="typography">
            h1 {
            font-family: 'Georgia', serif;
            }
            body {
            font-family: 'Inter', system-ui, sans-serif;
            }
        </style>
        <!-- END: Custom Typography Styles -->
    </head>
    <body class="bg-workspace-bg text-workspace-text-main min-h-screen flex items-center justify-center p-6">
        <!-- BEGIN: Maintenance Container -->
        <main class="max-w-xl w-full text-center space-y-8" data-purpose="maintenance-card">
            <!-- BEGIN: Maintenance Illustration -->
            <section class="flex justify-center mb-10" data-purpose="illustration">
                <!-- A clean, minimalist representation of maintenance (a circle with a subtle gear/wrench silhouette placeholder) -->
                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center border border-workspace-border shadow-sm">
                    <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                    </svg>
                </div>
            </section>
            <!-- END: Maintenance Illustration -->
            <!-- BEGIN: Maintenance Content -->
            <section class="space-y-4" data-purpose="content-text">
                <h1 class="text-5xl font-normal tracking-tight text-workspace-text-main">
                    We'll be back soon
                </h1>
                <p class="text-lg text-workspace-text-secondary max-w-md mx-auto leading-relaxed">
                    We're performing some scheduled maintenance to improve your experience. Thank you for your patience.
                </p>
            </section>
            <!-- END: Maintenance Content -->
            <!-- BEGIN: Action Buttons -->
            <section class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-6" data-purpose="actions">
                <!-- Primary Action -->
                <button class="px-8 py-3 bg-workspace-accent text-white font-medium rounded-md hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 min-w-[160px]" id="btn-refresh" onclick="window.location.reload()">
                Refresh
                </button>
                <!-- Secondary Action -->
                <button class="px-8 py-3 bg-white text-workspace-text-main border border-workspace-border font-medium rounded-md hover:bg-gray-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 min-w-[160px]" id="btn-status">
                Check Status
                </button>
            </section>
            <!-- END: Action Buttons -->
            <!-- BEGIN: Footer Branding -->
            <footer class="pt-12">
                <div class="inline-flex items-center space-x-2 text-sm text-workspace-text-secondary opacity-50">
                    <span class="font-serif italic text-lg text-workspace-text-main">Home Page</span>
                    <span>•</span>
                    <span>Workspace Platform</span>
                </div>
            </footer>
            <!-- END: Footer Branding -->
        </main>
        <!-- END: Maintenance Container -->
    </body>
</html>
