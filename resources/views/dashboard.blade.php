<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    transitionProperty: {
                        'width': 'width',
                        'height': 'height',
                        'transform': 'transform'
                    },
                    transitionDuration: {
                        '300': '300ms',
                        '500': '500ms'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom CSS to hide scrollbar but keep functionality */
        .sidebar-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .sidebar-scroll::-webkit-scrollbar {
            display: none;
        }

        .rotate-90 {
            transform: rotate(90deg);
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .submenu.open {
            max-height: 500px;
            transition: max-height 0.5s ease-in;
        }

        /* Animation classes */
        .animate-fade-in {
            animation: fadeIn 0.2s ease-out forwards;
        }

        .animate-fade-out {
            animation: fadeOut 0.2s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(-10px) scale(0.95);
            }
        }

        /* Prevent transitions during initial load */
        .preload * {
            transition: none !important;
        }

        /* Mobile bottom navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 50;
        }
    </style>
    @livewireStyles
</head>

<body class="bg-indigo-50 font-sans preload">
    <div class="flex h-screen overflow-hidden">
        <!-- Desktop Sidebar - Simplified -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-[300px] bg-indigo-800 transition-all duration-300 ease-in-out">
                <div class="flex items-center h-16 px-4 bg-indigo-900">
                    <img src="https://img.freepik.com/premium-vector/art-gallery-modern-logo-design-graphic-vector_633300-2003.jpg"
                        alt="dashboard" class="h-8 w-18 rounded-full mx-4">
                    <h1 class="text-white font-bold text-xl">Gallery Pro</h1>
                </div>
                <div class="flex flex-col flex-grow px-4 py-4 overflow-y-auto sidebar-scroll">
                    <nav class="flex-1 space-y-1">


                        <!-- View -->
                        <a href="/dashboard"
                            class="flex items-center px-4 py-2 text-indigo-200 hover:bg-indigo-700 hover:text-white rounded-md group transition-all duration-200">
                            <i class="fas fa-eye mr-3 transition-transform duration-200 group-hover:scale-110"></i>
                            View
                        </a>
                        <!-- Upload -->
                        <a href="/uploading"
                            class="flex items-center px-4 py-2 text-indigo-200 hover:bg-indigo-700 hover:text-white rounded-md group transition-all duration-200">
                            <i class="fas fa-upload mr-3 transition-transform duration-200 group-hover:scale-110"></i>
                            Upload
                        </a>


                        <!-- Search -->
                        <a href="#"
                            class="flex items-center px-4 py-2 text-indigo-200 hover:bg-indigo-700 hover:text-white rounded-md group transition-all duration-200">
                            <i class="fas fa-search mr-3 transition-transform duration-200 group-hover:scale-110"></i>
                            Search
                        </a>
                    </nav>
                </div>
                <div class="p-4 border-t border-indigo-700">
                    <div class="flex items-center">
                        <img class="w-10 h-10 rounded-full transition-transform duration-200 hover:scale-105"
                            src="https://www.iconpacks.net/icons/2/free-user-icon-3296-thumb.png" alt="User avatar">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-white">John Doe</p>
                            <p class="text-xs font-medium text-indigo-300">Admin</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile sidebar - Simplified -->
        <div class="md:hidden fixed inset-0 z-40 hidden" id="mobile-sidebar">
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity duration-300 ease-in-out"
                id="sidebar-overlay"></div>
            <div class="relative flex flex-col w-72 bg-indigo-800 h-full transform transition-transform duration-300 ease-in-out -translate-x-full"
                id="sidebar-content">
                <div class="flex items-center h-16 px-4 bg-indigo-900">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6kPB117R5j1oeS-sNLt95sKU_l6_zo5ZHdA&s"
                        alt="dashboard" class="h-8 w-18 rounded-full mx-4">
                    <h1 class="text-white font-bold text-xl">Dashboard</h1>
                    <button type="button"
                        class="ml-auto p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-700 focus:outline-none transition-colors duration-200"
                        id="close-sidebar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="flex flex-col flex-grow px-4 py-4 overflow-y-auto sidebar-scroll">
                    <nav class="flex-1 space-y-1">


                        <!-- View -->
                        <a href="/dashboard"
                            class="flex items-center px-4 py-2 text-indigo-200 hover:bg-indigo-700 hover:text-white rounded-md group transition-all duration-200">
                            <i class="fas fa-eye mr-3 transition-transform duration-200 group-hover:scale-110"></i>
                            View All
                        </a>

                        <!-- Upload -->
                        <a href="/uploading"
                            class="flex items-center px-4 py-2 text-indigo-200 hover:bg-indigo-700 hover:text-white rounded-md group transition-all duration-200">
                            <i class="fas fa-upload mr-3 transition-transform duration-200 group-hover:scale-110"></i>
                            Upload
                        </a>


                        <!-- Search -->
                        <a href="#"
                            class="flex items-center px-4 py-2 text-indigo-200 hover:bg-indigo-700 hover:text-white rounded-md group transition-all duration-200">
                            <i class="fas fa-search mr-3 transition-transform duration-200 group-hover:scale-110"></i>
                            Search
                        </a>
                    </nav>
                </div>
                <div class="p-4 border-t border-indigo-700">
                    <div class="flex items-center">
                        <img class="w-10 h-10 rounded-full transition-transform duration-200 hover:scale-105"
                            src="https://www.iconpacks.net/icons/2/free-user-icon-3296-thumb.png" alt="User avatar">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-white">John Doe</p>
                            <p class="text-xs font-medium text-indigo-300">Admin</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Header - Simplified -->
            <header class="flex items-center justify-between h-16 px-4 bg-white border-b border-indigo-200 shadow-sm">
                <div class="flex items-center">
                    <button type="button"
                        class="p-2 text-indigo-600 rounded-md md:hidden hover:text-indigo-800 hover:bg-indigo-100 focus:outline-none transition-colors duration-200"
                        id="open-sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="ml-2 text-lg font-semibold text-indigo-800">Dashboard</h2>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Notification button -->
                    <div class="relative">
                        <button type="button"
                            class="relative p-2 text-indigo-600 rounded-full hover:text-indigo-800 hover:bg-indigo-100 focus:outline-none transition-colors duration-200"
                            id="notification-button">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <!-- Notification dropdown -->
                        <div class="hidden absolute right-[-50px] mt-2 w-72 bg-white rounded-md shadow-lg py-1 z-20"
                            id="notification-menu">
                            <div class="px-4 py-2 border-b border-indigo-100">
                                <p class="text-sm font-medium text-indigo-800">Notifications</p>
                            </div>
                            <a href="#"
                                class="block px-4 py-3 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors duration-150 border-b border-indigo-50">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 text-indigo-600">
                                        <i class="fas fa-bell"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium">New notification</p>
                                        <p class="text-xs text-indigo-500">Just now</p>
                                    </div>
                                </div>
                            </a>
                            <div class="px-4 py-2 bg-indigo-50">
                                <a href="#" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">View all
                                    notifications</a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile dropdown -->
                    <div class="relative">
                        <button type="button" class="flex items-center space-x-2 focus:outline-none"
                            id="user-menu-button">
                            <img class="w-8 h-8 rounded-full transition-transform duration-200 hover:scale-105"
                                src="https://www.iconpacks.net/icons/2/free-user-icon-3296-thumb.png" alt="User avatar">
                        </button>
                        <!-- Profile dropdown menu -->
                        <div class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10"
                            id="user-menu">
                            <a href="#"
                                class="block px-4 py-2 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors duration-150">Profile</a>
                            <a href="#"
                                class="block px-4 py-2 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors duration-150">Settings</a>
                            <button id="signOutBtn"
                                class=" w-full text-start block px-4 py-2 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors duration-150">
                                Sign out
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main content area -->
            <main class="flex-1 overflow-y-auto p-0 md:p-4 pb-16 md:pb-4">
                @yield('content')
            </main>

            <!-- Mobile bottom navigation -->
            <div class="md:hidden bottom-nav bg-white border-t border-indigo-200 shadow-lg">
                <div class="flex justify-around items-center h-16">
                    <a href="/dashboard" class="flex flex-col items-center justify-center text-indigo-600 p-2">
                        <i class="fas fa-eye text-lg"></i>
                        <span class="text-xs mt-1">View</span>
                    </a>
                    <a href="/uploading" class="flex flex-col items-center justify-center text-indigo-600 p-2">
                        <i class="fas fa-upload text-lg"></i>
                        <span class="text-xs mt-1">Upload</span>
                    </a>

                    <a href="#" class="flex flex-col items-center justify-center text-indigo-600 p-2">
                        <i class="fas fa-search text-lg"></i>
                        <span class="text-xs mt-1">Search</span>
                    </a>
                    <a href="#" class="flex flex-col items-center justify-center text-indigo-600 p-2"
                        id="mobile-profile-button">
                        <i class="fas fa-user text-lg"></i>
                        <span class="text-xs mt-1">Profile</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Sign Out Button -->
    <button id="signOutBtn"
        class="block px-4 py-2 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors duration-150">
        Sign out
    </button>

    <!-- Modal -->
    <div id="signOutModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-xl shadow-lg w-96 mx-4 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Confirm Sign Out</h2>
            <p class="text-gray-600 mb-6">Are you sure you want to sign out?</p>

            <div class="flex justify-end gap-3">
                <button id="cancelBtn"
                    class="px-4 py-2 rounded-xl bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors">
                    Cancel
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 text-white hover:bg-red-700 transition-colors">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('signOutModal');
        const btn = document.getElementById('signOutBtn');
        const cancelBtn = document.getElementById('cancelBtn');

        // Open modal
        btn.addEventListener('click', () => {
            modal.classList.remove('hidden');
        });

        // Close modal
        cancelBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        // Close modal on clicking outside the modal content
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });
    </script>

    @livewireScripts



    <script>

        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function () {
            // Remove preload class to enable transitions
            document.body.classList.remove('preload');

            // Initialize UI components
            initMobileSidebar();
            initDropdowns();
        });

        // Mobile sidebar functionality
        function initMobileSidebar() {
            const openSidebar = document.getElementById('open-sidebar');
            const closeSidebar = document.getElementById('close-sidebar');
            const mobileSidebar = document.getElementById('mobile-sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const sidebarContent = document.getElementById('sidebar-content');

            let isSidebarOpen = false;
            let isAnimating = false;

            function openMobileSidebar() {
                if (isSidebarOpen || isAnimating) return;

                isAnimating = true;
                mobileSidebar.classList.remove('hidden');

                // Force reflow to ensure animation plays
                void mobileSidebar.offsetWidth;

                sidebarOverlay.classList.add('opacity-100');
                sidebarOverlay.classList.remove('opacity-0');
                sidebarContent.classList.add('translate-x-0');
                sidebarContent.classList.remove('-translate-x-full');

                setTimeout(() => {
                    isSidebarOpen = true;
                    isAnimating = false;
                }, 300);
            }

            function closeMobileSidebar() {
                if (!isSidebarOpen || isAnimating) return;

                isAnimating = true;
                sidebarOverlay.classList.add('opacity-0');
                sidebarOverlay.classList.remove('opacity-100');
                sidebarContent.classList.add('-translate-x-full');
                sidebarContent.classList.remove('translate-x-0');

                setTimeout(() => {
                    mobileSidebar.classList.add('hidden');
                    isSidebarOpen = false;
                    isAnimating = false;
                }, 300);
            }

            // Debounced click handlers
            openSidebar.addEventListener('click', debounce(openMobileSidebar, 300));
            closeSidebar.addEventListener('click', debounce(closeMobileSidebar, 300));
            sidebarOverlay.addEventListener('click', debounce(closeMobileSidebar, 300));

            // Close on escape key
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && isSidebarOpen) {
                    closeMobileSidebar();
                }
            });
        }

        // Header dropdown functionality (notifications, profile)
        function initDropdowns() {
            const notificationButton = document.getElementById('notification-button');
            const notificationMenu = document.getElementById('notification-menu');
            const userMenuButton = document.getElementById('user-menu-button');
            const userMenu = document.getElementById('user-menu');
            const mobileProfileButton = document.getElementById('mobile-profile-button');

            let activeDropdown = null;

            function toggleDropdown(dropdown, button) {
                // If clicking the same button, toggle the dropdown
                if (activeDropdown === dropdown) {
                    hideDropdown(dropdown);
                    activeDropdown = null;
                }
                // If another dropdown is open, close it first then open new one
                else if (activeDropdown) {
                    hideDropdown(activeDropdown);
                    activeDropdown = dropdown;
                    showDropdown(dropdown);
                }
                // No dropdowns open, just open this one
                else {
                    activeDropdown = dropdown;
                    showDropdown(dropdown);
                }
            }

            function showDropdown(dropdown) {
                dropdown.classList.remove('hidden');
                dropdown.classList.add('animate-fade-in');

                // Remove animation class after animation completes
                setTimeout(() => {
                    dropdown.classList.remove('animate-fade-in');
                }, 200);
            }

            function hideDropdown(dropdown) {
                dropdown.classList.add('animate-fade-out');

                // Hide after animation completes
                setTimeout(() => {
                    dropdown.classList.remove('animate-fade-out');
                    dropdown.classList.add('hidden');
                }, 200);
            }

            // Add event listeners with debouncing
            notificationButton.addEventListener('click', debounce(() => {
                toggleDropdown(notificationMenu, notificationButton);
            }, 100));

            userMenuButton.addEventListener('click', debounce(() => {
                toggleDropdown(userMenu, userMenuButton);
            }, 100));

            // Mobile profile button
            mobileProfileButton.addEventListener('click', debounce(() => {
                toggleDropdown(userMenu, mobileProfileButton);
            }, 100));

            // Close dropdowns when clicking outside
            document.addEventListener('click', function (event) {
                if (!activeDropdown) return;

                const isClickInside =
                    (notificationButton.contains(event.target)) ||
                    (userMenuButton.contains(event.target)) ||
                    (mobileProfileButton.contains(event.target)) ||
                    (activeDropdown.contains(event.target));

                if (!isClickInside) {
                    hideDropdown(activeDropdown);
                    activeDropdown = null;
                }
            });

            // Close on escape key
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && activeDropdown) {
                    hideDropdown(activeDropdown);
                    activeDropdown = null;
                }
            });
        }

        // Utility function to debounce clicks
        function debounce(func, wait) {
            let timeout;
            return function () {
                const context = this;
                const args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    func.apply(context, args);
                }, wait);
            };
        }
    </script>


</body>

</html>