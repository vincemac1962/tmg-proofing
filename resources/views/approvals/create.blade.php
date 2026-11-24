<!-- resources/views/proofing_jobs/create.blade.php -->
@extends('layouts.app')

@section('content')

    <x-section-heading class="border-amber-700">
        Proof - Manual Approval
    </x-section-heading>

    <form method="POST" action="{{ route('approvals.store') }}">
        @csrf
        <input type="hidden" name="proof_id" value="{{ request('proof_id') }}">
        <input type="hidden" name="customer_id" value="{{ request('customer_id') }}">
    <div class="grid grid-cols-5 gap-4 pt-5 w-3/4">


    <div class="mb-2 col-span-1">
        <label for="id" class="block text-sm font-medium text-gray-700 dark:text-gray-100 mb-1">
            Approval Date/Time
        </label>
        <div id="id" class="col-span-1 w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            <input type="datetime-local" name="approved_at" value="{{ now()->format('Y-m-d\\TH:i') }}" required>
        </div>
    </div>

        <div class="mb-2 col-span-1">
            <label for="id" class="block text-sm font-medium text-gray-700 dark:text-gray-100 mb-1">
                Approved By
            </label>
            <div id="id" class="col-span-1 w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                <input type="text" name="approved_by" required>
            </div>
        </div>

    </div>
    <button type="submit">Save</button>
</form>

@endsection