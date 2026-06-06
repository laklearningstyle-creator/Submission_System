@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-8">

Reports

</h1>

@forelse($reports as $report)

<div class="bg-white shadow rounded-xl p-6 mb-5">

{{ $report->report_type }}

</div>

@empty

No reports found.

@endforelse

@endsection