@extends('layouts.admin')
@section('content')

<div class="grid grid-cols-4 gap-6">

{{-- SIDEBAR --}}
<div class="bg-gray-900 text-white p-4 rounded-xl space-y-4">
<a href="?status=new" class="block">📩 Nouveaux</a>
<a href="?status=replied" class="block">✅ Répondus</a>
<a href="?status=closed" class="block">🗄️ Archivés</a>
</div>

{{-- LIST --}}
<div class="col-span-3 bg-white dark:bg-gray-800 p-4 rounded-xl">

<form class="mb-4 flex gap-2">
<input name="search" class="border px-3 py-2 rounded w-full" placeholder="Recherche Gmail style...">
<button class="bg-indigo-600 text-white px-4 rounded">Search</button>
</form>

<table class="w-full text-sm">
@foreach($contacts as $c)
<tr class="border-b hover:bg-gray-50 {{ $c->status=='new'?'bg-yellow-50':'' }}">
<td>{{ $c->name }}</td>
<td>{{ $c->email }}</td>
<td>{{ $c->subject }}</td>
<td>{{ Str::limit($c->message,40) }}</td>
<td>
<a href="{{ route('admin.contacts.show',$c) }}" class="text-blue-600">Open</a>
</td>
</tr>
@endforeach
</table>

{{ $contacts->links() }}
</div>

</div>
@endsection
