@extends('admin.layouts.admin')

@section('page_title', 'About Company')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Tentang Perusahaan</h2>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
    {{ session('success') }}
</div>
@endif


<!-- =============================== -->
<!-- FORM ABOUT (GAMBAR + DESKRIPSI) -->
<!-- =============================== -->
<form action="{{ route('admin.company.about.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 mb-10">
    @csrf

    <div class="mb-4">
        <label class="font-medium text-gray-700">Gambar</label>
        <input type="file" name="image" class="w-full mt-1">
        
        <img
            src="{{ $about && $about->image ? asset('assets/upload/about/' . $about->image) : asset('assets/upload/about/default.jpg') }}"
            class="mt-3 w-64 rounded shadow">
    </div>

    <div class="mb-4">
        <label class="font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" rows="5"
            class="w-full border rounded px-3 py-2 mt-1">{{ $about->description ?? '' }}</textarea>
    </div>

    <button class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded">
        Simpan Perubahan
    </button>
</form>



<!-- =============================== -->
<!--   ABOUT ITEMS (LIST & ACTION)   -->
<!-- =============================== -->
<div class="flex justify-between items-center mb-4">
    <h3 class="text-xl font-semibold">Daftar Keunggulan</h3>

    <button onclick="openCreateForm()" class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded shadow">
        Tambah Item
    </button>
</div>

<div class="overflow-x-auto bg-white shadow rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">#</th>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Deskripsi</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($about->items ?? [] as $item)
            <tr>
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $item->title }}</td>
                <td class="p-3">{{ $item->desc }}</td>

                <td class="p-3 text-right space-x-2">
                    <!-- Edit -->
                    <button onclick="openEditForm({{ $item }})"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                        Edit
                    </button>

                    <!-- Delete -->
                    <form action="{{ route('admin.company.aboutitems.delete', $item->id) }}"
                        method="POST" class="inline-block"
                        onsubmit="return confirm('Hapus item ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>



<!-- ================================================= -->
<!-- MODAL FORM (CREATE & EDIT DALAM SATU POPUP)      -->
<!-- ================================================= -->
<div id="itemForm" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <button onclick="closeForm()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">&times;</button>

        <h3 class="text-lg font-semibold mb-4" id="formTitle">Tambah Item</h3>

        <form id="formItem" action="{{ route('admin.company.aboutitems.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Title</label>
                <input type="text" name="title" id="itemTitle" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea name="desc" id="itemDesc" class="w-full border px-3 py-2 rounded" rows="4"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeForm()" class="px-4 py-2 rounded border hover:bg-gray-100">Batal</button>
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>


<script>
    function openCreateForm() {
        document.getElementById('itemForm').classList.remove('hidden');

        document.getElementById('formTitle').innerText = 'Tambah Item';
        document.getElementById('formItem').action = "{{ route('admin.company.aboutitems.store') }}";
        document.getElementById('formMethod').value = 'POST';

        document.getElementById('itemTitle').value = '';
        document.getElementById('itemDesc').value = '';
    }

    function openEditForm(item) {
        document.getElementById('itemForm').classList.remove('hidden');

        document.getElementById('formTitle').innerText = 'Edit Item';
        document.getElementById('formItem').action = `/admin/company/about/items/update/${item.id}`;
        document.getElementById('formMethod').value = 'POST';

        document.getElementById('itemTitle').value = item.title;
        document.getElementById('itemDesc').value = item.desc;
    }

    function closeForm() {
        document.getElementById('itemForm').classList.add('hidden');
    }
</script>

@endsection
