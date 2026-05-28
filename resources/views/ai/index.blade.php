@extends('layouts.app')
@section('title', 'AI Generator')
@section('content')
<div x-data="{loading:false,result:null,save:false,error:null,async generate(){this.loading=true;this.error=null;const form=new FormData(this.$refs.form);form.append('save_as_draft',this.save?'1':'0');try{const response=await fetch('{{ route('ai-generator.generate') }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:form});const json=await response.json();if(!response.ok){throw new Error(json.message || 'Generation failed');}this.result=json.data;}catch(e){this.error=e.message;}finally{this.loading=false;}}}" class="grid gap-6 xl:grid-cols-2">
<form x-ref="form" x-on:submit.prevent="generate" class="space-y-4 rounded border bg-white p-6">@csrf
<label class="block text-sm font-medium">Brand<select name="brand_id" class="mt-1 w-full rounded border-slate-300">@foreach($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach</select></label>
<div class="grid gap-4 md:grid-cols-2"><label class="block text-sm font-medium">Platform<input name="platform" required class="mt-1 w-full rounded border-slate-300" placeholder="LinkedIn"></label><label class="block text-sm font-medium">Content Type<input name="content_type" required class="mt-1 w-full rounded border-slate-300" placeholder="Carousel"></label></div>
<label class="block text-sm font-medium">Goal<input name="goal" required class="mt-1 w-full rounded border-slate-300" placeholder="Generate qualified leads"></label>
<label class="block text-sm font-medium">Topic<input name="topic" required class="mt-1 w-full rounded border-slate-300" placeholder="AI transformation roadmap"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" x-model="save" class="rounded border-slate-300"> Save as Draft</label>
<button class="inline-flex items-center rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white" :disabled="loading"><span x-show="loading" class="mr-2 h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>Generate</button>
<p x-show="error" x-text="error" class="text-sm text-red-600"></p></form>
<div class="rounded border bg-white p-6"><template x-if="result"><div class="space-y-4"><template x-for="key in ['hook','caption','cta','hashtags','image_prompt','video_prompt','target_audience','lead_magnet']"><div><h3 class="text-sm font-semibold capitalize" x-text="key.replaceAll('_',' ')"></h3><p class="mt-1 whitespace-pre-line text-sm text-slate-600" x-text="result[key]"></p></div></template></div></template><div x-show="!result" class="text-sm text-slate-500">Generated post package will appear here.</div></div>
</div>
@endsection
