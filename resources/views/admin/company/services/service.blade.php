@extends('admin.layouts.admin')

@section('title', 'Kelola Services')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">Kelola Services</h1>

    <!-- BUTTON TAMBAH -->
    <button
        onclick="openCreateModal()"
        class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">
        + Tambah Service
    </button>

    <!-- TABEL LIST -->
    <div class="mt-6 bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Image</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Deskripsi</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($services as $s)
                <tr class="border-t">
                    <td class="p-3">
                        <img
                            src="{{ $s->image 
        ? asset('assets/upload/services/'.$s->image) 
        : 'https://via.placeholder.com/150' }}"
                            class="h-16 rounded">

                    </td>

                    <td class="p-3 font-semibold">{{ $s->title }}</td>
                    <td class="p-3 text-gray-700">{{ $s->desc }}</td>

                    <td class="p-3 flex gap-2">

                        <button
                            onclick='openEditModal(@json($s))'
                            class="px-3 py-1 bg-blue-600 text-white rounded">
                            Edit
                        </button>

                        <!-- FIX DELETE ROUTE -->
                        <form action="{{ route('admin.company.services.destroy', $s->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin hapus data?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-6 text-gray-500">
                        Belum ada layanan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<!-- MODAL CREATE -->
<div id="createModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center">
    <div class="bg-white w-[450px] p-6 rounded-xl shadow-lg">

        <h2 class="text-lg font-bold mb-4">Tambah Service</h2>

        <!-- FIX STORE ROUTE -->
        <form action="{{ route('admin.company.services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="block mb-2">Judul</label>
            <input name="title" class="input">

            <label class="block mt-3 mb-2">Deskripsi</label>
            <textarea name="desc" class="input"></textarea>

            <label class="block mt-3 mb-2">Gambar</label>
            <input type="file" name="image" class="input">

            <div class="mt-5 flex justify-end gap-3">
                <button type="button" onclick="closeCreateModal()" class="px-3 py-2 bg-gray-300 rounded">Batal</button>
                <button class="px-3 py-2 bg-teal-600 text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>


<!-- MODAL EDIT -->
<div id="editModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center">
    <div class="bg-white w-[450px] p-6 rounded-xl shadow-lg">

        <h2 class="text-lg font-bold mb-4">Edit Service</h2>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label class="block mb-2">Judul</label>
            <input id="editTitle" name="title" class="input">

            <label class="block mt-3 mb-2">Deskripsi</label>
            <textarea id="editDesc" name="desc" class="input"></textarea>

            <label class="block mt-3 mb-2">Gambar Baru</label>
            <input type="file" name="image" class="input">

            <div class="mt-3">
                <p class="text-sm text-gray-600 mb-1">Preview Gambar Lama:</p>
                <img id="editImagePreview" class="h-20 rounded border">
            </div>

            <div class="mt-5 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-3 py-2 bg-gray-300 rounded">Batal</button>
                <button class="px-3 py-2 bg-blue-600 text-white rounded">Update</button>
            </div>
        </form>
    </div>
</div>


<style>
    .input {
        width: 100%;
        border: 1px solid #d1d5db;
        padding: 8px;
        border-radius: 8px;
    }
</style>

<script>
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden')
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden')
    }

    function openEditModal(service) {
        document.getElementById('editModal').classList.remove('hidden')

        document.getElementById('editTitle').value = service.title
        document.getElementById('editDesc').value = service.desc
        document.getElementById('editImagePreview').src =
            service.image ?
            `/assets/upload/services/${service.image}` :
            "https://via.placeholder.com/150"

        // FIX UPDATE ROUTE
        document.getElementById('editForm').action =
            `/admin/company/services/update/${service.id}`
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden')
    }
</script>

@endsection