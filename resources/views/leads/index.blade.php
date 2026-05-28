@extends('layouts.app')
@section('title', 'Leads')
@section('content')
<div class="mb-4 flex justify-end"><a href="{{ route('leads.create') }}" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white">New Lead</a></div>
<div class="overflow-hidden rounded border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Email</th><th class="px-4 py-3 text-left">Status</th><th></th></tr></thead><tbody class="divide-y">@foreach($leads as $lead)<tr><td class="px-4 py-3">{{ $lead->name }}</td><td>{{ $lead->email }}</td><td><span class="badge bg-slate-100">{{ $lead->status }}</span></td><td class="px-4 text-right"><a class="underline" href="{{ route('leads.show',$lead) }}">Open</a></td></tr>@endforeach</tbody></table></div><div class="mt-4">{{ $leads->links() }}</div>
@endsection
