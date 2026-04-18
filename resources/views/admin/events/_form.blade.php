<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @isset($organizers)
    <div>
        <label for="organizer_id" class="block text-sm font-medium text-slate-300">Organizer</label>
        <select name="organizer_id" id="organizer_id" required
            class="ef-input-dark mt-1 block">
            <option value="">Select Organizer</option>
            @foreach($organizers as $organizer)
                <option value="{{ $organizer->id }}" {{ (string) old('organizer_id', $event->organizer_id ?? '') === (string) $organizer->id ? 'selected' : '' }}>
                    {{ $organizer->name }} ({{ $organizer->email }})
                </option>
            @endforeach
        </select>
        @error('organizer_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    @endisset

    <div>
        <label for="title" class="block text-sm font-medium text-slate-300">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $event->title ?? '') }}" required
            class="ef-input-dark mt-1 block">
        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="location" class="block text-sm font-medium text-slate-300">Location</label>
        <input type="text" name="location" id="location" value="{{ old('location', $event->location ?? '') }}" required
            class="ef-input-dark mt-1 block">
        @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-300">Description</label>
        <textarea name="description" id="description" rows="4" required
            class="ef-input-dark mt-1 block">{{ old('description', $event->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="start_date" class="block text-sm font-medium text-slate-300">Start Date</label>
        <input type="datetime-local" name="start_date" id="start_date" value="{{ old('start_date', isset($event) ? $event->start_date->format('Y-m-d\TH:i') : '') }}" required
            class="ef-input-dark mt-1 block">
        @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="end_date" class="block text-sm font-medium text-slate-300">End Date</label>
        <input type="datetime-local" name="end_date" id="end_date" value="{{ old('end_date', isset($event) ? $event->end_date->format('Y-m-d\TH:i') : '') }}" required
            class="ef-input-dark mt-1 block">
        @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="max_capacity" class="block text-sm font-medium text-slate-300">Maximum Capacity</label>
        <input type="number" name="max_capacity" id="max_capacity" min="1" value="{{ old('max_capacity', $event->max_capacity ?? '') }}" required
            class="ef-input-dark mt-1 block">
        @error('max_capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
        <select name="status" id="status" required
            class="ef-input-dark mt-1 block">
            <option value="draft" {{ old('status', $event->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $event->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
            @isset($event)
            <option value="cancelled" {{ old('status', $event->status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            @endisset
        </select>
        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="event_category_id" class="block text-sm font-medium text-slate-300">Category</label>
        <select name="event_category_id" id="event_category_id"
            class="ef-input-dark mt-1 block">
            <option value="">Select Category</option>
            @foreach(\App\Models\EventCategory::all() as $category)
                <option value="{{ $category->id }}" {{ old('event_category_id', $event->event_category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('event_category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cover_image" class="block text-sm font-medium text-slate-300">Cover Image</label>
        <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp"
            class="ef-file-input mt-1">
        @error('cover_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        @if(isset($event) && $event->cover_image)
            <img src="{{ Storage::disk('public')->url($event->cover_image) }}" class="mt-2 h-20 w-auto">
        @endif
    </div>
</div>
