@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Contact Section</h1>

{{-- ALERT --}}
@if (session('success'))
    <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-semibold mb-4">Update Contact Information</h2>

    {{-- ROUTE SUDAH DIPERBARUI --}}
    <form action="{{ route('admin.company.contact.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- LEFT SIDE --}}
            <div>
                <div class="mb-3">
                    <label>Company Name</label>
                    <input type="text" name="company_name" 
                        value="{{ $contact->company_name }}" 
                        class="w-full border p-2 rounded">
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="w-full border p-2 rounded" rows="4">{{ $contact->address }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ $contact->phone }}" class="w-full border p-2 rounded">
                </div>

                <div class="mb-3">
                    <label>Whatsapp</label>
                    <input type="text" name="whatsapp" value="{{ $contact->whatsapp }}" class="w-full border p-2 rounded">
                </div>

                <div class="mb-3">
                    <label>Email 1</label>
                    <input type="email" name="email1" value="{{ $contact->email1 }}" class="w-full border p-2 rounded">
                </div>

                <div class="mb-3">
                    <label>Email 2 (opsional)</label>
                    <input type="email" name="email2" value="{{ $contact->email2 }}" class="w-full border p-2 rounded">
                </div>
            </div>

            {{-- RIGHT SIDE (NEWS) --}}
            <div>
                <h3 class="text-lg font-semibold mb-2">Latest News</h3>

                <div class="mb-3">
                    <label>News Title</label>
                    <input type="text" name="news_title" 
                        value="{{ $contact->news_title }}" 
                        class="w-full border p-2 rounded">
                </div>

                <div class="mb-3">
                    <label>News Link</label>
                    <input type="text" name="news_link" 
                        value="{{ $contact->news_link }}" 
                        class="w-full border p-2 rounded">
                </div>

                <div class="mb-3">
                    <label>News Image (JPG/PNG/WEBP)</label>
                    <input type="file" name="news_image" class="w-full border p-2 rounded">
                </div>

                {{-- IMAGE PREVIEW --}}
                @if ($contact->news_image)
                    <div class="mb-3">
                        <p class="font-semibold mb-2">Current Image:</p>
                        <img src="{{ asset('assets/upload/news/' . $contact->news_image) }}" 
                             class="w-32 rounded shadow">
                    </div>
                @endif
            </div>

        </div>

        <button class="mt-4 bg-blue-600 text-white px-5 py-2 rounded">
            Simpan Perubahan
        </button>
    </form>
</div>

@endsection
