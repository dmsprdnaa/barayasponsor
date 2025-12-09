@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Social Icon Section</h1>

{{-- ALERT --}}
@if (session('success'))
<div class="p-3 mb-4 bg-green-100 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-xl font-semibold mb-4">Manage Social Icons</h2>

    {{-- ===== FORM TAMBAH ===== --}}
    <form action="{{ route('admin.company.socialicon.store') }}" method="POST" class="mb-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label>Platform</label>
                <input type="text" name="platform" class="w-full border p-2 rounded" placeholder="facebook, instagram...">
            </div>

            <div>
                <label>Icon Class (FontAwesome)</label>
                <input type="text" name="icon_class" class="w-full border p-2 rounded" placeholder="fa-brands fa-facebook-f">
            </div>

            <div>
                <label>URL</label>
                <input type="text" name="url" class="w-full border p-2 rounded" placeholder="https://...">
            </div>

        </div>

        <button class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">
            Tambah Social Icon
        </button>
    </form>


    {{-- ===== TABEL LIST SOCIAL ICON ===== --}}
    <table class="w-full border mt-4">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border">Platform</th>
                <th class="p-3 border">Icon</th>
                <th class="p-3 border">URL</th>
                <th class="p-3 border w-40">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($socials as $s)
            <tr class="border-b">

                {{-- PLATFORM --}}
                <td class="p-3 border">{{ $s->platform }}</td>

                {{-- ICON --}}
                <td class="p-3 border">
                    <i class="{{ $s->icon_class }} text-xl text-teal-600"></i>
                    <br>
                    <small class="text-gray-500">{{ $s->icon_class }}</small>
                </td>

                {{-- URL --}}
                <td class="p-3 border">{{ $s->url }}</td>

                <td class="p-3 border text-center">

                    {{-- TOMBOL EDIT (MODAL) --}}
                    <button
                        onclick="document.getElementById('editModal-{{ $s->id }}').showModal()"
                        class="px-3 py-1 bg-yellow-500 text-white rounded">
                        Edit
                    </button>

                    {{-- TOMBOL DELETE --}}
                    <form action="{{ route('admin.company.socialicon.delete', $s->id) }}"
                        method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus social icon ini?')"
                            class="px-3 py-1 bg-red-600 text-white rounded">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>


            {{-- ===== MODAL EDIT ===== --}}
            <dialog id="editModal-{{ $s->id }}" class="p-6 rounded-lg w-96">

                <h3 class="text-lg font-semibold mb-4">Edit Social Icon</h3>

                <form action="{{ route('admin.company.socialicon.update', $s->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- ini penting -->

                    <div class="mb-3">
                        <label>Platform</label>
                        <input type="text" name="platform" value="{{ $s->platform }}" class="w-full border p-2 rounded">
                    </div>

                    <div class="mb-3">
                        <label>Icon Class</label>
                        <input type="text" name="icon_class" value="{{ $s->icon_class }}" class="w-full border p-2 rounded">
                    </div>

                    <div class="mb-3">
                        <label>URL</label>
                        <input type="text" name="url" value="{{ $s->url }}" class="w-full border p-2 rounded">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 bg-gray-300 rounded">
                            Batal
                        </button>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded">
                            Simpan
                        </button>
                    </div>
                </form>


            </dialog>

            @endforeach
        </tbody>
    </table>

</div>
@endsection