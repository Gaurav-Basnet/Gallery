@extends('dashboard')

@section('content')
    @if(session('success'))
        <div id="successMsg"
            class="fixed top-15 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg transform translate-x-32 opacity-0 transition-all duration-500 z-50">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div id="successMsg"
            class="fixed top-15 right-5 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg transform translate-x-32 opacity-0 transition-all duration-500 z-50">
            {{ session('error') }}
        </div>
    @endif

    <div class="container  px-0 py-0">
   <!-- Header Section -->
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-4 md:p-6 mb-2 border border-blue-100 shadow-sm">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 md:gap-6">
        <!-- Title & Counts -->
        <div class="flex-1">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                Media Gallery
            </h1>
            <p class="text-gray-600 mb-3 text-xs md:text-sm">Manage your digital assets in one place</p>

            <div class="flex flex-wrap gap-2 md:gap-3">
                <span class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 rounded-xl text-xs md:text-sm font-semibold bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-800 border border-blue-200 shadow-sm">
                    <div class="w-2.5 h-2.5 md:w-3 md:h-3 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full mr-2"></div>
                    {{ $totalImages }} Images
                </span>
                <span class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 rounded-xl text-xs md:text-sm font-semibold bg-gradient-to-r from-purple-50 to-violet-50 text-purple-800 border border-purple-200 shadow-sm">
                    <div class="w-2.5 h-2.5 md:w-3 md:h-3 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full mr-2"></div>
                    {{ $totalVideos }} Videos
                </span>
            </div>
        </div>

        <!-- Search & Filters -->
        <div class="flex flex-col gap-3 w-full md:w-2/3">
            <!-- Search always on top -->
            <div class="relative">
                <input type="text" id="searchBox" placeholder="Search media..."
                    class="w-full px-3 md:px-4 py-2 md:py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-300 transition-all bg-white/80 backdrop-blur-sm text-sm md:text-base"
                    value="{{ request('query') }}">
            </div>

            <!-- Filters row -->
            <div class="grid grid-cols-2 gap-3">
                <!-- Filter Box -->
                <div class="relative">
                    <select id="filterBox"
                        class="px-3 md:px-4 py-2 md:py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-300 transition-all bg-white/80 backdrop-blur-sm appearance-none pr-8 md:pr-10 w-full text-sm md:text-base">
                        <option value="">All Media</option>
                        <option value="image" {{ request('filter') == 'image' ? 'selected' : '' }}>Images</option>
                        <option value="video" {{ request('filter') == 'video' ? 'selected' : '' }}>Videos</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 md:pr-3 pointer-events-none">
                        <svg class="h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                <!-- Year Filter -->
                <div class="relative">
                    <select id="yearFilter"
                        class="px-3 md:px-4 py-2 md:py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-300 transition-all bg-white/80 backdrop-blur-sm appearance-none pl-8 md:pl-10 pr-8 md:pr-10 w-full text-sm md:text-base">
                        <option value="{{ request('year') }}">All Years</option>
                        @for ($year = date('Y'); $year >= 2020; $year--)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                    <div class="absolute inset-y-0 left-0 flex items-center pl-2 md:pl-3 pointer-events-none">
                        <svg class="h-4 w-4 md:h-5 md:w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 md:pr-3 pointer-events-none">
                        <svg class="h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    </div>
    <!-- Media Grid -->
    <div id="mediaGrid" class="grid grid-cols-4 sm:grid-cols-4 lg:grid-cols-6 xl:grid-cols-6 gap-0">

        @include('partials.media-cards', ['medias' => $medias])
    </div>
    <!-- Pagination -->

    <div id="paginationLinks" class="flex justify-end mt-3">
        {{ $medias->links() }}
    </div>



    <!-- Empty State (hidden by default) -->
    <div id="emptyState" class="hidden text-center py-12">
        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-700 mb-2">No media found</h3>
        <p class="text-gray-500">Try adjusting your search or filter to find what you're looking for.</p>
    </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const successMsg = document.getElementById('successMsg');
            if (successMsg) {
                // Slide in
                successMsg.classList.remove('translate-x-32', 'opacity-0');
                successMsg.classList.add('translate-x-0', 'opacity-100');

                // Auto-hide after 3 seconds
                setTimeout(() => {
                    successMsg.classList.add('translate-x-32', 'opacity-0');
                    successMsg.classList.remove('translate-x-0', 'opacity-100');
                }, 3000);
            }
        });

        function fetchMedia(url = null) {
            let query = document.getElementById('searchBox').value;
            let filter = document.getElementById('filterBox').value;
            let date = document.getElementById('yearFilter').value;



            // Build URL (keep pagination if provided)
            let fetchUrl = url ? url : "{{ route('media.index') }}";
            fetchUrl += (fetchUrl.includes('?') ? '&' : '?')
                + "query=" + encodeURIComponent(query)
                + "&filter=" + filter
                + "&year=" + date;

            // Show loading state
            document.getElementById('mediaGrid').innerHTML = '<div class="col-span-full py-12 flex justify-center"><div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-500"></div></div>';

            fetch(fetchUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('mediaGrid').innerHTML = data.html;
                    document.getElementById('paginationLinks').innerHTML = data.pagination;

                    // Show empty state if no results
                    if (data.html.trim() === '') {
                        document.getElementById('emptyState').classList.remove('hidden');
                    } else {
                        document.getElementById('emptyState').classList.add('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('mediaGrid').innerHTML = '<div class="col-span-full py-12 text-center text-red-500">Error loading media. Please try again.</div>';
                });
        }

        // Debounce function to limit API calls during typing
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Trigger search with debouncing
        const debouncedFetch = debounce(() => fetchMedia(), 300);

        // Event listeners
        document.getElementById('searchBox').addEventListener('keyup', debouncedFetch);
        document.getElementById('filterBox').addEventListener('change', () => fetchMedia());
        document.getElementById('yearFilter').addEventListener('change', () => fetchMedia());

        // Intercept pagination clicks
        document.addEventListener('click', function (e) {
            if (e.target.closest('#paginationLinks a')) {
                e.preventDefault();
                let url = e.target.closest('#paginationLinks a').getAttribute('href');
                fetchMedia(url);

                // Scroll to top of media grid
                document.getElementById('mediaGrid').scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
@endsection