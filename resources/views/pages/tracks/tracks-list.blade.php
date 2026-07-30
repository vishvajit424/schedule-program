@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tracks" />
    <div class="grid grid-cols-1 gap-12 xl:grid-cols-1">
        <div class="space-y-12">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
       <!-- Card Body -->
    <div class="p-4 border-t border-gray-100 dark:border-gray-800 sm:p-6">
        <div class="space-y-6">
            <!-- Header -->
        <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Tracks List</h3>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <a href="{{route('tracks.create')}}" class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-brand-500 text-white shadow-theme-xs hover:bg-brand-600 disabled:bg-brand-300" type="button">
            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 4V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M4 10H16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
             Add new Track
         </a>
            </div>
        </div>

        <x-halls.data-list />
        </div>
    </div>
</div>
       
        </div>
    </div>
@endsection
