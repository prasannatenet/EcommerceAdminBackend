<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="admin-logout-url" content="{{ route('admin.logout') }}"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>{{ $item->exists ? 'Edit' : 'Add' }} FAQ | <x-admin.shop-name /></title></head>
<body class="antialiased"><div class="xl:flex min-h-screen"><x-admin.sidebar active="faqs" /><div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]"><x-admin.header /><main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
<div class="rounded-2xl bg-white p-4 sm:p-6"><h1 class="text-xl font-bold">{{ $item->exists ? 'Edit' : 'Add' }} FAQ</h1><a class="text-sm text-primary" href="{{ route('admin.faqs.index') }}">Back to FAQs</a></div>
@if ($errors->any())<div class="rounded-xl bg-red-50 p-4 text-sm text-red-800" role="alert"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ $item->exists ? route('admin.faqs.update', $item) : route('admin.faqs.store') }}" class="grid gap-5 rounded-2xl bg-white p-4 sm:p-6">@csrf @if ($item->exists)@method('PUT')@endif
<label class="text-sm font-medium">Question *<input required name="question" maxlength="500" value="{{ old('question', $item->question) }}" class="mt-1 block h-11 w-full rounded-lg border border-gray-300 px-3"></label>
<label class="text-sm font-medium">Sort order<input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $item->sort_order ?? 0) }}" class="mt-1 block h-11 w-full rounded-lg border border-gray-300 px-3"></label>
<label class="text-sm font-medium">Answer *<textarea required name="answer" rows="6" class="mt-1 block w-full rounded-lg border border-gray-300 p-3">{{ old('answer', $item->answer) }}</textarea></label>
<label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))> Active</label>
<div class="flex items-center gap-4"><button class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white">{{ $item->exists ? 'Update' : 'Save' }} FAQ</button><a href="{{ route('admin.faqs.index') }}" class="text-sm font-semibold">Cancel</a></div></form>
</main></div></div><script src="{{ asset('js/app.js') }}"></script><script src="{{ asset('js/admin-navigation.js') }}"></script></body></html>

