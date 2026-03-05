@extends('layouts.app')

@section('content')
    @livewire('create-questions', ['quiz' => $quiz])
@endsection
