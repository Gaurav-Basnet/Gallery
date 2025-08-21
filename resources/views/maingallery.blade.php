@extends('dashboard')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-800">My Media Gallery</h1>
        <!-- Search Box -->
        <form action="#" method="GET" class="w-full md:w-1/3">
            <input type="text" name="query" placeholder="Search media..." 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   value="{{ request('query') }}">
        </form>
    </div>

    <!-- Media Grid -->
    @if($medias->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($medias as $media)
        <div class="border rounded-lg overflow-hidden shadow hover:shadow-lg transition duration-300">
            @if(in_array(pathinfo($media->path, PATHINFO_EXTENSION), ['jpg','jpeg','png','gif']))
            <img src="{{ asset('storage/' . $media->path) }}" alt="{{ $media->name }}" class="w-full h-48 object-cover">
            @elseif(pathinfo($media->path, PATHINFO_EXTENSION) == 'mp4')
            <video controls class="w-full h-48 object-cover">
                <source src="{{ asset('storage/' . $media->path) }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            @else
            <div class="p-4 text-center text-gray-600">
                <p>{{ $media->name }}</p>
                <p class="text-sm text-gray-400">File preview not available</p>
            </div>
            @endif
            <div class="p-3 bg-gray-50 text-center">
                <p class="text-gray-700 font-medium truncate">{{ $media->name }}</p>
                <span class="text-sm text-gray-500">{{ $media->created_at->diffForHumans() }}</span>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-500 text-center mt-10">No media found.</p>
    @endif
</div>
@endsection
