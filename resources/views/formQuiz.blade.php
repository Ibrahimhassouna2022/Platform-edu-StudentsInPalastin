@extends('layouts.app')

<!-- @section('title', 'إنشاء اختبار') -->

@section('content')
<div class="container mt-5">
    <div class="upload-section">
        <h3>إنشاء اختبار جديد</h3>

        <form method="post" action="{{ url('quize/book') }}" class="mt-4">
            @csrf
            
            <div class="form-group mb-3">
                <label for="title">عنوان الاختبار</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label for="description">وصف الاختبار</label>
                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="form-group mb-3">
                <label>اختر الكتاب والوحدة والدرس</label>
                @livewire('quiz-selector')
            </div>

            <div class="form-group mb-3">
                <label for="passing_grade">درجة النجاح</label>
                <input type="number" name="passing_grade" id="passing_grade" class="form-control" value="60" min="0" max="100">
            </div>

            <button type="submit" class="btn btn-primary">إنشاء الاختبار</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
    @livewireStyles
    <style>
        .upload-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            border-radius: 4px;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .mt-3 {
            margin-top: 15px;
        }
        .mt-4 {
            margin-top: 20px;
        }
        .mt-5 {
            margin-top: 30px;
        }
        .mb-3 {
            margin-bottom: 15px;
        }
    </style>
@endpush

@push('scripts')
    @livewireScripts
@endpush