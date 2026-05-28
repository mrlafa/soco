@extends('layouts.app')
@section('title', 'Analytics')
@section('content')
<div class="grid gap-6 xl:grid-cols-2">
<div class="rounded border bg-white p-6"><h2 class="font-semibold">Posts by Platform</h2><canvas id="platformChart" class="mt-4"></canvas></div>
<div class="rounded border bg-white p-6"><h2 class="font-semibold">Leads by Status</h2><canvas id="leadsChart" class="mt-4"></canvas></div>
<div class="rounded border bg-white p-6 xl:col-span-2"><h2 class="font-semibold">Engagement Over Time</h2><canvas id="engagementChart" class="mt-4"></canvas></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const postsByPlatform = @json($postsByPlatform);
const leadsByStatus = @json($leadsByStatus);
const engagement = @json($engagement);
new Chart(document.getElementById('platformChart'), {type:'bar', data:{labels:Object.keys(postsByPlatform), datasets:[{label:'Posts', data:Object.values(postsByPlatform), backgroundColor:'#2563eb'}]}});
new Chart(document.getElementById('leadsChart'), {type:'doughnut', data:{labels:Object.keys(leadsByStatus), datasets:[{data:Object.values(leadsByStatus), backgroundColor:['#0f172a','#2563eb','#16a34a','#f59e0b','#dc2626','#7c3aed']}]}});
new Chart(document.getElementById('engagementChart'), {type:'line', data:{labels:engagement.map(row=>row.date), datasets:[{label:'Engagement Rate', data:engagement.map(row=>row.engagement_rate), borderColor:'#16a34a'}]}});
</script>
@endsection
