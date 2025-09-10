@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ ucfirst(str_replace('_', ' ', $house->property_type)) }}</h1>
                <p class="text-gray-600 mt-2">{{ $house->area }}, {{ $house->lga }}, {{ $house->state }}</p>
            </div>
            <div class="flex items-center space-x-3">
                @if($house->approved)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Approved
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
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
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($house->images as $image)
                                <img src="{{ asset('storage/' . $image) }}" alt="Property Image" class="w-full h-64 object-cover rounded-lg">
                            @endforeach
                        </div>
            </div>

            <!-- Property Details -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Property Details</h3>
                    <div class="space-y-3">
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
                            <span class="text-sm text-gray-500">Last Updated</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Location Details -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Location Details</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">State</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->state }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">LGA</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->lga }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Area</span>
                            <span class="text-sm font-medium text-gray-900">{{ $house->area }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Admin Actions</h3>
                    <div class="space-y-3">
                        @if(!$house->approved)
                            <form action="{{ route('admin.houses.approve', $house) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Approve House
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.houses.reject', $house) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this approved house?')">
                                @csrf
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Reject House
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('admin.agents.show', $house->agent) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            View Agent
                        </a>
                        
                        <a href="{{ route('admin.houses.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Houses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
                    </div>
                </div>
            @endif --}}


            <!-- Images -->
@if(count($house->images) > 0)
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Property Images</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($house->images as $image)
                    <img src="{{ $image }}" 
                         alt="Property Image" 
                         class="w-full h-64 object-cover rounded-lg"
                         onerror="this.src='{{ asset('images/no-image-placeholder.jpg') }}'; this.onerror=null;">
                @endforeach
            </div>
        </div>
    </div>

    <!-- Property Details -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Property Details</h3>
            <div class="space-y-3">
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
                    <span class="text-sm text-gray-500">Last Updated</span>
                    <span class="text-sm font-medium text-gray-900">{{ $house->updated_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Location Details -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Location Details</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">State</span>
                    <span class="text-sm font-medium text-gray-900">{{ $house->state }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">LGA</span>
                    <span class="text-sm font-medium text-gray-900">{{ $house->lga }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Area</span>
                    <span class="text-sm font-medium text-gray-900">{{ $house->area }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Admin Actions</h3>
            <div class="space-y-3">
                @if(!$house->approved)
                    <form action="{{ route('admin.houses.approve', $house) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Approve House
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.houses.reject', $house) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this approved house?')">
                        @csrf
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Reject House
                        </button>
                    </form>
                @endif
                
                <a href="{{ route('admin.agents.show', $house->agent) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    View Agent
                </a>
                
                <a href="{{ route('admin.houses.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Houses
                </a>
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

            <!-- Agent Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Agent Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->agent->full_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->agent->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">WhatsApp</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->agent->whatsapp_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Agent ID</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $house->agent_id }}</dd>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('admin.agents.show', $house->agent) }}" class="text-red-600 hover:text-red-500 text-sm font-medium">
                            View Agent Profile →
                        </a>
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
                                <span class="text-lg font-bold text-red-600">₦{{ $house->price['total '] ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>