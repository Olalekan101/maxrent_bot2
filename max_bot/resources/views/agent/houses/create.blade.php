@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Post a New House</h1>
        <p class="text-gray-600 mt-2">Fill in the details to list your property</p>
    </div>

    <div class="bg-white shadow rounded-lg">
        <form action="{{ route('agent.houses.store') }}" method="POST" class="p-6 space-y-6" enctype="multipart/form-data">
            @csrf
            
            <!-- Basic Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- <div>
                        <label for="agent_id" class="block text-sm font-medium text-gray-700">Agent ID</label>
                        <input type="text" id="agent_id" name="agent_id" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('agent_id') border-red-500 @enderror"
                               value="{{ old('agent_id') }}" placeholder="e.g., 0220">
                        @error('agent_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div> --}}

                    <div>
                        <label for="property_type" class="block text-sm font-medium text-gray-700">Property Type</label>
                        <select id="property_type" name="property_type" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('property_type') border-red-500 @enderror">
                            <option value="">Select Property Type</option>
                            <option value="1_bedroom" {{ old('property_type') == '1_bedroom' ? 'selected' : '' }}>1 Bedroom</option>
                            <option value="2_bedroom" {{ old('property_type') == '2_bedroom' ? 'selected' : '' }}>2 Bedroom</option>
                            <option value="self_con" {{ old('property_type') == 'self_con' ? 'selected' : '' }}>Self Con</option>
                            <option value="single_room" {{ old('property_type') == 'single_room' ? 'selected' : '' }}>Single Room</option>
                            <option value="shop" {{ old('property_type') == 'shop' ? 'selected' : '' }}>Shop</option>
                            <option value="office" {{ old('property_type') == 'office' ? 'selected' : '' }}>Office</option>
                        </select>
                        @error('property_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="4" required
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror"
                              placeholder="Describe the property features, amenities, etc.">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Pricing Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Pricing Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label for="agent_fee" class="block text-sm font-medium text-gray-700">Agent Fee (₦)</label>
                        <input type="number" id="agent_fee" name="agent_fee" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('agent_fee') border-red-500 @enderror"
                               value="{{ old('agent_fee') }}" placeholder="10000">
                        @error('agent_fee')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="caution_fee" class="block text-sm font-medium text-gray-700">Caution Fee (₦)</label>
                        <input type="number" id="caution_fee" name="caution_fee" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('caution_fee') border-red-500 @enderror"
                               value="{{ old('caution_fee') }}" placeholder="50000">
                        @error('caution_fee')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rent" class="block text-sm font-medium text-gray-700">Rent (₦)</label>
                        <input type="number" id="rent" name="rent" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('rent') border-red-500 @enderror"
                               value="{{ old('rent') }}" placeholder="150000">
                        @error('rent')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="agreement_fee" class="block text-sm font-medium text-gray-700">Agreement Fee (₦)</label>
                        <input type="number" id="agreement_fee" name="agreement_fee" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('agreement_fee') border-red-500 @enderror"
                               value="{{ old('agreement_fee') }}" placeholder="40000">
                        @error('agreement_fee')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="upfront" class="block text-sm font-medium text-gray-700">Upfront Payment</label>
                        <select id="upfront" name="upfront" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('upfront') border-red-500 @enderror">
                            <option value="">Select Payment Period</option>
                            <option value="1 Year" {{ old('upfront') == '1 Year' ? 'selected' : '' }}>1 Year</option>
                            <option value="2 Years" {{ old('upfront') == '2 Years' ? 'selected' : '' }}>2 Years</option>
                            {{-- <option value="6 Months" {{ old('upfront') == '6 Months' ? 'selected' : '' }}>6 Months</option>
                            <option value="Monthly" {{ old('upfront') == 'Monthly' ? 'selected' : '' }}>Monthly</option> --}}
                        </select>
                        @error('upfront')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600">
                        <strong>Total Amount:</strong> 
                        <span id="total_amount" class="text-lg font-semibold text-indigo-600">₦0</span>
                    </p>
                </div>
            </div>

            <!-- Location Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Location Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                        <select id="state" name="state" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('state') border-red-500 @enderror">
                            <option value="">Select State</option>
                            @foreach($states as $stateName => $lgas)
                                <option value="{{ $stateName }}" 
                                        {{ old('state') == $stateName ? 'selected' : '' }}
                                        {{ empty($lgas) ? 'disabled' : '' }}>
                                    {{ $stateName }} {{ empty($lgas) ? '(Not Available)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('state')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lga" class="block text-sm font-medium text-gray-700">LGA</label>
                        <select id="lga" name="lga" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('lga') border-red-500 @enderror">
                            <option value="">Select LGA</option>
                        </select>
                        @error('lga')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="area" class="block text-sm font-medium text-gray-700">Area</label>
                        <select id="area" name="area" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('area') border-red-500 @enderror">
                            <option value="">Select Area</option>
                        </select>
                        @error('area')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images</h3>
                <p class="text-sm text-gray-600 mb-4">Upload at least 3 images of your property (JPG, PNG, GIF - Max 2MB each)</p>
                
                <div class="mb-4">
                    <label for="images" class="block text-sm font-medium text-gray-700">Select Images</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/*" required
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('images') border-red-500 @enderror">
                    @error('images')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @if($errors->has('images.*'))
                        @foreach($errors->get('images.*') as $messages)
                            @foreach($messages as $message)
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endforeach
                        @endforeach
                    @endif
                </div>

                <div id="image-counter" class="text-sm text-gray-600 mb-2">
                    No images selected
                </div>

                <div id="image-preview" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4 hidden"></div>
            </div>

            <!-- Contact Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
                <div>
                    <label for="contact" class="block text-sm font-medium text-gray-700">Contact Number</label>
                    <input type="tel" id="contact" name="contact" required
                           class="mt-1 block w-full md:w-1/2 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('contact') border-red-500 @enderror"
                           value="{{ old('contact', auth('agent')->user()->whatsapp_number) }}" placeholder="08146339697">
                    @error('contact')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-gray-200">
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('agent.dashboard') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Post House
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate total amount
    function calculateTotal() {
        const agentFee = parseFloat(document.getElementById('agent_fee').value) || 0;
        const cautionFee = parseFloat(document.getElementById('caution_fee').value) || 0;
        const rent = parseFloat(document.getElementById('rent').value) || 0;
        const agreementFee = parseFloat(document.getElementById('agreement_fee').value) || 0;
        
        const total = agentFee + cautionFee + rent + agreementFee;
        document.getElementById('total_amount').textContent = '₦' + total.toLocaleString();
    }

    // Add event listeners for price calculation
    ['agent_fee', 'caution_fee', 'rent', 'agreement_fee'].forEach(id => {
        document.getElementById(id).addEventListener('input', calculateTotal);
    });

    // State/LGA/Area cascading dropdowns
    const stateSelect = document.getElementById('state');
    const lgaSelect = document.getElementById('lga');
    const areaSelect = document.getElementById('area');

    const statesData = @json($states);

    stateSelect.addEventListener('change', function() {
        const selectedState = this.value;
        lgaSelect.innerHTML = '<option value="">Select LGA</option>';
        areaSelect.innerHTML = '<option value="">Select Area</option>';

        if (selectedState && statesData[selectedState]) {
            Object.keys(statesData[selectedState]).forEach(lga => {
                const option = document.createElement('option');
                option.value = lga;
                option.textContent = lga;
                lgaSelect.appendChild(option);
            });
        }
    });

    lgaSelect.addEventListener('change', function() {
        const selectedState = stateSelect.value;
        const selectedLga = this.value;
        areaSelect.innerHTML = '<option value="">Select Area</option>';

        if (selectedState && selectedLga && statesData[selectedState][selectedLga]) {
            statesData[selectedState][selectedLga].forEach(area => {
                const option = document.createElement('option');
                option.value = area;
                option.textContent = area;
                areaSelect.appendChild(option);
            });
        }
    });

    // Image preview functionality
    const imageInput = document.getElementById('images');
    const imagePreview = document.getElementById('image-preview');
    const imageCounter = document.getElementById('image-counter');

    imageInput.addEventListener('change', function(e) {
        const files = e.target.files;
        imagePreview.innerHTML = '';
        
        const fileCount = files.length;
        
        if (fileCount === 0) {
            imageCounter.textContent = 'No images selected';
            imageCounter.className = 'text-sm text-gray-600 mb-2';
            imagePreview.classList.add('hidden');
            return;
        }

        // Update counter with validation
        if (fileCount < 3) {
            imageCounter.textContent = `${fileCount} image${fileCount > 1 ? 's' : ''} selected (minimum 3 required)`;
            imageCounter.className = 'text-sm text-red-600 mb-2';
        } else {
            imageCounter.textContent = `${fileCount} image${fileCount > 1 ? 's' : ''} selected`;
            imageCounter.className = 'text-sm text-green-600 mb-2';
        }

        if (fileCount > 0) {
            imagePreview.classList.remove('hidden');
            
            Array.from(files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'relative';
                        previewDiv.innerHTML = `
                            <img src="${e.target.result}" alt="Preview ${index + 1}" 
                                 class="w-full h-32 object-cover rounded-lg border border-gray-300">
                            <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white text-xs p-1 rounded-b-lg text-center">
                                Image ${index + 1}
                            </div>
                            <div class="absolute top-2 right-2 bg-white rounded-full p-1 shadow-sm">
                                <span class="text-xs text-gray-600">${(file.size / 1024 / 1024).toFixed(1)}MB</span>
                            </div>
                        `;
                        imagePreview.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    // Initialize total calculation
    calculateTotal();
});
</script>
@endsection