@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Project Section</h1>

{{-- ALERT --}}
@if (session('success'))
    <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

{{-- FORM TAMBAH PROJECT --}}
<div class="bg-white p-5 rounded-lg shadow mb-6">
    <h2 class="text-xl font-semibold mb-3">Tambah Project</h2>

    <form action="{{ route('admin.company.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="font-semibold">Judul</label>
            <input type="text" name="title" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="font-semibold">Kategori</label>
            <input type="text" name="category" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="font-semibold">Gambar</label>
            <input type="file" name="image" class="w-full border p-2 rounded" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
    </form>
</div>

{{-- LIST PROJECT --}}
<div class="bg-white p-5 rounded-lg shadow">
    <h2 class="text-xl font-semibold mb-4">Daftar Project</h2>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">Gambar</th>
                <th class="p-2 border">Judul</th>
                <th class="p-2 border">Kategori</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($projects as $pr)
                <tr>
                    <td class="p-2 border">
                        <img src="{{ asset('assets/upload/projects/' . $pr->image) }}"
                             class="w-20 h-16 object-cover rounded">
                    </td>

                    <td class="p-2 border">{{ $pr->title }}</td>
                    <td class="p-2 border">{{ $pr->category }}</td>

                    <td class="p-2 border">

                        {{-- BUTTON EDIT --}}
                        <button onclick="document.getElementById('edit-{{ $pr->id }}').showModal()"
                                class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </button>

                        {{-- BUTTON DELETE --}}
                        <form action="{{ route('admin.company.projects.destroy', $pr->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 text-white px-3 py-1 rounded"
                                onclick="return confirm('Hapus project ini?')">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>

                {{-- MODAL EDIT --}}
                <dialog id="edit-{{ $pr->id }}" class="p-6 rounded-lg bg-white shadow-xl w-[400px]">
                    <h3 class="text-xl mb-3 font-semibold">Edit Project</h3>

                    <form action="{{ route('admin.company.projects.update', $pr->id) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="font-semibold">Judul</label>
                            <input type="text" name="title"
                                   value="{{ $pr->title }}"
                                   class="w-full border p-2 rounded" required>
                        </div>

                        <div class="mb-3">
                            <label class="font-semibold">Kategori</label>
                            <input type="text" name="category"
                                   value="{{ $pr->category }}"
                                   class="w-full border p-2 rounded" required>
                        </div>

                        <div class="mb-3">
                            <label class="font-semibold">Gambar Baru (optional)</label>
                            <input type="file" name="image" class="w-full border p-2 rounded">
                        </div>

                        <div class="mb-3">
                            <label class="font-semibold">Preview Gambar Lama</label>
                            <img src="{{ asset('assets/upload/projects/' . $pr->image) }}"
                                 class="w-24 h-20 object-cover rounded mt-2">
                        </div>

                        <div class="flex gap-3 mt-4">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                                Simpan
                            </button>

                            <button type="button"
                                    onclick="document.getElementById('edit-{{ $pr->id }}').close()"
                                    class="bg-gray-400 text-white px-4 py-2 rounded">
                                Batal
                            </button>
                        </div>
                    </form>
                </dialog>

            @endforeach
        </tbody>
    </table>
</div>

@endsection
