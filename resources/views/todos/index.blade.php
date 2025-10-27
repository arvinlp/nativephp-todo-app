@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="md:col-span-2">
        <div class="mb-4 flex gap-2">
            <form method="GET" action="{{ route('todos.index') }}" class="flex gap-2">
                <select name="filter" onchange="this.form.submit()" class="px-2 py-1 border rounded">
                    <option value="all" {{ $filter==='all'?'selected':'' }}>همه</option>
                    <option value="pending" {{ $filter==='pending'?'selected':'' }}>در انتظار</option>
                    <option value="done" {{ $filter==='done'?'selected':'' }}>انجام شده</option>
                </select>
            </form>
        </div>

        <div class="space-y-2">
            @forelse($todos as $todo)
                <div class="p-3 bg-white dark:bg-gray-800 rounded shadow flex justify-between items-center">
                    <div>
                        <form method="POST" action="{{ route('todos.toggle', $todo) }}">
                            @csrf
                            <button class="text-sm" title="تغییر وضعیت">@if($todo->is_done) ✅ @else ⭕️ @endif</button>
                        </form>
                        <div class="font-medium">{{ $todo->title }}</div>
                        @if($todo->description)
                            <div class="text-sm text-gray-600 dark:text-gray-300">{{ $todo->description }}</div>
                        @endif
                        @if($todo->due_at)
                            <div class="text-xs text-gray-500">تا {{ $todo->due_at->toDateString() }}</div>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('todos.destroy', $todo) }}">
                            @csrf
                            @method('DELETE')
                            <button class="px-2 py-1 border rounded">حذف</button>
                        </form>
                        <button onclick="openEdit({{ $todo->id }}, '{{ addslashes($todo->title) }}','{{ addslashes($todo->description) }}')" class="px-2 py-1 border rounded">ویرایش</button>
                    </div>
                </div>
            @empty
                <div class="p-4 bg-white dark:bg-gray-800 rounded">هیچ تسکی وجود ندارد</div>
            @endforelse
        </div>
    </div>

    <aside class="p-3 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="font-semibold mb-2">افزودن تسک جدید</h3>
        <form method="POST" action="{{ route('todos.store') }}" class="space-y-2">
            @csrf
            <div>
                <input name="title" required placeholder="عنوان" class="w-full px-2 py-1 border rounded">
            </div>
            <div>
                <textarea name="description" placeholder="توضیح (اختیاری)" class="w-full px-2 py-1 border rounded"></textarea>
            </div>
            <div>
                <input type="date" name="due_at" class="w-full px-2 py-1 border rounded">
            </div>
            <div>
                <button class="px-3 py-1 bg-blue-600 text-white rounded">افزودن</button>
            </div>
        </form>
    </aside>
</div>

<!-- edit modal -->
<div id="edit-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white dark:bg-gray-800 p-4 rounded w-96">
        <h3 class="font-semibold mb-2">ویرایش تسک</h3>
        <form id="edit-form" method="POST">
            @csrf
            @method('PUT')
            <div><input id="edit-title" name="title" required class="w-full px-2 py-1 border rounded"></div>
            <div class="mt-2"><textarea id="edit-desc" name="description" class="w-full px-2 py-1 border rounded"></textarea></div>
            <div class="mt-2"><input id="edit-due" type="date" name="due_at" class="w-full px-2 py-1 border rounded"></div>
            <div class="mt-3 flex justify-end gap-2">
                <button type="button" onclick="closeEdit()" class="px-2 py-1 border rounded">انصراف</button>
                <button class="px-3 py-1 bg-green-600 text-white rounded">ذخیره</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEdit(id,title,desc){
        document.getElementById('edit-modal').classList.remove('hidden');
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-desc').value = desc;
        document.getElementById('edit-form').action = '/todos/' + id;
    }
    function closeEdit(){
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
