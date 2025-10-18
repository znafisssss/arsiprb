@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="mb-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-800">Edit Arsip</h1>
        <p class="text-gray-600 mt-2">Perbarui informasi arsip kegiatan</p>
      </div>
      <a href="{{ route('admin.archives.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition duration-150">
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

  <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-blue-100">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
      <h2 class="text-xl font-semibold text-white">Form Edit Arsip</h2>
    </div>

    <form action="{{ route('admin.archives.update', $archive->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Judul Arsip <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title" value="{{ old('title', $archive->title) }}" required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
            <select name="category_id" 
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
              <option value="">-- Pilih Kategori --</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $archive->category_id) == $cat->id ? 'selected' : '' }}>
                  {{ $cat->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Event Terkait</label>
            <select name="event_id" 
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
              <option value="">-- Pilih Event --</option>
              @foreach($events as $e)
                <option value="{{ $e->id }}" {{ old('event_id', $archive->event_id) == $e->id ? 'selected' : '' }}>
                  {{ $e->title }}
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kegiatan</label>
            <input type="date" name="date" value="{{ old('date', $archive->date ? $archive->date->format('Y-m-d') : '') }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $archive->location) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
          </div>
        </div>

        <div class="space-y-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Penyelenggara</label>
            <input type="text" name="organizer" value="{{ old('organizer', $archive->organizer) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pemateri</label>
            <input type="text" name="presenter_name" value="{{ old('presenter_name', $archive->presenter_name) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
            <textarea name="description" rows="4"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">{{ old('description', $archive->description) }}</textarea>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Link Video Embed</label>
            <input type="url" name="video_embed" value="{{ old('video_embed', $archive->video_embed) }}"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150"
              placeholder="https://www.youtube.com/embed/...">
            <p class="text-sm text-gray-500 mt-1">Format: https://www.youtube.com/embed/VIDEO_ID</p>
          </div>
        </div>
      </div>

      <div class="mt-6 pt-6 border-t border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">File Upload</h3>

        <div class="space-y-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Material PDF
            </label>
            @if($archive->material)
              <div class="mb-3 p-3 bg-blue-50 rounded-lg flex items-center justify-between">
                <div class="flex items-center">
                  <svg class="w-6 h-6 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                  </svg>
                  <span class="text-sm text-gray-700">{{ basename($archive->material) }}</span>
                </div>
                <a href="{{ Storage::url($archive->material) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Lihat PDF</a>
              </div>
            @endif
            <input type="file" name="material" accept=".pdf"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
            <p class="text-sm text-gray-500 mt-1">Format: PDF (Maksimal 10MB). Biarkan kosong jika tidak ingin mengubah.</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Dokumentasi Foto
            </label>
            @if($archive->documentation && is_array($archive->documentation))
              <div class="mb-3 grid grid-cols-3 gap-3">
                @foreach($archive->documentation as $doc)
                  <div class="relative group">
                    <img src="{{ Storage::url($doc) }}" alt="Dokumentasi" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-200 rounded-lg">
                      <a href="{{ Storage::url($doc) }}" target="_blank" class="text-white text-sm font-semibold">Lihat</a>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
            <input type="file" name="documentation[]" accept="image/*" multiple
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG (Maksimal 5MB per file, bisa multiple). Biarkan kosong jika tidak ingin menambah foto baru.</p>
          </div>
        </div>
      </div>

      <div class="mt-8 flex items-center justify-between">
        <a href="{{ route('admin.archives.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold transition duration-150">
          Batal
        </a>
        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg font-semibold transition duration-150 shadow-lg">
          <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          Update Arsip
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
