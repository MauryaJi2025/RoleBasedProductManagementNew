<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Product
            </h2>
            <a href="{{ route('products.index') }}"
                class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow">
                Back
            </a>
        </div>
    </x-slot>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Product Name
                        </label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                            placeholder="Enter product name"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" rows="4" placeholder="Enter product description"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Price
                        </label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                            placeholder="Enter product price"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('price')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Category
                        </label>
                        <select name="category_id"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' :
                                '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Current/Preview Image
                        </label>

                        <img id="image_preview" src="{{ asset('storage/' . $product->image) }}"
                            class="object-cover rounded border" style="width:80px !important; height:80px !important;">
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Update Product Image
                        </label>
                        <input type="hidden" name="cropped_image" id="cropped_image">
                        <input type="file" id="image_input" name="image" accept="image/*"
                            class="w-full border-gray-300 rounded-lg shadow-sm">
                        @error('image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <button type="submit" class="mt-3 bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg shadow">
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cropper Modal -->
    <div id="cropper_modal"
        class="fixed inset-0 bg-gray-900 bg-opacity-75 hidden flex justify-center items-center z-50 p-4">
        <div class="bg-white rounded-lg w-full max-w-2xl overflow-hidden shadow-xl">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Crop Image</h3>
                <button type="button" id="close_modal_btn"
                    class="text-gray-500 hover:text-gray-700 font-bold text-xl">&times;</button>
            </div>

            <!-- Image container -->
            <div class="p-4 flex justify-center bg-gray-100" style="max-height: 60vh;">
                <img id="image_to_crop" style="max-width: 100%; max-height: 50vh; display: block;">
            </div>

            <div class="p-4 border-t flex justify-end space-x-3">
                <button type="button" id="cancel_crop"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">Cancel</button>
                <button type="button" id="crop_button"
                    class="px-4 py-2 bg-blue-600 rounded-lg hover:bg-blue-700 transition">Crop & Apply</button>
            </div>
        </div>
    </div>

    <!-- Cropper.js Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let cropper = null;
            const imageInput = document.getElementById('image_input');
            const cropperModal = document.getElementById('cropper_modal');
            const imageToCrop = document.getElementById('image_to_crop');
            const cancelCropBtn = document.getElementById('cancel_crop');
            const closeModalBtn = document.getElementById('close_modal_btn');
            const cropBtn = document.getElementById('crop_button');
            const croppedImageInput = document.getElementById('cropped_image');
            const imagePreview = document.getElementById('image_preview');

            // Listen for file selection
            imageInput.addEventListener('change', function (e) {
                const files = e.target.files;
                
                const done = function (url) {
                    imageInput.value = ''; // Clear file input so it doesn't upload standard file too
                    imageToCrop.src = url;
                    cropperModal.classList.remove('hidden');
                    
                    if (cropper) {
                        cropper.destroy();
                    }
                    
                    // Initialize Cropper
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: 1, // Change this to 16/9, 4/3, or NaN for free crop
                        viewMode: 2,
                        background: false,
                    });
                };
                
                let reader;
                let file;
                
                if (files && files.length > 0) {
                    file = files[0];
                    if (URL) {
                        done(URL.createObjectURL(file));
                    } else if (FileReader) {
                        reader = new FileReader();
                        reader.onload = function (e) {
                            done(reader.result);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });

            // Close modal functions
            const closeAndDestroy = () => {
                cropperModal.classList.add('hidden');
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            };

            cancelCropBtn.addEventListener('click', closeAndDestroy);
            closeModalBtn.addEventListener('click', closeAndDestroy);

            // Execute crop
            cropBtn.addEventListener('click', function () {
                if (cropper) {
                    // Get cropped canvas
                    const canvas = cropper.getCroppedCanvas({
                        width: 600, // adjust max width
                        height: 600, // adjust max height
                    });
                    
                    // Convert canvas to Base64 String
                    const base64Data = canvas.toDataURL('image/png');
                    
                    // Put Base64 string into hidden input
                    croppedImageInput.value = base64Data;
                    
                    // Update preview thumbnail visually
                    imagePreview.src = base64Data; 
                    
                    // Close Modal
                    closeAndDestroy();
                }
            });
        });
    </script>
</x-app-layout>