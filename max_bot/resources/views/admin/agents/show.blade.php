@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $agent->full_name }}</h1>
                <p class="text-gray-600 mt-2">Agent ID: {{ str_pad($agent->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    Member since {{ $agent->created_at->format('M Y') }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Agent Information -->
        <div class="lg:col-span-1">
            <div class="bg-white shadow rounded-lg">
                <div class="p-6">
                    <div class="text-center mb-6">
                        <div class="mx-auto h-20 w-20 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-2xl font-bold text-red-700">
                                {{ strtoupper(substr($agent->first_name, 0, 1) . substr($agent->last_name, 0, 1)) }}
                            </span>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">{{ $agent->full_name }}</h3>
                        <p class="text-gray-500">House Agent</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $agent->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">WhatsApp</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $agent->whatsapp_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Agent ID</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ str_pad($agent->id, 4, '0', STR_PAD_LEFT) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Joined Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $agent->created_at->format('M d, Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Active</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $agent->updated_at->diffForHumans() }}</dd>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white shadow rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Statistics</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Total Houses</span>
                            <span class="text-sm font-medium text-gray-900">{{ $stats['total_houses'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Approved</span>
                            <span class="text-sm font-medium text-green-600">{{ $stats['approved_houses'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Pending</span>
                            <span class="text-sm font-medium text-yellow-600">{{ $stats['pending_houses'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Available</span>
                            <span class="text-sm font-medium text-blue-600">{{ $stats['available_houses'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Agent's Houses -->
        <div class="lg:col-span-3">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6">Properties Listed</h3>
                    
                    @if($agent->houses->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($agent->houses as $house)
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    @if(count($house->images) > 0)
                                        <img src="{{ asset('storage/' . $house->images[0]) }}" alt="House Image" class="w-full h-40 object-cover">
                                    @else
                                        <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="p-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="text-base font-semibold text-gray-900">
                                                {{ ucfirst(str_replace('_', ' ', $house->property_type)) }}
                                            </h4>
                                            <div class="flex space-x-1">
                                                @if($house->approved)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Approved
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        Pending
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <p class="text-sm text-gray-600 mb-2">{{ Str::limit($house->description, 80) }}</p>
                                        <p class="text-sm text-gray-500 mb-2">{{ $house->area }}, {{ $house->lga }}</p>
                                        <p class="text-base font-bold text-red-600 mb-3">₦{{ $house->price['total '] ?? 'N/A' }}</p>
                                        
                                        <div class="text-xs text-gray-500 mb-3">
                                            <p>Posted: {{ $house->created_at->format('M d, Y') }}</p>
                                        </div>

                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.houses.show', $house) }}" 
                                               class="flex-1 bg-red-600 text-white px-3 py-1 rounded text-xs text-center hover:bg-red-700">
                                                View Details
                                            </a>
                                            
                                            @if(!$house->approved)
                                                <form action="{{ route('admin.houses.approve', $house) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                                                        Approve
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No properties listed</h3>
                            <p class="mt-1 text-sm text-gray-500">This agent hasn't posted any properties yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-8">
        <a href="{{ route('admin.agents.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Agents
        </a>
    </div>
</div>
@endsection