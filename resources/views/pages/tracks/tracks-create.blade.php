@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Track" />
    <div class="grid grid-cols-1 gap-12 xl:grid-cols-1">
        <div class="space-y-12">
              <x-halls.form-submit />
        </div>
    </div>
@endsection
