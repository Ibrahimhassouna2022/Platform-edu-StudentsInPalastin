@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <!-- معلومات الطالب -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>معلومات الطالب</h5>
                </div>
                <div class="card-body">
                    <p><strong>الاسم:</strong> {{ $student->first_name }} {{ $student->last_name }}</p>
                    <p><strong>الإيميل:</strong> {{ $student->email }}</p>
                    <p><strong>الهاتف:</strong> {{ $student->phone }}</p>
                    <p><strong>الرقم التعريفي:</strong> {{ $student->codeNumber }}</p>
                    <p><strong>تاريخ التسجيل:</strong> {{ $student->created_at->format('Y-m-d') }}</p>
                </div>
                    <hr>

         {{-- زر إعادة تعيين الجهاز --}}
            <form method="POST"
                action="{{ route('teacher.students.resetDevice', $student->id) }}"
                onsubmit="return confirm('هل أنت متأكد من إعادة تعيين جهاز الطالب؟');">
                @csrf
                <button class="btn btn-danger w-100">
                    🔁 إعادة تعيين جهاز الطالب
                </button>
            </form>
            
            </div>
            
            <!-- فك الحجب عن كورس جديد -->
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <h5>فك الحجب عن كورس جديد</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('teacher.unlock.course') }}" method="POST">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        
                        <div class="mb-3">
                            <label class="form-label">اختر الكورس</label>
                            <select name="course_id" class="form-control" required>
                                <option value="">-- اختر كورس --</option>
                                @foreach($allCourses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }} ({{ $course->price }}$)</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">المدة (أيام)</label>
                            <input type="number" name="duration_days" class="form-control" min="1" max="365" value="30" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">المبلغ ($)</label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0" required>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-unlock"></i> فك الحجب
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <!-- اشتراكات الطالب -->
            <div class="card">
                <div class="card-header">
                    <h5>الكورسات المشترك فيها</h5>
                </div>
                <div class="card-body">
                    @if($student->subscriptions->count() > 0)
                    <table class="table">
                        <thead>
                            <tr>
                                <th>الكورس</th>
                                <th>الحالة</th>
                                <th>تاريخ البدء</th>
                                <th>تاريخ الانتهاء</th>
                                <th>المبلغ</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->subscriptions as $subscription)
                            <tr class="{{ $subscription->is_active ? 'table-success' : 'table-secondary' }}">
                                <td>{{ $subscription->course->title }}</td>
                                <td>
                                    @if($subscription->is_active)
                                    <span class="badge bg-success">نشط</span>
                                    @else
                                    <span class="badge bg-danger">منتهي</span>
                                    @endif
                                </td>
                                <td>{{ $subscription->start_date->format('Y-m-d') }}</td>
                                <td>{{ $subscription->end_date->format('Y-m-d') }}</td>
                                <td>{{ $subscription->amount }}$</td>
                                <td>
                                    @if($subscription->is_active)
                                    <form action="{{ route('teacher.subscription.remove', $subscription->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                            <i class="fas fa-ban"></i> إلغاء
                                        </button>
                                    </form>
                                    
                                    <!-- زر التجديد -->
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#renewModal{{ $subscription->id }}">
                                        <i class="fas fa-redo"></i> تجديد
                                    </button>
                                    
                                    <!-- Modal للتجديد -->
                                    <div class="modal fade" id="renewModal{{ $subscription->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('teacher.renew.subscription') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">تجديد اشتراك {{ $subscription->course->title }}</h5>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label>المدة الإضافية (أيام)</label>
                                                            <input type="number" name="extension_days" class="form-control" min="1" max="365" value="30" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                        <button type="submit" class="btn btn-primary">تجديد</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="alert alert-info">
                        <p class="mb-0">هذا الطالب ليس مشتركاً في أي كورس حتى الآن.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection