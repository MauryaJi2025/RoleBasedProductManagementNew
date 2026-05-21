<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create Product
            </h2>
            <a href="{{ route('products.index') }}"
               class="inline-block bg-gray-600 px-4 py-2 rounded-lg shadow">
                Back
            </a>
        </div>
    </x-slot>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf       
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter product name"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="4" placeholder="Enter product description"
                                  class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Price --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="Enter product price"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('price')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="category_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                  
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Image</label>   
                        <input type="file" id="imageInput" accept="image/*" class="w-full border-gray-300 rounded-lg shadow-sm">   
                        <input type="hidden" name="cropped_image" id="cropped_image">
                        <div class="mt-3">
                            <img id="croppedPreview" class="hidden w-48 h-auto rounded-lg shadow-md border border-gray-200" src="" alt="Cropped Preview">
                        </div>
                        @error('image')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <button type="submit" class="mt-3 bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg shadow">
                            Save Product
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div id="cropModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-60 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full shadow-2xl">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Crop Image</h3>    
            <div class="w-full max-h-[60vh] overflow-hidden mb-4 bg-gray-100 flex justify-center">
                <img id="imageToCrop" class="max-w-full block" src="">
            </div> 
            <div class="flex justify-end gap-3">
                <button type="button" id="cancelCrop" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <button type="button" id="cropButton" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg">
                    Crop & Save
                </button>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let cropper;
            const imageInput = document.getElementById('imageInput');
            const imageToCrop = document.getElementById('imageToCrop');
            const cropModal = document.getElementById('cropModal');
            const croppedPreview = document.getElementById('croppedPreview');
            const croppedImageInput = document.getElementById('cropped_image');
            imageInput.addEventListener('change', function(e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    const file = files[0];
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        imageToCrop.src = event.target.result;
                        cropModal.classList.remove('hidden'); 
                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new Cropper(imageToCrop, {
                            aspectRatio: 1, 
                            viewMode: 2,
                            autoCropArea: 1,
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });
            document.getElementById('cropButton').addEventListener('click', function() {
                const canvas = cropper.getCroppedCanvas({
                    width: 800,
                    height: 800,
                }); 
                const base64Image = canvas.toDataURL('image/jpeg', 0.9);
                croppedImageInput.value = base64Image;
                croppedPreview.src = base64Image;
                croppedPreview.classList.remove('hidden');
                cropModal.classList.add('hidden');
                cropper.destroy();
            });
            document.getElementById('cancelCrop').addEventListener('click', function() {
                cropModal.classList.add('hidden');
                imageInput.value = '';
                if (cropper) {
                    cropper.destroy();
                }
            });
        });
    </script>
</x-app-layout>