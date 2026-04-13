@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto py-10">
        <h2 class="text-2xl font-semibold mb-4">Create Ticket</h2>

        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="block text-sm font-medium">Full name</label>
                <input name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="mt-1 block w-full rounded-md bg-white text-black border border-gray-300 placeholder:text-gray-500 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:placeholder:text-gray-400" required />
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Class / Department</label>
                <input name="class_department" value="{{ old('class_department') }}" placeholder="e.g. 301.Kabinet or Gramatveži" class="mt-1 block w-full rounded-md bg-white text-black border border-gray-300 placeholder:text-gray-500 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:placeholder:text-gray-400" required />
            </div>

            <div class="mb-3 grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium">Category</label>
                    <select name="category" class="mt-1 block w-full rounded-md bg-white text-black border border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-700">
                        <option value="hardware">Hardware</option>
                        <option value="software">Software</option>
                        <option value="network">Network</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Priority</label>
                    <select name="priority" class="mt-1 block w-full rounded-md bg-white text-black border border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-700">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Title</label>
                <input name="title" value="{{ old('title') }}" class="mt-1 block w-full rounded-md bg-white text-black border border-gray-300 placeholder:text-gray-500 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:placeholder:text-gray-400" required />
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" rows="6" class="mt-1 block w-full rounded-md bg-white text-black border border-gray-300 placeholder:text-gray-500 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:placeholder:text-gray-400" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Attachments (you can select multiple)</label>
                <input type="file" name="attachments[]" multiple class="mt-1" />
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Submit Ticket</button>
            </div>
        </form>
    </div>
@endsection
