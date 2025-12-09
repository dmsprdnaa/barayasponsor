@extends('admin.layouts.admin')

@section('page_title', 'Manage Sliders')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Company Sliders</h2>
    <!-- Button Tambah Slider -->
    <button onclick="openForm()" class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded shadow">
        <i class="fa-solid fa-plus"></i> Tambah Slider
    </button>
</div>

<!-- Success Message -->
@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<!-- Sliders Table -->
<div class="overflow-x-auto bg-white shadow rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtitle</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($sliders as $slider)
            <tr>
                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">
                    <img src="{{ asset('assets/upload/sliders/'.$slider->image) }}" alt="slider" class="w-32 h-16 object-cover rounded">
                </td>
                <td class="px-6 py-4">{{ $slider->title }}</td>
                <td class="px-6 py-4">{{ $slider->subtitle }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    <button onclick="editForm({{ $slider }})" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                        <i class="fa-solid fa-pen"></i>
                    </button>

                    <form action="{{ route('admin.company.slider.delete', $slider->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus slider ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal / Form Tambah & Edit -->
<div id="sliderForm" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <button onclick="closeForm()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">&times;</button>
        <h3 class="text-lg font-semibold mb-4" id="formTitle">Tambah Slider</h3>

        <form id="formSlider" action="{{ route('admin.company.slider.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Title</label>
                <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Subtitle</label>
                <input type="text" name="subtitle" id="subtitle" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Gambar</label>
                <input type="file" name="image" id="image" class="w-full">
                <img id="previewImage" src="" class="mt-2 w-32 h-16 object-cover rounded hidden">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeForm()" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">Batal</button>
                <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded" id="submitBtn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openForm() {
        document.getElementById('sliderForm').classList.remove('hidden');
        document.getElementById('formTitle').innerText = 'Tambah Slider';
        document.getElementById('formSlider').action = "{{ route('admin.company.slider.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('title').value = '';
        document.getElementById('subtitle').value = '';
        document.getElementById('image').required = true;
        document.getElementById('previewImage').classList.add('hidden');
    }

    function closeForm() {
        document.getElementById('sliderForm').classList.add('hidden');
    }

    function editForm(slider) {
        openForm();
        document.getElementById('formTitle').innerText = 'Edit Slider';
        document.getElementById('formSlider').action = `/admin/company/slider/update/${slider.id}`;
        document.getElementById('formMethod').value = 'POST'; // route update pakai POST sesuai web.php
        document.getElementById('title').value = slider.title;
        document.getElementById('subtitle').value = slider.subtitle;
        if (slider.image) {
            let preview = document.getElementById('previewImage');
            preview.src = `/assets/upload/sliders/${slider.image}`;
            preview.classList.remove('hidden');
        }
        document.getElementById('image').required = false;
    }
</script>

@endsection
