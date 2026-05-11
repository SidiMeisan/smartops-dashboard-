@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="w-full mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-gray-900">System Overview</h1>
    </div>

    <div class="w-full flex flex-col lg:flex-row gap-6 mb-6">

        <div class="w-full lg:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm flex items-center">
                <div class="p-3 bg-blue-100 rounded-full text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Inventory</p>
                    <p class="text-2xl font-semibold text-gray-900">1,204</p>
                </div>
            </div>
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm flex items-center">
                <div class="p-3 bg-green-100 rounded-full text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 uppercase">Active Devices</p>
                    <p class="text-2xl font-semibold text-gray-900">42</p>
                </div>
            </div>
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full text-yellow-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 uppercase">Low Stock Items</p>
                    <p class="text-2xl font-semibold text-gray-900">12</p>
                </div>
            </div>
            <div class="p-6 bg-white border border-red-200 rounded-lg shadow-sm flex items-center">
                <div class="p-3 bg-red-100 rounded-full text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-red-600 uppercase">Critical Alerts</p>
                    <p class="text-2xl font-semibold text-red-700">3</p>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/3 flex flex-col bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-sm font-semibold text-gray-900">Requires Attention</h2>
            </div>
            <div class="flex-1 overflow-y-auto">
                <ul class="divide-y divide-gray-200">
                    <li class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Switch-Core-01 Offline</p>
                                <p class="text-xs text-red-600 mt-1">No heartbeat since 08:00 AM</p>
                            </div>
                            <button class="text-xs font-medium text-blue-700 bg-white hover:bg-blue-50 px-3 py-1.5 rounded border border-blue-300">Ping</button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50 rounded-t-lg">
            <h2 class="text-sm font-semibold text-gray-900">Recent Activity Logs</h2>
        </div>
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Timestamp</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase w-1/2">Event</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">User/System</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">10:42 AM</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Stock Out: Cat6 Cable (Box)</td>
                        <td class="px-6 py-4 text-sm text-gray-500">Operator A</td>
                        <td class="px-6 py-4 text-right">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Success</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
