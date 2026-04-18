@extends('layouts.app')

@section('title', 'Create Event - Organizer')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-6">Create New Event</h2>
                <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('organizer.events._form')
                    <div class="mt-6">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                            Create Event
                        </button>
                        <a href="{{ route('organizer.events.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
