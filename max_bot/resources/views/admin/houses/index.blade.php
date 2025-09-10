@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">House Management</h1>
        <p class="text-gray-600 mt-2">Review and approve house listings</p>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    </select>
                </div>

                <div>
                    <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                    <select name="state" id="state" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                        <option value="">All States</option>
                        @foreach($states as $state)
                            <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500"
                           placeholder="Property type, description...">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Houses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($houses as $house)
            <div class="bg-white shadow rounded-lg overflow-hidden">
                @if(count($house->images) > 0)
                    <img src="{{ asset('storage/' . $house->images[0]) }}" alt="House Image" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        </svg>
                    </div>
                @endif

                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ ucfirst(str_replace('_', ' ', $house->property_type)) }}
                        </h3>
                        <div class="flex space-x-1">
                            @if($house->approved)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Approved
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mb-2">{{ Str::limit($house->description, 80) }}</p>
                    <p class="text-sm text-gray-500 mb-2">{{ $house->area }}, {{ $house->lga }}, {{ $house->state }}</p>
                    <p class="text-lg font-bold text-red-600 mb-2">₦{{ $house->price['total '] ?? 'N/A' }}</p>
                    
                    <div class="text-xs text-gray-500 mb-4">
                        <p>Agent: {{ $house->agent->full_name }}</p>
                        <p>Posted: {{ $house->created_at->format('M d, Y') }}</p>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('admin.houses.show', $house) }}" 
                           class="flex-1 bg-gray-100 text-gray-700 px-3 py-2 rounded text-sm text-center hover:bg-gray-200">
                            View Details
                        </a>
                        
                        @if(!$house->approved)
                            <form action="{{ route('admin.houses.approve', $house) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700">
                                    Approve
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.houses.reject', $house) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-red-600 text-white px-3 py-2 rounded text-sm hover:bg-red-700"
                                        onclick="return confirm('Are you sure you want to reject this house?')">
                                    Reject
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No houses found</h3>
                    <p class="mt-1 text-sm text-gray-500">No houses match your current filters.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($houses->hasPages())
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow">
            {{ $houses->links() }}
        </div>
    @endif
</div>
@endsection