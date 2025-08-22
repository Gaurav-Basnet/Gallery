@if($medias->count() > 0)
    @foreach($medias as $media)
        @php
            $extension = strtolower(pathinfo($media->path, PATHINFO_EXTENSION));
            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            $isVideo = $extension == 'mp4';
        @endphp

        <div
            class="media-card  bg-gradient-to-br from-white to-blue-50 border border-blue-100  overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <!-- Media Preview Only -->
            <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 aspect-square">
                @if($isImage)
                    <img src="{{ asset('storage/' . $media->path) }}" alt="{{ $media->name }}"
                        class="w-full h-full object-cover transition-transform duration-300 hover:scale-105 cursor-pointer"
                        onclick="openLightbox('{{ asset('storage/' . $media->path) }}', '{{ $media->name }}', '{{ $extension }}', '{{ $media->created_at->format('M j, Y h:i') }}', '{{ $media->size ? round($media->size / (1024 * 1024), 1) . 'MB' : 'N/A' }}', {{ $loop->index }}, {{ $media->id }})">
                @elseif($isVideo)
                    <video class="w-full h-full object-cover" poster="data:image/gif,AAAA">
                        <source src="{{ asset('storage/' . $media->path) }}" type="video/mp4">
                    </video>
                    <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-20 cursor-pointer"
                        onclick="openLightbox('{{ asset('storage/' . $media->path) }}', '{{ $media->name }}', '{{ $extension }}', '{{ $media->created_at->format('M j, Y h:i') }}', '{{ $media->size ? round($media->size / (1024 * 1024), 1) . 'MB' : 'N/A' }}', {{ $loop->index }}, {{ $media->id }})">
                        <div
                            class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </div>
                    </div>
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 p-6 cursor-pointer"
                        onclick="openLightbox('{{ asset('storage/' . $media->path) }}', '{{ $media->name }}', '{{ $extension }}', '{{ $media->created_at->format('M j, Y h:i') }}', '{{ $media->size ? round($media->size / (1024 * 1024), 1) . 'MB' : 'N/A' }}', {{ $loop->index }}, {{ $media->id }})">
                        <div
                            class="w-16 h-16 bg-gradient-to-r from-gray-400 to-gray-600 rounded-2xl flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-600 uppercase">{{ $extension }}</span>
                    </div>
                @endif
            </div>
        </div>
    @endforeach

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="fixed inset-0 bg-black z-50 hidden flex items-center justify-center p-0 md:p-4">
        <div class="relative max-w-6xl w-full h-full flex flex-col items-center justify-center">

            <!-- Close button -->
            <button onclick="closeLightbox()"
                class="absolute top-2 right-2 md:top-4 md:right-6 text-white text-2xl md:text-3xl z-50 bg-black bg-opacity-50 rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center hover:bg-opacity-75 transition-all hover:scale-110 duration-300 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </button>

            <!-- Prev/Next arrows -->
            <button onclick="navigateLightbox(-1)"
                class="absolute top-[250px] md:top-[200px] left-2 md:left-10 text-white text-xl md:text-2xl z-50 bg-black bg-opacity-50 rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center hover:bg-opacity-75 transition-all hover:scale-110 duration-300 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button onclick="navigateLightbox(1)"
                class="absolute top-[250px] md:top-[200px] right-2 md:right-10 text-white text-xl md:text-2xl z-50 bg-black bg-opacity-50 rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center hover:bg-opacity-75 transition-all hover:scale-110 duration-300 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Media Content -->
            <div class="flex flex-col items-center justify-center w-full">

                <!-- Fixed Container for Image/Video -->
                <div
                    class="flex items-center justify-center bg-black rounded-lg overflow-hidden w-[90vw] md:w-[80vw] h-[60vh] md:h-[70vh] max-w-5xl">
                    <img id="lightboxImage" src="" alt="" class="max-w-full max-h-full object-contain hidden">
                    <video id="lightboxVideo" controls class="max-w-full max-h-full object-contain hidden">
                        <source src="" type="video/mp4">
                    </video>
                </div>

                <!-- Media Info and Action Buttons -->
                <div class="w-full max-w-md md:max-w-2xl mt-2 md:mt-6 bg-black bg-opacity-50 rounded-xl p-3 md:p-5">

                    <!-- File type badge and title -->
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span id="lightboxBadge"
                            class="px-2 md:px-3 py-1 md:py-1.5 rounded-full text-[10px] md:text-xs font-medium"></span>
                        <h3 id="lightboxTitle"
                            class="text-base md:text-xl font-semibold text-white truncate max-w-[150px] md:max-w-xs"></h3>
                    </div>

                    <!-- File details -->
                    <div class="flex justify-between items-center text-xs md:text-sm text-gray-300 mb-3 md:mb-5">
                        <span class="flex items-center">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-1.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span id="lightboxDate"></span>
                        </span>
                        <span class="flex items-center">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-1.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"></path>
                            </svg>
                            <span id="lightboxSize"></span>
                        </span>
                        <span id="lightboxCounter"
                            class="bg-black bg-opacity-40 px-2 md:px-3 py-0.5 md:py-1 rounded-lg"></span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-center items-center gap-3 md:gap-4">
                        <!-- Edit -->
                        <button id="lightboxEditBtn" title="Edit"
                            class="p-2 md:p-3 text-yellow-400 bg-black bg-opacity-40 rounded-xl hover:bg-yellow-500 hover:text-white transition-all duration-300 flex items-center justify-center hover:scale-110">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </button>

                        <!-- Delete -->
                        <button id="lightboxDeleteBtn" title="Delete"
                            class="p-2 md:p-3 text-red-400 bg-black bg-opacity-40 rounded-xl hover:bg-red-500 hover:text-white transition-all duration-300 flex items-center justify-center hover:scale-110">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>

                        <!-- Download -->
                        <a id="lightboxDownloadBtn" download title="Download"
                            class="p-2 md:p-3 text-blue-400 bg-black bg-opacity-40 rounded-xl hover:bg-blue-500 hover:text-white transition-all duration-300 flex items-center justify-center hover:scale-110">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Delete Confirmation Modal -->
    <div id="deleteModal"
        class="fixed inset-0 bg-gradient-to-br from-gray-900/70 via-red-900/50 to-purple-900/70 hidden flex items-center justify-center z-50 backdrop-blur-sm transition-opacity duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative transform transition-all duration-300 mx-4 border border-white/20">
            <!-- Icon -->
            <div class="flex justify-center mb-4">
                <div class="bg-red-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                </div>
            </div>

            <!-- Title -->
            <h3 class="text-xl md:text-2xl font-bold text-center text-gray-800 mb-2">Delete File</h3>

            <!-- Message -->
            <p id="deleteFileName" class="text-gray-600 text-center mb-6"></p>

            <!-- Buttons -->
            <div class="flex justify-center space-x-4">
                <button onclick="closeDeleteModal()"
                    class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all duration-300 font-medium shadow-sm hover:shadow-md border border-gray-200 hover:-translate-y-0.5">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white hover:from-red-600 hover:to-red-700 transition-all duration-300 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center">
                        <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal"
        class="fixed inset-0 bg-gradient-to-br from-gray-900/70 via-blue-900/50 to-purple-900/70 flex items-center justify-center hidden z-50 backdrop-blur-sm transition-opacity duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative transform transition-all duration-300 mx-4 border border-white/20">
            <!-- Modal Header -->
            <div class="flex items-center mb-6 pb-4 border-b border-gray-100">
                <div class="bg-blue-50 p-3 rounded-xl mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Edit File Name</h2>
            </div>

            <!-- Form -->
            <form id="editForm" method="POST" class="space-y-6">
                @csrf
                <div class="relative">
                    <input type="text" name="name" id="editFileName"
                        class="w-full border-2 border-gray-200 rounded-xl py-4 px-5 pl-12 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-300 placeholder-gray-400"
                        placeholder="Enter new file name" required>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all duration-300 font-medium shadow-sm hover:shadow-md border border-gray-200 hover:-translate-y-0.5">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all duration-300 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Save Changes
                    </button>
                </div>
            </form>

            <!-- Close Icon -->
            <button onclick="closeEditModal()"
                class="absolute top-5 right-5 text-gray-400 hover:text-red-500 transition-all duration-300 text-xl font-bold p-1 rounded-full hover:bg-red-50 w-8 h-8 flex items-center justify-center">
                &times;
            </button>
        </div>
    </div>


