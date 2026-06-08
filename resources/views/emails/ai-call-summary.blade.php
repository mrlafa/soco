<h1>New AI Receptionist Call</h1>
<p><strong>Caller:</strong> {{ $call->caller_name ?: 'Unknown' }} ({{ $call->from_number }})</p>
<p><strong>Intent:</strong> {{ $call->intent }}</p>
<p><strong>Lead score:</strong> {{ $call->lead_score }}</p>
<p><strong>Summary:</strong> {{ $call->summary }}</p>
@if ($call->suggested_follow_up)
<p><strong>Suggested follow-up:</strong> {{ $call->suggested_follow_up }}</p>
@endif
