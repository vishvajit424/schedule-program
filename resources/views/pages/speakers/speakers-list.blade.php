@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Speakers" />
    <div class="grid grid-cols-1 gap-12 xl:grid-cols-1">
        <div class="space-y-12">
           
            <x-speakers.speakers-data />
        </div>
    </div>
@endsection
