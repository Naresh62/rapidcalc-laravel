@extends('rapidcalc-admin.layout')
@section('content')
<div class="rc-support-admin"><a href="{{ route('rapidcalc.support.index') }}">← Back to support inbox</a><h1>{{ $message->subject }}</h1><p>{{ $message->kind==='bug'?'Bug report':'Contact message' }} · Reference {{ $message->reference }}</p><dl class="rc-support-details"><dt>Name</dt><dd>{{ $message->name }}</dd><dt>Email</dt><dd>{{ $message->email ?: 'Not provided' }}</dd><dt>Page</dt><dd>{{ $message->page_path ?: 'Not provided' }}</dd></dl>
@foreach(['message'=>'Message / steps','inputs'=>'Values and units','expected'=>'Expected result','actual'=>'Actual result'] as $field=>$label)@if($message->$field)<section class="rc-support-message"><h2>{{ $label }}</h2><p>{{ $message->$field }}</p></section>@endif @endforeach
<form method="post" action="{{ route('rapidcalc.support.update',$message) }}">@csrf @method('PATCH')<input type="hidden" name="version" value="{{ hash('sha256',$message->id.'|'.$message->status.'|'.$message->getRawOriginal('updated_at')) }}"><label>Status<select name="status">@foreach(\App\Models\RapidCalcSupportMessage::STATUSES as $key=>$label)<option value="{{ $key }}" @selected($message->status===$key)>{{ $label }}</option>@endforeach</select></label><button type="submit" class="button button-primary">Save status</button></form>
</div>
@endsection
