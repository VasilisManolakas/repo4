@extends('layouts.app')

@section('content')
<div id="app">
    <chat-room :messages='@json($messages)'></chat-room>
</div>
@endsection
