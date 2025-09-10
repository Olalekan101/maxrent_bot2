@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ ucfirst(str_replace('_', ' ', $house->property_type)) }}</h1>
                <p class="text-gray-600 mt-2">{{ $house->state }}, {{ $house->lga }}, {{ $house->area }}</p>
            </div>
            <div class="flex space-x-2">
                @if($house->approved)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        Approved
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        Pending Approval
                    </span>
                @endif
                
                @if($house->available)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        Available
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                        Not Available
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Images -->
            {{-- @if(count($house->images) > 0)
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images ({{ count($house->images) }})</h3>
                        
                        <!-- Main Image -->
                        <div class="mb-4">
                            <img id="main-image" src="{{ asset('storage/' . $house->images[0]) }}" alt="Main Property Image" 
                                 class="w-full h-96 object-cover rounded-lg border border-gray-300">
                        </div>
                        
                        <!-- Thumbnail Grid -->
                        @if(count($house->images) > 1)
                            <div class="grid grid-cols-4 md:grid-cols-6 gap-2">
                                @foreach($house->images as $index => $image)
                                    <img src="{{ asset('storage/' . $image) }}" alt="Property Image {{ $index + 1 }}" 
                                         class="thumbnail w-full h-16 object-cover rounded cursor-pointer border-2 {{ $index === 0 ? 'border-indigo-500' : 'border-gray-300' }} hover:border-indigo-400 transition-colors"
                                         onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-white shadow rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images</h3>
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-500 mt-2">No images uploaded yet</p>
                        </div>
                    </div>
                </div>
            @endif --}}

            <!-- Images -->
@if(count($house->images) > 0)
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images ({{ count($house->images) }})</h3>
            
            <!-- Main Image -->
            <div class="mb-4">
                <img id="main-image" 
                     src="{{ $house->images[0] }}" 
                     alt="Main Property Image" 
                     class="w-full h-96 object-cover rounded-lg border border-gray-300"
                     onerror="this.src='{{ asset('images/no-image-placeholder.jpg') }}'; this.onerror=null;">
            </div>
            
            <!-- Thumbnail Grid -->
            @if(count($house->images) > 1)
                <div class="grid grid-cols-4 md:grid-cols-6 gap-2">
                    @foreach($house->images as $index => $image)
                        <img src="{{ $image }}" 
                             alt="Property Image {{ $index + 1 }}" 
                             class="thumbnail w-full h-16 object-cover rounded cursor-pointer border-2 {{ $index === 0 ? 'border-indigo-500' : 'border-gray-300' }} hover:border-indigo-400 transition-colors"
                             onclick="changeMainImage('{{ $image }}', this)"
                             onerror="this.src='{{ asset('images/no-image-placeholder.jpg') }}'; this.onerror=null;">
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@else
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images</h3>
            <div class="text-center py-8">
                <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500 mt-2">No images uploaded yet</p>
            </div>
        </div>
    </div>
@endif

            <!-- Description -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $house->description }}</p>
                </div>
            </div>

            <!-- Location Details -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Location Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">State</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->state }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">LGA</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->lga }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Area</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->area }}</dd>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Pricing -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Pricing Details</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Agent Fee</span>
                            <span class="text-sm font-medium text-gray-900">₦{{ $house->price['agent fee'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Caution Fee</span>
                            <span class="text-sm font-medium text-gray-900">₦{{ $house->price['cution fee'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Rent</span>
                            <span class="text-sm font-medium text-gray-900">₦{{ $house->price['rent'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Agreement Fee</span>
                            <span class="text-sm font-medium text-gray-900">₦{{ $house->price['agreement fee'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Payment Terms</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->price['upfront'] ?? 'N/A' }}</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between">
                                <span class="text-base font-medium text-gray-900">Total Amount</span>
                                <span class="text-lg font-bold text-indigo-600">₦{{ $house->price['total '] ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Details -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Property Details</h3>
                    <div class="space-y-3">
                        {{-- <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Agent ID</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->agent_id }}</span>
                        </div> --}}
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Property Type</span>
                            <span class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $house->property_type)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Contact</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->contact }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Posted Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Images</span>
                            <span class="text-sm font-medium text-gray-900">{{ count($house->images) }} uploaded</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('agent.houses.edit', $house) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit Property
                        </a>

                        <!-- Add this after the Edit Property button and before the Delete Property button -->
@if($house->approved)
    <form action="{{ route('agent.houses.toggle-availability', $house) }}" method="POST">
        @csrf
        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-{{ $house->available ? 'orange' : 'blue' }}-600 hover:bg-{{ $house->available ? 'orange' : 'blue' }}-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-{{ $house->available ? 'orange' : 'blue' }}-500">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                @if($house->available)
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                @else
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                @endif
            </svg>
            {{ $house->available ? 'Mark as Unavailable' : 'Mark as Available' }}
        </button>
    </form>
@else
    <div class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-gray-100 cursor-not-allowed">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.314 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
        </svg>
        Approval Required
    </div>
@endif
                        
                        <form action="{{ route('agent.houses.destroy', $house) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this property?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete Property
                            </button>
                        </form>
                        
                        <a href="{{ route('agent.dashboard') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function changeMainImage(imageSrc, thumbnailElement) {
    const mainImage = document.getElementById('main-image');
    
    // Remove active border from all thumbnails
    document.querySelectorAll('.thumbnail').forEach(thumb => {
        thumb.classList.remove('border-indigo-500');
        thumb.classList.add('border-gray-300');
    });
    
    // Add active border to clicked thumbnail
    thumbnailElement.classList.add('border-indigo-500');
    thumbnailElement.classList.remove('border-gray-300');
    
    // Change the main image
    mainImage.src = imageSrc;
}
</script>
@endsection