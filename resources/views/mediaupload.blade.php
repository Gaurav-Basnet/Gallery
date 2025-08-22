@extends('dashboard')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assests/css/progress.css">

    <div class="max-w-4xl mx-auto">
        <div class="card rounded-2xl p-6 md:p-8 mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Media Upload</h1>
            <p class="text-gray-600 mb-6">Upload images and videos to your media library</p>

            <div class="mb-8">
                <div class="file-preview relative bg-gray-50 rounded-xl p-8 text-center mb-4">
                    <i class="fas fa-cloud-upload-alt text-4xl text-indigo-400 mb-3"></i>
                    <p class="font-medium text-gray-700">Drag & drop files here or click to browse</p>
                    <p class="text-sm text-gray-500 mt-1">Supports JPG, PNG, and MP4 files (Max 100MB each)</p>
                    <input type="file" id="fileInput" class="file-input" multiple accept="image/jpeg,image/png,video/mp4">
                </div>

                <div class="flex space-x-4">
                    <button id="cancelBtn"
                        class="hidden cancel-btn py-3 px-4 rounded-xl text-gray-700 font-semibold shadow-md flex items-center justify-center border border-gray-300">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </button>
                    <button id="uploadBtn"
                        class="upload-btn py-3 px-4 rounded-xl text-white font-semibold shadow-md flex items-center justify-center">
                        <i class="fas fa-upload mr-2"></i> Upload Files
                    </button>
                </div>
            </div>
            <div class="hidden mb-8" id="progressContainer">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">Upload Progress</span>
                    <span id="progressPercent" class="text-sm font-medium text-gray-700"></span>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div id="progressBar"
                        class="progress-bar bg-gradient-to-r from-blue-500 to-purple-600 h-2.5 rounded-full"
                        style="width: 0%"></div>
                </div>

                <div id="progressMsg" class="mt-3 text-sm flex items-center"></div>
            </div>
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">Selected Media</h2>
                <div id="selectionPreview" class="preview-grid">
                    <div class="empty-state">
                        <i class="fas fa-images"></i>
                        <p>No media selected</p>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Duplicate Files Modal -->
    <div class="duplicate-modal" id="duplicateModal">
        <div class="duplicate-content">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Duplicate Files Detected</h2>
            <p class="text-gray-600 mb-4">The following files already exist in your media library and will be skipped:</p>
            <div id="duplicateList" class="mb-6"></div>
            <div class="flex justify-end space-x-3">
                <button id="modalCancelBtn"
                    class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-100 transition">Cancel
                    Upload</button>
                <button id="modalContinueBtn"
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">Continue
                    Anyway</button>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div class="notification" id="notification">
        <i class="fas fa-info-circle mr-2"></i>
        <span class="notification-message"></span>
    </div>

    <script>


        // Global variables
        let files = [];
        let duplicateFiles = [];
        let formData;

        // DOM elements
        const fileInput = document.getElementById('fileInput');
        const cancelBtn = document.getElementById('cancelBtn');
        const uploadBtn = document.getElementById('uploadBtn');
        const selectionPreview = document.getElementById('selectionPreview');
        const progressContainer = document.getElementById('progressContainer');
        const progressBar = document.getElementById('progressBar');
        const progressPercent = document.getElementById('progressPercent');
        const progressMsg = document.getElementById('progressMsg');
        const duplicateModal = document.getElementById('duplicateModal');
        const duplicateList = document.getElementById('duplicateList');
        const modalCancelBtn = document.getElementById('modalCancelBtn');
        const modalContinueBtn = document.getElementById('modalContinueBtn');
        const notification = document.getElementById('notification');

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function () {
            // Event listeners
            fileInput.addEventListener('change', handleFileSelection);
            cancelBtn.addEventListener('click', resetFileSelection);
            uploadBtn.addEventListener('click', initiateUpload);
            modalCancelBtn.addEventListener('click', () => {
                duplicateModal.classList.remove('active');

                // Remove duplicate files from the selection
                files = files.filter(file => !duplicateFiles.includes(file.name));

                // Update the file preview
                updateFilePreview();

                // Clear the duplicate files array
                duplicateFiles = [];

                progressContainer.classList.add('hidden');

                showNotification("Duplicate files removed from selection.", "info");
            });
            modalContinueBtn.addEventListener('click', proceedWithUpload);

            // Drag and drop functionality
            setupDragAndDrop();
        });

        // Handle file selection
        function handleFileSelection(e) {
            const newFiles = Array.from(e.target.files);
            if (newFiles.length === 0) return;

            // Validate file types and sizes
            const validFiles = newFiles.filter(file => {
                const validTypes = ['image/jpeg', 'image/png', 'video/mp4'];
                const maxSize = 5 * 1024 * 1024 * 1024; // 100MB

                if (!validTypes.includes(file.type)) {
                    showNotification(`File ${file.name} is not a supported format.`, "error");
                    return false;
                }

                if (file.size > maxSize) {
                    showNotification(`File ${file.name} exceeds the 5GB size limit.`, "error");
                    return false;
                }

                return true;
            });

            // Add new files to existing selection
            files = [...files, ...validFiles];
            updateFilePreview();
        }

        // Update file preview
        function updateFilePreview() {
            selectionPreview.innerHTML = '';

            if (files.length === 0) {
                selectionPreview.innerHTML = `
                                <div class="empty-state">
                                    <i class="fas fa-images"></i>
                                    <p>No media selected</p>
                                </div>
                            `;
                cancelBtn.classList.add('hidden');
                return;
            }

            cancelBtn.classList.remove('hidden');

            files.forEach((file, index) => {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';

                const reader = new FileReader();
                reader.onload = function (e) {
                    let thumbHTML = '';
                    if (file.type.startsWith('image/')) {
                        thumbHTML = `<img src="${e.target.result}" class="preview-thumb" alt="${file.name}">`;
                    } else if (file.type.startsWith('video/')) {
                        thumbHTML = `
                                        <div class="preview-thumb relative">
                                            <video class="w-full h-full object-cover rounded">
                                                <source src="${e.target.result}" type="${file.type}">
                                            </video>
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <i class="fas fa-play-circle text-white text-2xl"></i>
                                            </div>
                                        </div>`;
                    } else {
                        thumbHTML = `<div class="preview-thumb bg-gray-200 rounded flex items-center justify-center"><i class="fas fa-file text-2xl text-gray-500"></i></div>`;
                    }

                    const nameHTML = `<div class="preview-name">${file.name}</div>`;
                    const removeBtn = `<button class="remove-btn" data-index="${index}"><i class="fas fa-times"></i></button>`;

                    previewItem.innerHTML = thumbHTML + nameHTML + removeBtn;
                    selectionPreview.appendChild(previewItem);

                    // Add event listener to the remove button
                    const removeButton = previewItem.querySelector('.remove-btn');
                    removeButton.addEventListener('click', function (e) {
                        e.stopPropagation();
                        const index = parseInt(this.getAttribute('data-index'));
                        removeFile(index);
                    });
                };

                reader.readAsDataURL(file);
            });
        }

        // Remove file from selection
        function removeFile(index) {
            files.splice(index, 1);
            updateFilePreview();
            showNotification("File removed from selection.", "info");
        }

        // Reset file selection
        function resetFileSelection() {
            files = [];
            fileInput.value = '';
            updateFilePreview();
            progressContainer.classList.add('hidden');
            showNotification("Upload canceled", "info");
        }

        // Setup drag and drop
        function setupDragAndDrop() {
            const filePreview = document.querySelector('.file-preview');

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                filePreview.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                filePreview.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                filePreview.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                filePreview.classList.add('bg-indigo-50');
                filePreview.classList.add('border-indigo-400');
            }

            function unhighlight() {
                filePreview.classList.remove('bg-indigo-50');
                filePreview.classList.remove('border-indigo-400');
            }

            filePreview.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const droppedFiles = dt.files;

                if (droppedFiles.length > 0) {
                    const validFiles = Array.from(droppedFiles).filter(file => {
                        const validTypes = ['image/jpeg', 'image/png', 'video/mp4'];
                        const maxSize = 100 * 1024 * 1024; // 100MB

                        if (!validTypes.includes(file.type)) {
                            showNotification(`File ${file.name} is not a supported format.`, "error");
                            return false;
                        }

                        if (file.size > maxSize) {
                            showNotification(`File ${file.name} exceeds the 100MB size limit.`, "error");
                            return false;
                        }

                        return true;
                    });

                    files = [...files, ...validFiles];
                    updateFilePreview();
                }
            }
        }

        // Initiate upload process
        function initiateUpload() {
            if (files.length === 0) {
                showNotification("Please select at least one file!", "error");
                return;
            }

            // Check for duplicates via AJAX
            checkForDuplicates();
        }

        // Check for duplicate files via AJAX
        function checkForDuplicates() {
            const btn = document.getElementById('uploadBtn');
            btn.disabled = true;
            btn.style.opacity = '0.5'; // makes it look disabled
            btn.style.cursor = 'not-allowed';
   
            progressContainer.classList.remove('hidden');
            progressBar.style.width = '0%';
            progressPercent.textContent = '0%';
            progressMsg.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-500 mr-2"></i> Checking for duplicates...';

            // Create FormData with file information
            const checkData = new FormData();
            files.forEach(file => {
                checkData.append('names[]', file.name);
                checkData.append('sizes[]', file.size);
            });

            // Send AJAX request to check for duplicates
            fetch("{{ route('media.check-duplicates') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: checkData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.duplicates && data.duplicates.length > 0) {
                        duplicateFiles = data.duplicates;
                        showDuplicateModal();
                    } else {
                        startUpload();
                    }
                })
                .catch(error => {
                    console.error('Error checking duplicates:', error);
                    startUpload(); // Continue with upload if check fails
                });
        }

        // Show duplicate modal
        function showDuplicateModal() {
            duplicateList.innerHTML = '';

            duplicateFiles.forEach(file => {
                const duplicateItem = document.createElement('div');
                duplicateItem.className = 'duplicate-item';
                duplicateItem.innerHTML = `
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>${file}</span>
                            `;
                duplicateList.appendChild(duplicateItem);
            });

            duplicateModal.classList.add('active');
        }

        // Proceed with upload despite duplicates
        function proceedWithUpload() {
            duplicateModal.classList.remove('active');
            startUpload();
        }

        // Start the upload process
        function startUpload() {
            selectionPreview.style.display = 'none';

        
            progressContainer.classList.remove('hidden');
            progressBar.style.width = '0%';
            progressPercent.textContent = '0%';
            progressMsg.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-500 mr-2"></i> Preparing upload...';

            formData = new FormData();
            for (let i = 0; i < files.length; i++) {
                // Skip files that are marked as duplicates
                if (duplicateFiles.includes(files[i].name)) continue;
                formData.append('files[]', files[i]);
            }

            // Create and send AJAX request
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "{{ route('media.upload') }}", true);
            xhr.setRequestHeader("X-CSRF-TOKEN", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            xhr.upload.addEventListener("progress", function (e) {
                if (e.lengthComputable) {
                    let percent = Math.round((e.loaded / e.total) * 100);
                    progressBar.style.width = percent + "%";
                    progressPercent.textContent = percent + '%';

                    if (percent < 100) {
                        progressMsg.innerHTML = `<i class="fas fa-spinner fa-spin text-blue-500 mr-2"></i> Uploading... ${percent}%`;
                    }
                }
            });

            xhr.onload = function () {
                let responseText = xhr.responseText;
                let data = null;

                try {
                    data = JSON.parse(responseText); // try parsing as JSON
                } catch (e) {
                    // If parsing fails, handle as plain text/HTML
                    handleUploadError("Server did not return JSON. Response: " + responseText);
                    console.log(responseText);
                    return;
                }

                if (xhr.status === 200) {
                    if (data.success) {
                        handleUploadSuccess(data);
                    } else {
                        handleUploadError(data.message || "Upload failed");
                    }
                } else if (xhr.status === 400) {
                    handleUploadError(data.message || "Duplicate files found");
                } else {
                    handleUploadError("Upload failed. Please try again.");
                }
            };


            xhr.onerror = function () {
                handleUploadError("An error occurred during upload.");
            };

            xhr.send(formData);
        }

        // Handle upload success
        function handleUploadSuccess(data) {
            progressBar.style.width = '100%';
            progressPercent.textContent = '100%';
            progressMsg.innerHTML = '<div class="success-checkmark"></div> Upload completed successfully!';

            if (duplicateFiles.length > 0) {
                showNotification(`Upload complete. ${data.uploaded ? data.uploaded.length : 0} files uploaded, ${duplicateFiles.length} duplicates skipped.`, "success");
            } else {
                showNotification("All files uploaded successfully!", "success");
            }

            // Reset after a delay
            setTimeout(() => {
                resetFileSelection();
                // Optionally refresh the page or update media gallery
                window.location.reload();
            }, 3000);
        }

        // Handle upload error
        function handleUploadError(message) {
            progressMsg.innerHTML = '<i class="fas fa-exclamation-circle text-red-500 mr-2"></i> Upload failed!';
            showNotification(message, "error");
        }

        // Show notification
        function showNotification(message, type) {
            const notificationIcon = notification.querySelector('i');
            const notificationMessage = notification.querySelector('.notification-message');

            notification.className = `notification ${type}`;

            // Set appropriate icon
            if (type === 'success') {
                notificationIcon.className = 'fas fa-check-circle mr-2';
            } else if (type === 'error') {
                notificationIcon.className = 'fas fa-exclamation-circle mr-2';
            } else if (type === 'warning') {
                notificationIcon.className = 'fas fa-exclamation-triangle mr-2';
            } else {
                notificationIcon.className = 'fas fa-info-circle mr-2';
            }

            notificationMessage.textContent = message;
            notification.classList.add('show');

            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.className = 'notification';
                }, 300);
            }, 5000);
        }

    </script>
@endsection