@else
    <div class="w-full text-center py-16 px-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl ">
        <div
            class="w-full h-20 bg-gradient-to-r from-blue-200 to-indigo-200 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                </path>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">No media files found</h3>
        <p class="text-gray-500 max-w-md mx-auto">Try adjusting your search criteria or upload new files to get started.</p>
    </div>
@endif

<script>
    let currentMediaIndex = 0;
    let mediaItems = [];
    let currentMediaType = '';
    let lightboxAnimating = false;
    let currentMediaId = null;

    function openLightbox(src, title, extension, date, size, index = null, id = null) {
        currentMediaId = id;
        mediaItems = Array.from(document.querySelectorAll('[onclick*="openLightbox"]'));
        currentMediaIndex = (index !== null) ? index : mediaItems.findIndex(item => item.getAttribute('onclick').includes(src.split('/').pop()));

        // Determine media type
        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        currentMediaType = imageExtensions.includes(extension.toLowerCase()) ? 'image' :
            (extension.toLowerCase() === 'mp4' ? 'video' : 'other');

        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxVideo = document.getElementById('lightboxVideo');
        const lightboxModal = document.getElementById('lightboxModal');

        // Set up action buttons
        document.getElementById('lightboxEditBtn').setAttribute('onclick', `openEditModal(${id}, '${title.replace(/'/g, "\\'")}')`);
        document.getElementById('lightboxDeleteBtn').setAttribute('onclick', `openDeleteModal(${id}, '${title.replace(/'/g, "\\'")}')`);
        document.getElementById('lightboxDownloadBtn').setAttribute('href', src);
        document.getElementById('lightboxDownloadBtn').setAttribute('download', title);

        // Set file details
        document.getElementById('lightboxTitle').textContent = title;
        document.getElementById('lightboxDate').textContent = date;
        document.getElementById('lightboxSize').textContent = size;
        document.getElementById('lightboxCounter').textContent = `${currentMediaIndex + 1} / ${mediaItems.length}`;

        // Set file type badge
        const badge = document.getElementById('lightboxBadge');
        badge.textContent = extension.toUpperCase();

        if (currentMediaType === 'image') {
            badge.className = 'px-3 py-1.5 rounded-full text-xs font-medium bg-blue-500/90 text-white';
        } else if (currentMediaType === 'video') {
            badge.className = 'px-3 py-1.5 rounded-full text-xs font-medium bg-purple-500/90 text-white';
        } else {
            badge.className = 'px-3 py-1.5 rounded-full text-xs font-medium bg-gray-600/90 text-white';
        }

        lightboxModal.classList.remove('hidden');
        lightboxModal.style.opacity = '0';
        setTimeout(() => {
            lightboxModal.style.transition = 'opacity 0.3s ease';
            lightboxModal.style.opacity = '1';

            if (currentMediaType === 'image') {
                lightboxImage.src = src;
                lightboxImage.classList.remove('hidden');
                lightboxVideo.classList.add('hidden');
                lightboxVideo.pause();
            } else if (currentMediaType === 'video') {
                lightboxVideo.querySelector('source').src = src;
                lightboxVideo.load();
                lightboxVideo.classList.remove('hidden');
                lightboxImage.classList.add('hidden');
                lightboxVideo.play().catch(() => { });
            } else {
                // For other file types, we'll show a placeholder
                lightboxImage.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iIzMzMyIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkeT0iLjM1ZW0iIGZvbnQtc2l6ZT0iMTgiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZpbGw9IiNmZmYiPkZpbGUgVHlwZTwvdGV4dD48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZHk9IjEuNWVtIiBmb250LXNpemU9IjI0IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjZmZmIiBmb250LXdlaWdodD0iYm9sZCI+JyArIGV4dGVuc2lvbi50b1VwcGVyQ2FzZSgpICsgJzwvdGV4dD48L3N2Zz4=';
                lightboxImage.classList.remove('hidden');
                lightboxVideo.classList.add('hidden');
            }

            document.body.style.overflow = 'hidden';
            document.addEventListener('keydown', handleKeyboardNavigation);
        }, 10);
    }

    function closeLightbox() {
        const lightboxModal = document.getElementById('lightboxModal');
        const lightboxVideo = document.getElementById('lightboxVideo');

        lightboxVideo.pause();
        lightboxModal.style.transition = 'opacity 0.3s ease';
        lightboxModal.style.opacity = '0';
        setTimeout(() => {
            lightboxModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.removeEventListener('keydown', handleKeyboardNavigation);
        }, 300);
    }

    function navigateLightbox(direction) {
        if (lightboxAnimating || mediaItems.length === 0) return;
        lightboxAnimating = true;

        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxVideo = document.getElementById('lightboxVideo');
        const content = (currentMediaType === 'image' || currentMediaType === 'other') ? lightboxImage : lightboxVideo;

        content.style.transition = 'opacity 0.2s ease';
        content.style.opacity = '0';

        setTimeout(() => {
            currentMediaIndex = (currentMediaIndex + direction + mediaItems.length) % mediaItems.length;
            const nextMedia = mediaItems[currentMediaIndex];
            const match = nextMedia.getAttribute('onclick').match(/openLightbox\('([^']+)',\s*'([^']+)',\s*'([^']+)',\s*'([^']+)',\s*'([^']+)',\s*([^,)]+),\s*([^)]+)\)/);

            if (match) {
                const [, src, title, extension, date, size, index, id] = match;
                currentMediaId = id;

                // Determine media type
                const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                currentMediaType = imageExtensions.includes(extension.toLowerCase()) ? 'image' :
                    (extension.toLowerCase() === 'mp4' ? 'video' : 'other');

                // Update action buttons for the new media
                document.getElementById('lightboxEditBtn').setAttribute('onclick', `openEditModal(${id}, '${title.replace(/'/g, "\\'")}')`);
                document.getElementById('lightboxDeleteBtn').setAttribute('onclick', `openDeleteModal(${id}, '${title.replace(/'/g, "\\'")}')`);
                document.getElementById('lightboxDownloadBtn').setAttribute('href', src);
                document.getElementById('lightboxDownloadBtn').setAttribute('download', title);

                // Update file details
                document.getElementById('lightboxTitle').textContent = title;
                document.getElementById('lightboxDate').textContent = date;
                document.getElementById('lightboxSize').textContent = size;
                document.getElementById('lightboxCounter').textContent = `${currentMediaIndex + 1} / ${mediaItems.length}`;

                // Update file type badge
                const badge = document.getElementById('lightboxBadge');
                badge.textContent = extension.toUpperCase();

                if (currentMediaType === 'image') {
                    badge.className = 'px-3 py-1.5 rounded-full text-xs font-medium bg-blue-500/90 text-white';
                } else if (currentMediaType === 'video') {
                    badge.className = 'px-3 py-1.5 rounded-full text-xs font-medium bg-purple-500/90 text-white';
                } else {
                    badge.className = 'px-3 py-1.5 rounded-full text-xs font-medium bg-gray-600/90 text-white';
                }

                if (currentMediaType === 'image') {
                    lightboxImage.src = src;
                    lightboxImage.classList.remove('hidden');
                    lightboxVideo.classList.add('hidden');
                    lightboxVideo.pause();
                } else if (currentMediaType === 'video') {
                    lightboxVideo.querySelector('source').src = src;
                    lightboxVideo.load();
                    lightboxVideo.classList.remove('hidden');
                    lightboxImage.classList.add('hidden');
                    lightboxVideo.play().catch(() => { });
                } else {
                    // For other file types, show a placeholder
                    lightboxImage.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iIzMzMyIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkeT0iLjM1ZW0iIGZvbnQtc2l6ZT0iMTgiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZpbGw9IiNmZmYiPkZpbGUgVHlwZTwvdGV4dD48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZHk9IjEuNWVtIiBmb250LXNpemU9IjI0IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjZmZmIiBmb250LXdlaWdodD0iYm9sZCI+JyArIGV4dGVuc2lvbi50b1VwcGVyQ2FzZSgpICsgJzwvdGV4dD48L3N2Zz4=';
                    lightboxImage.classList.remove('hidden');
                    lightboxVideo.classList.add('hidden');
                }

                setTimeout(() => {
                    content.style.opacity = '1';
                    lightboxAnimating = false;
                }, 50);
            } else {
                lightboxAnimating = false;
            }
        }, 200);
    }

    function handleKeyboardNavigation(e) {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navigateLightbox(-1);
        if (e.key === 'ArrowRight') navigateLightbox(1);
    }

    document.getElementById('lightboxModal').addEventListener('click', function (e) {
        if (e.target === this) closeLightbox();
    });

    function openDeleteModal(id, name) {
        const form = document.getElementById('deleteForm');
        form.action = `/media/${id}`; // set form action dynamically
        document.getElementById('deleteFileName').textContent = `Are you sure you want to delete "${name}"?`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    function openEditModal(id, currentName) {
        const modal = document.getElementById('editModal');
        const input = document.getElementById('editFileName');
        const form = document.getElementById('editForm');

        input.value = currentName;
        form.action = `/media/update/${id}`;
        // This uses the route name and appends the file ID

        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>

<style>
    .media-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;

    }

    #lightboxModal {
        backdrop-filter: blur(10px);
        transition: opacity 0.3s ease;
        display: flex !important;
        opacity: 1;
    }

    #lightboxModal.hidden {
        display: none !important;
    }

    #lightboxImage,
    #lightboxVideo {
        transition: transform 0.3s ease, opacity 0.3s ease;
        opacity: 1;
    }

    #lightboxModal button {
        transition: all 0.2s ease;
        touch-action: manipulation;
    }

    #lightboxModal button:hover {
        transform: scale(1.1);
    }
</style>