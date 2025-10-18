@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="mb-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-800">Edit Event</h1>
        <p class="text-gray-600 mt-2">Perbarui informasi event</p>
      </div>
      <a href="{{ route('admin.events.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition duration-150">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 mb-6">
      <div class="flex items-start">
        <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div class="flex-1">
          <h3 class="text-red-800 font-semibold mb-2">Terdapat kesalahan:</h3>
          <ul class="list-disc list-inside text-red-700 space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  @endif

  <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-purple-100">
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
      <h2 class="text-xl font-semibold text-white">Form Edit Event</h2>
    </div>

    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Left Column -->
        <div class="space-y-6">
          <!-- Judul Event -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Judul Event <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title" value="{{ old('title', $event->title) }}" required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150"
              placeholder="Contoh: Workshop Digital Marketing">
          </div>

          <!-- Tanggal Mulai -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Tanggal Mulai <span class="text-red-500">*</span>
            </label>
            <input type="date" name="date_start" value="{{ old('date_start', $event->date_start) }}" required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150">
          </div>

          <!-- Tanggal Selesai -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai</label>
            <input type="date" name="date_end" value="{{ old('date_end', $event->date_end) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150">
          </div>

          <!-- Lokasi -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $event->location) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150"
              placeholder="Contoh: Aula Rumah BUMN">
          </div>

          <!-- Penyelenggara -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Penyelenggara</label>
            <input type="text" name="organizer" value="{{ old('organizer', $event->organizer) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150"
              placeholder="Contoh: Rumah BUMN Sidoarjo">
          </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
          <!-- Pemateri/Speaker -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Pemateri/Speaker</label>
            <input type="text" name="speaker" value="{{ old('speaker', $event->speaker) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150"
              placeholder="Contoh: Dr. Ahmad Fauzi">
          </div>

          <!-- Status -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Status <span class="text-red-500">*</span>
            </label>
            <select name="status" required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150">
              <option value="upcoming" {{ old('status', $event->status) == 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
              <option value="ongoing" {{ old('status', $event->status) == 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung</option>
              <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
              <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
          </div>

          <!-- Poster Event -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              <svg class="inline w-5 h-5 mr-1 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
              </svg>
              Poster Event
            </label>
            @if($event->poster)
              <div class="mb-3 p-3 bg-purple-50 rounded-lg">
                <img src="{{ Storage::url($event->poster) }}" alt="Poster" class="w-full h-48 object-cover rounded-lg border border-gray-200 mb-2">
                <p class="text-xs text-gray-600">Poster saat ini</p>
              </div>
            @endif
            <input type="file" name="poster" accept="image/*"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maksimal 2MB). Biarkan kosong jika tidak ingin mengubah.</p>
          </div>
        </div>
      </div>

      <!-- Deskripsi Full Width -->
      <div class="mt-6">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
        <textarea name="description" rows="5"
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150"
          placeholder="Jelaskan detail event...">{{ old('description', $event->description) }}</textarea>
      </div>

      <!-- Submit Buttons -->
      <div class="mt-8 flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
        <a href="{{ route('admin.events.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition duration-150">
          Batal
        </a>
        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-semibold rounded-lg shadow-lg transition duration-150">
          <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          Update Event
        </button>
      </div>
    </form>
  </div>
</div>
@endsection